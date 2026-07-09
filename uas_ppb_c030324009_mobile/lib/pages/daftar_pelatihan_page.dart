import 'package:flutter/material.dart';
import '../services/api_service.dart';

class DaftarPelatihanPage extends StatefulWidget {
  final String namaPelatihan;
  final String userEmail;
  final String userName;

  const DaftarPelatihanPage({
    super.key,
    required this.namaPelatihan,
    required this.userEmail,
    required this.userName,
  });

  @override
  State<DaftarPelatihanPage> createState() => _DaftarPelatihanPageState();
}

class _DaftarPelatihanPageState extends State<DaftarPelatihanPage> {
  final _formKey = GlobalKey<FormState>();

  final _nomorController = TextEditingController();
  final _namaController = TextEditingController();
  final _tempatController = TextEditingController();
  final _tanggalController = TextEditingController();
  final _alamatController = TextEditingController();
  final _teleponController = TextEditingController();
  final _emailController = TextEditingController();

  String? _selectedAgama;
  bool loading = false;

  static const Color _pink = Color(0xFFF72585);
  static const Color _pinkDark = Color(0xFFC2185B);
  static const Color _pinkLight = Color(0xFFFFF0F3);
  static const Color _pinkBorder = Color(0xFFFFCDD8);

  @override
  void initState() {
    super.initState();
    _namaController.text = widget.userName;
    _emailController.text = widget.userEmail;
  }

  @override
  void dispose() {
    _nomorController.dispose();
    _namaController.dispose();
    _tempatController.dispose();
    _tanggalController.dispose();
    _alamatController.dispose();
    _teleponController.dispose();
    _emailController.dispose();
    super.dispose();
  }

  void _submitDaftar() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => loading = true);

    Map<String, dynamic> data = {
      'pelatihan': widget.namaPelatihan,
      'nomor_identitas': _nomorController.text,
      'nama': _namaController.text,
      'tempat_lahir': _tempatController.text,
      'tanggal_lahir': _tanggalController.text,
      'agama': _selectedAgama,
      'alamat': _alamatController.text,
      'no_telepon': _teleponController.text,
      'email': _emailController.text,
    };

    try {
      bool success = await ApiService.createPeserta(data);
      if (success && mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: const Text("Berhasil Mendaftar Pelatihan!"),
            backgroundColor: Colors.green.shade600,
          ),
        );
        Navigator.pop(context, true);
      } else {
        throw Exception("Gagal mendaftar");
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text("Error: $e"),
            backgroundColor: Colors.red.shade400,
          ),
        );
      }
    } finally {
      if (mounted) setState(() => loading = false);
    }
  }

  Future<void> _selectDate() async {
    DateTime? pickedDate = await showDatePicker(
      context: context,
      initialDate: DateTime.now(),
      firstDate: DateTime(1900),
      lastDate: DateTime.now(),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: const ColorScheme.light(
              primary: _pink,
              onPrimary: Colors.white,
              surface: Colors.white,
            ),
          ),
          child: child!,
        );
      },
    );
    if (pickedDate != null) {
      setState(() {
        _tanggalController.text =
            "${pickedDate.year}-${pickedDate.month.toString().padLeft(2, '0')}-${pickedDate.day.toString().padLeft(2, '0')}";
      });
    }
  }

  InputDecoration _dec(String label, {IconData? icon, bool disabled = false}) {
    return InputDecoration(
      labelText: label,
      labelStyle: const TextStyle(color: Color(0xFF94a3b8), fontSize: 14),
      filled: true,
      fillColor: disabled ? const Color(0xFFF1F5F9) : _pinkLight,
      prefixIcon: icon != null
          ? Icon(icon, color: _pink.withOpacity(0.65), size: 20)
          : null,
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: _pinkBorder),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: _pinkBorder),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: _pink, width: 2),
      ),
      errorBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(14),
        borderSide: const BorderSide(color: Colors.redAccent),
      ),
      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
    );
  }

  Widget _field(
    TextEditingController ctrl,
    String label, {
    IconData? icon,
    bool disabled = false,
    TextInputType? keyboard,
  }) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: TextFormField(
        controller: ctrl,
        readOnly: disabled,
        keyboardType: keyboard,
        style: TextStyle(
          fontSize: 14,
          fontWeight: FontWeight.w600,
          color: disabled ? const Color(0xFF94a3b8) : const Color(0xFF0f172a),
        ),
        decoration: _dec(label, icon: icon, disabled: disabled),
        validator: disabled
            ? null
            : (v) => v!.isEmpty ? "$label wajib diisi" : null,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _pinkLight,
      appBar: AppBar(
        backgroundColor: _pink,
        foregroundColor: Colors.white,
        elevation: 0,
        title: Text(
          "Daftar ${widget.namaPelatihan}",
          style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
        ),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // ── Summary Card ──────────────────────────────────
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(16),
                margin: const EdgeInsets.only(bottom: 16),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(color: _pinkBorder),
                  boxShadow: [
                    BoxShadow(
                      color: _pink.withOpacity(0.07),
                      blurRadius: 12,
                      offset: const Offset(0, 4),
                    ),
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Pelatihan yang Dipilih:",
                      style: TextStyle(
                        color: _pink,
                        fontWeight: FontWeight.w800,
                        fontSize: 11,
                        letterSpacing: 0.5,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      widget.namaPelatihan,
                      style: const TextStyle(
                        fontSize: 17,
                        fontWeight: FontWeight.w800,
                        color: Color(0xFF0f172a),
                      ),
                    ),
                    const SizedBox(height: 6),
                    Text("Pendaftar: ${widget.userName}",
                        style: const TextStyle(color: Color(0xFF64748b), fontSize: 13)),
                    Text("Email: ${widget.userEmail}",
                        style: const TextStyle(color: Color(0xFF64748b), fontSize: 13)),
                  ],
                ),
              ),

              // ── Section Title ─────────────────────────────────
              const Padding(
                padding: EdgeInsets.only(bottom: 14),
                child: Text(
                  "Identitas Diri",
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w800,
                    color: Color(0xFF0f172a),
                  ),
                ),
              ),

              // ── Fields (urutan: NIK, Nama, Tempat, Tanggal, Agama, Alamat, Telp, Email)
              _field(_nomorController, "Nomor Identitas",
                  icon: Icons.badge_outlined, keyboard: TextInputType.number),

              _field(_namaController, "Nama", icon: Icons.person_outline),

              _field(_tempatController, "Tempat Lahir",
                  icon: Icons.location_city_outlined),

              // Tanggal Lahir
              Padding(
                padding: const EdgeInsets.only(bottom: 12),
                child: TextFormField(
                  controller: _tanggalController,
                  readOnly: true,
                  onTap: _selectDate,
                  style: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      color: Color(0xFF0f172a)),
                  decoration: _dec("Tanggal Lahir (mm/dd/yyyy)",
                          icon: Icons.calendar_today_outlined)
                      .copyWith(
                    suffixIcon: const Icon(Icons.calendar_today,
                        color: _pink, size: 20),
                  ),
                  validator: (v) =>
                      v!.isEmpty ? "Tanggal Lahir wajib diisi" : null,
                ),
              ),

              // Agama
              Padding(
                padding: const EdgeInsets.only(bottom: 12),
                child: DropdownButtonFormField<String>(
                  value: _selectedAgama,
                  decoration: _dec("Agama", icon: Icons.people_outline),
                  dropdownColor: Colors.white,
                  style: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      color: Color(0xFF0f172a)),
                  items: const [
                    DropdownMenuItem(value: "Islam", child: Text("Islam")),
                    DropdownMenuItem(value: "Kristen", child: Text("Kristen")),
                    DropdownMenuItem(value: "Katolik", child: Text("Katolik")),
                    DropdownMenuItem(value: "Hindu", child: Text("Hindu")),
                    DropdownMenuItem(value: "Buddha", child: Text("Buddha")),
                    DropdownMenuItem(
                        value: "Konghucu", child: Text("Konghucu")),
                  ],
                  onChanged: (v) => setState(() => _selectedAgama = v),
                  validator: (v) => v == null ? "Agama wajib diisi" : null,
                ),
              ),

              // Alamat
              Padding(
                padding: const EdgeInsets.only(bottom: 12),
                child: TextFormField(
                  controller: _alamatController,
                  maxLines: 3,
                  style: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      color: Color(0xFF0f172a)),
                  decoration: _dec("Alamat", icon: Icons.home_outlined),
                  validator: (v) => v!.isEmpty ? "Alamat wajib diisi" : null,
                ),
              ),

              _field(_teleponController, "Nomor Telepon",
                  icon: Icons.phone_outlined, keyboard: TextInputType.phone),

              _field(_emailController, "Email",
                  icon: Icons.email_outlined, disabled: true),

              const SizedBox(height: 16),

              // ── Submit Button ─────────────────────────────────
              Container(
                width: double.infinity,
                height: 54,
                decoration: BoxDecoration(
                  gradient: const LinearGradient(
                    colors: [_pink, _pinkDark],
                    begin: Alignment.centerLeft,
                    end: Alignment.centerRight,
                  ),
                  borderRadius: BorderRadius.circular(14),
                  boxShadow: [
                    BoxShadow(
                      color: _pink.withOpacity(0.4),
                      blurRadius: 14,
                      offset: const Offset(0, 5),
                    ),
                  ],
                ),
                child: ElevatedButton(
                  onPressed: loading ? null : _submitDaftar,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.transparent,
                    shadowColor: Colors.transparent,
                    shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(14)),
                  ),
                  child: loading
                      ? const CircularProgressIndicator(
                          color: Colors.white, strokeWidth: 2.5)
                      : const Text(
                          "SUBMIT PENDAFTARAN",
                          style: TextStyle(
                            fontSize: 15,
                            fontWeight: FontWeight.w800,
                            color: Colors.white,
                            letterSpacing: 0.8,
                          ),
                        ),
                ),
              ),
              const SizedBox(height: 24),
            ],
          ),
        ),
      ),
    );
  }
}

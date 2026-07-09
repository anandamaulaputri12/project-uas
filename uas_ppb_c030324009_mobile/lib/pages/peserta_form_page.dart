import 'package:flutter/material.dart';
import '../services/api_service.dart';

class PesertaFormPage extends StatefulWidget {
  final Map? peserta;

  const PesertaFormPage({super.key, this.peserta});

  @override
  State<PesertaFormPage> createState() => _PesertaFormPageState();
}

class _PesertaFormPageState extends State<PesertaFormPage> {
  final _formKey = GlobalKey<FormState>();
  
  late TextEditingController nomorIdentitasController;
  late TextEditingController namaController;
  late TextEditingController tempatLahirController;
  late TextEditingController tanggalLahirController;
  late TextEditingController alamatController;
  late TextEditingController noTeleponController;
  late TextEditingController emailController;

  String? selectedAgama;
  String? selectedPelatihan;
  DateTime? _selectedDate;
  bool loading = false;

  final List<String> listPelatihan = [
    "UI/UX Design Masterclass",
    "Flutter Mobile Developer",
    "Laravel Web Framework",
  ];

  final List<String> listAgama = [
    "Islam",
    "Kristen Protestan",
    "Katolik",
    "Hindu",
    "Buddha",
    "Khonghucu"
  ];

  bool get isEdit => widget.peserta != null;

  @override
  void initState() {
    super.initState();
    
    // Inisialisasi controller
    nomorIdentitasController = TextEditingController(
      text: isEdit ? widget.peserta!['nomor_identitas']?.toString() : '',
    );
    namaController = TextEditingController(
      text: isEdit ? widget.peserta!['nama']?.toString() : '',
    );
    tempatLahirController = TextEditingController(
      text: isEdit ? widget.peserta!['tempat_lahir']?.toString() : '',
    );
    tanggalLahirController = TextEditingController(
      text: isEdit ? widget.peserta!['tanggal_lahir']?.toString() : '',
    );
    alamatController = TextEditingController(
      text: isEdit ? widget.peserta!['alamat']?.toString() : '',
    );
    noTeleponController = TextEditingController(
      text: isEdit ? widget.peserta!['no_telepon']?.toString() : '',
    );
    emailController = TextEditingController(
      text: isEdit ? widget.peserta!['email']?.toString() : '',
    );

    if (isEdit) {
      selectedAgama = widget.peserta!['agama']?.toString();
      selectedPelatihan = widget.peserta!['pelatihan']?.toString();
      if (widget.peserta!['tanggal_lahir'] != null) {
        try {
          _selectedDate = DateTime.parse(widget.peserta!['tanggal_lahir'].toString());
        } catch (_) {}
      }
    }
  }

  @override
  void dispose() {
    nomorIdentitasController.dispose();
    namaController.dispose();
    tempatLahirController.dispose();
    tanggalLahirController.dispose();
    alamatController.dispose();
    noTeleponController.dispose();
    emailController.dispose();
    super.dispose();
  }

  Future<void> _selectDate(BuildContext context) async {
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: _selectedDate ?? DateTime.now(),
      firstDate: DateTime(1950),
      lastDate: DateTime.now(),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: const ColorScheme.light(
              primary: Colors.pink,
              onPrimary: Colors.white,
              onSurface: Colors.black,
            ),
          ),
          child: child!,
        );
      },
    );
    if (picked != null) {
      setState(() {
        _selectedDate = picked;
        tanggalLahirController.text =
            "${picked.year}-${picked.month.toString().padLeft(2, '0')}-${picked.day.toString().padLeft(2, '0')}";
      });
    }
  }

  void _submit() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => loading = true);

    final data = {
      'pelatihan': selectedPelatihan ?? 'Pendaftaran Admin',
      'nomor_identitas': nomorIdentitasController.text.trim(),
      'nama': namaController.text.trim(),
      'tempat_lahir': tempatLahirController.text.trim(),
      'tanggal_lahir': tanggalLahirController.text.trim(),
      'agama': selectedAgama,
      'alamat': alamatController.text.trim(),
      'no_telepon': noTeleponController.text.trim(),
      'email': emailController.text.trim(),
    };

    bool success;
    if (isEdit) {
      success = await ApiService.updatePeserta(
        widget.peserta!['id'].toString(),
        data,
      );
    } else {
      success = await ApiService.createPeserta(data);
    }

    setState(() => loading = false);

    if (mounted) {
      if (success) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(isEdit
                ? "Data peserta berhasil diperbarui!"
                : "Peserta baru berhasil ditambahkan!"),
            backgroundColor: Colors.green.shade600,
          ),
        );
        Navigator.pop(context, true); // Kembali dengan return true agar list direfresh
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: const Text("Gagal menyimpan data! Periksa inputan Anda."),
            backgroundColor: Colors.red.shade400,
          ),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(isEdit ? "Edit Peserta" : "Tambah Peserta"),
      ),
      body: loading
          ? const Center(
              child: CircularProgressIndicator(color: Colors.pink),
            )
          : SingleChildScrollView(
              padding: const EdgeInsets.all(20.0),
              child: Form(
                key: _formKey,
                child: Column(
                  children: [
                    // Card Wrapper for Form
                    Card(
                      elevation: 3,
                      shadowColor: Colors.black.withOpacity(0.08),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.all(20.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              "Informasi Peserta",
                              style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                                color: Colors.pink,
                              ),
                            ),
                            const SizedBox(height: 20),

                            // NIK / Nomor Identitas
                            TextFormField(
                              controller: nomorIdentitasController,
                              keyboardType: TextInputType.number,
                              decoration: InputDecoration(
                                labelText: "Nomor Identitas (KTP / NIK)",
                                prefixIcon: const Icon(Icons.badge_outlined),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                              ),
                              validator: (value) {
                                if (value == null || value.trim().isEmpty) {
                                  return "Nomor Identitas tidak boleh kosong";
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 16),

                            // Nama
                            TextFormField(
                              controller: namaController,
                              textCapitalization: TextCapitalization.words,
                              decoration: InputDecoration(
                                labelText: "Nama Lengkap",
                                prefixIcon: const Icon(Icons.person_outline),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                              ),
                              validator: (value) {
                                if (value == null || value.trim().isEmpty) {
                                  return "Nama lengkap tidak boleh kosong";
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 16),

                            // Tempat Lahir
                            TextFormField(
                              controller: tempatLahirController,
                              textCapitalization: TextCapitalization.words,
                              decoration: InputDecoration(
                                labelText: "Tempat Lahir",
                                prefixIcon: const Icon(Icons.location_city_outlined),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                              ),
                              validator: (value) {
                                if (value == null || value.trim().isEmpty) {
                                  return "Tempat lahir tidak boleh kosong";
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 16),

                            // Tanggal Lahir (DatePicker)
                            TextFormField(
                              controller: tanggalLahirController,
                              readOnly: true,
                              onTap: () => _selectDate(context),
                              decoration: InputDecoration(
                                labelText: "Tanggal Lahir",
                                prefixIcon: const Icon(Icons.calendar_month_outlined),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                              ),
                              validator: (value) {
                                if (value == null || value.isEmpty) {
                                  return "Tanggal lahir tidak boleh kosong";
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 16),

                            // Agama (Dropdown)
                            DropdownButtonFormField<String>(
                              value: selectedAgama,
                              decoration: InputDecoration(
                                labelText: "Agama",
                                prefixIcon: const Icon(Icons.church_outlined),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                              ),
                              items: listAgama.map((String value) {
                                return DropdownMenuItem<String>(
                                  value: value,
                                  child: Text(value),
                                );
                              }).toList(),
                              onChanged: (newValue) {
                                setState(() {
                                  selectedAgama = newValue;
                                });
                              },
                              validator: (value) {
                                if (value == null) {
                                  return "Pilih agama terlebih dahulu";
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 16),

                            // Alamat (Multiline)
                            TextFormField(
                              controller: alamatController,
                              maxLines: 3,
                              textCapitalization: TextCapitalization.sentences,
                              decoration: InputDecoration(
                                labelText: "Alamat Lengkap",
                                prefixIcon: const Icon(Icons.home_outlined),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                              ),
                              validator: (value) {
                                if (value == null || value.trim().isEmpty) {
                                  return "Alamat tidak boleh kosong";
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 16),

                            // No Telepon
                            TextFormField(
                              controller: noTeleponController,
                              keyboardType: TextInputType.phone,
                              decoration: InputDecoration(
                                labelText: "Nomor Telepon",
                                prefixIcon: const Icon(Icons.phone_outlined),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                              ),
                              validator: (value) {
                                if (value == null || value.trim().isEmpty) {
                                  return "Nomor telepon tidak boleh kosong";
                                }
                                return null;
                              },
                            ),
                            const SizedBox(height: 16),

                            // Email
                            TextFormField(
                              controller: emailController,
                              keyboardType: TextInputType.emailAddress,
                              decoration: InputDecoration(
                                labelText: "Email",
                                prefixIcon: const Icon(Icons.email_outlined),
                                border: OutlineInputBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                              ),
                              validator: (value) {
                                if (value == null || value.trim().isEmpty) {
                                  return "Email tidak boleh kosong";
                                }
                                if (!RegExp(r'^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$')
                                    .hasMatch(value.trim())) {
                                  return "Format email tidak valid";
                                }
                                return null;
                              },
                            ),
                          ],
                        ),
                      ),
                    ),
                    const SizedBox(height: 24),

                    // Submit Button
                    SizedBox(
                      width: double.infinity,
                      height: 52,
                      child: ElevatedButton(
                        onPressed: _submit,
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.pink,
                          foregroundColor: Colors.white,
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(14),
                          ),
                          elevation: 2,
                        ),
                        child: Text(
                          isEdit ? "SIMPAN PERUBAHAN" : "TAMBAH PESERTA",
                          style: const TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.bold,
                            letterSpacing: 1.0,
                          ),
                        ),
                      ),
                    ),
                    const SizedBox(height: 20),
                  ],
                ),
              ),
            ),
    );
  }
}

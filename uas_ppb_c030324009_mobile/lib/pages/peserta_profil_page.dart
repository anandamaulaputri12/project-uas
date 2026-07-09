import 'package:flutter/material.dart';
import '../services/api_service.dart';

class PesertaProfilPage extends StatefulWidget {
  const PesertaProfilPage({super.key});

  @override
  State<PesertaProfilPage> createState() => _PesertaProfilPageState();
}

class _PesertaProfilPageState extends State<PesertaProfilPage> {
  Map<String, dynamic>? profile;
  bool loading = true;

  @override
  void initState() {
    super.initState();
    fetchProfile();
  }

  void fetchProfile() async {
    try {
      final data = await ApiService.fetchProfile();
      if (mounted) {
        setState(() {
          profile = data;
          loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => loading = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text("Gagal memuat profil: $e")),
        );
      }
    }
  }

  Widget _buildInfoRow(IconData icon, String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        children: [
          Icon(icon, color: Colors.pink, size: 24),
          const SizedBox(width: 16),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(label, style: TextStyle(color: Colors.grey.shade600, fontSize: 12)),
              Text(value, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
            ],
          )
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (loading) {
      return const Scaffold(
        body: Center(child: CircularProgressIndicator(color: Colors.pink)),
      );
    }

    final user = profile ?? {};
    final List pesertas = user['peserta'] ?? [];

    return Scaffold(
      appBar: AppBar(title: const Text("Profil & Riwayat Pendaftaran")),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(24),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Center(
              child: Column(
                children: [
                  const CircleAvatar(
                    radius: 40,
                    backgroundColor: Colors.pink,
                    child: Icon(Icons.person, size: 40, color: Colors.white),
                  ),
                  const SizedBox(height: 16),
                  Text(
                    user['name'] ?? "Peserta",
                    style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Colors.pink),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    user['email'] ?? "-",
                    style: TextStyle(fontSize: 16, color: Colors.grey.shade700),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 32),
            const Text("Riwayat Pelatihan:", style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            if (pesertas.isEmpty)
              const Center(child: Padding(
                padding: EdgeInsets.all(16.0),
                child: Text("Belum ada pelatihan yang didaftarkan."),
              ))
            else
              ...pesertas.map((p) => Card(
                elevation: 2,
                margin: const EdgeInsets.only(bottom: 16),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                child: Padding(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                        decoration: BoxDecoration(color: Colors.pink.shade50, borderRadius: BorderRadius.circular(20)),
                        child: Text(
                          p['pelatihan'] ?? 'Pelatihan Tidak Diketahui', 
                          style: const TextStyle(color: Colors.pink, fontWeight: FontWeight.bold)
                        ),
                      ),
                      const SizedBox(height: 16),
                      _buildInfoRow(Icons.badge, "Nomor Identitas", p['nomor_identitas'] ?? '-'),
                      _buildInfoRow(Icons.calendar_today, "Tanggal Daftar", p['created_at'] != null ? p['created_at'].toString().split('T')[0] : '-'),
                    ],
                  ),
                ),
              )).toList(),
          ],
        ),
      ),
    );
  }
}

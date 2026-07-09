import 'package:flutter/material.dart';
import '../services/api_service.dart';
import 'daftar_pelatihan_page.dart';

class PesertaDashboardPage extends StatefulWidget {
  const PesertaDashboardPage({super.key});

  @override
  State<PesertaDashboardPage> createState() => _PesertaDashboardPageState();
}

class _PesertaDashboardPageState extends State<PesertaDashboardPage> {
  Map<String, dynamic>? profile;
  bool loading = true;

  final List<Map<String, dynamic>> listPelatihan = [
    {
      'title': 'UI/UX Design Masterclass',
      'desc': 'Belajar desain antarmuka dan pengalaman pengguna.',
      'icon': Icons.design_services,
      'color': Colors.pink,
      'date': '15 Agustus 2026',
      'quota': '50 Peserta',
      'location': 'Online (Zoom)',
    },
    {
      'title': 'Flutter Mobile Developer',
      'desc': 'Bangun aplikasi Android & iOS dengan satu kode base.',
      'icon': Icons.phone_android,
      'color': Colors.blue,
      'date': '20 Agustus 2026',
      'quota': '30 Peserta',
      'location': 'Gedung IT, Ruang 402',
    },
    {
      'title': 'Laravel Web Framework',
      'desc': 'Pelatihan backend website dengan PHP Laravel 11.',
      'icon': Icons.code,
      'color': Colors.redAccent,
      'date': '25 Agustus 2026',
      'quota': '40 Peserta',
      'location': 'Laboratorium Komputer',
    },
  ];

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

  void _logout() async {
    bool confirm = await showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text("Konfirmasi Logout"),
        content: const Text("Apakah Anda yakin ingin keluar?"),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text("Batal"),
          ),
          ElevatedButton(
            onPressed: () => Navigator.pop(context, true),
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
            child: const Text("Keluar", style: TextStyle(color: Colors.white)),
          ),
        ],
      ),
    );

    if (confirm == true) {
      await ApiService.logout();
      if (mounted) {
        Navigator.pushReplacementNamed(context, '/login');
      }
    }
  }

  void _showPelatihanDetail(Map<String, dynamic> pelatihan) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      builder: (context) {
        return Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Center(
                child: Container(
                  width: 50,
                  height: 5,
                  decoration: BoxDecoration(
                    color: Colors.grey.shade300,
                    borderRadius: BorderRadius.circular(10),
                  ),
                ),
              ),
              const SizedBox(height: 20),
              Row(
                children: [
                  CircleAvatar(
                    backgroundColor: pelatihan['color'].withOpacity(0.2),
                    radius: 30,
                    child: Icon(pelatihan['icon'], color: pelatihan['color'], size: 30),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: Text(
                      pelatihan['title'],
                      style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 20),
              Text(
                "Detail Pelatihan:",
                style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.grey.shade800),
              ),
              const SizedBox(height: 12),
              _buildDetailRow(Icons.calendar_month, "Tanggal", pelatihan['date']),
              const SizedBox(height: 8),
              _buildDetailRow(Icons.group, "Kuota", pelatihan['quota']),
              const SizedBox(height: 8),
              _buildDetailRow(Icons.location_on, "Lokasi", pelatihan['location']),
              const SizedBox(height: 20),
              Text(
                "Deskripsi:",
                style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.grey.shade800),
              ),
              const SizedBox(height: 8),
              Text(pelatihan['desc'], style: const TextStyle(fontSize: 15)),
              const SizedBox(height: 30),
              SizedBox(
                width: double.infinity,
                height: 50,
                child: ElevatedButton(
                  onPressed: () async {
                    Navigator.pop(context); // Tutup dialog
                    final result = await Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => DaftarPelatihanPage(
                          namaPelatihan: pelatihan['title'],
                          userEmail: profile?['email'] ?? '',
                          userName: profile?['name'] ?? '',
                        ),
                      ),
                    );
                    
                    if (result == true) {
                      fetchProfile();
                    }
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.pink,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                  child: const Text("Daftar Sekarang", style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildDetailRow(IconData icon, String title, String value) {
    return Row(
      children: [
        Icon(icon, color: Colors.pink, size: 20),
        const SizedBox(width: 12),
        Text("$title: ", style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 15)),
        Expanded(child: Text(value, style: const TextStyle(fontSize: 15))),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    if (loading) {
      return const Scaffold(
        body: Center(child: CircularProgressIndicator(color: Colors.pink)),
      );
    }

    return Scaffold(
      appBar: AppBar(
        title: const Text("Katalog Pelatihan"),
        actions: [
          IconButton(
            icon: const Icon(Icons.person),
            onPressed: () {
              Navigator.pushNamed(context, '/profil'); // Nanti kita buat rute ini jika perlu, atau ke tab riwayat
            },
          ),
          IconButton(
            icon: const Icon(Icons.logout),
            onPressed: _logout,
          )
        ],
      ),
      body: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(24),
            decoration: BoxDecoration(
              color: Colors.pink.shade50,
              borderRadius: const BorderRadius.only(
                bottomLeft: Radius.circular(30),
                bottomRight: Radius.circular(30),
              ),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  "Halo, ${profile?['name'] ?? 'Peserta'}! 👋",
                  style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Colors.pink),
                ),
                const SizedBox(height: 8),
                Text(
                  "Silakan pilih pelatihan digital yang ingin Anda ikuti di bawah ini.",
                  style: TextStyle(fontSize: 16, color: Colors.grey.shade700),
                ),
              ],
            ),
          ),
          const Padding(
            padding: EdgeInsets.all(24.0),
            child: Text(
              "Daftar Pelatihan",
              style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
            ),
          ),
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.symmetric(horizontal: 24),
              itemCount: listPelatihan.length,
              itemBuilder: (context, index) {
                final pelatihan = listPelatihan[index];
                return Card(
                  margin: const EdgeInsets.only(bottom: 16),
                  elevation: 2,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                  child: ListTile(
                    contentPadding: const EdgeInsets.all(16),
                    leading: CircleAvatar(
                      backgroundColor: pelatihan['color'].withOpacity(0.2),
                      radius: 30,
                      child: Icon(pelatihan['icon'], color: pelatihan['color'], size: 30),
                    ),
                    title: Text(pelatihan['title'], style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                    subtitle: Padding(
                      padding: const EdgeInsets.only(top: 8.0),
                      child: Text(pelatihan['desc'], style: TextStyle(color: Colors.grey.shade600)),
                    ),
                    trailing: const Icon(Icons.arrow_forward_ios, size: 16, color: Colors.pink),
                    onTap: () {
                      _showPelatihanDetail(pelatihan);
                    },
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}

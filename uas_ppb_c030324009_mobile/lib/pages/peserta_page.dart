import 'package:flutter/material.dart';
import '../services/api_service.dart';
import 'peserta_form_page.dart';

class PesertaPage extends StatefulWidget {
  const PesertaPage({super.key});

  @override
  State<PesertaPage> createState() => _PesertaPageState();
}

class _PesertaPageState extends State<PesertaPage> {
  List peserta = [];
  bool loading = true;

  @override
  void initState() {
    super.initState();
    getPeserta();
  }

  Future<void> getPeserta() async {
    setState(() => loading = true);
    try {
      final data = await ApiService.fetchPeserta();
      setState(() {
        peserta = data;
        loading = false;
      });
    } catch (e) {
      setState(() {
        loading = false;
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text("Gagal mengambil data peserta: $e"),
            backgroundColor: Colors.red.shade400,
          ),
        );
      }
    }
  }

  void addPeserta() async {
    bool? updated = await Navigator.push(
      context,
      MaterialPageRoute(builder: (_) => const PesertaFormPage()),
    );
    if (updated == true) {
      getPeserta();
    }
  }

  void editPeserta(Map data) async {
    bool? updated = await Navigator.push(
      context,
      MaterialPageRoute(builder: (_) => PesertaFormPage(peserta: data)),
    );
    if (updated == true) {
      getPeserta();
    }
  }

  void deletePeserta(String id, String nama) async {
    bool? confirm = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text("Hapus Peserta"),
        content: Text("Apakah Anda yakin ingin menghapus data peserta '$nama'?"),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text("Batal"),
          ),
          TextButton(
            onPressed: () => Navigator.pop(context, true),
            child: const Text("Hapus", style: TextStyle(color: Colors.red)),
          ),
        ],
      ),
    );

    if (confirm == true) {
      setState(() => loading = true);
      bool success = await ApiService.deletePeserta(id);
      if (success) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text("Data peserta berhasil dihapus!"),
              backgroundColor: Colors.green,
            ),
          );
        }
        getPeserta();
      } else {
        setState(() => loading = false);
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: const Text("Gagal menghapus data peserta!"),
              backgroundColor: Colors.red.shade400,
            ),
          );
        }
      }
    }
  }

  Widget _buildDetailRow(IconData icon, String label, String? value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4.0),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(icon, size: 18, color: Colors.pink.shade300),
          const SizedBox(width: 10),
          Text(
            "$label: ",
            style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13),
          ),
          Expanded(
            child: Text(
              value ?? "-",
              style: const TextStyle(fontSize: 13),
            ),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFFFF8F9),
      appBar: AppBar(
        title: const Text("Kelola Data Peserta"),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: getPeserta,
          )
        ],
      ),
      body: loading && peserta.isEmpty
          ? const Center(child: CircularProgressIndicator(color: Colors.pink))
          : RefreshIndicator(
              onRefresh: getPeserta,
              color: Colors.pink,
              child: peserta.isEmpty
                  ? ListView(
                      children: [
                        SizedBox(height: MediaQuery.of(context).size.height * 0.3),
                        Center(
                          child: Column(
                            children: [
                              Icon(Icons.people_outline_rounded,
                                  size: 64, color: Colors.grey.shade400),
                              const SizedBox(height: 12),
                              Text(
                                "Belum ada data peserta",
                                style: TextStyle(
                                    fontSize: 16, color: Colors.grey.shade600),
                              ),
                            ],
                          ),
                        ),
                      ],
                    )
                  : ListView.builder(
                      padding: const EdgeInsets.only(top: 10, bottom: 80),
                      itemCount: peserta.length,
                      itemBuilder: (context, index) {
                        final data = peserta[index];

                        return Card(
                          margin: const EdgeInsets.symmetric(
                              horizontal: 16, vertical: 6),
                          elevation: 2,
                          shadowColor: Colors.black.withOpacity(0.05),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(16),
                          ),
                          child: Theme(
                            data: Theme.of(context).copyWith(
                              dividerColor: Colors.transparent,
                            ),
                            child: ExpansionTile(
                              leading: CircleAvatar(
                                backgroundColor: Colors.pink.shade50,
                                foregroundColor: Colors.pink,
                                child: Text(
                                  "${index + 1}",
                                  style: const TextStyle(
                                      fontWeight: FontWeight.bold),
                                ),
                              ),
                              title: Text(
                                data['nama'] ?? "",
                                style: const TextStyle(
                                    fontWeight: FontWeight.bold),
                              ),
                              subtitle: Text(data['email'] ?? ""),
                              children: [
                                Padding(
                                  padding: const EdgeInsets.symmetric(
                                      horizontal: 16.0, vertical: 8.0),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      const Divider(),
                                      const SizedBox(height: 4),
                                      _buildDetailRow(
                                          Icons.class_outlined,
                                          "Pelatihan",
                                          data['pelatihan'] ?? 'Tidak Diketahui'),
                                      _buildDetailRow(
                                          Icons.badge_outlined,
                                          "No. Identitas",
                                          data['nomor_identitas']?.toString()),
                                      _buildDetailRow(
                                          Icons.location_city_outlined,
                                          "Tempat Lahir",
                                          data['tempat_lahir']),
                                      _buildDetailRow(
                                          Icons.calendar_month_outlined,
                                          "Tgl Lahir",
                                          data['tanggal_lahir']),
                                      _buildDetailRow(
                                          Icons.church_outlined,
                                          "Agama",
                                          data['agama']),
                                      _buildDetailRow(
                                          Icons.home_outlined,
                                          "Alamat",
                                          data['alamat']),
                                      _buildDetailRow(
                                          Icons.phone_outlined,
                                          "No. Telepon",
                                          data['no_telepon']),
                                      const Divider(),
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.end,
                                        children: [
                                          TextButton.icon(
                                            onPressed: () => editPeserta(data),
                                            icon: const Icon(
                                                Icons.edit_outlined,
                                                color: Colors.blue),
                                            label: const Text("Ubah",
                                                style: TextStyle(
                                                    color: Colors.blue)),
                                          ),
                                          const SizedBox(width: 8),
                                          TextButton.icon(
                                            onPressed: () => deletePeserta(
                                                data['id'].toString(),
                                                data['nama'] ?? ""),
                                            icon: const Icon(
                                                Icons.delete_outline,
                                                color: Colors.red),
                                            label: const Text("Hapus",
                                                style: TextStyle(
                                                    color: Colors.red)),
                                          ),
                                        ],
                                      )
                                    ],
                                  ),
                                )
                              ],
                            ),
                          ),
                        );
                      },
                    ),
            ),
      floatingActionButton: FloatingActionButton(
        onPressed: addPeserta,
        backgroundColor: Colors.pink,
        foregroundColor: Colors.white,
        tooltip: "Tambah Peserta",
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16),
        ),
        child: const Icon(Icons.add),
      ),
    );
  }
}

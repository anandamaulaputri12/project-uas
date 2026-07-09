import 'dart:convert';
import 'package:http/http.dart' as http;

class ApiService {
  static const String baseUrl = "http://127.0.0.1:8000/api";

  static String? token;
  static String? role;

  // Helper untuk mendapatkan header default terautentikasi
  static Map<String, String> _getHeaders() {
    final headers = {
      "Content-Type": "application/json",
      "Accept": "application/json",
    };
    if (token != null) {
      headers["Authorization"] = "Bearer $token";
    }
    return headers;
  }

  // Helper HTTP GET
  static Future<http.Response> get(String path) async {
    return await http.get(
      Uri.parse("$baseUrl/$path"),
      headers: _getHeaders(),
    );
  }

  // Helper HTTP POST
  static Future<http.Response> post(String path, Map<String, dynamic> body) async {
    return await http.post(
      Uri.parse("$baseUrl/$path"),
      headers: _getHeaders(),
      body: jsonEncode(body),
    );
  }

  // Helper HTTP PUT
  static Future<http.Response> put(String path, Map<String, dynamic> body) async {
    return await http.put(
      Uri.parse("$baseUrl/$path"),
      headers: _getHeaders(),
      body: jsonEncode(body),
    );
  }

  // Helper HTTP DELETE
  static Future<http.Response> delete(String path) async {
    return await http.delete(
      Uri.parse("$baseUrl/$path"),
      headers: _getHeaders(),
    );
  }

  // Autentikasi: Registrasi Peserta Baru
  static Future<bool> registerPeserta(Map<String, dynamic> data) async {
    final response = await http.post(
      Uri.parse("$baseUrl/register"),
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
      },
      body: jsonEncode(data),
    );

    return response.statusCode == 201;
  }

  // Autentikasi: Login
  static Future<bool> login(String email, String password) async {
    final response = await http.post(
      Uri.parse("$baseUrl/login"),
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
      },
      body: jsonEncode({
        "email": email,
        "password": password,
      }),
    );

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      token = data['token']; // SIMPAN TOKEN SANCTUM
      role = data['user']['role']; // SIMPAN ROLE
      return true;
    } else {
      return false;
    }
  }

  // Autentikasi: Logout
  static Future<bool> logout() async {
    final response = await http.post(
      Uri.parse("$baseUrl/logout"),
      headers: _getHeaders(),
    );
    if (response.statusCode == 200) {
      token = null; // Bersihkan token lokal
      return true;
    } else {
      return false;
    }
  }

  // CRUD Peserta: Ambil Semua Peserta
  static Future<List<dynamic>> fetchPeserta() async {
    final response = await get("peserta");
    if (response.statusCode == 200) {
      return jsonDecode(response.body);
    } else {
      throw Exception("Gagal memuat data peserta: ${response.statusCode}");
    }
  }

  // CRUD Peserta: Tambah Peserta Baru
  static Future<bool> createPeserta(Map<String, dynamic> data) async {
    final response = await post("peserta", data);
    return response.statusCode == 201;
  }

  // CRUD Peserta: Update Data Peserta
  static Future<bool> updatePeserta(String id, Map<String, dynamic> data) async {
    final response = await put("peserta/$id", data);
    return response.statusCode == 200;
  }

  // CRUD Peserta: Hapus Peserta
  static Future<bool> deletePeserta(String id) async {
    final response = await delete("peserta/$id");
    return response.statusCode == 200;
  }

  // Fetch Admin Profile
  static Future<Map<String, dynamic>> fetchProfile() async {
    final response = await get("profile");
    if (response.statusCode == 200) {
      return jsonDecode(response.body);
    } else {
      throw Exception("Gagal memuat profil: ${response.statusCode} \n${response.body}");
    }
  }
}
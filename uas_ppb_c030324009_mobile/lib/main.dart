import 'package:flutter/material.dart';
import 'package:uas_ppb_c030324009_mobile/pages/login_page.dart';
import 'package:uas_ppb_c030324009_mobile/pages/home_page.dart';
import 'package:uas_ppb_c030324009_mobile/pages/peserta_page.dart';
import 'package:uas_ppb_c030324009_mobile/pages/register_page.dart';
import 'package:uas_ppb_c030324009_mobile/pages/peserta_dashboard_tab.dart';
import 'package:uas_ppb_c030324009_mobile/pages/peserta_profil_page.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Sistem Informasi Pendaftaran Pelatihan Digital',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        useMaterial3: true,
        colorScheme: ColorScheme.fromSeed(
          seedColor: Colors.pink,
          primary: Colors.pink,
          secondary: Colors.purple,
          surface: const Color(0xFFFFF8F9),
        ),
        appBarTheme: const AppBarTheme(
          centerTitle: true,
          backgroundColor: Colors.pink,
          foregroundColor: Colors.white,
          elevation: 0,
        ),
      ),
      initialRoute: '/login',
      routes: {
        '/login': (context) => const LoginPage(),
        '/register': (context) => const RegisterPage(),
        '/home': (context) => const HomePage(),
        '/peserta': (context) => const PesertaPage(),
        '/peserta-dashboard': (context) => const PesertaDashboardPage(),
        '/profil': (context) => const PesertaProfilPage(),
      },
    );
  }
}
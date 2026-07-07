import 'dart:io';

class ApiConfig {
  // Use 10.0.2.2 for Android Emulator and 127.0.0.1 for iOS Simulator
  static String get _host => Platform.isAndroid ? '10.0.2.2' : '127.0.0.1';

  static String get baseUrl => 'http://$_host:8000/api';
  static String get webSocketUrl => 'ws://$_host:8080';

  // Reverb Config
  static const String reverbAppKey = 'p5inyduj2g5olpeu0pkh';
  static String get reverbHost => _host;
  static const int reverbPort = 8080;
  static const String reverbScheme = 'http';

  // API Endpoints
  static const String login = '/auth/login';
  static const String logout = '/auth/logout';
  static const String user = '/auth/user';
  static const String refreshToken = '/auth/refresh-token';

  static const String dashboard = '/dashboard';

  static const String attendance = '/attendance';
  static const String attendanceToday = '/attendance/today';
  static const String clockIn = '/attendance/clock-in';
  static const String clockOut = '/attendance/clock-out';

  static const String leaves = '/leaves';

  static const String announcements = '/announcements';

  static const String profile = '/profile';

  // Timeouts
  static const int connectTimeout = 30000; // 30 seconds
  static const int receiveTimeout = 30000;
  static const int sendTimeout = 30000;
}

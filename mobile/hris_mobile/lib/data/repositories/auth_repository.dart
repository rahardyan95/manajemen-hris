import 'package:hris_mobile/config/api_config.dart';
import 'package:hris_mobile/core/network/api_client.dart';
import 'package:hris_mobile/core/storage/secure_storage.dart';

class AuthRepository {
  final ApiClient apiClient;
  final SecureStorage storage;

  AuthRepository({required this.apiClient, required this.storage});

  Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    final response = await apiClient.post(ApiConfig.login, data: {
      'email': email,
      'password': password,
      'device_name': 'flutter_mobile',
    });

    final data = response.data;

    if (data['success'] == true) {
      final token = data['data']['token'];
      final user = data['data']['user'];

      await storage.saveToken(token);
      await storage.saveUserInfo(
        userId: user['id'].toString(),
        name: user['name'],
        email: user['email'],
      );
    }

    return data;
  }

  Future<Map<String, dynamic>> getUser() async {
    final response = await apiClient.get(ApiConfig.user);
    return response.data;
  }

  Future<void> logout() async {
    try {
      await apiClient.post(ApiConfig.logout);
    } catch (_) {
      // Even if API call fails, clear local storage
    }
    await storage.clearAll();
  }

  Future<bool> isAuthenticated() async {
    return await storage.hasToken();
  }
}

import 'package:hris_mobile/config/api_config.dart';
import 'package:hris_mobile/core/network/api_client.dart';

class DashboardRepository {
  final ApiClient apiClient;

  DashboardRepository({required this.apiClient});

  Future<Map<String, dynamic>> getDashboard() async {
    final response = await apiClient.get(ApiConfig.dashboard);
    return response.data['data'];
  }
}

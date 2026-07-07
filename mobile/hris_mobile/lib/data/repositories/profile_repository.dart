import 'package:hris_mobile/config/api_config.dart';
import 'package:hris_mobile/core/network/api_client.dart';

class ProfileRepository {
  final ApiClient apiClient;

  ProfileRepository({required this.apiClient});

  Future<Map<String, dynamic>> getProfile() async {
    final response = await apiClient.get(ApiConfig.profile);
    return response.data['data'];
  }

  Future<Map<String, dynamic>> updateProfile({
    String? phone,
    String? address,
    String? name,
  }) async {
    final data = <String, dynamic>{};
    if (phone != null) data['phone'] = phone;
    if (address != null) data['address'] = address;
    if (name != null) data['name'] = name;

    final response = await apiClient.put(ApiConfig.profile, data: data);
    return response.data;
  }
}

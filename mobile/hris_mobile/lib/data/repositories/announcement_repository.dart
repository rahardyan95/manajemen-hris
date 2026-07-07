import 'package:hris_mobile/config/api_config.dart';
import 'package:hris_mobile/core/network/api_client.dart';

class AnnouncementRepository {
  final ApiClient apiClient;

  AnnouncementRepository({required this.apiClient});

  Future<Map<String, dynamic>> getAnnouncements({int? page}) async {
    final params = <String, dynamic>{};
    if (page != null) params['page'] = page;

    final response = await apiClient.get(ApiConfig.announcements, queryParameters: params);
    return response.data['data'];
  }

  Future<Map<String, dynamic>> getAnnouncementDetail(int id) async {
    final response = await apiClient.get('${ApiConfig.announcements}/$id');
    return response.data['data'];
  }
}

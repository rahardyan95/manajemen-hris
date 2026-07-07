import 'package:hris_mobile/config/api_config.dart';
import 'package:hris_mobile/core/network/api_client.dart';

class AttendanceRepository {
  final ApiClient apiClient;

  AttendanceRepository({required this.apiClient});

  Future<Map<String, dynamic>> getAttendances({int? month, int? year}) async {
    final params = <String, dynamic>{};
    if (month != null) params['month'] = month;
    if (year != null) params['year'] = year;

    final response = await apiClient.get(ApiConfig.attendance, queryParameters: params);
    return response.data['data'];
  }

  Future<Map<String, dynamic>?> getTodayAttendance() async {
    final response = await apiClient.get(ApiConfig.attendanceToday);
    return response.data['data'];
  }

  Future<Map<String, dynamic>> clockIn() async {
    final response = await apiClient.post(ApiConfig.clockIn);
    return response.data;
  }

  Future<Map<String, dynamic>> clockOut() async {
    final response = await apiClient.post(ApiConfig.clockOut);
    return response.data;
  }
}

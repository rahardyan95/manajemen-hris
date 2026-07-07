import 'package:hris_mobile/config/api_config.dart';
import 'package:hris_mobile/core/network/api_client.dart';

class LeaveRepository {
  final ApiClient apiClient;

  LeaveRepository({required this.apiClient});

  Future<Map<String, dynamic>> getLeaves({String? status, int? page}) async {
    final params = <String, dynamic>{};
    if (status != null) params['status'] = status;
    if (page != null) params['page'] = page;

    final response = await apiClient.get(ApiConfig.leaves, queryParameters: params);
    return response.data['data'];
  }

  Future<Map<String, dynamic>> createLeave({
    required String leaveType,
    required String startDate,
    required String endDate,
    required String reason,
  }) async {
    final response = await apiClient.post(ApiConfig.leaves, data: {
      'leave_type': leaveType,
      'start_date': startDate,
      'end_date': endDate,
      'reason': reason,
    });
    return response.data;
  }

  Future<Map<String, dynamic>> getLeaveDetail(int id) async {
    final response = await apiClient.get('${ApiConfig.leaves}/$id');
    return response.data['data'];
  }
}

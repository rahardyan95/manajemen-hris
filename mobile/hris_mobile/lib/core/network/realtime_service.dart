import 'dart:async';
import 'dart:convert';
import 'package:pusher_channels_flutter/pusher_channels_flutter.dart';
import 'package:hris_mobile/config/api_config.dart';
import 'package:hris_mobile/core/network/api_client.dart';
import 'package:hris_mobile/core/storage/secure_storage.dart';

class RealtimeService {
  final PusherChannelsFlutter pusher = PusherChannelsFlutter.getInstance();
  final ApiClient apiClient;
  final SecureStorage secureStorage;

  // Stream controllers to broadcast events to BLoCs
  final _announcementController =
      StreamController<Map<String, dynamic>>.broadcast();
  final _leaveController = StreamController<Map<String, dynamic>>.broadcast();
  final _attendanceController =
      StreamController<Map<String, dynamic>>.broadcast();

  Stream<Map<String, dynamic>> get announcementStream =>
      _announcementController.stream;
  Stream<Map<String, dynamic>> get leaveStream => _leaveController.stream;
  Stream<Map<String, dynamic>> get attendanceStream =>
      _attendanceController.stream;

  RealtimeService({required this.apiClient, required this.secureStorage});

  Future<void> init() async {
    try {
      await pusher.init(
        apiKey: ApiConfig.reverbAppKey,
        cluster: 'mt1', // Reverb ignores this, but SDK requires it
        // Note: For Laravel Reverb custom host, you need pusher_client_fixed
        // or a custom fork of pusher_channels_flutter.
        // host: ApiConfig.reverbHost,
        // wsPort: ApiConfig.reverbPort,
        // wssPort: ApiConfig.reverbPort,
        // useTLS: ApiConfig.reverbScheme == 'https',
        onEvent: _onEvent,
        onSubscriptionSucceeded: (channelName, data) {
          print("Reverb Subscribed to $channelName");
        },
        onSubscriptionError: (message, e) {
          print("Reverb Subscription error: $message");
        },
        authParams: {
          'headers': {'Accept': 'application/json'},
        },
      );

      // We need to implement custom authorizer for private channels
      // since PusherChannelsFlutter uses a custom callback
      pusher.onAuthorizer =
          (String channelName, String socketId, dynamic options) async {
            try {
              final response = await apiClient.post(
                '/broadcasting/auth',
                data: {'socket_id': socketId, 'channel_name': channelName},
              );
              return response.data;
            } catch (e) {
              print('Pusher auth error: $e');
              return null;
            }
          };

      await pusher.connect();

      // Subscribe to public announcements channel
      await pusher.subscribe(channelName: "announcements");

      // Subscribe to private user channel if authenticated
      final userId = await secureStorage.getUserId();
      if (userId != null) {
        await pusher.subscribe(channelName: "private-user.$userId");
      }
    } catch (e) {
      print("Reverb init error: $e");
    }
  }

  void _onEvent(PusherEvent event) {
    if (event.data == null) return;

    try {
      final decodedData = jsonDecode(event.data.toString());

      if (event.channelName == 'announcements' &&
          event.eventName == 'App\\Events\\AnnouncementPublished') {
        _announcementController.add(decodedData);
      } else if (event.channelName.startsWith('private-user.')) {
        if (event.eventName == 'App\\Events\\LeaveStatusChanged') {
          _leaveController.add(decodedData);
        } else if (event.eventName == 'App\\Events\\AttendanceUpdated') {
          _attendanceController.add(decodedData);
        }
      }
    } catch (e) {
      print("Failed to decode Reverb event data: $e");
    }
  }

  Future<void> connectUser(String userId) async {
    try {
      await pusher.subscribe(channelName: "private-user.$userId");
    } catch (e) {
      print("Error subscribing to user channel: $e");
    }
  }

  Future<void> disconnectUser(String userId) async {
    try {
      await pusher.unsubscribe(channelName: "private-user.$userId");
    } catch (e) {
      print("Error unsubscribing user channel: $e");
    }
  }

  void dispose() {
    pusher.disconnect();
    _announcementController.close();
    _leaveController.close();
    _attendanceController.close();
  }
}

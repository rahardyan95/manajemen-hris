import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:hris_mobile/config/app_theme.dart';
import 'package:hris_mobile/config/routes.dart';
import 'package:hris_mobile/core/network/api_client.dart';
import 'package:hris_mobile/core/storage/secure_storage.dart';
import 'package:hris_mobile/blocs/auth/auth_bloc.dart';
import 'package:hris_mobile/data/repositories/auth_repository.dart';
import 'package:hris_mobile/data/repositories/dashboard_repository.dart';
import 'package:hris_mobile/data/repositories/attendance_repository.dart';
import 'package:hris_mobile/data/repositories/leave_repository.dart';
import 'package:hris_mobile/data/repositories/announcement_repository.dart';
import 'package:hris_mobile/data/repositories/profile_repository.dart';
import 'package:hris_mobile/core/network/realtime_service.dart';
import 'package:hris_mobile/core/network/notification_service.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:intl/date_symbol_data_local.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await initializeDateFormatting('id_ID', null);

  // Try to initialize Firebase
  try {
    await Firebase.initializeApp();
    FirebaseMessaging.onBackgroundMessage(firebaseMessagingBackgroundHandler);
  } catch (e) {
    print('Firebase initialization error: $e');
    print('Please run flutterfire configure to set up Firebase for your project.');
  }

  // Set preferred orientations
  await SystemChrome.setPreferredOrientations([
    DeviceOrientation.portraitUp,
    DeviceOrientation.portraitDown,
  ]);

  // Set system UI overlay style
  SystemChrome.setSystemUIOverlayStyle(const SystemUiOverlayStyle(
    statusBarColor: Colors.transparent,
    statusBarIconBrightness: Brightness.light,
    systemNavigationBarColor: Color(0xFF0F172A),
    systemNavigationBarIconBrightness: Brightness.light,
  ));

  final secureStorage = SecureStorage();
  final apiClient = ApiClient(secureStorage: secureStorage);
  final realtimeService = RealtimeService(apiClient: apiClient, secureStorage: secureStorage);
  final notificationService = NotificationService();

  // Initialize realtime connection
  await realtimeService.init();
  
  try {
    await notificationService.init();
  } catch (e) {
    print('Notification service init error: $e');
  }

  runApp(HrisApp(
    secureStorage: secureStorage,
    apiClient: apiClient,
    realtimeService: realtimeService,
    notificationService: notificationService,
  ));
}

class HrisApp extends StatelessWidget {
  final SecureStorage secureStorage;
  final ApiClient apiClient;
  final RealtimeService realtimeService;
  final NotificationService notificationService;

  const HrisApp({
    super.key,
    required this.secureStorage,
    required this.apiClient,
    required this.realtimeService,
    required this.notificationService,
  });

  @override
  Widget build(BuildContext context) {
    final authRepository = AuthRepository(apiClient: apiClient, storage: secureStorage);
    final dashboardRepository = DashboardRepository(apiClient: apiClient);
    final attendanceRepository = AttendanceRepository(apiClient: apiClient);
    final leaveRepository = LeaveRepository(apiClient: apiClient);
    final announcementRepository = AnnouncementRepository(apiClient: apiClient);
    final profileRepository = ProfileRepository(apiClient: apiClient);

    return MultiRepositoryProvider(
      providers: [
        RepositoryProvider.value(value: authRepository),
        RepositoryProvider.value(value: dashboardRepository),
        RepositoryProvider.value(value: attendanceRepository),
        RepositoryProvider.value(value: leaveRepository),
        RepositoryProvider.value(value: announcementRepository),
        RepositoryProvider.value(value: profileRepository),
        RepositoryProvider.value(value: realtimeService),
        RepositoryProvider.value(value: notificationService),
      ],
      child: BlocProvider(
        create: (_) => AuthBloc(authRepository: authRepository)..add(AuthCheckRequested()),
        child: const _AppView(),
      ),
    );
  }
}

class _AppView extends StatelessWidget {
  const _AppView();

  @override
  Widget build(BuildContext context) {
    final router = AppRouter.createRouter(context);

    return MaterialApp.router(
      title: 'HRIS Mobile',
      debugShowCheckedModeBanner: false,
      theme: AppTheme.darkTheme,
      routerConfig: router,
    );
  }
}

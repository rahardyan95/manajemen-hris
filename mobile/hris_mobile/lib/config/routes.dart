import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:go_router/go_router.dart';
import 'package:hris_mobile/blocs/auth/auth_bloc.dart';
import 'package:hris_mobile/ui/screens/splash_screen.dart';
import 'package:hris_mobile/ui/screens/login_screen.dart';
import 'package:hris_mobile/ui/screens/main_screen.dart';
import 'package:hris_mobile/ui/screens/attendance/attendance_screen.dart';
import 'package:hris_mobile/ui/screens/leave/leave_list_screen.dart';
import 'package:hris_mobile/ui/screens/leave/leave_create_screen.dart';
import 'package:hris_mobile/ui/screens/announcement/announcement_list_screen.dart';
import 'package:hris_mobile/ui/screens/announcement/announcement_detail_screen.dart';
import 'package:hris_mobile/ui/screens/profile/profile_screen.dart';

class AppRouter {
  static GoRouter createRouter(BuildContext context) {
    return GoRouter(
      initialLocation: '/splash',
      redirect: (context, state) {
        final authState = context.read<AuthBloc>().state;
        final isLoggedIn = authState is AuthAuthenticated;
        final isLoggingIn = state.matchedLocation == '/login';
        final isSplash = state.matchedLocation == '/splash';

        if (isSplash) return null;

        if (!isLoggedIn && !isLoggingIn) return '/login';
        if (isLoggedIn && isLoggingIn) return '/';

        return null;
      },
      routes: [
        GoRoute(
          path: '/splash',
          builder: (context, state) => const SplashScreen(),
        ),
        GoRoute(
          path: '/login',
          builder: (context, state) => const LoginScreen(),
        ),
        GoRoute(
          path: '/',
          builder: (context, state) => const MainScreen(),
        ),
        GoRoute(
          path: '/attendance',
          builder: (context, state) => const AttendanceScreen(),
        ),
        GoRoute(
          path: '/leaves',
          builder: (context, state) => const LeaveListScreen(),
        ),
        GoRoute(
          path: '/leaves/create',
          builder: (context, state) => const LeaveCreateScreen(),
        ),
        GoRoute(
          path: '/announcements',
          builder: (context, state) => const AnnouncementListScreen(),
        ),
        GoRoute(
          path: '/announcements/:id',
          builder: (context, state) {
            final id = int.parse(state.pathParameters['id']!);
            return AnnouncementDetailScreen(announcementId: id);
          },
        ),
        GoRoute(
          path: '/profile',
          builder: (context, state) => const ProfileScreen(),
        ),
      ],
    );
  }
}

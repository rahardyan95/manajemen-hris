import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:hris_mobile/core/network/realtime_service.dart';
import 'package:hris_mobile/config/app_theme.dart';
import 'package:hris_mobile/blocs/dashboard/dashboard_bloc.dart';
import 'package:hris_mobile/blocs/attendance/attendance_bloc.dart';
import 'package:hris_mobile/blocs/leave/leave_bloc.dart';
import 'package:hris_mobile/blocs/profile/profile_bloc.dart';
import 'package:hris_mobile/data/repositories/dashboard_repository.dart';
import 'package:hris_mobile/data/repositories/attendance_repository.dart';
import 'package:hris_mobile/data/repositories/leave_repository.dart';
import 'package:hris_mobile/data/repositories/profile_repository.dart';
import 'package:hris_mobile/ui/screens/dashboard_screen.dart';
import 'package:hris_mobile/ui/screens/attendance/attendance_screen.dart';
import 'package:hris_mobile/ui/screens/leave/leave_list_screen.dart';
import 'package:hris_mobile/ui/screens/profile/profile_screen.dart';

class MainScreen extends StatelessWidget {
  const MainScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiBlocProvider(
      providers: [
        BlocProvider(
          create: (context) => DashboardBloc(
            dashboardRepository: context.read<DashboardRepository>(),
          )..add(DashboardLoadRequested()),
        ),
        BlocProvider(
          create: (context) => AttendanceBloc(
            attendanceRepository: context.read<AttendanceRepository>(),
          )..add(AttendanceLoadRequested()),
        ),
        BlocProvider(
          create: (context) => LeaveBloc(
            leaveRepository: context.read<LeaveRepository>(),
          )..add(const LeaveLoadRequested()),
        ),
        BlocProvider(
          create: (context) => ProfileBloc(
            profileRepository: context.read<ProfileRepository>(),
          )..add(ProfileLoadRequested()),
        ),
      ],
      child: const _MainScreenView(),
    );
  }
}

class _MainScreenView extends StatefulWidget {
  const _MainScreenView();

  @override
  State<_MainScreenView> createState() => _MainScreenViewState();
}

class _MainScreenViewState extends State<_MainScreenView> {
  int _currentIndex = 0;
  late StreamSubscription _announcementSub;
  late StreamSubscription _leaveSub;
  late StreamSubscription _attendanceSub;

  @override
  void initState() {
    super.initState();
    final realtimeService = context.read<RealtimeService>();

    _announcementSub = realtimeService.announcementStream.listen((data) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Pengumuman Baru: ${data['title'] ?? 'Cek sekarang'}'),
          backgroundColor: AppColors.info,
          behavior: SnackBarBehavior.floating,
        ),
      );
      context.read<DashboardBloc>().add(DashboardRefreshRequested());
    });

    _leaveSub = realtimeService.leaveStream.listen((data) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Status Cuti Diperbarui: ${data['status']}'),
          backgroundColor: AppColors.primaryViolet,
          behavior: SnackBarBehavior.floating,
        ),
      );
      context.read<DashboardBloc>().add(DashboardRefreshRequested());
      context.read<LeaveBloc>().add(const LeaveLoadRequested());
    });

    _attendanceSub = realtimeService.attendanceStream.listen((data) {
      if (!mounted) return;
      context.read<DashboardBloc>().add(DashboardRefreshRequested());
      context.read<AttendanceBloc>().add(const AttendanceLoadRequested());
    });
  }

  @override
  void dispose() {
    _announcementSub.cancel();
    _leaveSub.cancel();
    _attendanceSub.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
        body: IndexedStack(
          index: _currentIndex,
          children: const [
            DashboardScreen(),
            AttendanceScreen(),
            LeaveListScreen(),
            ProfileScreen(),
          ],
        ),
        bottomNavigationBar: Container(
          decoration: BoxDecoration(
            color: AppColors.surface,
            border: Border(
              top: BorderSide(
                color: AppColors.surfaceLight.withValues(alpha: 0.2),
              ),
            ),
          ),
          child: SafeArea(
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 8),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceAround,
                children: [
                  _buildNavItem(0, Icons.dashboard_rounded, 'Dashboard'),
                  _buildNavItem(1, Icons.access_time_rounded, 'Kehadiran'),
                  _buildNavItem(2, Icons.event_note_rounded, 'Cuti'),
                  _buildNavItem(3, Icons.person_rounded, 'Profil'),
                ],
              ),
            ),
          ),
        ),
      );
  }

  Widget _buildNavItem(int index, IconData icon, String label) {
    final isSelected = _currentIndex == index;
    return GestureDetector(
      onTap: () => setState(() => _currentIndex = index),
      behavior: HitTestBehavior.opaque,
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: isSelected
              ? AppColors.primaryIndigo.withValues(alpha: 0.15)
              : Colors.transparent,
          borderRadius: BorderRadius.circular(12),
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(
              icon,
              color: isSelected ? AppColors.primaryIndigo : AppColors.textMuted,
              size: 24,
            ),
            const SizedBox(height: 4),
            Text(
              label,
              style: TextStyle(
                fontSize: 11,
                fontWeight: isSelected ? FontWeight.w600 : FontWeight.w400,
                color: isSelected ? AppColors.primaryIndigo : AppColors.textMuted,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

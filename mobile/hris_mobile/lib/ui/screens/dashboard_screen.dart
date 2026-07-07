import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:hris_mobile/blocs/auth/auth_bloc.dart';
import 'package:hris_mobile/blocs/dashboard/dashboard_bloc.dart';
import 'package:hris_mobile/blocs/attendance/attendance_bloc.dart';
import 'package:hris_mobile/config/app_theme.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  late Timer _clockTimer;
  String _currentTime = '';
  String _currentDate = '';

  @override
  void initState() {
    super.initState();
    _updateClock();
    _clockTimer = Timer.periodic(const Duration(seconds: 1), (_) => _updateClock());
  }

  void _updateClock() {
    final now = DateTime.now();
    setState(() {
      _currentTime = DateFormat('HH:mm:ss').format(now);
      _currentDate = DateFormat('EEEE, d MMMM yyyy', 'id_ID').format(now);
    });
  }

  @override
  void dispose() {
    _clockTimer.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: BlocBuilder<DashboardBloc, DashboardState>(
          builder: (context, state) {
            if (state is DashboardLoading) {
              return const Center(
                child: CircularProgressIndicator(color: AppColors.primaryIndigo),
              );
            }

            if (state is DashboardError) {
              return Center(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(Icons.error_outline, color: AppColors.error, size: 48),
                    const SizedBox(height: 16),
                    Text(state.message, style: Theme.of(context).textTheme.bodyMedium),
                    const SizedBox(height: 16),
                    ElevatedButton(
                      onPressed: () => context.read<DashboardBloc>().add(DashboardLoadRequested()),
                      child: const Text('Coba Lagi'),
                    ),
                  ],
                ),
              );
            }

            if (state is DashboardLoaded) {
              return _buildDashboard(context, state.data);
            }

            return const SizedBox.shrink();
          },
        ),
      ),
    );
  }

  Widget _buildDashboard(BuildContext context, Map<String, dynamic> data) {
    final employee = data['employee'] ?? {};
    final todayAttendance = data['today_attendance'];
    final attendanceStats = data['attendance_stats'] ?? {};
    final pendingLeaves = data['pending_leaves'] ?? 0;
    final leaveBalance = data['leave_balance'] ?? 0;
    final announcements = data['announcements'] as List? ?? [];

    return RefreshIndicator(
      color: AppColors.primaryIndigo,
      onRefresh: () async {
        context.read<DashboardBloc>().add(DashboardRefreshRequested());
        await Future.delayed(const Duration(milliseconds: 500));
      },
      child: ListView(
        padding: const EdgeInsets.all(20),
        children: [
          // Header
          Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Halo! 👋',
                      style: Theme.of(context).textTheme.bodyMedium,
                    ),
                    const SizedBox(height: 4),
                    Text(
                      employee['full_name'] ?? 'Karyawan',
                      style: Theme.of(context).textTheme.headlineSmall,
                    ),
                    const SizedBox(height: 2),
                    Text(
                      '${employee['position'] ?? ''} • ${employee['department'] ?? ''}',
                      style: Theme.of(context).textTheme.bodySmall,
                    ),
                  ],
                ),
              ),
              // Logout button
              IconButton(
                onPressed: () {
                  showDialog(
                    context: context,
                    builder: (ctx) => AlertDialog(
                      backgroundColor: AppColors.surface,
                      title: const Text('Logout'),
                      content: const Text('Apakah Anda yakin ingin keluar?'),
                      actions: [
                        TextButton(
                          onPressed: () => Navigator.pop(ctx),
                          child: const Text('Batal'),
                        ),
                        TextButton(
                          onPressed: () {
                            Navigator.pop(ctx);
                            context.read<AuthBloc>().add(AuthLogoutRequested());
                            context.go('/login');
                          },
                          child: const Text('Keluar', style: TextStyle(color: AppColors.error)),
                        ),
                      ],
                    ),
                  );
                },
                icon: const Icon(Icons.logout_rounded, color: AppColors.textMuted),
              ),
            ],
          ),
          const SizedBox(height: 24),

          // Clock-in/out Card
          _buildClockCard(context, todayAttendance),
          const SizedBox(height: 20),

          // Stats Grid
          Row(
            children: [
              Expanded(child: _buildStatCard('Hadir', '${attendanceStats['hadir'] ?? 0}', Icons.check_circle_rounded, AppColors.success)),
              const SizedBox(width: 12),
              Expanded(child: _buildStatCard('Terlambat', '${attendanceStats['terlambat'] ?? 0}', Icons.schedule_rounded, AppColors.warning)),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(child: _buildStatCard('Sisa Cuti', '$leaveBalance hari', Icons.event_available_rounded, AppColors.info)),
              const SizedBox(width: 12),
              Expanded(child: _buildStatCard('Menunggu', '$pendingLeaves cuti', Icons.hourglass_top_rounded, AppColors.primaryViolet)),
            ],
          ),
          const SizedBox(height: 24),

          // Announcements
          if (announcements.isNotEmpty) ...[
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('Pengumuman Terbaru', style: Theme.of(context).textTheme.titleMedium),
                TextButton(
                  onPressed: () => context.push('/announcements'),
                  child: const Text('Lihat Semua', style: TextStyle(color: AppColors.primaryIndigo)),
                ),
              ],
            ),
            const SizedBox(height: 12),
            ...announcements.take(3).map((a) => _buildAnnouncementCard(context, a)),
          ],
        ],
      ),
    );
  }

  Widget _buildClockCard(BuildContext context, Map<String, dynamic>? todayAttendance) {
    final hasClockIn = todayAttendance != null && todayAttendance['clock_in'] != null;
    final hasClockOut = todayAttendance != null && todayAttendance['clock_out'] != null;

    return Container(
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF312E81), Color(0xFF4C1D95)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: AppColors.primaryIndigo.withValues(alpha: 0.25),
            blurRadius: 20,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        children: [
          // Current time
          Text(
            _currentTime,
            style: const TextStyle(
              fontSize: 42,
              fontWeight: FontWeight.w700,
              color: Colors.white,
              letterSpacing: 2,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            _currentDate,
            style: TextStyle(
              fontSize: 14,
              color: Colors.white.withValues(alpha: 0.7),
            ),
          ),
          const SizedBox(height: 20),

          // Status
          if (todayAttendance != null) ...[
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
              decoration: BoxDecoration(
                color: Colors.white.withValues(alpha: 0.15),
                borderRadius: BorderRadius.circular(20),
              ),
              child: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(
                    hasClockOut ? Icons.check_circle : Icons.circle,
                    color: hasClockOut ? AppColors.success : AppColors.warning,
                    size: 16,
                  ),
                  const SizedBox(width: 8),
                  Text(
                    hasClockOut
                        ? 'Sudah clock-out • ${todayAttendance['clock_in']} - ${todayAttendance['clock_out']}'
                        : 'Clock-in: ${todayAttendance['clock_in']}',
                    style: const TextStyle(color: Colors.white, fontSize: 13),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 16),
          ],

          // Clock buttons
          Row(
            children: [
              Expanded(
                child: _ClockButton(
                  label: 'Clock In',
                  icon: Icons.login_rounded,
                  enabled: !hasClockIn,
                  onPressed: () {
                    context.read<AttendanceBloc>().add(AttendanceClockInRequested());
                    // Refresh dashboard after clock action
                    Future.delayed(const Duration(seconds: 1), () {
                      if (context.mounted) {
                        context.read<DashboardBloc>().add(DashboardRefreshRequested());
                      }
                    });
                  },
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: _ClockButton(
                  label: 'Clock Out',
                  icon: Icons.logout_rounded,
                  enabled: hasClockIn && !hasClockOut,
                  isOutline: true,
                  onPressed: () {
                    context.read<AttendanceBloc>().add(AttendanceClockOutRequested());
                    Future.delayed(const Duration(seconds: 1), () {
                      if (context.mounted) {
                        context.read<DashboardBloc>().add(DashboardRefreshRequested());
                      }
                    });
                  },
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildStatCard(String label, String value, IconData icon, Color color) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: AppColors.surfaceLight.withValues(alpha: 0.2)),
      ),
      child: Row(
        children: [
          Container(
            width: 42,
            height: 42,
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.15),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(icon, color: color, size: 22),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  value,
                  style: const TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.w700,
                    color: AppColors.textPrimary,
                  ),
                ),
                Text(
                  label,
                  style: const TextStyle(
                    fontSize: 12,
                    color: AppColors.textMuted,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildAnnouncementCard(BuildContext context, Map<String, dynamic> announcement) {
    final priorityColors = {
      'rendah': AppColors.info,
      'sedang': AppColors.warning,
      'tinggi': AppColors.error,
      'urgent': AppColors.error,
    };
    final color = priorityColors[announcement['priority']] ?? AppColors.info;

    return GestureDetector(
      onTap: () => context.push('/announcements/${announcement['id']}'),
      child: Container(
        margin: const EdgeInsets.only(bottom: 12),
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: AppColors.surface,
          borderRadius: BorderRadius.circular(14),
          border: Border.all(color: AppColors.surfaceLight.withValues(alpha: 0.2)),
        ),
        child: Row(
          children: [
            Container(
              width: 4,
              height: 50,
              decoration: BoxDecoration(
                color: color,
                borderRadius: BorderRadius.circular(2),
              ),
            ),
            const SizedBox(width: 14),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    announcement['title'] ?? '',
                    style: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      color: AppColors.textPrimary,
                    ),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                  const SizedBox(height: 4),
                  Text(
                    announcement['content'] ?? '',
                    style: const TextStyle(fontSize: 12, color: AppColors.textMuted),
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                  ),
                ],
              ),
            ),
            const SizedBox(width: 8),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
              decoration: BoxDecoration(
                color: color.withValues(alpha: 0.15),
                borderRadius: BorderRadius.circular(6),
              ),
              child: Text(
                (announcement['priority'] ?? '').toString().toUpperCase(),
                style: TextStyle(fontSize: 10, fontWeight: FontWeight.w600, color: color),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _ClockButton extends StatelessWidget {
  final String label;
  final IconData icon;
  final bool enabled;
  final bool isOutline;
  final VoidCallback onPressed;

  const _ClockButton({
    required this.label,
    required this.icon,
    required this.enabled,
    this.isOutline = false,
    required this.onPressed,
  });

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: enabled ? onPressed : null,
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        padding: const EdgeInsets.symmetric(vertical: 14),
        decoration: BoxDecoration(
          color: enabled
              ? (isOutline ? Colors.transparent : Colors.white.withValues(alpha: 0.2))
              : Colors.white.withValues(alpha: 0.05),
          borderRadius: BorderRadius.circular(12),
          border: isOutline
              ? Border.all(color: Colors.white.withValues(alpha: enabled ? 0.4 : 0.1))
              : null,
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(
              icon,
              color: Colors.white.withValues(alpha: enabled ? 1.0 : 0.3),
              size: 20,
            ),
            const SizedBox(width: 8),
            Text(
              label,
              style: TextStyle(
                color: Colors.white.withValues(alpha: enabled ? 1.0 : 0.3),
                fontWeight: FontWeight.w600,
                fontSize: 14,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

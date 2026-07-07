import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:intl/intl.dart';
import 'package:hris_mobile/blocs/attendance/attendance_bloc.dart';
import 'package:hris_mobile/config/app_theme.dart';

class AttendanceScreen extends StatelessWidget {
  const AttendanceScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Kehadiran'),
        automaticallyImplyLeading: false,
      ),
      body: BlocConsumer<AttendanceBloc, AttendanceState>(
        listener: (context, state) {
          if (state is AttendanceActionSuccess) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Row(
                  children: [
                    const Icon(Icons.check_circle, color: AppColors.success, size: 20),
                    const SizedBox(width: 8),
                    Expanded(child: Text(state.message)),
                  ],
                ),
                backgroundColor: AppColors.surface,
              ),
            );
          } else if (state is AttendanceError) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Row(
                  children: [
                    const Icon(Icons.error_outline, color: AppColors.error, size: 20),
                    const SizedBox(width: 8),
                    Expanded(child: Text(state.message)),
                  ],
                ),
                backgroundColor: AppColors.surface,
              ),
            );
          }
        },
        builder: (context, state) {
          if (state is AttendanceLoading || state is AttendanceActionLoading) {
            return const Center(
              child: CircularProgressIndicator(color: AppColors.primaryIndigo),
            );
          }

          if (state is AttendanceLoaded) {
            return _buildContent(context, state);
          }

          return const Center(child: Text('Memuat data...'));
        },
      ),
    );
  }

  Widget _buildContent(BuildContext context, AttendanceLoaded state) {
    return RefreshIndicator(
      color: AppColors.primaryIndigo,
      onRefresh: () async {
        context.read<AttendanceBloc>().add(AttendanceLoadRequested(
          month: state.month,
          year: state.year,
        ));
        await Future.delayed(const Duration(milliseconds: 500));
      },
      child: ListView(
        padding: const EdgeInsets.all(20),
        children: [
          // Today's status card
          _buildTodayCard(context, state.todayAttendance),
          const SizedBox(height: 20),

          // Monthly summary
          _buildSummaryRow(state.summary),
          const SizedBox(height: 20),

          // Month selector
          _buildMonthSelector(context, state.month, state.year),
          const SizedBox(height: 16),

          // Attendance list
          if (state.attendances.isEmpty)
            Container(
              padding: const EdgeInsets.all(40),
              alignment: Alignment.center,
              child: Column(
                children: [
                  Icon(Icons.event_busy_rounded, size: 48, color: AppColors.textMuted.withValues(alpha: 0.5)),
                  const SizedBox(height: 12),
                  const Text('Belum ada data kehadiran', style: TextStyle(color: AppColors.textMuted)),
                ],
              ),
            )
          else
            ...state.attendances.map((a) => _buildAttendanceItem(a)),
        ],
      ),
    );
  }

  Widget _buildTodayCard(BuildContext context, Map<String, dynamic>? today) {
    final hasClockIn = today != null && today['clock_in'] != null;
    final hasClockOut = today != null && today['clock_out'] != null;

    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF312E81), Color(0xFF4C1D95)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(18),
        boxShadow: [
          BoxShadow(
            color: AppColors.primaryIndigo.withValues(alpha: 0.2),
            blurRadius: 16,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      child: Column(
        children: [
          const Text(
            'Hari Ini',
            style: TextStyle(color: Colors.white70, fontSize: 14),
          ),
          const SizedBox(height: 8),
          Text(
            DateFormat('EEEE, d MMMM yyyy', 'id_ID').format(DateTime.now()),
            style: const TextStyle(
              color: Colors.white,
              fontSize: 16,
              fontWeight: FontWeight.w600,
            ),
          ),
          const SizedBox(height: 16),
          Row(
            children: [
              Expanded(
                child: _TimeBox(
                  label: 'Clock In',
                  time: today?['clock_in'] ?? '--:--',
                  icon: Icons.login_rounded,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: _TimeBox(
                  label: 'Clock Out',
                  time: today?['clock_out'] ?? '--:--',
                  icon: Icons.logout_rounded,
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
          Row(
            children: [
              Expanded(
                child: ElevatedButton.icon(
                  onPressed: hasClockIn
                      ? null
                      : () => context.read<AttendanceBloc>().add(AttendanceClockInRequested()),
                  icon: const Icon(Icons.login_rounded, size: 18),
                  label: const Text('Clock In'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.white.withValues(alpha: 0.2),
                    foregroundColor: Colors.white,
                    disabledBackgroundColor: Colors.white.withValues(alpha: 0.05),
                    disabledForegroundColor: Colors.white.withValues(alpha: 0.3),
                    padding: const EdgeInsets.symmetric(vertical: 12),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: ElevatedButton.icon(
                  onPressed: (hasClockIn && !hasClockOut)
                      ? () => context.read<AttendanceBloc>().add(AttendanceClockOutRequested())
                      : null,
                  icon: const Icon(Icons.logout_rounded, size: 18),
                  label: const Text('Clock Out'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.white.withValues(alpha: 0.2),
                    foregroundColor: Colors.white,
                    disabledBackgroundColor: Colors.white.withValues(alpha: 0.05),
                    disabledForegroundColor: Colors.white.withValues(alpha: 0.3),
                    padding: const EdgeInsets.symmetric(vertical: 12),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildSummaryRow(Map<String, dynamic> summary) {
    return Row(
      children: [
        _buildSummaryChip('Hadir', summary['hadir'] ?? 0, AppColors.success),
        const SizedBox(width: 8),
        _buildSummaryChip('Terlambat', summary['terlambat'] ?? 0, AppColors.warning),
        const SizedBox(width: 8),
        _buildSummaryChip('Absen', summary['absen'] ?? 0, AppColors.error),
        const SizedBox(width: 8),
        _buildSummaryChip('Cuti', summary['cuti'] ?? 0, AppColors.info),
      ],
    );
  }

  Widget _buildSummaryChip(String label, int count, Color color) {
    return Expanded(
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 12),
        decoration: BoxDecoration(
          color: color.withValues(alpha: 0.1),
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: color.withValues(alpha: 0.2)),
        ),
        child: Column(
          children: [
            Text(
              '$count',
              style: TextStyle(fontSize: 20, fontWeight: FontWeight.w700, color: color),
            ),
            const SizedBox(height: 2),
            Text(label, style: TextStyle(fontSize: 11, color: color.withValues(alpha: 0.8))),
          ],
        ),
      ),
    );
  }

  Widget _buildMonthSelector(BuildContext context, int month, int year) {
    final monthNames = [
      'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
      'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];

    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        IconButton(
          onPressed: () {
            int newMonth = month - 1;
            int newYear = year;
            if (newMonth < 1) {
              newMonth = 12;
              newYear--;
            }
            context.read<AttendanceBloc>().add(AttendanceLoadRequested(month: newMonth, year: newYear));
          },
          icon: const Icon(Icons.chevron_left, color: AppColors.textPrimary),
        ),
        Text(
          '${monthNames[month - 1]} $year',
          style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: AppColors.textPrimary),
        ),
        IconButton(
          onPressed: () {
            int newMonth = month + 1;
            int newYear = year;
            if (newMonth > 12) {
              newMonth = 1;
              newYear++;
            }
            context.read<AttendanceBloc>().add(AttendanceLoadRequested(month: newMonth, year: newYear));
          },
          icon: const Icon(Icons.chevron_right, color: AppColors.textPrimary),
        ),
      ],
    );
  }

  Widget _buildAttendanceItem(Map<String, dynamic> attendance) {
    final statusColors = {
      'hadir': AppColors.success,
      'terlambat': AppColors.warning,
      'absen': AppColors.error,
      'cuti': AppColors.info,
      'sakit': AppColors.primaryViolet,
    };
    final color = statusColors[attendance['status']] ?? AppColors.textMuted;

    String dateStr = attendance['date'] ?? '';
    String formattedDate = dateStr;
    try {
      final date = DateTime.parse(dateStr);
      formattedDate = DateFormat('d MMM yyyy', 'id_ID').format(date);
    } catch (_) {}

    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: AppColors.surfaceLight.withValues(alpha: 0.15)),
      ),
      child: Row(
        children: [
          Container(
            width: 8,
            height: 40,
            decoration: BoxDecoration(
              color: color,
              borderRadius: BorderRadius.circular(4),
            ),
          ),
          const SizedBox(width: 14),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  formattedDate,
                  style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w500, color: AppColors.textPrimary),
                ),
                const SizedBox(height: 4),
                Text(
                  '${attendance['clock_in'] ?? '--:--'} - ${attendance['clock_out'] ?? '--:--'}',
                  style: const TextStyle(fontSize: 12, color: AppColors.textMuted),
                ),
              ],
            ),
          ),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.15),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Text(
              (attendance['status'] ?? '').toString().toUpperCase(),
              style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: color),
            ),
          ),
        ],
      ),
    );
  }
}

class _TimeBox extends StatelessWidget {
  final String label;
  final String time;
  final IconData icon;

  const _TimeBox({required this.label, required this.time, required this.icon});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        children: [
          Icon(icon, color: Colors.white70, size: 18),
          const SizedBox(width: 8),
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(label, style: const TextStyle(fontSize: 11, color: Colors.white54)),
              Text(time, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: Colors.white)),
            ],
          ),
        ],
      ),
    );
  }
}

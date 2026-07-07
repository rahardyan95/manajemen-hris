import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:hris_mobile/blocs/leave/leave_bloc.dart';
import 'package:hris_mobile/config/app_theme.dart';

class LeaveListScreen extends StatelessWidget {
  const LeaveListScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Cuti'),
        automaticallyImplyLeading: false,
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => context.push('/leaves/create'),
        backgroundColor: AppColors.primaryIndigo,
        icon: const Icon(Icons.add_rounded, color: Colors.white),
        label: const Text('Ajukan Cuti', style: TextStyle(color: Colors.white, fontWeight: FontWeight.w600)),
      ),
      body: BlocBuilder<LeaveBloc, LeaveState>(
        builder: (context, state) {
          if (state is LeaveLoading) {
            return const Center(
              child: CircularProgressIndicator(color: AppColors.primaryIndigo),
            );
          }

          if (state is LeaveError) {
            return Center(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  const Icon(Icons.error_outline, color: AppColors.error, size: 48),
                  const SizedBox(height: 16),
                  Text(state.message),
                  const SizedBox(height: 16),
                  ElevatedButton(
                    onPressed: () => context.read<LeaveBloc>().add(const LeaveLoadRequested()),
                    child: const Text('Coba Lagi'),
                  ),
                ],
              ),
            );
          }

          if (state is LeaveLoaded) {
            return _buildContent(context, state);
          }

          return const SizedBox.shrink();
        },
      ),
    );
  }

  Widget _buildContent(BuildContext context, LeaveLoaded state) {
    return RefreshIndicator(
      color: AppColors.primaryIndigo,
      onRefresh: () async {
        context.read<LeaveBloc>().add(const LeaveLoadRequested());
        await Future.delayed(const Duration(milliseconds: 500));
      },
      child: ListView(
        padding: const EdgeInsets.all(20),
        children: [
          // Leave balance card
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              gradient: AppColors.primaryGradient,
              borderRadius: BorderRadius.circular(16),
              boxShadow: [
                BoxShadow(
                  color: AppColors.primaryIndigo.withValues(alpha: 0.3),
                  blurRadius: 16,
                  offset: const Offset(0, 6),
                ),
              ],
            ),
            child: Row(
              children: [
                Container(
                  width: 56,
                  height: 56,
                  decoration: BoxDecoration(
                    color: Colors.white.withValues(alpha: 0.2),
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: const Icon(Icons.event_available_rounded, color: Colors.white, size: 28),
                ),
                const SizedBox(width: 16),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Sisa Cuti Tahunan',
                      style: TextStyle(color: Colors.white70, fontSize: 13),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      '${state.leaveBalance} Hari',
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 28,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 24),

          // Leave list
          Text('Riwayat Cuti', style: Theme.of(context).textTheme.titleMedium),
          const SizedBox(height: 12),

          if (state.leaves.isEmpty)
            Container(
              padding: const EdgeInsets.all(40),
              alignment: Alignment.center,
              child: Column(
                children: [
                  Icon(Icons.event_busy_rounded, size: 48, color: AppColors.textMuted.withValues(alpha: 0.5)),
                  const SizedBox(height: 12),
                  const Text('Belum ada pengajuan cuti', style: TextStyle(color: AppColors.textMuted)),
                ],
              ),
            )
          else
            ...state.leaves.map((leave) => _buildLeaveItem(leave)),
        ],
      ),
    );
  }

  Widget _buildLeaveItem(dynamic leave) {
    final statusColors = {
      'menunggu': AppColors.warning,
      'disetujui': AppColors.success,
      'ditolak': AppColors.error,
    };
    final statusLabels = {
      'menunggu': 'MENUNGGU',
      'disetujui': 'DISETUJUI',
      'ditolak': 'DITOLAK',
    };
    final leaveTypeLabels = {
      'tahunan': 'Cuti Tahunan',
      'sakit': 'Cuti Sakit',
      'pribadi': 'Cuti Pribadi',
      'melahirkan': 'Cuti Melahirkan',
      'ayah': 'Cuti Ayah',
    };

    final status = leave['status'] ?? 'menunggu';
    final color = statusColors[status] ?? AppColors.textMuted;

    String startDate = leave['start_date'] ?? '';
    String endDate = leave['end_date'] ?? '';
    try {
      startDate = DateFormat('d MMM', 'id_ID').format(DateTime.parse(leave['start_date']));
      endDate = DateFormat('d MMM yyyy', 'id_ID').format(DateTime.parse(leave['end_date']));
    } catch (_) {}

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AppColors.surfaceLight.withValues(alpha: 0.2)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                leaveTypeLabels[leave['leave_type']] ?? leave['leave_type'] ?? '',
                style: const TextStyle(
                  fontSize: 15,
                  fontWeight: FontWeight.w600,
                  color: AppColors.textPrimary,
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                decoration: BoxDecoration(
                  color: color.withValues(alpha: 0.15),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Text(
                  statusLabels[status] ?? status.toUpperCase(),
                  style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: color),
                ),
              ),
            ],
          ),
          const SizedBox(height: 8),
          Row(
            children: [
              const Icon(Icons.date_range_rounded, size: 14, color: AppColors.textMuted),
              const SizedBox(width: 6),
              Text(
                '$startDate - $endDate',
                style: const TextStyle(fontSize: 13, color: AppColors.textSecondary),
              ),
            ],
          ),
          const SizedBox(height: 6),
          Text(
            leave['reason'] ?? '',
            style: const TextStyle(fontSize: 13, color: AppColors.textMuted),
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
          ),
          if (leave['rejection_reason'] != null && leave['rejection_reason'].toString().isNotEmpty) ...[
            const SizedBox(height: 8),
            Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: AppColors.error.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(8),
              ),
              child: Row(
                children: [
                  const Icon(Icons.info_outline, color: AppColors.error, size: 14),
                  const SizedBox(width: 6),
                  Expanded(
                    child: Text(
                      leave['rejection_reason'],
                      style: const TextStyle(fontSize: 12, color: AppColors.error),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ],
      ),
    );
  }
}

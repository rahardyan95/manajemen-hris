import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:intl/intl.dart';
import 'package:hris_mobile/blocs/announcement/announcement_bloc.dart';
import 'package:hris_mobile/data/repositories/announcement_repository.dart';
import 'package:hris_mobile/config/app_theme.dart';

class AnnouncementDetailScreen extends StatelessWidget {
  final int announcementId;

  const AnnouncementDetailScreen({super.key, required this.announcementId});

  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (context) => AnnouncementBloc(
        announcementRepository: context.read<AnnouncementRepository>(),
      )..add(AnnouncementDetailRequested(id: announcementId)),
      child: Scaffold(
        appBar: AppBar(title: const Text('Detail Pengumuman')),
        body: BlocBuilder<AnnouncementBloc, AnnouncementState>(
          builder: (context, state) {
            if (state is AnnouncementLoading) {
              return const Center(
                child: CircularProgressIndicator(color: AppColors.primaryIndigo),
              );
            }

            if (state is AnnouncementDetailLoaded) {
              return _buildDetail(context, state.announcement);
            }

            if (state is AnnouncementError) {
              return Center(child: Text(state.message));
            }

            return const SizedBox.shrink();
          },
        ),
      ),
    );
  }

  Widget _buildDetail(BuildContext context, Map<String, dynamic> data) {
    final priorityColors = {
      'rendah': AppColors.info,
      'sedang': AppColors.warning,
      'tinggi': AppColors.error,
      'urgent': AppColors.error,
    };
    final color = priorityColors[data['priority']] ?? AppColors.info;

    String dateStr = '';
    try {
      final dt = DateTime.parse(data['published_at']);
      dateStr = DateFormat('EEEE, d MMMM yyyy • HH:mm', 'id_ID').format(dt);
    } catch (_) {}

    return SingleChildScrollView(
      padding: const EdgeInsets.all(20),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Priority badge
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.15),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Text(
              'Prioritas: ${(data['priority'] ?? '').toString().toUpperCase()}',
              style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: color),
            ),
          ),
          const SizedBox(height: 16),

          // Title
          Text(
            data['title'] ?? '',
            style: Theme.of(context).textTheme.headlineSmall,
          ),
          const SizedBox(height: 12),

          // Meta
          Row(
            children: [
              const Icon(Icons.person_outline, size: 16, color: AppColors.textMuted),
              const SizedBox(width: 6),
              Text(
                data['author'] ?? 'Admin',
                style: const TextStyle(fontSize: 13, color: AppColors.textSecondary),
              ),
              const SizedBox(width: 16),
              const Icon(Icons.access_time, size: 16, color: AppColors.textMuted),
              const SizedBox(width: 6),
              Flexible(
                child: Text(
                  dateStr,
                  style: const TextStyle(fontSize: 13, color: AppColors.textSecondary),
                ),
              ),
            ],
          ),
          const SizedBox(height: 24),

          // Divider
          Container(
            height: 1,
            color: AppColors.surfaceLight.withValues(alpha: 0.2),
          ),
          const SizedBox(height: 24),

          // Content
          Text(
            data['content'] ?? '',
            style: const TextStyle(
              fontSize: 15,
              color: AppColors.textPrimary,
              height: 1.8,
            ),
          ),
        ],
      ),
    );
  }
}

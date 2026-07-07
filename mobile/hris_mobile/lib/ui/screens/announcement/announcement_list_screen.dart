import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:hris_mobile/blocs/announcement/announcement_bloc.dart';
import 'package:hris_mobile/data/repositories/announcement_repository.dart';
import 'package:hris_mobile/config/app_theme.dart';

class AnnouncementListScreen extends StatelessWidget {
  const AnnouncementListScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (context) => AnnouncementBloc(
        announcementRepository: context.read<AnnouncementRepository>(),
      )..add(const AnnouncementLoadRequested()),
      child: Scaffold(
        appBar: AppBar(title: const Text('Pengumuman')),
        body: BlocBuilder<AnnouncementBloc, AnnouncementState>(
          builder: (context, state) {
            if (state is AnnouncementLoading) {
              return const Center(
                child: CircularProgressIndicator(color: AppColors.primaryIndigo),
              );
            }

            if (state is AnnouncementError) {
              return Center(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(Icons.error_outline, color: AppColors.error, size: 48),
                    const SizedBox(height: 16),
                    Text(state.message),
                    const SizedBox(height: 16),
                    ElevatedButton(
                      onPressed: () => context.read<AnnouncementBloc>().add(const AnnouncementLoadRequested()),
                      child: const Text('Coba Lagi'),
                    ),
                  ],
                ),
              );
            }

            if (state is AnnouncementLoaded) {
              return _buildList(context, state);
            }

            return const SizedBox.shrink();
          },
        ),
      ),
    );
  }

  Widget _buildList(BuildContext context, AnnouncementLoaded state) {
    if (state.announcements.isEmpty) {
      return Center(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(Icons.campaign_outlined, size: 56, color: AppColors.textMuted.withValues(alpha: 0.5)),
            const SizedBox(height: 16),
            const Text('Belum ada pengumuman', style: TextStyle(color: AppColors.textMuted)),
          ],
        ),
      );
    }

    return RefreshIndicator(
      color: AppColors.primaryIndigo,
      onRefresh: () async {
        context.read<AnnouncementBloc>().add(const AnnouncementLoadRequested());
        await Future.delayed(const Duration(milliseconds: 500));
      },
      child: ListView.builder(
        padding: const EdgeInsets.all(20),
        itemCount: state.announcements.length,
        itemBuilder: (context, index) {
          final a = state.announcements[index];
          return _buildItem(context, a);
        },
      ),
    );
  }

  Widget _buildItem(BuildContext context, Map<String, dynamic> announcement) {
    final priorityColors = {
      'rendah': AppColors.info,
      'sedang': AppColors.warning,
      'tinggi': AppColors.error,
      'urgent': AppColors.error,
    };
    final color = priorityColors[announcement['priority']] ?? AppColors.info;

    String dateStr = '';
    try {
      final dt = DateTime.parse(announcement['published_at']);
      dateStr = DateFormat('d MMM yyyy', 'id_ID').format(dt);
    } catch (_) {}

    return GestureDetector(
      onTap: () => context.push('/announcements/${announcement['id']}'),
      child: Container(
        margin: const EdgeInsets.only(bottom: 14),
        padding: const EdgeInsets.all(18),
        decoration: BoxDecoration(
          color: AppColors.surface,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: AppColors.surfaceLight.withValues(alpha: 0.2)),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                  decoration: BoxDecoration(
                    color: color.withValues(alpha: 0.15),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Text(
                    (announcement['priority'] ?? '').toString().toUpperCase(),
                    style: TextStyle(fontSize: 10, fontWeight: FontWeight.w700, color: color),
                  ),
                ),
                const Spacer(),
                Text(dateStr, style: const TextStyle(fontSize: 12, color: AppColors.textMuted)),
              ],
            ),
            const SizedBox(height: 12),
            Text(
              announcement['title'] ?? '',
              style: const TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.w600,
                color: AppColors.textPrimary,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              announcement['content'] ?? '',
              style: const TextStyle(fontSize: 13, color: AppColors.textSecondary, height: 1.5),
              maxLines: 3,
              overflow: TextOverflow.ellipsis,
            ),
            const SizedBox(height: 10),
            Row(
              children: [
                const Icon(Icons.person_outline, size: 14, color: AppColors.textMuted),
                const SizedBox(width: 4),
                Text(
                  announcement['author'] ?? 'Admin',
                  style: const TextStyle(fontSize: 12, color: AppColors.textMuted),
                ),
                const Spacer(),
                const Icon(Icons.arrow_forward_ios, size: 12, color: AppColors.textMuted),
              ],
            ),
          ],
        ),
      ),
    );
  }
}

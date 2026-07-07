import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:equatable/equatable.dart';
import 'package:hris_mobile/data/repositories/announcement_repository.dart';

// Events
abstract class AnnouncementEvent extends Equatable {
  const AnnouncementEvent();
  @override
  List<Object?> get props => [];
}

class AnnouncementLoadRequested extends AnnouncementEvent {
  final int? page;

  const AnnouncementLoadRequested({this.page});

  @override
  List<Object?> get props => [page];
}

class AnnouncementDetailRequested extends AnnouncementEvent {
  final int id;

  const AnnouncementDetailRequested({required this.id});

  @override
  List<Object?> get props => [id];
}

// States
abstract class AnnouncementState extends Equatable {
  const AnnouncementState();
  @override
  List<Object?> get props => [];
}

class AnnouncementInitial extends AnnouncementState {}

class AnnouncementLoading extends AnnouncementState {}

class AnnouncementLoaded extends AnnouncementState {
  final List<dynamic> announcements;
  final Map<String, dynamic> pagination;

  const AnnouncementLoaded({
    required this.announcements,
    required this.pagination,
  });

  @override
  List<Object?> get props => [announcements, pagination];
}

class AnnouncementDetailLoaded extends AnnouncementState {
  final Map<String, dynamic> announcement;

  const AnnouncementDetailLoaded({required this.announcement});

  @override
  List<Object?> get props => [announcement];
}

class AnnouncementError extends AnnouncementState {
  final String message;

  const AnnouncementError({required this.message});

  @override
  List<Object?> get props => [message];
}

// BLoC
class AnnouncementBloc extends Bloc<AnnouncementEvent, AnnouncementState> {
  final AnnouncementRepository announcementRepository;

  AnnouncementBloc({required this.announcementRepository}) : super(AnnouncementInitial()) {
    on<AnnouncementLoadRequested>(_onLoadRequested);
    on<AnnouncementDetailRequested>(_onDetailRequested);
  }

  Future<void> _onLoadRequested(
    AnnouncementLoadRequested event,
    Emitter<AnnouncementState> emit,
  ) async {
    emit(AnnouncementLoading());
    try {
      final data = await announcementRepository.getAnnouncements(page: event.page);
      emit(AnnouncementLoaded(
        announcements: data['announcements'] ?? [],
        pagination: data['pagination'] ?? {},
      ));
    } catch (e) {
      emit(const AnnouncementError(message: 'Gagal memuat pengumuman.'));
    }
  }

  Future<void> _onDetailRequested(
    AnnouncementDetailRequested event,
    Emitter<AnnouncementState> emit,
  ) async {
    emit(AnnouncementLoading());
    try {
      final data = await announcementRepository.getAnnouncementDetail(event.id);
      emit(AnnouncementDetailLoaded(announcement: data));
    } catch (e) {
      emit(const AnnouncementError(message: 'Gagal memuat detail pengumuman.'));
    }
  }
}

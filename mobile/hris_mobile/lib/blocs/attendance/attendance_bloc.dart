import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:equatable/equatable.dart';
import 'package:hris_mobile/data/repositories/attendance_repository.dart';

// Events
abstract class AttendanceEvent extends Equatable {
  const AttendanceEvent();
  @override
  List<Object?> get props => [];
}

class AttendanceLoadRequested extends AttendanceEvent {
  final int? month;
  final int? year;

  const AttendanceLoadRequested({this.month, this.year});

  @override
  List<Object?> get props => [month, year];
}

class AttendanceClockInRequested extends AttendanceEvent {}

class AttendanceClockOutRequested extends AttendanceEvent {}

class AttendanceTodayRequested extends AttendanceEvent {}

// States
abstract class AttendanceState extends Equatable {
  const AttendanceState();
  @override
  List<Object?> get props => [];
}

class AttendanceInitial extends AttendanceState {}

class AttendanceLoading extends AttendanceState {}

class AttendanceLoaded extends AttendanceState {
  final List<dynamic> attendances;
  final Map<String, dynamic> summary;
  final Map<String, dynamic>? todayAttendance;
  final int month;
  final int year;

  const AttendanceLoaded({
    required this.attendances,
    required this.summary,
    this.todayAttendance,
    required this.month,
    required this.year,
  });

  @override
  List<Object?> get props => [attendances, summary, todayAttendance, month, year];
}

class AttendanceActionSuccess extends AttendanceState {
  final String message;

  const AttendanceActionSuccess({required this.message});

  @override
  List<Object?> get props => [message];
}

class AttendanceActionLoading extends AttendanceState {}

class AttendanceError extends AttendanceState {
  final String message;

  const AttendanceError({required this.message});

  @override
  List<Object?> get props => [message];
}

// BLoC
class AttendanceBloc extends Bloc<AttendanceEvent, AttendanceState> {
  final AttendanceRepository attendanceRepository;

  AttendanceBloc({required this.attendanceRepository}) : super(AttendanceInitial()) {
    on<AttendanceLoadRequested>(_onLoadRequested);
    on<AttendanceClockInRequested>(_onClockIn);
    on<AttendanceClockOutRequested>(_onClockOut);
  }

  Future<void> _onLoadRequested(
    AttendanceLoadRequested event,
    Emitter<AttendanceState> emit,
  ) async {
    emit(AttendanceLoading());
    try {
      final month = event.month ?? DateTime.now().month;
      final year = event.year ?? DateTime.now().year;

      final data = await attendanceRepository.getAttendances(month: month, year: year);
      final today = await attendanceRepository.getTodayAttendance();

      emit(AttendanceLoaded(
        attendances: data['attendances'] ?? [],
        summary: data['summary'] ?? {},
        todayAttendance: today,
        month: month,
        year: year,
      ));
    } catch (e) {
      emit(const AttendanceError(message: 'Gagal memuat data kehadiran.'));
    }
  }

  Future<void> _onClockIn(
    AttendanceClockInRequested event,
    Emitter<AttendanceState> emit,
  ) async {
    emit(AttendanceActionLoading());
    try {
      final response = await attendanceRepository.clockIn();
      emit(AttendanceActionSuccess(message: response['message'] ?? 'Clock-in berhasil!'));
      // Reload data
      add(AttendanceLoadRequested());
    } catch (e) {
      String message = 'Gagal melakukan clock-in.';
      if (e.toString().contains('422')) {
        message = 'Anda sudah melakukan clock-in hari ini.';
      }
      emit(AttendanceError(message: message));
    }
  }

  Future<void> _onClockOut(
    AttendanceClockOutRequested event,
    Emitter<AttendanceState> emit,
  ) async {
    emit(AttendanceActionLoading());
    try {
      final response = await attendanceRepository.clockOut();
      emit(AttendanceActionSuccess(message: response['message'] ?? 'Clock-out berhasil!'));
      // Reload data
      add(AttendanceLoadRequested());
    } catch (e) {
      String message = 'Gagal melakukan clock-out.';
      if (e.toString().contains('422')) {
        message = 'Anda belum clock-in atau sudah clock-out.';
      }
      emit(AttendanceError(message: message));
    }
  }
}

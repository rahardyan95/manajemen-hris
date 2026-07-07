import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:equatable/equatable.dart';
import 'package:hris_mobile/data/repositories/leave_repository.dart';

// Events
abstract class LeaveEvent extends Equatable {
  const LeaveEvent();
  @override
  List<Object?> get props => [];
}

class LeaveLoadRequested extends LeaveEvent {
  final String? status;
  final int? page;

  const LeaveLoadRequested({this.status, this.page});

  @override
  List<Object?> get props => [status, page];
}

class LeaveCreateRequested extends LeaveEvent {
  final String leaveType;
  final String startDate;
  final String endDate;
  final String reason;

  const LeaveCreateRequested({
    required this.leaveType,
    required this.startDate,
    required this.endDate,
    required this.reason,
  });

  @override
  List<Object?> get props => [leaveType, startDate, endDate, reason];
}

// States
abstract class LeaveState extends Equatable {
  const LeaveState();
  @override
  List<Object?> get props => [];
}

class LeaveInitial extends LeaveState {}

class LeaveLoading extends LeaveState {}

class LeaveLoaded extends LeaveState {
  final List<dynamic> leaves;
  final int leaveBalance;
  final Map<String, dynamic> pagination;

  const LeaveLoaded({
    required this.leaves,
    required this.leaveBalance,
    required this.pagination,
  });

  @override
  List<Object?> get props => [leaves, leaveBalance, pagination];
}

class LeaveCreateSuccess extends LeaveState {
  final String message;

  const LeaveCreateSuccess({required this.message});

  @override
  List<Object?> get props => [message];
}

class LeaveCreateLoading extends LeaveState {}

class LeaveError extends LeaveState {
  final String message;

  const LeaveError({required this.message});

  @override
  List<Object?> get props => [message];
}

// BLoC
class LeaveBloc extends Bloc<LeaveEvent, LeaveState> {
  final LeaveRepository leaveRepository;

  LeaveBloc({required this.leaveRepository}) : super(LeaveInitial()) {
    on<LeaveLoadRequested>(_onLoadRequested);
    on<LeaveCreateRequested>(_onCreateRequested);
  }

  Future<void> _onLoadRequested(
    LeaveLoadRequested event,
    Emitter<LeaveState> emit,
  ) async {
    emit(LeaveLoading());
    try {
      final data = await leaveRepository.getLeaves(
        status: event.status,
        page: event.page,
      );
      emit(LeaveLoaded(
        leaves: data['leaves'] ?? [],
        leaveBalance: data['leave_balance'] ?? 0,
        pagination: data['pagination'] ?? {},
      ));
    } catch (e) {
      emit(const LeaveError(message: 'Gagal memuat data cuti.'));
    }
  }

  Future<void> _onCreateRequested(
    LeaveCreateRequested event,
    Emitter<LeaveState> emit,
  ) async {
    emit(LeaveCreateLoading());
    try {
      final response = await leaveRepository.createLeave(
        leaveType: event.leaveType,
        startDate: event.startDate,
        endDate: event.endDate,
        reason: event.reason,
      );
      emit(LeaveCreateSuccess(message: response['message'] ?? 'Pengajuan cuti berhasil!'));
    } catch (e) {
      emit(const LeaveError(message: 'Gagal mengajukan cuti.'));
    }
  }
}

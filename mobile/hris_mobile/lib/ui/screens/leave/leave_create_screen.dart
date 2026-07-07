import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:hris_mobile/blocs/leave/leave_bloc.dart';
import 'package:hris_mobile/data/repositories/leave_repository.dart';
import 'package:hris_mobile/config/app_theme.dart';

class LeaveCreateScreen extends StatefulWidget {
  const LeaveCreateScreen({super.key});

  @override
  State<LeaveCreateScreen> createState() => _LeaveCreateScreenState();
}

class _LeaveCreateScreenState extends State<LeaveCreateScreen> {
  final _formKey = GlobalKey<FormState>();
  String? _leaveType;
  DateTime? _startDate;
  DateTime? _endDate;
  final _reasonController = TextEditingController();

  final _leaveTypes = [
    {'value': 'tahunan', 'label': 'Cuti Tahunan'},
    {'value': 'sakit', 'label': 'Cuti Sakit'},
    {'value': 'pribadi', 'label': 'Cuti Pribadi'},
    {'value': 'melahirkan', 'label': 'Cuti Melahirkan'},
    {'value': 'ayah', 'label': 'Cuti Ayah'},
  ];

  @override
  void dispose() {
    _reasonController.dispose();
    super.dispose();
  }

  Future<void> _selectDate(BuildContext context, bool isStart) async {
    final initial = isStart ? (_startDate ?? DateTime.now()) : (_endDate ?? _startDate ?? DateTime.now());
    final first = isStart ? DateTime.now() : (_startDate ?? DateTime.now());

    final picked = await showDatePicker(
      context: context,
      initialDate: initial,
      firstDate: first,
      lastDate: DateTime.now().add(const Duration(days: 365)),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: const ColorScheme.dark(
              primary: AppColors.primaryIndigo,
              onPrimary: Colors.white,
              surface: AppColors.surface,
              onSurface: AppColors.textPrimary,
            ),
          ),
          child: child!,
        );
      },
    );

    if (picked != null) {
      setState(() {
        if (isStart) {
          _startDate = picked;
          if (_endDate != null && _endDate!.isBefore(picked)) {
            _endDate = picked;
          }
        } else {
          _endDate = picked;
        }
      });
    }
  }

  void _onSubmit() {
    if (_formKey.currentState!.validate()) {
      if (_leaveType == null || _startDate == null || _endDate == null) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Lengkapi semua field')),
        );
        return;
      }

      context.read<LeaveBloc>().add(LeaveCreateRequested(
        leaveType: _leaveType!,
        startDate: DateFormat('yyyy-MM-dd').format(_startDate!),
        endDate: DateFormat('yyyy-MM-dd').format(_endDate!),
        reason: _reasonController.text,
      ));
    }
  }

  @override
  Widget build(BuildContext context) {
    return BlocProvider(
      create: (context) => LeaveBloc(leaveRepository: context.read<LeaveRepository>()),
      child: Builder(builder: (context) {
        return BlocListener<LeaveBloc, LeaveState>(
          listener: (context, state) {
            if (state is LeaveCreateSuccess) {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  content: Row(
                    children: [
                      const Icon(Icons.check_circle, color: AppColors.success, size: 20),
                      const SizedBox(width: 8),
                      Expanded(child: Text(state.message)),
                    ],
                  ),
                ),
              );
              context.pop();
            } else if (state is LeaveError) {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(content: Text(state.message)),
              );
            }
          },
          child: Scaffold(
            appBar: AppBar(
              title: const Text('Ajukan Cuti'),
            ),
            body: SingleChildScrollView(
              padding: const EdgeInsets.all(20),
              child: Form(
                key: _formKey,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    // Leave type dropdown
                    DropdownButtonFormField<String>(
                      initialValue: _leaveType,
                      decoration: const InputDecoration(
                        labelText: 'Jenis Cuti',
                        prefixIcon: Icon(Icons.category_rounded, color: AppColors.textMuted),
                      ),
                      dropdownColor: AppColors.surface,
                      style: const TextStyle(color: AppColors.textPrimary),
                      items: _leaveTypes.map((type) {
                        return DropdownMenuItem(
                          value: type['value'],
                          child: Text(type['label']!),
                        );
                      }).toList(),
                      onChanged: (value) => setState(() => _leaveType = value),
                      validator: (value) => value == null ? 'Pilih jenis cuti' : null,
                    ),
                    const SizedBox(height: 16),

                    // Start date
                    GestureDetector(
                      onTap: () => _selectDate(context, true),
                      child: AbsorbPointer(
                        child: TextFormField(
                          decoration: InputDecoration(
                            labelText: 'Tanggal Mulai',
                            prefixIcon: const Icon(Icons.calendar_today_rounded, color: AppColors.textMuted),
                            hintText: _startDate != null
                                ? DateFormat('d MMMM yyyy', 'id_ID').format(_startDate!)
                                : 'Pilih tanggal',
                          ),
                          controller: TextEditingController(
                            text: _startDate != null
                                ? DateFormat('d MMMM yyyy', 'id_ID').format(_startDate!)
                                : '',
                          ),
                          style: const TextStyle(color: AppColors.textPrimary),
                          validator: (_) => _startDate == null ? 'Pilih tanggal mulai' : null,
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),

                    // End date
                    GestureDetector(
                      onTap: () => _selectDate(context, false),
                      child: AbsorbPointer(
                        child: TextFormField(
                          decoration: InputDecoration(
                            labelText: 'Tanggal Selesai',
                            prefixIcon: const Icon(Icons.calendar_today_rounded, color: AppColors.textMuted),
                            hintText: _endDate != null
                                ? DateFormat('d MMMM yyyy', 'id_ID').format(_endDate!)
                                : 'Pilih tanggal',
                          ),
                          controller: TextEditingController(
                            text: _endDate != null
                                ? DateFormat('d MMMM yyyy', 'id_ID').format(_endDate!)
                                : '',
                          ),
                          style: const TextStyle(color: AppColors.textPrimary),
                          validator: (_) => _endDate == null ? 'Pilih tanggal selesai' : null,
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),

                    // Duration info
                    if (_startDate != null && _endDate != null)
                      Container(
                        padding: const EdgeInsets.all(12),
                        margin: const EdgeInsets.only(bottom: 16),
                        decoration: BoxDecoration(
                          color: AppColors.primaryIndigo.withValues(alpha: 0.1),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Row(
                          children: [
                            const Icon(Icons.info_outline, color: AppColors.primaryIndigo, size: 18),
                            const SizedBox(width: 8),
                            Text(
                              'Durasi: ${_endDate!.difference(_startDate!).inDays + 1} hari',
                              style: const TextStyle(color: AppColors.primaryIndigo, fontWeight: FontWeight.w500),
                            ),
                          ],
                        ),
                      ),

                    // Reason
                    TextFormField(
                      controller: _reasonController,
                      maxLines: 4,
                      style: const TextStyle(color: AppColors.textPrimary),
                      decoration: const InputDecoration(
                        labelText: 'Alasan',
                        alignLabelWithHint: true,
                        prefixIcon: Padding(
                          padding: EdgeInsets.only(bottom: 60),
                          child: Icon(Icons.notes_rounded, color: AppColors.textMuted),
                        ),
                      ),
                      validator: (value) {
                        if (value == null || value.isEmpty) return 'Alasan wajib diisi';
                        if (value.length > 500) return 'Maksimal 500 karakter';
                        return null;
                      },
                    ),
                    const SizedBox(height: 24),

                    // Submit button
                    BlocBuilder<LeaveBloc, LeaveState>(
                      builder: (context, state) {
                        final isLoading = state is LeaveCreateLoading;
                        return Container(
                          height: 52,
                          decoration: BoxDecoration(
                            gradient: AppColors.primaryGradient,
                            borderRadius: BorderRadius.circular(12),
                            boxShadow: [
                              BoxShadow(
                                color: AppColors.primaryIndigo.withValues(alpha: 0.3),
                                blurRadius: 12,
                                offset: const Offset(0, 4),
                              ),
                            ],
                          ),
                          child: ElevatedButton(
                            onPressed: isLoading ? null : _onSubmit,
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Colors.transparent,
                              shadowColor: Colors.transparent,
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                            ),
                            child: isLoading
                                ? const SizedBox(
                                    width: 24, height: 24,
                                    child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                                  )
                                : const Text(
                                    'Kirim Pengajuan',
                                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: Colors.white),
                                  ),
                          ),
                        );
                      },
                    ),
                  ],
                ),
              ),
            ),
          ),
        );
      }),
    );
  }
}

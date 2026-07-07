<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Events\AttendanceUpdated;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Get attendance list filtered by month/year.
     */
    public function index(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan.',
            ], 404);
        }

        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->get()
            ->map(function ($attendance) {
                return [
                    'id' => $attendance->id,
                    'date' => $attendance->date->toDateString(),
                    'clock_in' => $attendance->clock_in,
                    'clock_out' => $attendance->clock_out,
                    'status' => $attendance->status,
                    'notes' => $attendance->notes,
                ];
            });

        // Monthly summary
        $summary = [
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'terlambat' => $attendances->where('status', 'terlambat')->count(),
            'absen' => $attendances->where('status', 'absen')->count(),
            'cuti' => $attendances->where('status', 'cuti')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'total' => $attendances->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'attendances' => $attendances->values(),
                'summary' => $summary,
                'month' => (int) $month,
                'year' => (int) $year,
            ],
        ]);
    }

    /**
     * Get today's attendance status.
     */
    public function today(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan.',
            ], 404);
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        return response()->json([
            'success' => true,
            'data' => $attendance ? [
                'id' => $attendance->id,
                'date' => $attendance->date->toDateString(),
                'clock_in' => $attendance->clock_in,
                'clock_out' => $attendance->clock_out,
                'status' => $attendance->status,
                'notes' => $attendance->notes,
            ] : null,
        ]);
    }

    /**
     * Clock in.
     */
    public function clockIn(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan.',
            ], 404);
        }

        $existing = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan clock-in hari ini.',
            ], 422);
        }

        $now = Carbon::now();
        $status = $now->hour >= 9 ? 'terlambat' : 'hadir';

        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'date' => today(),
            'clock_in' => $now->toTimeString(),
            'status' => $status,
        ]);

        // Broadcast realtime event
        broadcast(new AttendanceUpdated($attendance, $request->user()))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Clock-in berhasil pada ' . $now->format('H:i') . '!',
            'data' => [
                'id' => $attendance->id,
                'date' => $attendance->date->toDateString(),
                'clock_in' => $attendance->clock_in,
                'clock_out' => $attendance->clock_out,
                'status' => $attendance->status,
            ],
        ]);
    }

    /**
     * Clock out.
     */
    public function clockOut(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan.',
            ], 404);
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum melakukan clock-in hari ini.',
            ], 422);
        }

        if ($attendance->clock_out) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan clock-out hari ini.',
            ], 422);
        }

        $now = Carbon::now();
        $attendance->update([
            'clock_out' => $now->toTimeString(),
        ]);

        // Broadcast realtime event
        broadcast(new AttendanceUpdated($attendance->fresh(), $request->user()))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Clock-out berhasil pada ' . $now->format('H:i') . '!',
            'data' => [
                'id' => $attendance->id,
                'date' => $attendance->date->toDateString(),
                'clock_in' => $attendance->clock_in,
                'clock_out' => $attendance->clock_out,
                'status' => $attendance->status,
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Announcement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan.',
            ], 404);
        }

        // Today's attendance
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        // This month attendance stats
        $monthAttendance = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->get();

        $attendanceStats = [
            'hadir' => $monthAttendance->where('status', 'hadir')->count(),
            'terlambat' => $monthAttendance->where('status', 'terlambat')->count(),
            'absen' => $monthAttendance->where('status', 'absen')->count(),
            'cuti' => $monthAttendance->where('status', 'cuti')->count(),
        ];

        // Pending leaves count
        $pendingLeaves = Leave::where('employee_id', $employee->id)
            ->where('status', 'menunggu')
            ->count();

        // Leave balance (12 days annual - used)
        $usedLeaves = Leave::where('employee_id', $employee->id)
            ->where('status', 'disetujui')
            ->whereYear('start_date', now()->year)
            ->get()
            ->sum(function ($leave) {
                return $leave->start_date->diffInDays($leave->end_date) + 1;
            });
        $leaveBalance = 12 - $usedLeaves;

        // Recent announcements
        $announcements = Announcement::active()
            ->latest('published_at')
            ->take(5)
            ->get()
            ->map(function ($announcement) {
                return [
                    'id' => $announcement->id,
                    'title' => $announcement->title,
                    'content' => $announcement->content,
                    'priority' => $announcement->priority,
                    'published_at' => $announcement->published_at?->toISOString(),
                    'author' => $announcement->author?->name,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'employee' => [
                    'id' => $employee->id,
                    'employee_code' => $employee->employee_code,
                    'full_name' => $employee->full_name,
                    'department' => $employee->department?->name,
                    'position' => $employee->position?->name,
                    'photo' => $employee->photo,
                ],
                'today_attendance' => $todayAttendance ? [
                    'id' => $todayAttendance->id,
                    'clock_in' => $todayAttendance->clock_in,
                    'clock_out' => $todayAttendance->clock_out,
                    'status' => $todayAttendance->status,
                ] : null,
                'attendance_stats' => $attendanceStats,
                'pending_leaves' => $pendingLeaves,
                'leave_balance' => $leaveBalance,
                'announcements' => $announcements,
                'current_time' => now()->toISOString(),
            ],
        ]);
    }
}

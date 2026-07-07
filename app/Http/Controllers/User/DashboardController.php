<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Announcement;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $employee = $user->employee;

        if (!$employee) {
            return view('user.dashboard', ['noEmployee' => true]);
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

        // Pending leaves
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
        $announcements = Announcement::active()->latest('published_at')->take(3)->get();

        return view('user.dashboard', compact(
            'employee', 'todayAttendance', 'attendanceStats',
            'pendingLeaves', 'leaveBalance', 'announcements'
        ));
    }
}

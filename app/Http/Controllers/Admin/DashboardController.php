<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Announcement;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        $todayPresent = Attendance::where('date', today())->where('status', 'hadir')->count();
        $pendingLeaves = Leave::where('status', 'menunggu')->count();
        $newEmployeesThisMonth = Employee::whereMonth('hire_date', now()->month)
            ->whereYear('hire_date', now()->year)->count();
        $totalUsers = User::count();

        // Attendance chart data (last 7 days)
        $attendanceChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $attendanceChart[] = [
                'date' => $date->format('d M'),
                'hadir' => Attendance::where('date', $date)->where('status', 'hadir')->count(),
                'terlambat' => Attendance::where('date', $date)->where('status', 'terlambat')->count(),
                'absen' => Attendance::where('date', $date)->where('status', 'absen')->count(),
            ];
        }

        // Department distribution
        $departmentStats = Department::withCount('employees')->get();

        // Recent leaves
        $recentLeaves = Leave::with(['employee', 'approver'])
            ->latest()
            ->take(5)
            ->get();

        // Recent announcements
        $announcements = Announcement::with('author')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalEmployees', 'totalDepartments', 'todayPresent', 'pendingLeaves',
            'newEmployeesThisMonth', 'totalUsers', 'attendanceChart',
            'departmentStats', 'recentLeaves', 'announcements'
        ));
    }
}

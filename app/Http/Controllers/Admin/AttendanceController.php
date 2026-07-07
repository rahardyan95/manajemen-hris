<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', today()->toDateString());
        $query = Attendance::with(['employee.department', 'employee.position'])
            ->where('date', $date);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->latest()->paginate(15);
        $totalEmployees = Employee::where('employment_status', 'aktif')->count();
        $todayStats = [
            'hadir' => Attendance::where('date', $date)->where('status', 'hadir')->count(),
            'terlambat' => Attendance::where('date', $date)->where('status', 'terlambat')->count(),
            'absen' => Attendance::where('date', $date)->where('status', 'absen')->count(),
            'cuti' => Attendance::where('date', $date)->where('status', 'cuti')->count(),
            'sakit' => Attendance::where('date', $date)->where('status', 'sakit')->count(),
        ];

        return view('admin.attendance.index', compact('attendances', 'date', 'totalEmployees', 'todayStats'));
    }
}

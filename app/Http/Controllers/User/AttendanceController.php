<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            return redirect()->route('user.dashboard')->with('error', 'Data karyawan tidak ditemukan.');
        }

        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->get();

        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        return view('user.attendance', compact('attendances', 'todayAttendance', 'month', 'year'));
    }

    public function clockIn()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        $existing = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah melakukan clock-in hari ini.');
        }

        $now = Carbon::now();
        $status = $now->hour >= 9 ? 'terlambat' : 'hadir';

        Attendance::create([
            'employee_id' => $employee->id,
            'date' => today(),
            'clock_in' => $now->toTimeString(),
            'status' => $status,
        ]);

        return back()->with('success', 'Clock-in berhasil pada ' . $now->format('H:i') . '!');
    }

    public function clockOut()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Anda belum melakukan clock-in hari ini.');
        }

        if ($attendance->clock_out) {
            return back()->with('error', 'Anda sudah melakukan clock-out hari ini.');
        }

        $attendance->update([
            'clock_out' => Carbon::now()->toTimeString(),
        ]);

        return back()->with('success', 'Clock-out berhasil pada ' . Carbon::now()->format('H:i') . '!');
    }
}

<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            return redirect()->route('user.dashboard')->with('error', 'Data karyawan tidak ditemukan.');
        }

        $leaves = Leave::where('employee_id', $employee->id)
            ->with('approver')
            ->latest()
            ->paginate(10);

        // Leave balance
        $usedLeaves = Leave::where('employee_id', $employee->id)
            ->where('status', 'disetujui')
            ->whereYear('start_date', now()->year)
            ->get()
            ->sum(function (Leave $leave) {
                return $leave->start_date->diffInDays($leave->end_date) + 1;
            });
        $leaveBalance = 12 - $usedLeaves;

        return view('user.leaves.index', compact('leaves', 'leaveBalance'));
    }

    public function create()
    {
        return view('user.leaves.create');
    }

    public function store(Request $request)
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        $validated = $request->validate([
            'leave_type' => 'required|in:tahunan,sakit,pribadi,melahirkan,ayah',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        $validated['employee_id'] = $employee->id;
        $validated['status'] = 'menunggu';

        Leave::create($validated);

        return redirect()->route('user.leaves.index')
            ->with('success', 'Pengajuan cuti berhasil dikirim!');
    }
}

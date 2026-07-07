<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use App\Events\LeaveStatusChanged;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    /**
     * List leave requests for current employee.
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

        $query = Leave::where('employee_id', $employee->id)
            ->with('approver');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaves = $query->latest()
            ->paginate($request->input('per_page', 10));

        // Calculate leave balance
        $usedLeaves = Leave::where('employee_id', $employee->id)
            ->where('status', 'disetujui')
            ->whereYear('start_date', now()->year)
            ->get()
            ->sum(function ($leave) {
                return $leave->start_date->diffInDays($leave->end_date) + 1;
            });
        $leaveBalance = 12 - $usedLeaves;

        return response()->json([
            'success' => true,
            'data' => [
                'leaves' => $leaves->items(),
                'leave_balance' => $leaveBalance,
                'pagination' => [
                    'current_page' => $leaves->currentPage(),
                    'last_page' => $leaves->lastPage(),
                    'per_page' => $leaves->perPage(),
                    'total' => $leaves->total(),
                ],
            ],
        ]);
    }

    /**
     * Create a new leave request.
     */
    public function store(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'leave_type' => 'required|in:tahunan,sakit,pribadi,melahirkan,ayah',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        $validated['employee_id'] = $employee->id;
        $validated['status'] = 'menunggu';

        $leave = Leave::create($validated);
        $leave->load('employee', 'approver');

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan cuti berhasil dikirim!',
            'data' => $leave,
        ], 201);
    }

    /**
     * Get leave detail.
     */
    public function show(Request $request, Leave $leave)
    {
        $employee = $request->user()->employee;

        if (!$employee || $leave->employee_id !== $employee->id) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan.',
            ], 404);
        }

        $leave->load('approver');

        return response()->json([
            'success' => true,
            'data' => $leave,
        ]);
    }
}

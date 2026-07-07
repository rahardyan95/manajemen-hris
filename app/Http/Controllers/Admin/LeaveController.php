<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use App\Events\LeaveStatusChanged;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $query = Leave::with(['employee.department', 'approver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaves = $query->latest()->paginate(10);
        $pendingCount = Leave::where('status', 'menunggu')->count();

        return view('admin.leaves.index', compact('leaves', 'pendingCount'));
    }

    public function approve(Leave $leave)
    {
        $leave->update([
            'status' => 'disetujui',
            'approved_by' => auth()->id(),
        ]);

        // Broadcast realtime to mobile app
        broadcast(new LeaveStatusChanged($leave->fresh()->load('employee')))->toOthers();

        return back()->with('success', 'Cuti berhasil disetujui!');
    }

    public function reject(Request $request, Leave $leave)
    {
        $request->validate(['rejection_reason' => 'required|string']);

        $leave->update([
            'status' => 'ditolak',
            'approved_by' => auth()->id(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Broadcast realtime to mobile app
        broadcast(new LeaveStatusChanged($leave->fresh()->load('employee')))->toOthers();

        return back()->with('success', 'Cuti berhasil ditolak.');
    }
}

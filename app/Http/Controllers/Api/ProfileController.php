<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Get current employee profile.
     */
    public function show(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan.',
            ], 404);
        }

        $employee->load('department', 'position', 'user');

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'full_name' => $employee->full_name,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'date_of_birth' => $employee->date_of_birth?->toDateString(),
                'gender' => $employee->gender,
                'address' => $employee->address,
                'hire_date' => $employee->hire_date?->toDateString(),
                'employment_status' => $employee->employment_status,
                'photo' => $employee->photo,
                'department' => $employee->department ? [
                    'id' => $employee->department->id,
                    'name' => $employee->department->name,
                    'code' => $employee->department->code,
                ] : null,
                'position' => $employee->position ? [
                    'id' => $employee->position->id,
                    'name' => $employee->position->name,
                    'level' => $employee->position->level,
                ] : null,
                'user' => [
                    'name' => $employee->user?->name,
                    'email' => $employee->user?->email,
                    'avatar' => $employee->user?->avatar,
                ],
            ],
        ]);
    }

    /**
     * Update employee profile (limited fields).
     */
    public function update(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Data karyawan tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $employee->update($validated);

        // Update user name if provided
        if ($request->has('name')) {
            $request->validate(['name' => 'string|max:255']);
            $request->user()->update(['name' => $request->name]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data' => $employee->fresh()->load('department', 'position'),
        ]);
    }
}

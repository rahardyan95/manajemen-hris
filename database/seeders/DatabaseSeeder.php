<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use App\Models\Announcement;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@hrispro.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Regular User
        $user = User::create([
            'name' => 'Karyawan Demo',
            'email' => 'user@hrispro.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create Departments
        $deptIT = Department::create([
            'name' => 'Information Technology',
            'code' => 'IT',
            'description' => 'Departemen Teknologi Informasi',
            'is_active' => true,
        ]);

        $deptHR = Department::create([
            'name' => 'Human Resources',
            'code' => 'HR',
            'description' => 'Departemen Sumber Daya Manusia',
            'is_active' => true,
        ]);

        $deptFinance = Department::create([
            'name' => 'Finance',
            'code' => 'FIN',
            'description' => 'Departemen Keuangan',
            'is_active' => true,
        ]);

        // Create Positions
        $posManagerIT = Position::create([
            'name' => 'IT Manager',
            'department_id' => $deptIT->id,
            'level' => 'Managerial',
            'description' => 'Manajer IT',
        ]);

        $posStaffIT = Position::create([
            'name' => 'Software Engineer',
            'department_id' => $deptIT->id,
            'level' => 'Staff',
            'description' => 'Programmer',
        ]);

        $posHRStaff = Position::create([
            'name' => 'HR Specialist',
            'department_id' => $deptHR->id,
            'level' => 'Staff',
            'description' => 'Staff HR',
        ]);

        // Create Employees
        $emp1 = Employee::create([
            'user_id' => $admin->id,
            'department_id' => $deptIT->id,
            'position_id' => $posManagerIT->id,
            'employee_code' => 'EMP-001',
            'first_name' => 'Budi',
            'last_name' => 'Administrator',
            'email' => 'admin@hrispro.com',
            'phone' => '081234567890',
            'hire_date' => Carbon::now()->subYears(2),
            'employment_status' => 'aktif',
            'gender' => 'Laki-laki',
        ]);

        $emp2 = Employee::create([
            'user_id' => $user->id,
            'department_id' => $deptIT->id,
            'position_id' => $posStaffIT->id,
            'employee_code' => 'EMP-002',
            'first_name' => 'Andi',
            'last_name' => 'Karyawan',
            'email' => 'user@hrispro.com',
            'phone' => '081234567891',
            'hire_date' => Carbon::now()->subMonths(6),
            'employment_status' => 'aktif',
            'gender' => 'Laki-laki',
        ]);

        Employee::create([
            'department_id' => $deptHR->id,
            'position_id' => $posHRStaff->id,
            'employee_code' => 'EMP-003',
            'first_name' => 'Siti',
            'last_name' => 'Aisyah',
            'email' => 'siti@hrispro.com',
            'phone' => '081234567892',
            'hire_date' => Carbon::now()->subMonths(2),
            'employment_status' => 'aktif',
            'gender' => 'Perempuan',
        ]);

        // Create Announcements
        Announcement::create([
            'title' => 'Selamat Datang di HRISPro',
            'content' => 'Selamat datang di sistem manajemen HRIS baru kita. Silakan lengkapi profil Anda.',
            'priority' => 'sedang',
            'author_id' => $admin->id,
            'is_active' => true,
            'published_at' => Carbon::now()->subDays(2),
        ]);

        Announcement::create([
            'title' => 'Libur Nasional Idul Fitri',
            'content' => 'Pemberitahuan bahwa libur nasional dan cuti bersama Idul Fitri akan dimulai minggu depan.',
            'priority' => 'tinggi',
            'author_id' => $admin->id,
            'is_active' => true,
            'published_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addDays(14),
        ]);

        // Create Some Attendances for User Demo
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            
            // Skip weekends
            if ($date->isWeekend()) {
                continue;
            }

            // Create attendance for demo user
            Attendance::create([
                'employee_id' => $emp2->id,
                'date' => $date,
                'clock_in' => '08:00:00',
                'clock_out' => '17:00:00',
                'status' => 'hadir',
            ]);

            // Create attendance for admin user
            Attendance::create([
                'employee_id' => $emp1->id,
                'date' => $date,
                'clock_in' => '08:15:00',
                'clock_out' => '17:30:00',
                'status' => 'hadir',
            ]);
        }
    }
}

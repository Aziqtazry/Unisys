<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Payable;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Permissions ---
        $permissions = [
            // Employees
            'employees.view', 'employees.create', 'employees.edit', 'employees.delete',
            // Applications (HR manage side)
            'applications.manage', 'approvals.manage',
            // Settings & system
            'settings.manage', 'roles.manage', 'portal-access.manage', 'audit.view',
            // Reports & payslips
            'reports.view', 'payslips.upload',
            // Team (supervisor)
            'team.view', 'team.approve',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // --- Roles ---
        $superadmin = Role::findOrCreate('Superadmin');
        $superadmin->givePermissionTo(Permission::all());

        $hrOfficer = Role::findOrCreate('HR Officer');
        $hrOfficer->givePermissionTo([
            'employees.view', 'employees.create', 'employees.edit', 'employees.delete',
            'applications.manage', 'approvals.manage',
            'settings.manage', 'portal-access.manage', 'audit.view',
            'reports.view', 'payslips.upload',
        ]);

        $supervisor = Role::findOrCreate('Supervisor/HOD');
        $supervisor->givePermissionTo(['team.view', 'team.approve']);

        Role::findOrCreate('Employee'); // base role, self-service only (no extra permissions)
        Role::findOrCreate('Student'); // eACADEMIC student portal only

        // --- Users + Employees ---
        $staff = [
            [
                'name' => 'Demo Administrator',
                'email' => 'admin@example.test',
                'role' => 'Superadmin',
                'employee' => [
                    'staff_no' => 'AC-0001',
                    'phone' => '+60 12-345 6789',
                    'ic_passport' => '880315-14-2211',
                    'birthday' => '1988-03-15',
                    'gender' => 'Male',
                    'marital_status' => 'Married',
                    'race' => 'Malay',
                    'religion' => 'Islam',
                    'department' => 'Information Technology',
                    'position' => 'Systems Director',
                    'job_grade' => 'N54',
                    'category' => 'Permanent',
                    'date_join' => '2010-01-04',
                    'campus' => 'Main Campus',
                    'can_access_hepa' => true,
                    'can_access_admin' => true,
                    'can_lecture' => false,
                ],
            ],
            [
                'name' => 'Hana binti Abdullah',
                'email' => 'hana@vms.edu.my',
                'role' => 'HR Officer',
                'employee' => [
                    'staff_no' => 'AC-0002',
                    'phone' => '+60 13-876 5432',
                    'ic_passport' => '900722-10-5588',
                    'birthday' => '1990-07-22',
                    'gender' => 'Female',
                    'marital_status' => 'Married',
                    'race' => 'Malay',
                    'religion' => 'Islam',
                    'department' => 'Human Resources',
                    'position' => 'HR Officer',
                    'job_grade' => 'A28',
                    'category' => 'Permanent',
                    'date_join' => '2015-06-01',
                    'campus' => 'Main Campus',
                    'can_access_hepa' => false,
                    'can_access_admin' => true,
                    'can_lecture' => false,
                ],
            ],
            [
                'name' => 'Aiman Hakim bin Roslan',
                'email' => 'aiman@vms.edu.my',
                'role' => 'Supervisor/HOD',
                'employee' => [
                    'staff_no' => 'AC-0003',
                    'phone' => '+60 17-234 8890',
                    'ic_passport' => '850910-08-3344',
                    'birthday' => '1985-09-10',
                    'gender' => 'Male',
                    'marital_status' => 'Married',
                    'race' => 'Malay',
                    'religion' => 'Islam',
                    'department' => 'Finance',
                    'position' => 'Head of Finance',
                    'job_grade' => 'A32',
                    'category' => 'Permanent',
                    'date_join' => '2012-03-19',
                    'campus' => 'Main Campus',
                    'can_access_hepa' => false,
                    'can_access_admin' => false,
                    'can_lecture' => false,
                ],
            ],
            [
                'name' => 'Nur Aisyah binti Hassan',
                'email' => 'aisyah@vms.edu.my',
                'role' => 'Employee',
                'employee' => [
                    'staff_no' => 'AC-0152',
                    'phone' => '+60 19-442 7712',
                    'ic_passport' => '950428-07-9912',
                    'birthday' => '1995-04-28',
                    'gender' => 'Female',
                    'marital_status' => 'Single',
                    'race' => 'Malay',
                    'religion' => 'Islam',
                    'department' => 'Finance',
                    'position' => 'Senior Executive',
                    'job_grade' => 'A28',
                    'category' => 'Permanent',
                    'date_join' => '2021-08-16',
                    'supervisor_staff_no' => 'AC-0003',
                    'campus' => 'Main Campus',
                    'can_access_hepa' => false,
                    'can_access_admin' => false,
                    'can_lecture' => false,
                ],
            ],
            [
                'name' => 'Dr. Amir Zain bin Omar',
                'email' => 'amir@vms.edu.my',
                'role' => 'Employee',
                'employee' => [
                    'staff_no' => 'AC-0188',
                    'phone' => '+60 12-778 3345',
                    'ic_passport' => '820514-14-5678',
                    'birthday' => '1982-05-14',
                    'gender' => 'Male',
                    'marital_status' => 'Married',
                    'race' => 'Malay',
                    'religion' => 'Islam',
                    'department' => 'Faculty of Computing',
                    'position' => 'Senior Lecturer',
                    'job_grade' => 'N44',
                    'category' => 'Permanent',
                    'date_join' => '2015-02-01',
                    'campus' => 'Main Campus',
                    'can_access_hepa' => true,
                    'can_access_admin' => false,
                    'can_lecture' => true,
                ],
            ],
            [
                'name' => 'Daniel bin Tan',
                'email' => 'daniel@vms.edu.my',
                'role' => 'Employee',
                'employee' => [
                    'staff_no' => 'AC-0119',
                    'phone' => '+60 16-903 2267',
                    'ic_passport' => '921108-12-7756',
                    'birthday' => '1992-11-08',
                    'gender' => 'Male',
                    'marital_status' => 'Single',
                    'race' => 'Chinese',
                    'religion' => 'Buddhism',
                    'department' => 'Student Affairs',
                    'position' => 'Executive',
                    'job_grade' => 'A22',
                    'category' => 'Contract',
                    'date_join' => '2023-01-09',
                    'campus' => 'Main Campus',
                    'can_access_hepa' => true,
                    'can_access_admin' => false,
                    'can_lecture' => false,
                ],
            ],
        ];

        foreach ($staff as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]);

            $user->assignRole($data['role']);

            Employee::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'email' => $data['email'],
                ...$data['employee'],
            ]);
        }

        // --- Student account (no employee record — students are not staff) ---
        $student = User::create([
            'name' => 'Demo Student',
            'email' => 'student@example.test',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);
        $student->assignRole('Student');

        if (config('app.vercel_demo')) {
            Payable::create([
                'matric_no' => 'DEMO-001',
                'student_name' => $student->name,
                'category' => 'Library',
                'title' => 'Library fee',
                'amount' => 15.00,
                'status' => 'unpaid',
                'ref_no' => 'DEMO-FEE-001',
            ]);

            Payable::create([
                'matric_no' => 'DEMO-001',
                'student_name' => $student->name,
                'category' => 'Registration',
                'title' => 'Registration fee',
                'amount' => 100.00,
                'status' => 'paid',
                'ref_no' => 'DEMO-FEE-002',
                'paid_at' => now(),
            ]);
        }
    }
}

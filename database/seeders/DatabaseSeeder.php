<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\Message;
use App\Models\Department;

use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
     // =========================
// 2️⃣ إنشاء الأقسام Departments
// =========================
$departmentsData = [
    [
        'name' => 'Human Resources',
        'description' => 'Handles recruitment, payroll, and employee relations',
        'contact_email' => 'hr@company.com',
        'contact_phone' => '0599000001',
        'status' => 'active',
    ],
    [
        'name' => 'IT Department',
        'description' => 'Responsible for systems, servers, and technical support',
        'contact_email' => 'it@company.com',
        'contact_phone' => '0599000002',
        'status' => 'active',
    ],
    [
        'name' => 'Finance',
        'description' => 'Manages company finances and salaries',
        'contact_email' => 'finance@company.com',
        'contact_phone' => '0599000003',
        'status' => 'active',
    ],
    [
        'name' => 'Operations',
        'description' => 'Oversees daily operations and logistics',
        'contact_email' => 'operations@company.com',
        'contact_phone' => '0599000004',
        'status' => 'active',
    ],
    [
        'name' => 'Customer Support',
        'description' => 'Handles customer inquiries and complaints',
        'contact_email' => 'support@company.com',
        'contact_phone' => '0599000005',
        'status' => 'inactive',
    ],
];

foreach ($departmentsData as $department) {
    Department::firstOrCreate(
        ['name' => $department['name']],
        $department
    );
}

    }
}

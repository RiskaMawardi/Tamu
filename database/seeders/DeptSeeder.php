<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['department' => 'Accounting'],
            ['department' => 'Business Development'],
            ['department' => 'Direksi'],
            ['department' => 'FAS'],
            ['department' => 'General Affair'],
            ['department' => 'HRD'],
            ['department' => 'Information and Technology'],
            ['department' => 'International Business Development'],
            ['department' => 'Marketing Audit'],
            ['department' => 'Marketing Ethical'],
            ['department' => 'Marketing OTC'],
            ['department' => 'Medical and Training Support'],
            ['department' => 'Outsourcing'],
            ['department' => 'Generik'],
            ['department' => 'Marketing Ethical Aesthetic'],
            ['department' => 'Marketing Ethical Dental'],
            ['department' => 'Design Graphics'],
            ['department' => 'OGB'],
            ['department' => 'Outsourcing PKU'],
            ['department' => 'Outsourcing JGS'],
        ];

        DB::table('departments')->insert($departments);
    }
}

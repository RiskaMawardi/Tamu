<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ImportUsersFromHrIbt extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Query untuk mengambil karyawan dengan DepartmentId = 5 dari HR_IBT.Employee
        $employees = Employee::query()
            ->select([
                'e.Id', 'e.PersonId', 'e.IdCard', 'e.StartDate', 'e.EndDate',
                'e.CreatedBy', 'e.CreatedDate', 'e.ModifiedBy', 'e.ModifiedDate',
                'e.Email', 'e.HomeBase', 'p.Name', 'p.NickName', 'p.DateofBirth',
                'p.PlaceofBirth', 'p.Gender', 'p.BloodType', 'p.Religion',
                'p.Ethnic', 'p.Citizenship', 'p.MaritalStatus',
                'eo.OfficeLocationId', 'eo.DepartmentId',
                'eo.StartDate AS OccupationStartDate', 'eo.EndDate AS OccupationEndDate',
                'eo.OccupationName', 'eo.EmploymentStatusId', 'eo.SupervisorId',
                'sPerson.Name AS SupervisorName', 'eo.Subject',
                'l.Code AS OfficeLocationCode', 'l.Name AS OfficeLocationName',
                'd.Code AS DepartmentCode', 'd.Name AS DepartmentName',
                'es.Description AS Status', 'e.EmployeeInActiveTypeId',
                'e.EmployeeInActiveRemarks', 'eiat.Description AS EmployeeInActiveTypeDescription',
                \DB::raw("CASE WHEN p.DateOfBirth IS NULL THEN '' ELSE CAST(CAST(datediff(DAY, p.DateOfBirth, GetDate()) / (365.23076923074) AS int) AS varchar(3)) END AS Age")
            ])
            ->from('EMPLOYEE.Employee AS e')
            ->leftJoin('EMPLOYEE.GetCurrentOccupation AS eo', 'e.Id', '=', 'eo.EmployeeId')
            ->leftJoin('PERSON.Person AS p', 'e.PersonId', '=', 'p.Id')
            ->leftJoin('EMPLOYEE.InActiveType AS eiat', 'e.EmployeeInActiveTypeId', '=', 'eiat.Id')
            ->leftJoin('MASTER.Location AS l', 'eo.OfficeLocationId', '=', 'l.Id')
            ->leftJoin('MASTER.Department AS d', 'eo.DepartmentId', '=', 'd.Id')
            ->leftJoin('MASTER.EmploymentStatus AS es', 'eo.EmploymentStatusId', '=', 'es.Id')
            ->leftJoin('EMPLOYEE.Employee AS supervisor', 'eo.SupervisorId', '=', 'supervisor.Id')
            ->leftJoin('PERSON.Person AS sPerson', 'sPerson.Id', '=', 'supervisor.PersonId')
            ->where('eo.DepartmentId', 5) // Filter berdasarkan DepartmentId = 5
            ->get();

        foreach ($employees as $employee) {
            User::create([
                'name' => $employee->Name,
                // 'username' => $employee->IdCard,
                // 'email' => $employee->Email,
                // 'password' => bcrypt('default_password'), // Enkripsi password
                'role' => false, // Atur peran sesuai kebutuhan
            ]);
        }
    }


        // $employees = Employee::where('DepartmentId', 5)->get();

        // foreach ($employees as $employee) {
        //     User::create([
        //         'name' => $employee->Name,
        //         'username' => $employee->IdCard,
        //         'email' => $employee->Email,
        //         'password' => Hash::make('password'), // Set a default password
        //         'role' => false, // Set default role, adjust if needed
        //     ]);
        // }
}

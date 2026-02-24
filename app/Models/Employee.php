<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $connection = 'sqlsrv_hr_ibt';
    protected $table = 'EMPLOYEE.Employee'; 
    protected $primaryKey = 'Id'; // Sesuaikan dengan primary key tabel

    protected $guarded = []; 
}

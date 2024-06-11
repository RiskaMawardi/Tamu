<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $table = 'guests';
    protected $fillable = [
        'full_name',
        'check_in_time',
        'check_out_time',
        'address',
        'institution',
        'number_of_people',
        'phone_number',
        'nik',
        'purpose',
        'pic',
        'department',
        'status',
        'inputBy',
        'validator',
        'janji_temu'
    ];
}

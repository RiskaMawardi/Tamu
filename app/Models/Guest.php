<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;
    protected $connection = 'sqlsrv_sitamu';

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
        'status',
        'inputBy',
        'validator',
        'janji_temu'
    ];

    public function purposes()
    {
        return $this->hasMany(Purpose::class);
    }



}

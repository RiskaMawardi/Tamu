<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purpose extends Model
{
    use HasFactory;
    protected $connection = 'sqlsrv_sitamu';

    protected $table = 'purposes';
    protected $fillable = [
        'pic',
        'purpose',
        'department_id'

    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function department() {
        return $this->belongsTo(Department::class, 'department_id');
    }



}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable=[

        'employee_code',
        'gender',
        'birthdate',
        'first_name',
        'last_name',
        'department_id',
        'address',
        'email',
        'city',
        'Country',
        'number',
        'password',
        'cpassword',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable=
    ['dept_name',
    'short_name'
];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'department_id');
    }
}

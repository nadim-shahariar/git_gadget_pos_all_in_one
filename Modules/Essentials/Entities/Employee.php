<?php

namespace Modules\Essentials\Entities;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'hr_employees';

    protected $guarded = ['id'];

    protected $casts = ['join_date' => 'date'];
}

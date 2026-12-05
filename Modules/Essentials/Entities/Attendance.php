<?php

namespace Modules\Essentials\Entities;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'hr_attendance';

    protected $guarded = ['id'];

    protected $casts = ['attendance_date' => 'date'];
}

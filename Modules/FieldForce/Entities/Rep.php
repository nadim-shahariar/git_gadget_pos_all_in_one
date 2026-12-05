<?php

namespace Modules\FieldForce\Entities;

use Illuminate\Database\Eloquent\Model;

class Rep extends Model
{
    protected $table = 'field_reps';

    protected $guarded = ['id'];
}

<?php

namespace Modules\Gym\Entities;

use Illuminate\Database\Eloquent\Model;

class GymPlan extends Model
{
    protected $table = 'gym_plans';

    protected $guarded = ['id'];
}

<?php

namespace Modules\Gym\Entities;

use Illuminate\Database\Eloquent\Model;

class GymMember extends Model
{
    protected $table = 'gym_members';

    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function plan()
    {
        return $this->belongsTo(GymPlan::class, 'gym_plan_id');
    }
}

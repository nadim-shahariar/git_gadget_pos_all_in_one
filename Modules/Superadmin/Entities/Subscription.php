<?php

namespace Modules\Superadmin\Entities;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table = 'saas_subscriptions';

    protected $guarded = ['id'];

    protected $casts = ['starts_at' => 'date', 'ends_at' => 'date'];

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }
}

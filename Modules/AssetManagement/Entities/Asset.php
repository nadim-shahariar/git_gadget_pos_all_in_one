<?php

namespace Modules\AssetManagement\Entities;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $table = 'assets';

    protected $guarded = ['id'];

    protected $casts = ['purchase_date' => 'date'];

    public static function statuses()
    {
        return ['active' => 'Active', 'maintenance' => 'Maintenance', 'disposed' => 'Disposed'];
    }
}

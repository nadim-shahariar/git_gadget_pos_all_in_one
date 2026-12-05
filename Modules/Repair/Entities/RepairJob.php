<?php

namespace Modules\Repair\Entities;

use Illuminate\Database\Eloquent\Model;

class RepairJob extends Model
{
    protected $table = 'repair_jobs';

    protected $guarded = ['id'];

    protected $casts = [
        'received_date' => 'date',
        'delivery_date' => 'date',
    ];

    public static function statuses()
    {
        return [
            'pending' => 'Pending',
            'in_progress' => 'In progress',
            'completed' => 'Completed',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
        ];
    }

    public function statusLabel()
    {
        return self::statuses()[$this->status] ?? ucfirst($this->status);
    }
}

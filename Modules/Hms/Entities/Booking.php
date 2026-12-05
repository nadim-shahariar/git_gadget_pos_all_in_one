<?php

namespace Modules\Hms\Entities;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'hms_bookings';

    protected $guarded = ['id'];

    protected $casts = ['check_in' => 'date', 'check_out' => 'date'];

    public static function nextStatus($status)
    {
        return ['booked' => 'checked_in', 'checked_in' => 'checked_out'][$status] ?? $status;
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
}

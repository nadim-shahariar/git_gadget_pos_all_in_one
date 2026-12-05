<?php

namespace Modules\Ecommerce\Entities;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'ecommerce_orders';

    protected $guarded = ['id'];

    public static function statuses()
    {
        return ['new' => 'New', 'confirmed' => 'Confirmed', 'dispatched' => 'Dispatched', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
    }
}

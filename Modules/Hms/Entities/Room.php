<?php

namespace Modules\Hms\Entities;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'hms_rooms';

    protected $guarded = ['id'];
}

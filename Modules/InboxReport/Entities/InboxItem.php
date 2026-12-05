<?php

namespace Modules\InboxReport\Entities;

use Illuminate\Database\Eloquent\Model;

class InboxItem extends Model
{
    protected $table = 'inbox_items';

    protected $guarded = ['id'];
}

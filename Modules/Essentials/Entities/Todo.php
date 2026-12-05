<?php

namespace Modules\Essentials\Entities;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $table = 'essentials_todos';

    protected $guarded = ['id'];

    protected $casts = ['due_date' => 'date', 'is_done' => 'boolean'];
}

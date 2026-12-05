<?php

namespace Modules\FieldForce\Entities;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $table = 'field_visits';

    protected $guarded = ['id'];

    protected $casts = ['visit_date' => 'date'];

    public function rep()
    {
        return $this->belongsTo(Rep::class, 'rep_id');
    }
}

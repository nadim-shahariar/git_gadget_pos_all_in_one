<?php

namespace Modules\Crm\Entities;

use Illuminate\Database\Eloquent\Model;

class CrmLead extends Model
{
    protected $table = 'crm_leads';

    protected $guarded = ['id'];

    protected $casts = [
        'follow_up_date' => 'date',
    ];

    public static function statuses()
    {
        return [
            'new' => 'New',
            'contacted' => 'Contacted',
            'qualified' => 'Qualified',
            'won' => 'Won',
            'lost' => 'Lost',
        ];
    }
}

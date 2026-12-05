<?php

namespace Modules\Accounting\Entities;

use App\Account;
use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    protected $table = 'accounting_journals';

    protected $guarded = ['id'];

    protected $casts = ['entry_date' => 'date'];

    public function lines()
    {
        return $this->hasMany(JournalLine::class, 'journal_id');
    }
}

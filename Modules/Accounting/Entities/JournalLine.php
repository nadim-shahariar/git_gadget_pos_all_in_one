<?php

namespace Modules\Accounting\Entities;

use App\Account;
use Illuminate\Database\Eloquent\Model;

class JournalLine extends Model
{
    protected $table = 'accounting_journal_lines';

    protected $guarded = ['id'];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function journal()
    {
        return $this->belongsTo(Journal::class, 'journal_id');
    }
}

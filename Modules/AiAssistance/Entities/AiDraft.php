<?php

namespace Modules\AiAssistance\Entities;

use Illuminate\Database\Eloquent\Model;

class AiDraft extends Model
{
    protected $table = 'ai_drafts';

    protected $guarded = ['id'];
}

<?php

namespace Modules\Project\Entities;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';

    protected $guarded = ['id'];

    protected $casts = ['start_date' => 'date', 'due_date' => 'date'];

    public function tasks()
    {
        return $this->hasMany(ProjectTask::class);
    }
}

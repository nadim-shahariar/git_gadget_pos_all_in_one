<?php

namespace Modules\Project\Entities;

use Illuminate\Database\Eloquent\Model;

class ProjectTask extends Model
{
    protected $table = 'project_tasks';

    protected $guarded = ['id'];

    protected $casts = ['due_date' => 'date', 'is_done' => 'boolean'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}

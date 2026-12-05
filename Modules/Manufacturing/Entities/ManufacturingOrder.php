<?php

namespace Modules\Manufacturing\Entities;

use Illuminate\Database\Eloquent\Model;

class ManufacturingOrder extends Model
{
    protected $table = 'manufacturing_orders';

    protected $guarded = ['id'];

    protected $casts = ['completed_at' => 'datetime'];

    public static function nextStatus($status)
    {
        return [
            'planned' => 'in_progress',
            'in_progress' => 'completed',
            'completed' => 'completed',
        ][$status] ?? 'planned';
    }

    public function recipe()
    {
        return $this->belongsTo(ManufacturingRecipe::class, 'recipe_id');
    }
}

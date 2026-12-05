<?php

namespace Modules\Manufacturing\Entities;

use Illuminate\Database\Eloquent\Model;

class ManufacturingRecipe extends Model
{
    protected $table = 'manufacturing_recipes';

    protected $guarded = ['id'];

    public function ingredientLines()
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->ingredients))
            ->map(function ($line) {
                return trim($line);
            })
            ->filter()
            ->values();
    }
}

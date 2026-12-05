<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BusinessCategory extends Model
{
    protected $table = 'business_categories';

    protected $fillable = ['name', 'slug', 'group_name', 'icon', 'sort_order', 'is_active'];

    public function businesses()
    {
        return $this->hasMany(Business::class, 'category_id');
    }

    public static function forSelect()
    {
        $grouped = [];

        foreach (static::where('is_active', 1)->orderBy('sort_order')->orderBy('name')->get() as $category) {
            $grouped[$category->group_name][$category->id] = $category->name;
        }

        return $grouped;
    }
}

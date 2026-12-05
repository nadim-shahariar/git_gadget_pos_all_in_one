<?php

namespace Modules\Ecommerce\Entities;

use Illuminate\Database\Eloquent\Model;

class ShopLink extends Model
{
    protected $table = 'ecommerce_links';

    protected $guarded = ['id'];
}

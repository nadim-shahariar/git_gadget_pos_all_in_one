<?php

namespace Modules\ProductCatalogue\Entities;

use Illuminate\Database\Eloquent\Model;

class CatalogueLink extends Model
{
    protected $table = 'catalogue_links';

    protected $guarded = ['id'];
}

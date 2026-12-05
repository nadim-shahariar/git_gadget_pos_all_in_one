<?php

namespace Modules\Superadmin\Entities;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $table = 'saas_packages';

    protected $guarded = ['id'];

    public function featureLines()
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->features))->map('trim')->filter()->values();
    }
}

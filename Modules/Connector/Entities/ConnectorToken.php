<?php

namespace Modules\Connector\Entities;

use Illuminate\Database\Eloquent\Model;

class ConnectorToken extends Model
{
    protected $table = 'connector_tokens';

    protected $guarded = ['id'];
}

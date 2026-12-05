<?php

namespace Modules\CustomDashboard\Entities;

use Illuminate\Database\Eloquent\Model;

class DashboardWidget extends Model
{
    protected $table = 'dashboard_widgets';

    protected $guarded = ['id'];

    public static function kinds()
    {
        return [
            'sales_today' => 'Sales today',
            'top_products' => 'Top products',
            'low_stock' => 'Low stock',
        ];
    }
}

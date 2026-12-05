<?php

namespace Modules\CustomDashboard\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CustomDashboard\Entities\DashboardWidget;

class WidgetController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $business_id = $this->businessId();

        $widgets = DashboardWidget::where('business_id', $business_id)->get();

        if ($widgets->isEmpty()) {
            foreach (array_keys(DashboardWidget::kinds()) as $kind) {
                DashboardWidget::create(['business_id' => $business_id, 'kind' => $kind, 'is_active' => 1]);
            }
            $widgets = DashboardWidget::where('business_id', $business_id)->get();
        }

        $data = [];
        foreach ($widgets->where('is_active', 1) as $widget) {
            $data[$widget->kind] = $this->dataFor($widget->kind, $business_id);
        }

        return view('customdashboard::index', compact('widgets', 'data'));
    }

    protected function dataFor($kind, $business_id)
    {
        if ($kind === 'sales_today') {
            $row = DB::table('transactions')
                ->where('business_id', $business_id)
                ->where('type', 'sell')
                ->whereDate('transaction_date', now()->toDateString())
                ->selectRaw('COUNT(*) as orders, COALESCE(SUM(final_total),0) as total')
                ->first();

            return ['orders' => $row->orders, 'total' => (float) $row->total];
        }

        if ($kind === 'top_products') {
            return DB::table('transaction_sell_lines as sl')
                ->join('transactions as t', 't.id', '=', 'sl.transaction_id')
                ->join('products as p', 'p.id', '=', 'sl.product_id')
                ->where('t.business_id', $business_id)
                ->where('t.type', 'sell')
                ->groupBy('p.name')
                ->selectRaw('p.name, SUM(sl.quantity) as qty')
                ->orderByDesc('qty')
                ->limit(5)
                ->get();
        }

        return DB::table('products as p')
            ->leftJoin('variation_location_details as vld', 'vld.product_id', '=', 'p.id')
            ->where('p.business_id', $business_id)
            ->groupBy('p.id', 'p.name', 'p.alert_quantity')
            ->havingRaw('COALESCE(SUM(vld.qty_available),0) <= COALESCE(p.alert_quantity, 5)')
            ->selectRaw('p.name, COALESCE(SUM(vld.qty_available),0) as stock')
            ->limit(5)
            ->get();
    }

    public function toggle(Request $request)
    {
        $request->validate(['kind' => 'required']);

        $widget = DashboardWidget::where('business_id', $this->businessId())
            ->where('kind', $request->kind)
            ->first();

        if ($widget) {
            $widget->is_active = ! $widget->is_active;
            $widget->save();
        }

        return back();
    }
}

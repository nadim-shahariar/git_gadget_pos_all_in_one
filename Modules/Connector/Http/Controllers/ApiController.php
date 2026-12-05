<?php

namespace Modules\Connector\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    protected function businessId(Request $request)
    {
        return (int) $request->attributes->get('connector_business_id');
    }

    public function products(Request $request)
    {
        $business_id = $this->businessId($request);

        $rows = DB::table('variations')
            ->join('products', 'products.id', '=', 'variations.product_id')
            ->leftJoin('variation_location_details as vld', 'vld.variation_id', '=', 'variations.id')
            ->where('products.business_id', $business_id)
            ->select(
                'products.id as product_id',
                'products.name',
                'products.sku',
                'variations.id as variation_id',
                'variations.sub_sku',
                'variations.default_sell_price as price',
                DB::raw('COALESCE(SUM(vld.qty_available), 0) as stock')
            )
            ->groupBy('variations.id', 'products.id', 'products.name', 'products.sku', 'variations.sub_sku', 'variations.default_sell_price')
            ->limit(500)
            ->get();

        return response()->json(['data' => $rows]);
    }

    public function customers(Request $request)
    {
        $business_id = $this->businessId($request);

        $rows = DB::table('contacts')
            ->where('business_id', $business_id)
            ->where('type', 'customer')
            ->select('id', 'name', 'mobile', 'email', 'credit_limit', 'balance')
            ->limit(500)
            ->get();

        return response()->json(['data' => $rows]);
    }

    public function sales(Request $request)
    {
        $business_id = $this->businessId($request);

        $rows = DB::table('transactions')
            ->leftJoin('contacts', 'contacts.id', '=', 'transactions.contact_id')
            ->where('transactions.business_id', $business_id)
            ->where('transactions.type', 'sell')
            ->orderByDesc('transactions.transaction_date')
            ->select(
                'transactions.id',
                'transactions.invoice_no',
                'transactions.transaction_date',
                'transactions.final_total',
                'transactions.payment_status',
                'contacts.name as customer'
            )
            ->limit(200)
            ->get();

        return response()->json(['data' => $rows]);
    }
}

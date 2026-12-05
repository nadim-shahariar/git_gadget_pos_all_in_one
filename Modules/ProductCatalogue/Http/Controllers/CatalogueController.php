<?php

namespace Modules\ProductCatalogue\Http\Controllers;

use App\Business;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\ProductCatalogue\Entities\CatalogueLink;

class CatalogueController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $links = CatalogueLink::where('business_id', $this->businessId())->orderByDesc('id')->get();

        return view('productcatalogue::index', compact('links'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|max:191']);

        CatalogueLink::create([
            'business_id' => $this->businessId(),
            'title' => $request->title,
            'token' => Str::random(32),
            'is_active' => 1,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Catalogue link created.']);
    }

    public function destroy($id)
    {
        CatalogueLink::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Link revoked.']);
    }

    public function show($token)
    {
        $link = CatalogueLink::where('token', $token)->where('is_active', 1)->firstOrFail();
        $business = Business::findOrFail($link->business_id);

        $products = DB::table('variations')
            ->join('products', 'products.id', '=', 'variations.product_id')
            ->leftJoin('variation_location_details as vld', 'vld.variation_id', '=', 'variations.id')
            ->where('products.business_id', $link->business_id)
            ->where('products.is_inactive', 0)
            ->select(
                'products.name',
                'products.sku',
                'variations.default_sell_price as price',
                DB::raw('COALESCE(SUM(vld.qty_available), 0) as stock')
            )
            ->groupBy('variations.id', 'products.name', 'products.sku', 'variations.default_sell_price')
            ->orderBy('products.name')
            ->get();

        return view('productcatalogue::public', compact('link', 'business', 'products'));
    }
}

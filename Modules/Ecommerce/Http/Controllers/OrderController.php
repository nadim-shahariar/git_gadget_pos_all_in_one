<?php

namespace Modules\Ecommerce\Http\Controllers;

use App\Business;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Ecommerce\Entities\Order;
use Modules\Ecommerce\Entities\ShopLink;

class OrderController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $links = ShopLink::where('business_id', $this->businessId())->orderByDesc('id')->get();
        $orders = Order::where('business_id', $this->businessId())->orderByDesc('id')->get();

        return view('ecommerce::index', compact('links', 'orders'));
    }

    public function storeLink(Request $request)
    {
        $request->validate(['title' => 'required|max:191']);

        ShopLink::create([
            'business_id' => $this->businessId(),
            'title' => $request->title,
            'token' => Str::random(32),
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Shop link created.']);
    }

    protected function products($business_id)
    {
        return DB::table('variations')
            ->join('products', 'products.id', '=', 'variations.product_id')
            ->leftJoin('variation_location_details as vld', 'vld.variation_id', '=', 'variations.id')
            ->where('products.business_id', $business_id)
            ->where('products.is_inactive', 0)
            ->select('products.name', 'variations.id as variation_id', 'variations.default_sell_price as price',
                DB::raw('COALESCE(SUM(vld.qty_available),0) as stock'))
            ->groupBy('variations.id', 'products.name', 'variations.default_sell_price')
            ->orderBy('products.name')
            ->get();
    }

    public function shop($token)
    {
        $link = ShopLink::where('token', $token)->firstOrFail();
        $business = Business::findOrFail($link->business_id);
        $products = $this->products($link->business_id);

        return view('ecommerce::shop', compact('link', 'business', 'products'));
    }

    public function placeOrder(Request $request, $token)
    {
        $link = ShopLink::where('token', $token)->firstOrFail();

        $request->validate([
            'customer_name' => 'required|max:191',
            'mobile' => 'required|max:30',
            'variation_id' => 'required|integer',
            'qty' => 'required|numeric|min:0.01',
        ]);

        $product = $this->products($link->business_id)->firstWhere('variation_id', (int) $request->variation_id);

        if (! $product) {
            return back()->with('status', ['success' => 0, 'msg' => 'That product is no longer listed.']);
        }

        $count = Order::where('business_id', $link->business_id)->count() + 1;

        Order::create([
            'business_id' => $link->business_id,
            'order_no' => 'WEB-'.str_pad($count, 4, '0', STR_PAD_LEFT),
            'customer_name' => $request->customer_name,
            'mobile' => $request->mobile,
            'address' => $request->address,
            'product_name' => $product->name,
            'qty' => $request->qty,
            'total' => round($product->price * $request->qty, 2),
            'status' => 'new',
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Order placed. We will contact you shortly.']);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:new,confirmed,dispatched,completed,cancelled']);

        $order = Order::where('business_id', $this->businessId())->findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('status', ['success' => 1, 'msg' => 'Order updated.']);
    }
}

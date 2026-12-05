<?php

namespace Modules\Superadmin\Http\Controllers;

use App\Business;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Superadmin\Entities\Package;
use Modules\Superadmin\Entities\Subscription;

class SaasController extends Controller
{
    public function index()
    {
        $packages = Package::orderBy('price')->get();

        $subscriptions = Subscription::with('package')->orderByDesc('id')->get();

        $tenants = Business::query()
            ->select('id', 'name', 'created_at')
            ->orderBy('name')
            ->get();

        $active = $subscriptions->where('status', 'active')
            ->filter(function ($sub) {
                return $sub->ends_at && $sub->ends_at->isFuture();
            })->count();

        $mrr = $subscriptions->where('status', 'active')->sum(function ($sub) {
            $days = $sub->package ? max((int) $sub->package->duration_days, 1) : 30;

            return $sub->package ? ((float) $sub->package->price) * 30 / $days : 0;
        });

        return view('superadmin::index', compact('packages', 'subscriptions', 'tenants', 'active', 'mrr'));
    }

    public function storePackage(Request $request)
    {
        $request->validate([
            'name' => 'required|max:191',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1|max:3650',
        ]);

        Package::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'max_locations' => $request->max_locations ?: 1,
            'features' => $request->features,
            'is_active' => 1,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Package created.']);
    }

    public function destroyPackage($id)
    {
        Package::where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Package removed.']);
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'business_id' => 'required|integer',
            'package_id' => 'required|integer',
        ]);

        $package = Package::findOrFail($request->package_id);
        Business::findOrFail($request->business_id);

        $start = now()->startOfDay();

        // Extend an existing active subscription instead of double billing.
        $existing = Subscription::where('business_id', $request->business_id)
            ->where('status', 'active')
            ->where('ends_at', '>=', $start->toDateString())
            ->first();

        if ($existing) {
            $existing->package_id = $package->id;
            $existing->ends_at = Carbon::parse($existing->ends_at)->addDays((int) $package->duration_days);
            $existing->save();
        } else {
            Subscription::create([
                'business_id' => $request->business_id,
                'package_id' => $package->id,
                'starts_at' => $start->toDateString(),
                'ends_at' => $start->copy()->addDays((int) $package->duration_days)->toDateString(),
                'status' => 'active',
            ]);
        }

        return back()->with('status', ['success' => 1, 'msg' => 'Subscription saved.']);
    }

    public function cancel($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->status = 'cancelled';
        $subscription->save();

        return back()->with('status', ['success' => 1, 'msg' => 'Subscription cancelled.']);
    }
}

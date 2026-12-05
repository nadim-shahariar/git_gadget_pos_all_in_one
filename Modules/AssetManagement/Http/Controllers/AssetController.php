<?php

namespace Modules\AssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AssetManagement\Entities\Asset;

class AssetController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $assets = Asset::where('business_id', $this->businessId())->orderByDesc('id')->get();

        $totalValue = $assets->where('status', '!=', 'disposed')->sum('purchase_cost');
        $statuses = Asset::statuses();

        return view('asset-management::index', compact('assets', 'totalValue', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:191',
            'purchase_cost' => 'nullable|numeric|min:0',
        ]);

        Asset::create([
            'business_id' => $this->businessId(),
            'name' => $request->name,
            'code' => $request->code,
            'category' => $request->category,
            'location' => $request->location,
            'purchase_date' => $request->purchase_date ?: now()->toDateString(),
            'purchase_cost' => $request->purchase_cost ?: 0,
            'status' => 'active',
            'note' => $request->note,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Asset added.']);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:active,maintenance,disposed']);

        $asset = Asset::where('business_id', $this->businessId())->findOrFail($id);
        $asset->status = $request->status;
        $asset->save();

        return back()->with('status', ['success' => 1, 'msg' => 'Asset updated.']);
    }

    public function destroy($id)
    {
        Asset::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Asset removed.']);
    }
}

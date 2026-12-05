<?php

namespace Modules\Manufacturing\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Manufacturing\Entities\ManufacturingOrder;
use Modules\Manufacturing\Entities\ManufacturingRecipe;

class ManufacturingController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $business_id = $this->businessId();

        $recipes = ManufacturingRecipe::where('business_id', $business_id)->orderBy('output_name')->get();
        $orders = ManufacturingOrder::with('recipe')->where('business_id', $business_id)->orderByDesc('id')->get();

        return view('manufacturing::index', compact('recipes', 'orders'));
    }

    public function storeRecipe(Request $request)
    {
        $request->validate([
            'output_name' => 'required|max:191',
            'output_qty' => 'required|numeric|min:0.01',
        ]);

        ManufacturingRecipe::create([
            'business_id' => $this->businessId(),
            'output_name' => $request->output_name,
            'output_qty' => $request->output_qty,
            'ingredients' => $request->ingredients,
            'note' => $request->note,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Recipe saved.']);
    }

    public function destroyRecipe($id)
    {
        ManufacturingRecipe::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Recipe removed.']);
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'recipe_id' => 'required|integer',
            'qty' => 'required|numeric|min:0.01',
        ]);

        $recipe = ManufacturingRecipe::where('business_id', $this->businessId())->findOrFail($request->recipe_id);

        ManufacturingOrder::create([
            'business_id' => $this->businessId(),
            'recipe_id' => $recipe->id,
            'qty' => $request->qty,
            'status' => 'planned',
            'note' => $request->note,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Production order created.']);
    }

    public function advanceOrder($id)
    {
        $order = ManufacturingOrder::where('business_id', $this->businessId())->findOrFail($id);

        $order->status = ManufacturingOrder::nextStatus($order->status);

        if ($order->status === 'completed' && ! $order->completed_at) {
            $order->completed_at = now();
        }

        $order->save();

        return back()->with('status', ['success' => 1, 'msg' => 'Order moved to '.str_replace('_', ' ', $order->status).'.']);
    }
}

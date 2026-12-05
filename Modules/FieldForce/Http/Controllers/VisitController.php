<?php

namespace Modules\FieldForce\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FieldForce\Entities\Rep;
use Modules\FieldForce\Entities\Visit;

class VisitController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $reps = Rep::where('business_id', $this->businessId())->orderBy('name')->get();
        $visits = Visit::with('rep')->where('business_id', $this->businessId())->orderByDesc('visit_date')->limit(50)->get();

        return view('fieldforce::index', compact('reps', 'visits'));
    }

    public function storeRep(Request $request)
    {
        $request->validate(['name' => 'required|max:191']);

        Rep::create([
            'business_id' => $this->businessId(),
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Rep added.']);
    }

    public function storeVisit(Request $request)
    {
        $request->validate([
            'rep_id' => 'required|integer',
            'customer_name' => 'required|max:191',
            'visit_date' => 'required|date',
        ]);

        Rep::where('business_id', $this->businessId())->findOrFail($request->rep_id);

        Visit::create([
            'business_id' => $this->businessId(),
            'rep_id' => $request->rep_id,
            'customer_name' => $request->customer_name,
            'visit_date' => $request->visit_date,
            'outcome' => $request->outcome ?: 'interested',
            'note' => $request->note,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Visit logged.']);
    }
}

<?php

namespace Modules\Crm\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Crm\Entities\CrmLead;

class CrmController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $business_id = $this->businessId();

        $leads = CrmLead::where('business_id', $business_id)->orderByDesc('id')->get();

        $pipeline = [];
        foreach (CrmLead::statuses() as $key => $label) {
            $pipeline[$key] = [
                'label' => $label,
                'count' => $leads->where('status', $key)->count(),
                'value' => $leads->where('status', $key)->sum('value'),
            ];
        }

        $statuses = CrmLead::statuses();

        return view('crm::index', compact('leads', 'pipeline', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:191',
            'mobile' => 'nullable|max:30',
            'email' => 'nullable|email|max:191',
            'value' => 'nullable|numeric|min:0',
        ]);

        CrmLead::create([
            'business_id' => $this->businessId(),
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'source' => $request->source,
            'status' => 'new',
            'value' => $request->value ?: 0,
            'follow_up_date' => $request->follow_up_date ?: null,
            'note' => $request->note,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Lead added.']);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,qualified,won,lost',
        ]);

        $lead = CrmLead::where('business_id', $this->businessId())->findOrFail($id);
        $lead->status = $request->status;
        $lead->save();

        return back()->with('status', ['success' => 1, 'msg' => 'Lead updated.']);
    }

    public function destroy($id)
    {
        CrmLead::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Lead removed.']);
    }
}

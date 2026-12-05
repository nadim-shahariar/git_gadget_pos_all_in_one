<?php

namespace Modules\Gym\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Gym\Entities\GymMember;
use Modules\Gym\Entities\GymPlan;

class GymController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $business_id = $this->businessId();

        $plans = GymPlan::where('business_id', $business_id)->orderBy('name')->get();

        $members = GymMember::with('plan')
            ->where('business_id', $business_id)
            ->orderByDesc('id')
            ->get();

        $active = $members->where('status', 'active')->count();

        $expiring = $members->filter(function ($member) {
            return $member->expiry_date
                && Carbon::parse($member->expiry_date)->between(now()->startOfDay(), now()->addDays(7)->endOfDay());
        })->count();

        $monthly = $members->where('status', 'active')->sum('amount_paid');

        return view('gym::index', compact('plans', 'members', 'active', 'expiring', 'monthly'));
    }

    public function storePlan(Request $request)
    {
        $request->validate([
            'name' => 'required|max:191',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1|max:3650',
        ]);

        GymPlan::create([
            'business_id' => $this->businessId(),
            'name' => $request->name,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'note' => $request->note,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Plan added.']);
    }

    public function destroyPlan($id)
    {
        GymPlan::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Plan removed.']);
    }

    public function storeMember(Request $request)
    {
        $request->validate([
            'name' => 'required|max:191',
            'mobile' => 'nullable|max:30',
            'gym_plan_id' => 'required|integer',
        ]);

        $plan = GymPlan::where('business_id', $this->businessId())->findOrFail($request->gym_plan_id);
        $start = $request->start_date ? Carbon::parse($request->start_date) : now();

        GymMember::create([
            'business_id' => $this->businessId(),
            'name' => $request->name,
            'mobile' => $request->mobile,
            'gym_plan_id' => $plan->id,
            'start_date' => $start->toDateString(),
            'expiry_date' => $start->copy()->addDays((int) $plan->duration_days)->toDateString(),
            'amount_paid' => $request->amount_paid !== null && $request->amount_paid !== ''
                ? $request->amount_paid
                : $plan->price,
            'status' => 'active',
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Member added.']);
    }

    public function renewMember($id)
    {
        $member = GymMember::where('business_id', $this->businessId())->with('plan')->findOrFail($id);

        if ($member->plan) {
            $base = $member->expiry_date && $member->expiry_date->isFuture()
                ? $member->expiry_date
                : now()->startOfDay();

            $member->expiry_date = $base->copy()->addDays((int) $member->plan->duration_days);
            $member->amount_paid = (float) $member->amount_paid + (float) $member->plan->price;
        }

        $member->status = 'active';
        $member->save();

        return back()->with('status', ['success' => 1, 'msg' => 'Membership renewed.']);
    }

    public function destroyMember($id)
    {
        GymMember::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Member removed.']);
    }
}

<?php

namespace Modules\Repair\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Repair\Entities\RepairJob;

class RepairController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $business_id = $this->businessId();

        $jobs = RepairJob::where('business_id', $business_id)
            ->orderByDesc('id')
            ->get();

        $stats = [
            'pending' => $jobs->where('status', 'pending')->count(),
            'in_progress' => $jobs->where('status', 'in_progress')->count(),
            'ready' => $jobs->where('status', 'completed')->count(),
            'delivered' => $jobs->where('status', 'delivered')->count(),
        ];

        $statuses = RepairJob::statuses();

        return view('repair::index', compact('jobs', 'stats', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|max:191',
            'device' => 'required|max:191',
            'mobile' => 'nullable|max:30',
            'estimated_cost' => 'nullable|numeric|min:0',
        ]);

        $business_id = $this->businessId();
        $count = RepairJob::where('business_id', $business_id)->count() + 1;

        RepairJob::create([
            'business_id' => $business_id,
            'job_no' => 'RJ-'.str_pad($count, 4, '0', STR_PAD_LEFT),
            'customer_name' => $request->customer_name,
            'mobile' => $request->mobile,
            'device' => $request->device,
            'brand' => $request->brand,
            'model' => $request->model,
            'serial_no' => $request->serial_no,
            'problem' => $request->problem,
            'status' => 'pending',
            'estimated_cost' => $request->estimated_cost ?: 0,
            'received_date' => now()->toDateString(),
            'note' => $request->note,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Repair job created.']);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,delivered,cancelled',
        ]);

        $job = RepairJob::where('business_id', $this->businessId())->findOrFail($id);
        $job->status = $request->status;

        if ($request->filled('final_cost')) {
            $job->final_cost = $request->final_cost;
        }

        if (in_array($request->status, ['delivered', 'completed']) && ! $job->delivery_date) {
            $job->delivery_date = now()->toDateString();
        }

        $job->save();

        return back()->with('status', ['success' => 1, 'msg' => 'Job updated.']);
    }

    public function destroy($id)
    {
        RepairJob::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Job removed.']);
    }
}

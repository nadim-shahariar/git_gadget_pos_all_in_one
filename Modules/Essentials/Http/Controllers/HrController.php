<?php

namespace Modules\Essentials\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Essentials\Entities\Attendance;
use Modules\Essentials\Entities\Employee;

class HrController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $business_id = $this->businessId();
        $today = now()->toDateString();

        $employees = Employee::where('business_id', $business_id)->orderBy('name')->get();

        $attendance = Attendance::where('business_id', $business_id)
            ->whereDate('attendance_date', $today)
            ->get()
            ->keyBy('employee_id');

        $stats = [
            'present' => $attendance->where('status', 'present')->count(),
            'absent' => $attendance->where('status', 'absent')->count(),
            'late' => $attendance->where('status', 'late')->count(),
            'leave' => $attendance->where('status', 'leave')->count(),
        ];

        $monthlyPayroll = $employees->where('is_active', 1)->sum('salary');

        return view('essentials::index', compact('employees', 'attendance', 'stats', 'monthlyPayroll', 'today'));
    }

    public function storeEmployee(Request $request)
    {
        $request->validate([
            'name' => 'required|max:191',
            'salary' => 'nullable|numeric|min:0',
        ]);

        Employee::create([
            'business_id' => $this->businessId(),
            'name' => $request->name,
            'designation' => $request->designation,
            'phone' => $request->phone,
            'join_date' => $request->join_date ?: now()->toDateString(),
            'salary' => $request->salary ?: 0,
            'is_active' => 1,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Employee added.']);
    }

    public function destroyEmployee($id)
    {
        Employee::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Employee removed.']);
    }

    public function markAttendance(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer',
            'status' => 'required|in:present,absent,late,leave',
        ]);

        Employee::where('business_id', $this->businessId())->findOrFail($request->employee_id);

        Attendance::updateOrCreate(
            [
                'employee_id' => $request->employee_id,
                'attendance_date' => now()->toDateString(),
            ],
            [
                'business_id' => $this->businessId(),
                'status' => $request->status,
                'note' => $request->note,
            ]
        );

        return back()->with('status', ['success' => 1, 'msg' => 'Attendance saved for today.']);
    }
}

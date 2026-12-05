<?php

namespace Modules\Spreadsheet\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Spreadsheet\Entities\Sheet;

class SheetController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $sheets = Sheet::where('business_id', $this->businessId())->orderByDesc('id')->get();

        return view('spreadsheet::index', compact('sheets'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|max:191']);

        $sheet = Sheet::create([
            'business_id' => $this->businessId(),
            'name' => $request->name,
            'data' => json_encode([]),
            'created_by' => optional(auth()->user())->id,
        ]);

        return redirect()->route('sheets.edit', $sheet->id);
    }

    public function edit($id)
    {
        $sheet = Sheet::where('business_id', $this->businessId())->findOrFail($id);

        return view('spreadsheet::edit', compact('sheet'));
    }

    public function save(Request $request, $id)
    {
        $sheet = Sheet::where('business_id', $this->businessId())->findOrFail($id);

        $sheet->data = json_encode($request->input('cells', []));
        $sheet->save();

        return back()->with('status', ['success' => 1, 'msg' => 'Sheet saved.']);
    }

    public function destroy($id)
    {
        Sheet::where('business_id', $this->businessId())->where('id', $id)->delete();

        return redirect()->route('sheets.index')->with('status', ['success' => 1, 'msg' => 'Sheet deleted.']);
    }
}

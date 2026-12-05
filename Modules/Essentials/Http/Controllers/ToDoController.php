<?php

namespace Modules\Essentials\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Essentials\Entities\Todo;

class ToDoController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function create()
    {
        $todos = Todo::where('business_id', $this->businessId())->orderByDesc('id')->get();

        return view('essentials::todo', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|max:191']);

        Todo::create([
            'business_id' => $this->businessId(),
            'title' => $request->title,
            'due_date' => $request->due_date ?: null,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'To-do added.']);
    }

    public function toggle($id)
    {
        $todo = Todo::where('business_id', $this->businessId())->findOrFail($id);
        $todo->is_done = ! $todo->is_done;
        $todo->save();

        return back();
    }
}

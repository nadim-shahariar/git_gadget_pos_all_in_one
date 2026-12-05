<?php

namespace Modules\Cms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Modules\Cms\Entities\Page;

class PageController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $pages = Page::where('business_id', $this->businessId())->orderByDesc('id')->get();

        return view('cms::index', compact('pages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:191',
            'body' => 'required',
        ]);

        Page::create([
            'business_id' => $this->businessId(),
            'title' => $request->title,
            'slug' => Str::slug($request->title).'-'.Str::lower(Str::random(5)),
            'body' => $request->body,
            'is_published' => $request->has('is_published') ? 1 : 0,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Page saved.']);
    }

    public function destroy($id)
    {
        Page::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Page deleted.']);
    }

    public function show($slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', 1)->firstOrFail();

        return view('cms::public', compact('page'));
    }
}

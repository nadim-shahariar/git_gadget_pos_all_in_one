<?php

namespace App\Http\Controllers;

use App\BusinessCategory;
use App\Services\DemoService;
use Illuminate\Support\Facades\Auth;

class DemoController extends Controller
{
    protected $demo;

    public function __construct(DemoService $demo)
    {
        $this->demo = $demo;
    }

    /**
     * Landing page: every business category, one click to a running demo.
     */
    public function index()
    {
        abort_unless(config('demo.enabled'), 404);

        $groups = $this->demo->groupedCategories();

        return view('demo.index', compact('groups'));
    }

    /**
     * Creates (once) a demo shop for the category and logs in as its owner.
     */
    public function enter($slug)
    {
        abort_unless(config('demo.enabled'), 404);

        $category = BusinessCategory::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        $user = $this->demo->ensureShop($category);

        Auth::login($user);

        return redirect('/home')->with('status', [
            'success' => 1,
            'msg' => 'You are exploring the '.$category->name.' demo.',
        ]);
    }
}

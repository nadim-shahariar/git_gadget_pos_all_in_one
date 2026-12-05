<?php

namespace Modules\Connector\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Modules\Connector\Entities\ConnectorToken;

class TokenController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $tokens = ConnectorToken::where('business_id', $this->businessId())->orderByDesc('id')->get();

        return view('connector::index', compact('tokens'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|max:191']);

        ConnectorToken::create([
            'business_id' => $this->businessId(),
            'name' => $request->name,
            'token' => Str::random(48),
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Token created.']);
    }

    public function destroy($id)
    {
        ConnectorToken::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Token revoked.']);
    }
}

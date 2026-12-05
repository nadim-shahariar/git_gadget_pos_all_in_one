<?php

namespace Modules\InboxReport\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\InboxReport\Entities\InboxItem;

class InboxController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $items = InboxItem::where('business_id', $this->businessId())->orderByDesc('id')->limit(100)->get();

        return view('inboxreport::index', [
            'items' => $items,
            'unread' => $items->where('is_read', 0)->count(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|max:191',
            'body' => 'nullable',
        ]);

        InboxItem::create([
            'business_id' => $this->businessId(),
            'subject' => $request->subject,
            'body' => $request->body,
            'source' => 'manual',
            'is_read' => 0,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Message saved to the inbox.']);
    }

    public function markRead($id)
    {
        $item = InboxItem::where('business_id', $this->businessId())->findOrFail($id);
        $item->is_read = 1;
        $item->save();

        return back();
    }

    public function destroy($id)
    {
        InboxItem::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Message removed.']);
    }
}

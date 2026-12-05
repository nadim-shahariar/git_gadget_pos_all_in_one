<?php

namespace Modules\Hms\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Hms\Entities\Booking;
use Modules\Hms\Entities\Room;

class HotelController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $business_id = $this->businessId();

        $rooms = Room::where('business_id', $business_id)->orderBy('room_no')->get();
        $bookings = Booking::with('room')->where('business_id', $business_id)->orderByDesc('id')->limit(50)->get();

        $stats = [
            'available' => $rooms->where('status', 'available')->count(),
            'occupied' => $rooms->where('status', 'occupied')->count(),
            'arrivals' => $bookings->where('status', 'booked')->filter(function ($b) {
                return $b->check_in->isToday() || $b->check_in->isPast();
            })->count(),
        ];

        $revenue = $bookings->whereIn('status', ['checked_in', 'checked_out'])->sum('total');

        return view('hms::index', compact('rooms', 'bookings', 'stats', 'revenue'));
    }

    public function storeRoom(Request $request)
    {
        $request->validate([
            'room_no' => 'required|max:50',
            'rate' => 'required|numeric|min:0',
        ]);

        Room::create([
            'business_id' => $this->businessId(),
            'room_no' => $request->room_no,
            'room_type' => $request->room_type,
            'rate' => $request->rate,
            'status' => 'available',
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Room added.']);
    }

    public function setRoomStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:available,occupied,maintenance']);

        $room = Room::where('business_id', $this->businessId())->findOrFail($id);
        $room->status = $request->status;
        $room->save();

        return back()->with('status', ['success' => 1, 'msg' => 'Room updated.']);
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'guest_name' => 'required|max:191',
            'room_id' => 'required|integer',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        $room = Room::where('business_id', $this->businessId())->findOrFail($request->room_id);

        $nights = max(1, Carbon::parse($request->check_in)->diffInDays(Carbon::parse($request->check_out)));
        $count = Booking::where('business_id', $this->businessId())->count() + 1;

        Booking::create([
            'business_id' => $this->businessId(),
            'booking_no' => 'BK-'.str_pad($count, 4, '0', STR_PAD_LEFT),
            'guest_name' => $request->guest_name,
            'mobile' => $request->mobile,
            'room_id' => $room->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'nights' => $nights,
            'total' => round($room->rate * $nights, 2),
            'status' => 'booked',
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Booking created.']);
    }

    public function advanceBooking($id)
    {
        $booking = Booking::where('business_id', $this->businessId())->findOrFail($id);

        $booking->status = Booking::nextStatus($booking->status);
        $booking->save();

        $room = Room::find($booking->room_id);
        if ($room) {
            $room->status = $booking->status === 'checked_in' ? 'occupied' : 'available';
            $room->save();
        }

        return back()->with('status', ['success' => 1, 'msg' => 'Booking is now '.str_replace('_', ' ', $booking->status).'.']);
    }
}

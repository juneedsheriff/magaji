<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\BookedRoom;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    public function allBookings()
    {
        $pageTitle = 'Booking History';
        $bookings  = Booking::where('user_id', auth()->id())->orderBy('id', 'DESC')->searchable(['booking_number'])->orderBy('id', 'DESC')->paginate(getPaginate());
        return view('Template::user.booking.all', compact('pageTitle', 'bookings'));
    }

    public function bookingRequestList()
    {
        $pageTitle = "All Booking Request";
        $bookingRequests = BookingRequest::where('user_id', auth()->id())
        ->with('roomBookingRequest.roomType')
        ->withCount(['roomBookingRequest as total_rooms' => function($q1){
            $q1->whereHas('roomType', function($q2){
                $q2->where('room_suite', Status::ROOM);
            });
        }, 'roomBookingRequest as total_suites' => function($q3){
            $q3->whereHas('roomType', function($q4) {
                $q4->where('room_suite', Status::SUITE);
            });
        }])
        ->orderBy('id', 'DESC')
        ->paginate(getPaginate());
        return view('Template::user.booking.request', compact('bookingRequests', 'pageTitle'));
    }

    public function cancelBookingRequest($id)
    {
        $bookingRequest = BookingRequest::initial()->where('user_id', auth()->id())->where('id', $id)->first();
        foreach ($bookingRequest->roomBookingRequest as $room) {
            $room->delete();
        }
        $bookingRequest->delete();
        $notify[] = ['success', 'Booking request canceled successfully'];
        return back()->withNotify($notify);
    }

    public function bookingDetails($booking_number)
    {
        $user = auth()->user();
        $booking = Booking::where('booking_number', $booking_number)->where('user_id', $user->id)->with([
            'bookedRooms',
            'bookedRooms.room:id,room_type_id,room_number',
            'bookedRooms.room.roomType:id,name',
            'usedPremiumService.room',
            'usedPremiumService.premiumService',
            'payments'
        ])->first();


        if (blank($booking)) {
            abort(404);
        }

        $pageTitle = 'Booking Details';

        return view('Template::user.booking.details', compact('pageTitle', 'booking'));
    }

    public function payment($id)
    {
        $booking = Booking::findOrFail($id);
        if ($booking->user_id != auth()->id()) {
            abort(404);
        }
        session()->put('amount', getAmount($booking->total_amount - $booking->paid_amount));
        session()->put('booking_id', $booking->id);
        return to_route('user.deposit.index');
    }

    public function payAtCheckin()
    {
        $bookingId = session('booking_id');
        session()->forget(['booking_id', 'amount']);
        $notify[] = ['success', 'You have chosen to pay at check-in. You can pay when you arrive.'];
        if ($bookingId) {
            return to_route('booking.successful', encrypt($bookingId))->withNotify($notify);
        }
        return to_route('user.booking.all')->withNotify($notify);
    }

    public function cancelBooking(Request $request, $id)
    {
        $booking = Booking::active()->where('user_id', auth()->id())->findOrFail($id);
        $bookedRooms = BookedRoom::active()->where('booking_id', $booking->id);

        $booking->cancellation_fee += (clone $bookedRooms)->sum('cancellation_fee');
        $booking->booking_fare -= (clone $bookedRooms)->sum('fare');
        $booking->tax_charge -= (clone $bookedRooms)->sum('tax_charge');
        $booking->status = Status::BOOKING_CANCELED;
        $booking->save();

        $roomIds = $booking->bookedRooms()->pluck('room_id')->toArray();
        $rooms = Room::whereIn('id', $roomIds)->get()->pluck('room_number')->toArray();
        $bookedRooms->update(['status' => Status::ROOM_CANCELED]);

        $guest = $booking->guest;
        $user = $booking->user;
        notify($user ?? $guest, 'BOOKING_CANCELED', [
            'booking_number' => $booking->booking_number,
            'rooms' => implode(', ', $rooms),
            'check_in' => Carbon::parse($booking->bookedRooms->first()->booked_for)->format('d M, Y'),
            'check_out' => Carbon::parse($booking->bookedRooms->last()->booked_for)->format('d M, Y')
        ]);

        $booking->createActionHistory('cancel_booking');

        $notify[] = ['success', 'Booking canceled successfully'];
        return back()->withNotify($notify);
    }
}

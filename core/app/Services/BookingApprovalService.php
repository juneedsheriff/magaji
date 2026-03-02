<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Room;
use App\Models\Booking;
use App\Constants\Status;
use App\Models\BookedRoom; 
use App\Models\AppliedCoupon;
use App\Models\BookingRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingApprovalService
{
    /**
     * Build room array by auto-assigning available rooms for the booking request.
     * Returns null if not enough rooms are available for any date.
     */
    public static function buildAutoAssignedRoomArray(BookingRequest $bookingRequest): ?array
    {
        $bookingRequest->load('roomBookingRequest.roomType');
        $roomArray = [];

        foreach ($bookingRequest->roomBookingRequest as $roomBookingReq) {
            $startDate = Carbon::parse($roomBookingReq->check_in)->startOfDay();
            $endDate   = Carbon::parse($roomBookingReq->check_out)->startOfDay();

            while ($startDate < $endDate) {
                $currentDate = $startDate->format('Y-m-d');
                $availableRoomIds = self::getAvailableRoomIds($roomBookingReq->room_type_id, $currentDate, $roomBookingReq->quantity);

                if (count($availableRoomIds) < $roomBookingReq->quantity) {
                    return null;
                }

                foreach (array_slice($availableRoomIds, 0, $roomBookingReq->quantity) as $roomId) {
                    $roomArray[] = [
                        'id'         => $roomId,
                        'date'       => $currentDate,
                        'type_id'    => $roomBookingReq->room_type_id,
                        'unit_fare'  => $roomBookingReq->unit_fare,
                    ];
                }
                $startDate->addDay();
            }
        }

        return $roomArray;
    }

    /**
     * Get available room IDs for a room type on a given date (not already booked).
     */
    protected static function getAvailableRoomIds(int $roomTypeId, string $date, int $limit): array
    {
        $bookedRoomIds = BookedRoom::active()
            ->whereDate('booked_for', $date)
            ->pluck('room_id')
            ->toArray();

        return Room::active()
            ->where('room_type_id', $roomTypeId)
            ->whereNotIn('id', $bookedRoomIds)
            ->orderBy('room_number')
            ->limit($limit)
            ->pluck('id')
            ->toArray();
    }

    /**
     * Approve a booking request by creating the booking and assigned rooms.
     * Deletes the booking request and room booking requests after success.
     */
    public static function approveRequest(BookingRequest $bookingRequest, array $roomArray, float $paidAmount = 0): Booking
    {
        $bookingRequest->load('user', 'guest', 'roomBookingRequest');
        self::validateRoomArray($roomArray, $bookingRequest);

        $user  = $bookingRequest->user;
        $guest = $bookingRequest->guest;

        return DB::transaction(function () use ($bookingRequest, $roomArray, $paidAmount, $user, $guest) {
            $booking                 = new Booking();
            $booking->booking_number = getTrx();
            $booking->user_id        = $user->id ?? 0;
            $booking->guest_id       = $guest->id ?? null;
            $booking->check_in       = $bookingRequest->check_in;
            $booking->check_out      = $bookingRequest->check_out;
            $booking->paid_amount    = $paidAmount;
            $booking->booking_info   = $bookingRequest->booking_info;
            $booking->total_adult    = $bookingRequest->total_adult;
            $booking->total_child    = $bookingRequest->total_child;
            $booking->coupon_id      = $bookingRequest->coupon_id;
            $booking->coupon_amount  = $bookingRequest->coupon_amount;
            $booking->tax_charge     = $bookingRequest->tax_charge;
            $booking->booking_fare   = $bookingRequest->total_amount;
            $booking->status         = Status::BOOKING_ACTIVE;
            $booking->save();

            $booking->createActionHistory('approve_booking_request');

            if ($paidAmount > 0) {
                $booking->createPaymentLog($paidAmount, 'RECEIVED');
            }

            $bookingRoom  = [];
            $roomIds      = [];

            foreach ($roomArray as $key => $room) {
                $roomId    = $room['id'];
                $fare      = $room['unit_fare'];
                $bookedFor = Carbon::parse($room['date'])->format('Y-m-d');
                $roomModel = Room::with('roomType')->find($roomId);
                $taxCharge = $fare * $bookingRequest->taxPercentage() / 100;

                $bookingRoom[$key] = [
                    'booking_id'       => $booking->id,
                    'room_type_id'     => $roomModel->room_type_id,
                    'room_id'          => $roomId,
                    'booked_for'       => $bookedFor,
                    'fare'             => $fare,
                    'tax_charge'       => $taxCharge,
                    'cancellation_fee' => $roomModel->roomType->cancellation_fee,
                    'status'           => Status::ROOM_ACTIVE,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
                $roomIds[] = $roomId;
            }

            BookedRoom::insert($bookingRoom);

            if ($bookingRequest->coupon_amount > 0 && $bookingRequest->coupon_id) {
                $appliedCoupon              = new AppliedCoupon();
                $appliedCoupon->user_id     = $user->id ?? 0;
                $appliedCoupon->coupon_id   = $bookingRequest->coupon_id;
                $appliedCoupon->booking_id  = $booking->id;
                $appliedCoupon->amount      = $bookingRequest->coupon_amount;
                $appliedCoupon->save();
            }

            foreach ($bookingRequest->roomBookingRequest as $roomBookReq) {
                $roomBookReq->delete();
            }
            $bookingRequest->delete();

            $roomNumbers = Room::whereIn('id', $roomIds)->pluck('room_number')->toArray();
            $rooms       = implode(', ', $roomNumbers);

            notify($user ?? $guest, 'ROOM_BOOKED', [
                'booking_number' => $booking->booking_number,
                'amount'         => showAmount($booking->total_amount ?? $booking->booking_fare + $booking->tax_charge, currencyFormat: false),
                'paid_amount'    => showAmount($booking->paid_amount, currencyFormat: false),
                'rooms'          => $rooms,
                'check_in'       => Carbon::parse($booking->check_in)->format('d M, Y'),
                'check_out'      => Carbon::parse($booking->check_out)->format('d M, Y'),
            ]);

            return $booking;
        });
    }

    /**
     * Validate that the room array matches the booking request (same dates and quantities).
     */
    protected static function validateRoomArray(array $roomArray, BookingRequest $bookingRequest): void
    {
        $dateWiseRoomTypes = [];
        foreach ($roomArray as $reqRoom) {
            $room = Room::with('roomType')->active()->where('id', $reqRoom['id'])->first();
            if (!$room) {
                throw ValidationException::withMessages(['error' => 'Invalid room selected']);
            }
            $alreadyBooked = BookedRoom::whereDate('booked_for', $reqRoom['date'])->where('room_id', $room->id)->exists();
            if ($alreadyBooked) {
                throw ValidationException::withMessages(['error' => $room->roomType->name . ' ' . $room->room_number . ' is already booked.']);
            }
            $date = Carbon::parse($reqRoom['date'])->format('Y-m-d');
            if (!isset($dateWiseRoomTypes[$date][$reqRoom['type_id']])) {
                $dateWiseRoomTypes[$date][$reqRoom['type_id']] = 0;
            }
            $dateWiseRoomTypes[$date][$reqRoom['type_id']]++;
        }

        foreach ($bookingRequest->roomBookingRequest as $roomBookingReq) {
            $startDate = Carbon::parse($roomBookingReq->check_in)->startOfDay();
            $endDate   = Carbon::parse($roomBookingReq->check_out)->startOfDay();
            while ($startDate < $endDate) {
                $currentDate = $startDate->format('Y-m-d');
                $count       = $dateWiseRoomTypes[$currentDate][$roomBookingReq->room_type_id] ?? 0;
                if ($count != $roomBookingReq->quantity) {
                    throw ValidationException::withMessages(['error' => 'Room quantity not matched with requested quantity']);
                }
                $startDate->addDay();
            }
        }
    }
}

<table class="table table--responsive--lg">
    <thead>
        <tr>
            <th>@lang('Booking No.')</th>
            <th>@lang('Check In') - @lang('Check Out')</th>
            <th>@lang('Total Amount')</th>
            <th>@if (isset($showRefundableAmount) && $showRefundableAmount) @lang('Refundable amount') @else @lang('Due') @endif</th>
            <th>@lang('Status')</th>
            <th>@lang('Action')</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($bookings as $booking)
            <tr>
                <td>#{{ $booking->booking_number }}</td>
                <td>{{ showDateTime($booking->check_in, 'd M, Y') }} - {{ showDateTime($booking->check_out, 'd M, Y') }}</td>
                <td>{{ showAmount($booking->total_amount) }}</td>

                @php
                    $due = $booking->total_amount - $booking->paid_amount;
                    $due = $due > 0 ? $due : 0;
                    if (isset($showRefundableAmount) && $showRefundableAmount) {
                        $refundable = $booking->paid_amount - ($booking->booking_fare + $booking->tax_charge + $booking->service_cost + $booking->extra_charge + $booking->cancellation_fee - $booking->extra_charge_subtracted);
                        $refundable = $refundable > 0 ? $refundable : 0;
                    }
                @endphp

                <td>
                    @if (isset($showRefundableAmount) && $showRefundableAmount)
                        <span class="text--success">{{ showAmount($refundable) }}</span>
                    @else
                        <span class="@if ($due) text--danger @else text--success @endif">
                            {{ showAmount($due) }}
                        </span>
                    @endif
                </td>

                <td>@php echo $booking->statusBadge; @endphp</td>

                <td>
                    <div class="d-flex justify-content-end flex-wrap align-items-center gap-2">
                        @if ($booking->status != Status::BOOKING_CANCELED)
                            @if ($due > 0 && (!isset($showPayNow) || $showPayNow))
                                <a class="btn btn--sm btn-outline--info" href="{{ route('user.booking.payment', $booking->id) }}">
                                    <i class="las la-wallet"></i> @lang('Pay Now')
                                </a>
                            @endif
                            <button type="button" class="btn btn--sm btn-outline--danger confirmationBtn" data-action="{{ route('user.booking.cancel', $booking->id) }}" data-question="@lang('Are you sure you want to cancel this booking?')">
                                    <i class="las la-times-circle"></i> @lang('Cancel')
                                </button>
                        @endif
                        <a class="btn btn--sm btn-outline--base" href="{{ route('user.booking.details', $booking->booking_number) }}">
                            <i class="las la-desktop"></i> @lang('Details')
                        </a>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

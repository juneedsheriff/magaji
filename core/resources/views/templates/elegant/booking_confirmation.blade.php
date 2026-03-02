@extends('Template::layouts.frontend')
@section('content')
    @php
        $content = getContent('confirmation_page.content', true);
        $contactContent = getContent('contact_us.content', true);
    @endphp
    <div class="confirmation-section mb-120">
        <div class="container">
            <div class="row justify-content-center gy-4">
                <div class="col-lg-8">
                    <div class="confirmation-container">
                        <div class="confirmation-container__shape">
                            <img src="{{ getImage($activeTemplateTrue . 'images/shapes/con-1.png') }}" alt="">
                        </div>
                        <div class="confirmation-container__wrapper">
                            <div class="confirmation-container__top">
                                <span class="confirmation-container__top-icon"> <i class="las la-check"></i> </span>
                                <div class="confirmation-container__top-content">
                                    <h3 class="confirmation-container__top-title">@lang('Congratulations')</h3>
                                    <h6 class="confirmation-container__top-text">@lang('Your booking is confirmed')</h6>
                                    <p class="confirmation-container__top-text mt-2">@lang('Booking number'): <strong>{{ $booking->booking_number }}</strong></p>
                                    <!-- @php
                                        $totalDue = getAmount(($booking->booking_fare + $booking->tax_charge) - $booking->paid_amount);
                                    @endphp
                                    @if($totalDue > 0)
                                        <div class="payment-now-box mt-4 p-4 rounded bg--base bg-opacity-10 border border--base">
                                            <h6 class="mb-2">@lang('Amount due'): <strong>{{ showAmount($totalDue) }}</strong></h6>
                                            @auth
                                                @if($booking->user_id == auth()->id())
                                                    <a href="{{ route('user.booking.payment', $booking->id) }}" class="btn btn--base btn-lg mt-2">
                                                        <i class="las la-wallet me-1"></i> @lang('Pay Now')
                                                    </a>
                                                @else
                                                    <p class="text--small mb-0 mt-2">@lang('You can pay at the property or from your') <a href="{{ route('user.booking.all') }}">@lang('booking history')</a> @lang('after logging in.')</p>
                                                @endif
                                            @else
                                                <p class="text--small mb-0 mt-2">@lang('You can pay at the property, or') <a href="{{ route('user.login') }}">@lang('log in')</a> @lang('to pay online.')</p>
                                            @endauth
                                        </div>
                                    @endif -->
                                </div>
                            </div>
                            <div class="contact-info">
                                <div class="contact-info__item">
                                    <span class="contact-info__icon"> <i class="las la-map-marker"></i> </span>
                                    <p class="contact-info__text">{{ __($contactContent?->data_values?->address) }}</p>
                                </div>
                                <div class="contact-info__item">
                                    <span class="contact-info__icon"> <i class="las la-phone"></i> </span>
                                    <p class="contact-info__text"> <a href="tel:{{ $contactContent?->data_values?->contact_number }}" class="link">{{ $contactContent?->data_values?->contact_number }}</a> </p>
                                </div>
                                <div class="contact-info__item">
                                    <span class="contact-info__icon"> <i class="las la-map-marker"></i> </span>
                                    <p class="contact-info__text"> <a href="mailto:{{ $contactContent?->data_values?->email_address }}" class="link">{{ $contactContent?->data_values?->email_address }}</a> </p>
                                </div>
                            </div>
                            <div class="confirmation-container__body">
                                <div class="confirmation-container__content">
                                    <div class="confirmation-details">
                                        <h6 class="confirmation-details__title">@lang('Booking Details')</h6>
                                        <ul class="info-list">
                                            <li class="info-list__item">
                                                <span class="info-list__text">@lang('Check In')</span>
                                                <span class="info-list__text">{{ showDateTime($booking->check_in, 'F d, Y') }}</span>
                                            </li>
                                            <li class="info-list__item">
                                                <span class="info-list__text">@lang('Check Out')</span>
                                                <span class="info-list__text">{{ showDateTime($booking->check_out, 'F d, Y') }}</span>
                                            </li>
                                            <li class="info-list__item">
                                                <span class="info-list__text">@lang('Arrival')</span>
                                                <span class="info-list__text">{{ isset($booking->booking_info->arrival) ? showDateTime($booking->booking_info->arrival, 'H:i A') : '--' }}</span>
                                            </li>
                                            <li class="info-list__item">
                                                <span class="info-list__text">@lang('Departure')</span>
                                                <span class="info-list__text">{{ isset($booking->booking_info->departure) ? showDateTime($booking->booking_info->departure, 'H:i A') : '--' }}</span>
                                            </li>
                                            <li class="info-list__item">
                                                <span class="info-list__text">@lang('Guests')</span>
                                                <span class="info-list__text">{{ $booking->total_adult . ' ' . str()->plural('adult', $booking->total_adult) }} @if($booking->total_child > 0) @lang('and') {{ $booking->total_child . ' ' . str()->plural('child', $booking->total_child) }}</span> @endif
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="confirmation-details">
                                        <h6 class="confirmation-details__title">@lang('Booked By')</h6>
                                        <ul class="info-list">
                                            <li class="info-list__item">
                                                <span class="info-list__text">{{ __($booking->booking_info->name ?? '') }}</span>
                                                <span class="info-list__text"> @lang('Date:') {{ showDateTime($booking->created_at, 'F d, Y') }} </span>
                                            </li>
                                            <li class="info-list__item">
                                                <span class="info-list__text"> {{ $booking->booking_info->email ?? '' }} </span>
                                                <span class="info-list__text"> @lang('Status:') @lang('Confirmed') </span>
                                            </li>
                                            @if(isset($booking->booking_info->mobile))
                                            <li class="info-list__item">
                                                <span class="info-list__text"> +{{ $booking->booking_info->mobile }} </span>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                <div class="confirmation-container__thumb">
                                    <img src="{{ frontendImage('confirmation_page', $content?->data_values?->image ?? '', '   ') }}" alt="">
                                    <h3 class="thumb-title"> {{ __($content?->data_values?->heading ?? 'Thank you') }} </h3>
                                </div>
                            </div>
                        </div>
                        <div class="confirmation-container__bottom">
                            <h6 class="mb-0">{{ __($content?->data_values?->advise ?? 'We look forward to welcoming you.') }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="addon-sidebar">
                        <div class="addon-sidebar__top">
                            <h6 class="title">@lang('Your Booking Summary')</h6>
                            <h6 class="text">@lang('Booking number'): {{ $booking->booking_number }}</h6>
                        </div>
                        <p class="addon-sidebar__amount">
                            @lang('Total:') {{ showAmount($booking->booking_fare + $booking->tax_charge) }}
                        </p>
                        <p class="addon-sidebar__vat">@lang('Including taxes and fees')</p>
                        @foreach($booking->bookedRooms->groupBy('room_type_id') as $roomTypeId => $bookedRooms)
                             @php
                                $first = $bookedRooms->first();
                                $typeTotal = $bookedRooms->sum('fare');
                            @endphp
                            <div class="sidebar-item">
                                <ul class="amount-list">
                                    <li class="amount-list__item">
                                        <div>
                                            <p class="amount-list__title text--base">{{ $first->room && $first->room->roomType ? $first->room->roomType->name : '' }}</p>
                                            <p class="amount-list__number">{{ $bookedRooms->count() }} @lang('night(s)')</p>
                                        </div>
                                        <span class="amount-list__price">{{ showAmount($typeTotal) }}</span>
                                    </li>
                                </ul>
                            </div>
                        @endforeach
                        <div class="sidebar-item">
                            <ul class="amount-list">
                                <li class="amount-list__item">
                                    <div>
                                        <p class="amount-list__title">@lang('Tax')</p>
                                    </div>
                                    <span class="amount-list__price"> {{ showAmount($booking->tax_charge) }} </span>
                                </li>
                            </ul>
                        </div>
                        <div class="addon-sidebar__bottom">
                            <div class="addon-sidebar__total">
                                <div>
                                    <p class="addon-sidebar__amount">@lang('Total:')</p>
                                    <p class="addon-sidebar__vat">@lang('Including taxes and fees')</p>
                                </div>
                                <p class="addon-sidebar__total-amount">{{ showAmount($booking->booking_fare + $booking->tax_charge) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('Template::sections.offer_section_two')
@endsection

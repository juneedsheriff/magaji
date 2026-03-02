@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="container ">
        <div class="row">
            <div class="col-lg-12">
                @if(isset($booking) && $booking)
                    <div class="mb-4">
                        <h4 class="mb-3">@lang('Pay for your booking')</h4>
                        <p class="text-muted mb-0">@lang('Booking number'): <strong>{{ $booking->booking_number }}</strong> &nbsp;|&nbsp; @lang('Amount due'): <strong>{{ showAmount(($booking->booking_fare + $booking->tax_charge) - $booking->paid_amount) }}</strong></p>
                    </div>
                @endif
                @php
                    $payAtCheckinFee = (isset($booking) && $booking) ? (float)(gs('pay_at_checkin_fee') ?? 200) : 0;
                @endphp
                <form action="{{ route('user.deposit.insert') }}" method="post" class="deposit-form disableSubmission" data-pay-at-checkin-fee="{{ $payAtCheckinFee }}">
                    @csrf
                    <input type="hidden" name="currency">
                    <div class="gateway-card">
                        <div class="row justify-content-center gy-sm-4 gy-4">
                            <div class="col-lg-6">
                                <div class="payment-system-list is-scrollable gateway-option-list">
                                    @if(isset($booking) && $booking)
                                        <label for="gateway-pay-at-checkin" class="payment-item payment-item--pay-at-checkin gateway-option">
                                            <div class="payment-item__info">
                                                <span class="payment-item__check"></span>
                                                <span class="payment-item__name">@lang('Pay at check-in') / @lang('Cash')</span>
                                            </div>
                                            <div class="payment-item__thumb">
                                                <span class="payment-item__thumb-img d-inline-flex align-items-center justify-content-center bg--base bg-opacity-10 rounded p-2"><i class="las la-door-open fs-3 text--base"></i></span>
                                            </div>
                                            <input id="gateway-pay-at-checkin" class="gateway-input payment-item__radio" type="radio" name="gateway" value="pay_at_checkin" hidden data-is-pay-at-checkin="1">
                                        </label>
                                    @endif
                                    @foreach ($gatewayCurrency as $data)
                                        <label for="{{ titleToKey($data->name) }}" class="payment-item @if ($loop->index > 4) d-none @endif gateway-option">
                                            <div class="payment-item__info">
                                                <span class="payment-item__check"></span>
                                                <span class="payment-item__name">{{ __($data->name) }}</span>
                                            </div>
                                            <div class="payment-item__thumb">
                                                <img class="payment-item__thumb-img" src="{{ getImage(getFilePath('gateway') . '/' . $data->method->image) }}" alt="@lang('payment-thumb')">
                                            </div>
                                            <input class="payment-item__radio gateway-input" id="{{ titleToKey($data->name) }}" hidden  data-gateway='@json($data)' type="radio" name="gateway" value="{{ $data->method_code }}" @checked(old('gateway', $loop->first) == $data->method_code) data-min-amount="{{ showAmount($data->min_amount) }}" data-max-amount="{{ showAmount($data->max_amount) }}">
                                        </label>
                                    @endforeach
                                    @if ($gatewayCurrency->count() > 4)
                                        <button type="button" class="payment-item__btn more-gateway-option">
                                            <p class="payment-item__btn-text">@lang('Show All Payment Options')</p>
                                            <span class="payment-item__btn__icon"><i class="fas fa-chevron-down"></i></span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="payment-system-list p-3 gap-2or">
                                    <div class="deposit-info">
                                        <div class="deposit-info__title">
                                            <p class="text mb-0">@lang('Amount')</p>
                                        </div>
                                        <div class="deposit-info__input">
                                            <p class="text mb-0 font-weight-bold"><span class="base-amount">{{ number_format((float) (old('amount', session()->get('amount')) ?? 0), 2) }}</span> {{ __(gs('cur_text')) }}</p>
                                        </div>
                                    </div>
                                   
                                    <input type="hidden" class="amount" name="amount" value="{{ old('amount', session()->get('amount')) }}">
                                    <hr>
                                    <!-- <div class="deposit-info">
                                        <div class="deposit-info__title">
                                            <p class="text has-icon"> @lang('Limit')
                                                <span></span>
                                            </p>
                                        </div>
                                        <div class="deposit-info__input">
                                            <p class="text"><span class="gateway-limit">@lang('0.00')</span>
                                            </p>
                                        </div>
                                    </div> -->
                                    <div class="deposit-info processing-fee-row">
                                        <div class="deposit-info__title">
                                            <p class="text has-icon">@lang('Processing Charge')
                                                <span data-bs-toggle="tooltip" title="@lang('Processing charge for payment gateways')" class="proccessing-fee-info"><i class="las la-info-circle"></i> </span>
                                            </p>
                                        </div>
                                        <div class="deposit-info__input">
                                            <p class="text"><span class="processing-fee">@lang('0.00')</span>
                                                {{ __(gs('cur_text')) }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="deposit-info pay-at-checkin-fee-row d-none">
                                        <div class="deposit-info__title">
                                            <p class="text mb-0">@lang('Pay at check-in') / @lang('Cash') @lang('fee')</p>
                                        </div>
                                        <div class="deposit-info__input">
                                            <p class="text mb-0"><span class="pay-at-checkin-fee-amount">0</span> {{ __(gs('cur_text')) }}</p>
                                        </div>
                                    </div>

                                    <div class="deposit-info total-amount pt-3">
                                        <div class="deposit-info__title">
                                            <p class="text">@lang('Total')</p>
                                        </div>
                                        <div class="deposit-info__input">
                                            <p class="text"><span class="final-amount">@lang('0.00')</span>
                                                {{ __(gs('cur_text')) }}</p>
                                        </div>
                                    </div>

                                    <div class="deposit-info gateway-conversion d-none total-amount pt-2">
                                        <div class="deposit-info__title">
                                            <p class="text">@lang('Conversion')
                                            </p>
                                        </div>
                                        <div class="deposit-info__input">
                                            <p class="text"></p>
                                        </div>
                                    </div>
                                    <div class="deposit-info conversion-currency d-none total-amount pt-2">
                                        <div class="deposit-info__title">
                                            <p class="text">
                                                @lang('In') <span class="gateway-currency"></span>
                                            </p>
                                        </div>
                                        <div class="deposit-info__input">
                                            <p class="text">
                                                <span class="in-currency"></span>
                                            </p>

                                        </div>
                                    </div>
                                    <div class="d-none crypto-message mb-3">
                                        @lang('Conversion with') <span class="gateway-currency"></span> @lang('and final value will Show on next step')
                                    </div>
                                    <button type="submit" class="btn btn--lg btn--base w-100 deposit-submit-btn" disabled data-text-confirm-booking="@lang('Confirm Booking')" data-text-confirm-payment="@lang('Confirm Payment')">
                                        @lang('Confirm Payment')
                                    </button>
                                    <div class="info-text">
                                        <span><i class="las la-info-circle"></i> @lang('Ensuring payment safely through our secure payment process with world-class payment options.')</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        "use strict";
        (function($) {

            var amount = parseFloat($('.amount').val() || 0);
            var gateway, minAmount, maxAmount;


            $('.amount').on('input', function(e) {
                amount = parseFloat($(this).val());
                if (!amount) {
                    amount = 0;
                }
                calculation();
            });

            var payAtCheckinUrl = @json(isset($booking) && $booking ? route('user.booking.pay.at.checkin') : null);
            var $submitBtn = $('.deposit-submit-btn');
            var textConfirmBooking = $submitBtn.data('text-confirm-booking') || 'Confirm booking';
            var textConfirmPayment = $submitBtn.data('text-confirm-payment') || 'Confirm Payment';

            $('.gateway-input').on('change', function(e) {
                gatewayChange();
            });

            $('.deposit-form').on('submit', function(e) {
                if ($('.gateway-input:checked').val() === 'pay_at_checkin' && payAtCheckinUrl) {
                    e.preventDefault();
                    window.location.href = payAtCheckinUrl;
                    return false;
                }
            });

            function gatewayChange() {
                let gatewayElement = $('.gateway-input:checked');
                let methodCode = gatewayElement.val();

                if (methodCode === 'pay_at_checkin') {
                    var fee = parseFloat($('.deposit-form').data('pay-at-checkin-fee')) || 0;
                    amount = parseFloat($('.amount').val() || 0);
                    $('.processing-fee-row').addClass('d-none');
                    $('.pay-at-checkin-fee-row').removeClass('d-none');
                    $('.base-amount').text(amount.toFixed(2));
                    $('.pay-at-checkin-fee-amount').text(fee.toFixed(2));
                    $('.final-amount').text((amount + fee).toFixed(2));
                    $('.processing-fee').text('0.00');
                    $submitBtn.text(textConfirmBooking).removeAttr('disabled');
                    return;
                }

                $('.processing-fee-row').removeClass('d-none');
                $('.pay-at-checkin-fee-row').addClass('d-none');
                gateway = gatewayElement.data('gateway');
                minAmount = gatewayElement.data('min-amount');
                maxAmount = gatewayElement.data('max-amount');
                if (!gateway) return;

                $submitBtn.text(textConfirmPayment);
                let processingFeeInfo =
                    `${parseFloat(gateway.percent_charge).toFixed(2)}% with ${parseFloat(gateway.fixed_charge).toFixed(2)} {{ __(gs('cur_text')) }} charge for payment gateway processing fees`
                $(".proccessing-fee-info").attr("data-bs-original-title", processingFeeInfo);
                calculation();
            }

            gatewayChange();

            $(".more-gateway-option").on("click", function(e) {
                let paymentList = $(".gateway-option-list");
                paymentList.find(".gateway-option").removeClass("d-none");
                $(this).addClass('d-none');
                paymentList.animate({
                    scrollTop: (paymentList.height() - 60)
                }, 'slow');
            });

            function calculation() {
                if (!gateway) return;
                $(".gateway-limit").text(minAmount + " - " + maxAmount);

                let percentCharge = 0;
                let fixedCharge = 0;
                let totalPercentCharge = 0;

                if (amount) {
                    percentCharge = parseFloat(gateway.percent_charge);
                    fixedCharge = parseFloat(gateway.fixed_charge);
                    totalPercentCharge = parseFloat(amount / 100 * percentCharge);
                }

                let totalCharge = parseFloat(totalPercentCharge + fixedCharge);
                let totalAmount = parseFloat((amount || 0) + totalPercentCharge + fixedCharge);

                $(".base-amount").text((amount || 0).toFixed(2));
                $(".final-amount").text(totalAmount.toFixed(2));
                $(".processing-fee").text(totalCharge.toFixed(2));
                $("input[name=currency]").val(gateway.currency);
                $(".gateway-currency").text(gateway.currency);

                if (amount < Number(gateway.min_amount) || amount > Number(gateway.max_amount)) {
                    $(".deposit-form button[type=submit]").attr('disabled', true);
                } else {
                    $(".deposit-form button[type=submit]").removeAttr('disabled');
                }

                if (gateway.currency != "{{ gs('cur_text') }}" && gateway.method.crypto != 1) {
                    $('.deposit-form').addClass('adjust-height')

                    $(".gateway-conversion, .conversion-currency").removeClass('d-none');
                    $(".gateway-conversion").find('.deposit-info__input .text').html(
                        `1 {{ __(gs('cur_text')) }} = <span class="rate">${parseFloat(gateway.rate).toFixed(2)}</span>  <span class="method_currency">${gateway.currency}</span>`
                    );
                    $('.in-currency').text(parseFloat(totalAmount * gateway.rate).toFixed(gateway.method.crypto == 1 ? 8 : 2))
                } else {
                    $(".gateway-conversion, .conversion-currency").addClass('d-none');
                    $('.deposit-form').removeClass('adjust-height')
                }

                if (gateway.method.crypto == 1) {
                    $('.crypto-message').removeClass('d-none');
                } else {
                    $('.crypto-message').addClass('d-none');
                }
            }

            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
            $('.gateway-input').change();
        })(jQuery);
    </script>
@endpush

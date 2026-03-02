<div class="col-sm-6 col-lg-4 col-xl-3">
    <div class="featured-room-card">
        <a href="{{ route('room.type.details', $roomType->slug) }}" class="featured-room-card__thumb">
            <img src="{{ getImage(getFilePath('roomTypeImage') . '/thumb_' . ($roomType->main_image ?? ''), getFileSize('roomTypeImage')) }}" alt="{{ __($roomType->name) }}">
        </a>
        <div class="featured-room-card__body">
            <h4 class="featured-room-card__title">
                <a href="{{ route('room.type.details', $roomType->slug) }}">{{ __($roomType->name) }}</a>
            </h4>
            <p class="featured-room-card__desc">
                @php echo strLimit(strip_tags($roomType->description ?? ''), 120) @endphp
            </p>
            <div class="featured-room-card__price">
                @if ($roomType->checkOffer())
                    <span class="old-price"><del>{{ showAmount($roomType->fare) }}</del></span>
                    <span>{{ showAmount($roomType->roomFare()) }}</span>
                @else
                    <span>{{ showAmount($roomType->roomFare()) }}</span>
                @endif
                <span class="per-night">/ @lang('night')</span>
            </div>
            <div class="featured-room-card__actions">
                <a href="{{ route('room.type.details', $roomType->slug) }}" class="btn btn--base btn-book">
                    @lang('Book')
                </a>
                <a href="{{ route('room.type.details', $roomType->slug) }}" class="btn btn-outline--base btn-details">
                    @lang('View details')
                </a>
            </div>
        </div>
    </div>
</div>

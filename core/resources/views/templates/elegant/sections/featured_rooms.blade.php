@php
    $content = getContent('featured_rooms.content', true);
    $allFeatureRoomType = App\Models\RoomType::active()->featured();
    $featureRoomType = (clone $allFeatureRoomType)->get();
    $roomFeatureRoomType = (clone $allFeatureRoomType)->room()->get();
    $suiteFeatureRoomType = (clone $allFeatureRoomType)->suite()->get();
@endphp

<div class="featured-rooms-section mb-60 mt-120">
    <div class="container">
        <div class="row align-items-end gy-4 mb-4">
            <div class="col-lg-7">
                <div class="section-heading style-left">
                    <h2 class="section-heading__title mb-2">{{ __($content?->data_values?->heading) }}</h2>
                    <p class="section-heading__desc mb-0">{{ __($content?->data_values?->subheading) }}</p>
                </div>
            </div>
            <div class="col-lg-5">
                <ul class="featured-rooms-tabs nav nav-pills justify-content-lg-end gap-2" id="featuredRoomTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill px-4 py-2" id="all-tab" data-bs-toggle="tab" data-bs-target="#all-pane" type="button" role="tab" aria-selected="true">@lang('All')</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-4 py-2" id="rooms-tab" data-bs-toggle="tab" data-bs-target="#rooms-pane" type="button" role="tab" aria-selected="false">@lang('Rooms')</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-4 py-2" id="suites-tab" data-bs-toggle="tab" data-bs-target="#suites-pane" type="button" role="tab" aria-selected="false">@lang('Suites')</button>
                    </li>
                    <li class="nav-item ms-lg-2" role="presentation">
                        <a href="{{ route('rooms') }}" class="nav-link btn btn--base rounded-pill px-4 py-2" type="button">
                            @lang('View all') <i class="las la-arrow-right ms-1"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="tab-content pt-2" id="featuredRoomTabContent">
            {{-- All --}}
            <div class="tab-pane fade show active" id="all-pane" role="tabpanel" aria-labelledby="all-tab">
                <div class="row g-4">
                    @forelse ($featureRoomType as $roomType)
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
                                        <a href="{{ route('room.type.details', $roomType->slug) }}" class="btn btn--base btn-book">@lang('Book')</a>
                                        <a href="{{ route('room.type.details', $roomType->slug) }}" class="btn btn-outline--base btn-details">@lang('View details')</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">@lang('No featured rooms at the moment.')</div>
                    @endforelse
                </div>
            </div>
            {{-- Rooms --}}
            <div class="tab-pane fade" id="rooms-pane" role="tabpanel" aria-labelledby="rooms-tab">
                <div class="row g-4">
                    @forelse ($roomFeatureRoomType as $roomType)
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
                                        <a href="{{ route('room.type.details', $roomType->slug) }}" class="btn btn--base btn-book">@lang('Book')</a>
                                        <a href="{{ route('room.type.details', $roomType->slug) }}" class="btn btn-outline--base btn-details">@lang('View details')</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">@lang('No featured rooms at the moment.')</div>
                    @endforelse
                </div>
            </div>
            {{-- Suites --}}
            <div class="tab-pane fade" id="suites-pane" role="tabpanel" aria-labelledby="suites-tab">
                <div class="row g-4">
                    @forelse ($suiteFeatureRoomType as $roomType)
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
                                        <a href="{{ route('room.type.details', $roomType->slug) }}" class="btn btn--base btn-book">@lang('Book')</a>
                                        <a href="{{ route('room.type.details', $roomType->slug) }}" class="btn btn-outline--base btn-details">@lang('View details')</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">@lang('No featured suites at the moment.')</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('style')
    <style>
        .featured-rooms-tabs .nav-link {
            color: var(--heading-color, #1a1a1a);
            font-weight: 500;
            border: 1px solid rgba(0,0,0,.1);
            background: #fff;
        }
        .featured-rooms-tabs .nav-link:hover,
        .featured-rooms-tabs .nav-link.active {
            background: var(--base-color, #e8b923);
            color: #fff;
            border-color: var(--base-color, #e8b923);
        }
        .featured-room-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            transition: transform .25s ease, box-shadow .25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .featured-room-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(0,0,0,.12);
        }
        .featured-room-card__thumb {
            position: relative;
            padding-top: 65%;
            overflow: hidden;
            background: #f0f0f0;
        }
        .featured-room-card__thumb img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }
        .featured-room-card:hover .featured-room-card__thumb img {
            transform: scale(1.05);
        }
        .featured-room-card__body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .featured-room-card__title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }
        .featured-room-card__title a {
            color: inherit;
            text-decoration: none;
        }
        .featured-room-card__title a:hover {
            color: var(--base-color, #e8b923);
        }
        .featured-room-card__desc {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .featured-room-card__price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--base-color, #e8b923);
            margin-bottom: 0.25rem;
        }
        .featured-room-card__price .old-price {
            font-size: 0.9rem;
            font-weight: 400;
            color: #999;
        }
        .featured-room-card__price .per-night {
            font-size: 0.8rem;
            font-weight: 500;
            color: #666;
        }
        .featured-room-card__actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(0,0,0,.06);
        }
        .featured-room-card__actions .btn-book {
            flex: 1;
            min-width: 120px;
            font-weight: 600;
            padding: 0.6rem 1rem;
        }
        .featured-room-card__actions .btn-details {
            padding: 0.6rem 1rem;
            font-weight: 500;
        }
    </style>
@endpush

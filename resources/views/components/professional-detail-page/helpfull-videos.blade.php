@php
    // Check globally if any video title exists
    $hasAnyVideoTitle = false;
    foreach (['video2', 'video3', 'video4'] as $videoKey) {
        $titleKey = $videoKey . '_title';
        if (!empty($user->$titleKey)) {
            $hasAnyVideoTitle = true;
            break;
        }
    }
    $titleWrapperClass = $hasAnyVideoTitle ? 'has-any-title' : 'no-title';
@endphp

<div class="tab-content2">
    <div class="custom-banner-slider-container slider-wrapper">
        <button class="slide-prev">&#10094;</button>
        <div class="banner-slider-wrapper">
            <div id="banner-slider-2" class="banner-slider {{ $titleWrapperClass }}">
                @foreach (['video2', 'video3', 'video4'] as $index => $videoKey)
                    @if (!empty($user->$videoKey))
                        @php
                            $titleKey = $videoKey . '_title';
                            $videoTitle = !empty($user->$titleKey) ? $user->$titleKey : '';
                            $videoUrl = $user->$videoKey;
                            $iframe = getIframeOnVideoUrl($videoUrl, false); // Re-enabled
                        @endphp

                        @if (!empty($iframe))
                            <div class="slide" data-video-url="{{ $videoUrl }}" data-video-title="{{ $videoTitle }}">
                                <div class="slide-title">
                                    <h3>{{ $videoTitle }}</h3>
                                </div>
                                <div class="slide-content">
                                    {!! $iframe !!}
                                </div>
                            </div>
                        @endif
                    @endif
                @endforeach
            </div>
        </div>
        <button class="slide-next">&#10095;</button>
    </div>

    <!-- Lightbox -->
    <div class="lightbox-custom">
        <span class="lightbox-close"><span>&times;</span></span>
        <div class="lightbox-content"></div>
    </div>
</div>

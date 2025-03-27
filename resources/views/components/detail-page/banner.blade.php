<div class="custom-banner-slider-container">
    <button class="slide-prev">&#10094;</button>
    <div class="banner-slider-wrapper">
        <div class="banner-slider">
            @if($ad->media_img->count() > 0)
                @foreach ($ad->media_img->sortBy('image_order') as $img)
                    <div class="slide">
                        <img src="{{ media_url($img, true) }}" alt="{{ $ad->title }}">
                        @if ($loop->first && $ad->openhouse_date && \Carbon\Carbon::parse($ad->openhouse_date)->toDateString() >= now()->toDateString())
                            <div class="slider-bottom">
                                <div class="property-type-details">
                                    <img src="{{ asset('assets/img/home-outline.svg') }}" alt="home">
                                    @php
                                        $formattedTime = formateOpenHouseTime($ad->openhouse_time, $ad->openhouse_finish);
                                    @endphp
                                    <div class="open-house">Open House: {{ date("m/d", strtotime($ad->openhouse_date)) }}{{ $formattedTime ? ', ' . $formattedTime : '' }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                    @if ($loop->first && $ad->property_video_url)
                        @php
                            $embeddedUrl = getEmbeddedVideoUrl($ad->property_video_url);
                        @endphp
                        @if ($embeddedUrl)                    
                            <div class="slide">
                                <iframe src="{{ $embeddedUrl }}" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                            </div>
                        @endif
                    @endif
                @endforeach
            @else
                <div class="slide">
                    <img src="{{ asset('uploads/placeholder.png') }}" alt="Image 1">
                </div>
                <div class="slide">
                    <img src="{{ asset('uploads/placeholder.png') }}" alt="Image 1">
                </div>
                <div class="slide">
                    <img src="{{ asset('uploads/placeholder.png') }}" alt="Image 1">
                </div>
            @endif
        </div>
    </div>
    <button class="slide-next">&#10095;</button>
</div>

<!-- Lightbox Popup -->
<div class="lightbox-custom" style="display: none">
    <span class="lightbox-close">&times;</span>
    <div class="lightbox-content"></div>
</div>
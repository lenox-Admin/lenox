<div class="custom-banner-slider-container">
    <button class="slide-prev">&#10094;</button>
    <div class="banner-slider-wrapper">
        <div class="banner-slider">
            <div class="slide"><img src="https://picsum.photos/300/200?random=1" alt="Image 1">
                <div class="slider-bottom">
                    <div class="property-type-details">
                        <div class="open-house">Open House: 2/12, 12-2pm</div>
                    </div>
                </div>
            </div>
            @if ($ad->property_video_url)
                @php
                    $embeddedUrl = getEmbeddedVideoUrl($ad->property_video_url);
                @endphp
                @if ($embeddedUrl)                    
                    <div class="slide">
                        <iframe src="{{ $embeddedUrl }}" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                    </div>
                @endif
            @endif
            @foreach ($ad->media_img->sortBy('image_order') as $img)
                <div class="slide">
                    <img src="{{ media_url($img, true) }}" alt="{{ $ad->title }}">
                </div>
            @endforeach
        </div>
    </div>
    <button class="slide-next">&#10095;</button>
</div>

<!-- Lightbox Popup -->
<div class="lightbox-custom" style="display: none">
    <span class="lightbox-close">&times;</span>
    <div class="lightbox-content"></div>
</div>
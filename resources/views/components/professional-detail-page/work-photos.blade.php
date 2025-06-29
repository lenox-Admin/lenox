<style>
    .slide .property-price .work-photos {
        text-align: left;
        font-size: 50px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
        margin-bottom: 8px;
    }
</style>
<div class="tab-content4">
    <div class="custom-banner-slider-container slider-wrapper">
        <button class="slide-prev">&#10094;</button>
        <div class="banner-slider-wrapper">
            <div id="banner-slider-1" class="banner-slider">
                @foreach ($myWorkPhoto as $key => $media)
                            <div class="slide">
                                <img src="{{ asset('files/' . $media->media_name) }}" alt="Image {{ $key }}">
                                @if(!empty($media->media_title))
                                    <div class="property-price">
                                        <div class="work-photos">{{ $media->media_title }}</div>
                                    </div>
                                @endif
                            </div>
                @endforeach
            </div>
        </div>
        <button class="slide-next">&#10095;</button>
    </div>
    <!-- Lightbox Popup -->
    <div class="lightbox-custom">
        <span class="lightbox-close">&times;</span>
        <div class="lightbox-content">
        </div>
    </div>
</div>
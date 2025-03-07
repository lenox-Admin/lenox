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
                    $property_video_url = $ad->property_video_url;
                    if (strpos($property_video_url, 'youtube') > 0) {
                        preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:(?:watch)?\?(?:.*&)?v(?:i)?=|(?:embed|v|vi|user)\/))([^\?&\"'>]+)/", $property_video_url, $matches);
                        if (!empty($matches[1])) {
                            $property_video_url = "https://www.youtube.com/embed/$matches[1]";
                        }
                    } elseif (strpos($property_video_url, 'vimeo') > 0) {
                        if (preg_match('%^https?:\/\/(?:www\.|player\.)?vimeo.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)(?:$|\/|\?)(?:[?]?.*)$%im', $property_video_url, $regs)) {
                            if (!empty($regs[3])) {
                                $property_video_url = "https://player.vimeo.com/video/$regs[3]";
                            }
                        }
                    }
                @endphp
                <div class="slide">
                    <iframe src="{{ $property_video_url }}" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                </div>
            @endif
            @foreach ($ad->media_img->sortBy('image_order') as $img)
                <div class="slide">
                    <img src="{{ media_url($img, true) }}" alt="{{ $ad->title }}">
                </div>
            @endforeach

            {{-- <div class="slide"><img src="https://picsum.photos/300/200?random=3" alt="Image 3"></div>
            <div class="slide"><video src="https://www.w3schools.com/html/mov_bbb.mp4" controls></video></div>
            <div class="slide"><img src="https://picsum.photos/300/200?random=4" alt="Image 4"></div> --}}
        </div>
    </div>
    <button class="slide-next">&#10095;</button>
</div>

<!-- Lightbox Popup -->
<div class="lightbox-custom" style="display: none">
    <span class="lightbox-close">&times;</span>
    <div class="lightbox-content"></div>
</div>
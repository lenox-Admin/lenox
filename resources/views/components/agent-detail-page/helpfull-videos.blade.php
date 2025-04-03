<div class="tab-content2">
    <div class="custom-banner-slider-container">
        <button class="slide-prev">&#10094;</button>
        <div class="banner-slider-wrapper">
            <div class="banner-slider">
                @foreach (['video2', 'video3', 'video4'] as $index => $videoKey)
                    @if (!empty($user->$videoKey))
                        @php
                            $videoUrl = $user->$videoKey;
                            $iframe = '';
                            $titleKey = $videoKey . '_title';
                            $videoTitle = !empty($user->$titleKey) ? $user->$titleKey : 'Untitled Video';

                            // Check for YouTube
                            if (strpos($videoUrl, 'youtube') !== false || strpos($videoUrl, 'youtu.be') !== false) {
                                preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:(?:watch)?\?(?:.*&)?v(?:i)?=|(?:embed|v|vi|user)\/))([^\?&\"'>]+)/", $videoUrl, $matches);
                                if (!empty($matches[1])) {
                                    $iframe = '<iframe class="embed-responsive-item" width="100%" src="https://www.youtube.com/embed/' . $matches[1] . '" frameborder="0" allowfullscreen></iframe>';
                                }
                            } 
                            // Check for Vimeo
                            elseif (strpos($videoUrl, 'vimeo') !== false) {
                                if (preg_match('%^https?:\/\/(?:www\.|player\.)?vimeo.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)(?:$|\/|\?)(?:[?]?.*)$%im', $videoUrl, $regs)) {
                                    if (!empty($regs[3])) {
                                        $iframe = '<div class="embed-responsive embed-responsive-16by9"><iframe class="embed-responsive-item" src="https://player.vimeo.com/video/' . $regs[3] . '" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe></div>';
                                    }
                                }
                            }
                            // Check for Instagram
                            elseif (strpos($videoUrl, 'instagram.com') !== false) {
                                $iframe = '<blockquote class="instagram-media" data-instgrm-permalink="' . $videoUrl . '" data-instgrm-version="14"></blockquote>';
                            }
                            // Check for TikTok
                            elseif (strpos($videoUrl, 'tiktok.com') !== false) {
                                $iframe = '<blockquote class="tiktok-embed" cite="' . $videoUrl . '" data-video-id="' . basename(parse_url($videoUrl, PHP_URL_PATH)) . '" style="max-width: 605px;min-width: 325px;" > <script async src="https://www.tiktok.com/embed.js"></script></blockquote>';
                            }
                        @endphp

                        @if (!empty($iframe))
                            <div class="slide">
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
    <!-- Lightbox Popup -->
    <div class="lightbox-custom">
        <span class="lightbox-close">&times;</span>

        <div class="lightbox-content">

        </div>

    </div>
</div>
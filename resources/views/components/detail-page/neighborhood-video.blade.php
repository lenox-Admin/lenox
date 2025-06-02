@if ($ad->neighborhood_video_url || $ad->matterport)
    <div class="row">
        @if ($ad->neighborhood_video_url)
            @php
                $embeddedUrl = getIframeOnVideoUrl($ad->neighborhood_video_url);
            @endphp
            @if ($embeddedUrl)
                <div class="col-md-6 col-sm-12 col-xs-12 iframe-video">
                    <h3 class="text-center">Neighborhood Video</h3>
                    {!! $embeddedUrl !!}
                    {{-- <iframe width="100%" height="480" src="{{ $embeddedUrl }}"
                        frameborder="0" allowfullscreen="" allow="xr-spatial-tracking"></iframe> --}}
                </div>
            @endif
        @endif
        @if ($ad->matterport)
            <div class="col-md-6 col-sm-12 col-xs-12">
                <h3 class="text-center">Virtual Tour</h3>
                <iframe width="100%" height="480" src="https://my.matterport.com/show/?m={{ $ad->matterport }}"
                    frameborder="0" allowfullscreen allow="xr-spatial-tracking"></iframe>
            </div>
        @endif
    </div>
@endif
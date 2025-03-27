@php
    $description = trim($ad->description);
@endphp

<div class="row">
    <div class="col-md-12 col-sm-12">
        @if ($ad->complex_name)
            <h3>{{ $ad->complex_name }}</h3>
        @endif
        <div id="read-more-text">{!! $description !!}</div>
        <a href="#" id="readMore" onclick="expandText(event)" style="display: none;">Read more</a>
    </div>
</div>
@php
    $description = trim($ad->description); 
    $shortDescription = Illuminate\Support\Str::limit($description, 700, '');
    $isLongText = strlen($description) > 700;
@endphp

<div class="row">
    <div class="col-md-12 col-sm-12">
        <p id="read-more-text">
            {!! $shortDescription !!}
            @if($isLongText)
                <span id="dots">...</span>
                <span id="moreText" class="hidden">{!! substr($description, 700) !!}</span>
                <a href="#" id="readMore" onclick="expandText(event)">Read more</a>
            @endif
        </p>
    </div>
</div>
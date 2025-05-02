<div class="rating-top">
    @if ($user->averageRating != 0)
        <p>Overall Rating</p>
    @else
        <p>(No ratings yet)</p>
    @endif

    @php
        $rating = floor(($user->averageRating ?? 0) * 2) / 2; // round to nearest 0.5
        $fullStars = floor($rating);
        $halfStar = ($rating - $fullStars) === 0.5;
    @endphp

    <div class="rating-star">
        <div class="star">
        @for ($i = 0; $i < $fullStars; $i++)
            <i class="fa fa-star" aria-hidden="true"></i>
        @endfor

        @if ($halfStar)
            <i class="fa fa-star-half-o" aria-hidden="true"></i>
        @endif
        </div>
        <div class="star-text"><i>{{ number_format($rating, 1) }} out of 5</i></div>
    </div>

    <p class="votes-no"><?php echo $count ?> votes</p>
</div>
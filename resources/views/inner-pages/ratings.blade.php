<style>
.rating-section .rating-top .fa {
    font-size: 38px;
    color: #0DB3C5;
}
</style>
<section class="light-blue-bg mt-100 rating-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>{{ ucwords($user->first_name) }}'s Reviews</h2>
                <?php $count = 0; ?>
                @foreach ($user->ratings as $rate)
                    <?php $count++; ?>
                @endforeach

                <div class="row">
                    @if (Auth::check())
                    @if ($user->ratings->contains('user_id', auth()->user()->id) and $user->ratings->contains('rateable_id', $user->id))
                    <div class="col-md-5">
                        @include('inner-pages.overall_ratings')
                        <div class="white-box">
                            <p>Already Voted</p>
                            <p class="thank-you">Thank You!</p>
                        </div>
                    </div>
                    @elseif($user->id == auth()->user()->id)
                    <div class="col-md-5">
                        @include('inner-pages.overall_ratings')
                        <div class="white-box">
                            <p>You cannot vote for yourself.</p>
                            <p class="thank-you">Thank You!</p>
                        </div>
                    </div>
                    @else
                    <div class="col-md-5">
                        @include('inner-pages.overall_ratings')
                        <div class="white-box">
                            <div class="rating-form">
                                <h3>Leave a review for {{ $user->first_name }}</h3>
                                <form id="ratingForm" action="{{ route('set-rating') }}" method="POST">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="rateable_id" value="{{ $user->id }}" />
                                    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" />
                                    <p>Your rating:</p>
                                    <fieldset class="rating">
                                        <input type="radio" id="star5" name="rating" value="5"><label class="full" for="star5" title="Awesome - 5 stars"></label>
                                        <input type="radio" id="star4half" name="rating" value="4 and a half"><label class="half" for="star4half" title="Pretty good - 4.5 stars"></label>
                                        <input type="radio" id="star4" name="rating" value="4"><label class="full" for="star4" title="Pretty good - 4 stars"></label>
                                        <input type="radio" id="star3half" name="rating" value="3 and a half"><label class="half" for="star3half" title="Meh - 3.5 stars"></label>
                                        <input type="radio" id="star3" name="rating" value="3"><label class="full" for="star3" title="Meh - 3 stars"></label>
                                        <input type="radio" id="star2half" name="rating" value="2 and a half"><label class="half" for="star2half" title="Kinda bad - 2.5 stars"></label>
                                        <input type="radio" id="star2" name="rating" value="2"><label class="full" for="star2" title="Kinda bad - 2 stars"></label>
                                        <input type="radio" id="star1half" name="rating" value="1 and a half"><label class="half" for="star1half" title="Meh - 1.5 stars"></label>
                                        <input type="radio" id="star1" name="rating" value="1"><label class="full" for="star1" title="Sucks big time - 1 star"></label>
                                        <input type="radio" id="starhalf" name="rating" value="half"><label class="half" for="starhalf" title="Sucks big time - 0.5 stars"></label>
                                    </fieldset>
                                    <br>
                                    <p id="ratingError" class="comment" style="color:red; margin-top:5px;"></p> <!-- Error message -->
                                    <p style="margin-top: 10px;" class="comment">
                                        Title
                                    </p>
                                    <input class="form-control" type="text" placeholder="Enter title" name="title">
                                    <p id="titleError" class="comment" style="color:red; margin-top:5px;"></p> <!-- Error message -->
                                    <p class="comment">
                                        Comment (optional):
                                    </p>
                                    <textarea rows="8" name="comment" placeholder="Writer comment" ></textarea>
                                    <input class="btn btn-primary" type="submit" value="Submit">
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    @else
                    <div class="col-md-5">
                        @include('inner-pages.overall_ratings')
                        <div class="white-box">
                            <p>Not logged in.</p>
                            <p>Please <a href="{{ route('login') }}">login</a> to write a review.</p>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-7 left-pane">
                        <div class="votes-list">
                            @php $cnt = 1; @endphp
                            @foreach ($user->ratings->take(3) as $rate)
                                @include('inner-pages.rating_comment')
                            @endforeach
                            @php
                                $ratingsCount = $user->ratings->count();
                            @endphp
                            <div id="ratings-container"></div>
                            @if ($ratingsCount > 3)
                                <a data-offset="3" class="votes-load-more text-center d-block" href="javascript:;" data-user="{{ $user->id }}" id="loadMore">Load More</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#loadMore').on('click', function () {
            let $btn = $(this);
            let offset = $btn.attr('data-offset');
            let userId = $btn.attr('data-user');

            $.ajax({
                url: '/load-more-ratings',
                type: 'GET',
                data: { offset: offset, user_id: userId },
                success: function (response) {
                    $('#ratings-container').append(response.html);

                    if (response.hasMore) {
                        $btn.attr('data-offset', response.nextOffset);
                    } else {
                        $btn.css('visibility', 'hidden');
                    }
                }
            });
        });
    });
</script>
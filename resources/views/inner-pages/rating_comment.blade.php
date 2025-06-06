
@php
$userDetails = null;
$userDetails = \App\Models\User::find($rate->user_id);
@endphp
<div class="votes mb-3">
    @if (!empty($rate->title))
        <h3 class="title-text">{{$rate->title}}</h3>
    @endif
    <div class="rating-top">

        @php
            $rating = floor(($rate->rating ?? 0) * 2) / 2; // round to nearest 0.5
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

        </div>
    </div>
    <div class="text">{{ $rate->comment }}</div>
    @if($userDetails)
        <div class="d-flex align-items-center justify-content-between me-3">
            <div class="profile-section d-flex align-items-center">
                <img src="{{ $userDetails->photo ? asset('uploads/avatar/' . $userDetails->photo) : asset('assets/images/profile-avatar.svg') }}"
                    alt="Profile"
                    class="rounded-circle"
                    width="40"
                    height="40">
                <p class="user-name">{{ $userDetails->name }}</p>
            </div>
            <div class="date-section">
                @php
                $date = $rate->created_at;
                @endphp
                <p>{{ \Carbon\Carbon::parse($date)->format('d F Y') }}</p>
            </div>
        </div>
    @endif
</div>
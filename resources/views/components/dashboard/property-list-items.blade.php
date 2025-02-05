@php
    $dateStart = \Carbon\Carbon::parse($ad->start_date);
    $dateEnd = \Carbon\Carbon::parse($ad->end_date);
    $now = \Carbon\Carbon::now();
    $dayLeft = $dateEnd->diffInDays($now);
    $totalDays = $dateEnd->diffInDays($dateStart);
@endphp
<td>
    <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
        <img src="{{ media_url($ad->feature_img) }}" class="thumb-listing-table w-100" alt="">
    </a>
</td>
<td>
    <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
        <h5 class="blue-text">{{ $ad->title }}</h5>
    </a>
    <p class="grey-text">{{ $ad->category_text }}</p>
</td>
<td>
    <p>
        {{ $ad->street_num }} {{ $ad->street_name }} {{ $ad->street_type }},
        <br>{{ $ad->city_text }}, {{ $ad->state_text }}
        <br>{{ $ad->zipcode }}
    </p>
</td>

<td>{{ $totalDays }}</td>

<td class="text-left blue-text fw-500">
    @if ($ad->price != 0)
        ${{ number_format($ad->price) }}
    @elseif($ad->sqft_price)
        ${{ number_format($ad->sqft_price) }}/SQFT
    @endif
</td>

<td>
    @if ($dayLeft >= 10)
        <span class="fw-500 green-text">{{ $dayLeft }} Days Left</span>
    @elseif ($dayLeft < 10 && $dayLeft > 0)
        <span class="fw-500 yellow-text">{{ $dayLeft }} Days Left</span>
    @else
        <span class="fw-500 red-text">Expired</span>
    @endif
</td>

<td>
    <span class="badge badge-pill status-{{ strtolower($ad->ad_status_badge) }}">{{ $ad->ad_status_badge }}</span>
</td>
<td>
    <div class="d-inline">
        <!-- Action Dropdown -->
        <div class="btn-group">
            <button type="button" class="btn btn-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-right">
                <li><a href="{{ route('single_ad', $ad->slug) }}" target="_blank"><i class="fa fa-eye"></i> View Listing</a></li>
                <li><a href="#"><i class="fa fa-edit"></i> Edit</a></li>
                {{-- <li><a href="{{ route('new-dashboard.property.create', ['step' => 'address', 'ad' => $ad->id]) }}"><i class="fa fa-edit"></i> Edit</a></li> --}}
                <li><a href="#"><i class="fa fa-calendar-plus-o"></i> Add Open House </a></li>
                {{-- <li class="dropdown-submenu">
                    <a href="#" class="submenu-toggle"><i class="fa fa-calendar-plus-o"></i> Add Open House &raquo;</a>
                    <ul class="dropdown-menu submenu">
                        <li>
                            <label for="open-house-date">Select Date & Time:</label>
                            <input type="text" id="open-house-date" class="open-house-date form-control">
                        </li>
                    </ul>
                </li>             --}}
                <li><a href="#"><i class="fa fa-share"></i> Share</a></li>
                <li>
                    <a href="#" class="submenu-toggle"><span class="status-indicator status-active"></span>Change Status</a>
                    <ul class="dropdown-menu submenu" data-url={{ route('new-dashboard.property.change-status', $ad->id) }}>
                        @foreach (\App\Constants::AD_STATUS as $key => $status)
                            <li><a href="#" class="change-status" data-status="{{ $key }}"><span class="status-indicator status-{{ strtolower($status) }}"></span>{{ $status }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="#"><i class="fa fa-bar-chart"></i> View Stats</a></li>
                <li><a href="#" class="deleteAds" data-slug="{{ $ad->slug }}"><i class="fa fa-trash"></i> Delete</a></li>
            </ul>
            
        </div>
    </div>    
</td>    

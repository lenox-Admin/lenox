@php
    use Carbon\Carbon;

    $dateStart = Carbon::parse($ad->start_date)->startOfDay();
    $dateEnd = Carbon::parse($ad->end_date)->startOfDay();
    $now = Carbon::now()->startOfDay();
    $daysInMarket = $dateStart->diffInDays($now) + 1;
    $dayLeft = $dateEnd->isPast() ? 0 : $now->diffInDays($dateEnd);
    $totalDays = $dateStart->diffInDays($dateEnd) + 1;
    $attachedBath = is_numeric($ad->attached_bath) ? $ad->attached_bath : 0;
    $halfBath = is_numeric($ad->half_bath) ? $ad->half_bath : 0;
    $totalBaths = $attachedBath + ($halfBath * 0.5);
    
    // New variables for status handling
    $isActive = $ad->status == 1;
    $isDraft = $ad->status == 0;
    $isDisabled = $ad->status == 3;
    $reactivatable = $dayLeft > 0;
    $isNonReactivatableDisabled = $isDisabled && !$reactivatable;
@endphp

<td>
    <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
        <img src="{{ media_url($ad->feature_img) }}" class="thumb-listing-table w-100" alt="">
    </a>
</td>
<td>
    <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
        <h5 class="blue-text fs-20">{{ $ad->title }}</h5>
    </a>
    <p class="grey-text">{{ $ad->sale_type_text }} For
        {{ in_array($ad->sale_type, ['Commercial_Rental', 'Rental']) ? 'Rent' : 'Sale' }}</p>
</td>
<td>
    <p>
        {{ $ad->street_num }} {{ $ad->street_name }} {{ $ad->street_type }},
        <br>{{ $ad->city_text }}, {{ $ad->state_text }}
        <br>{{ $ad->zipcode }}
    </p>
</td>

<td>{{ $daysInMarket }}</td>

<td class="text-left blue-text fw-500">
    @if ($ad->price != 0)
        ${{ number_format($ad->price) }}
    @elseif($ad->sqft_price)
        ${{ number_format($ad->sqft_price) }}/SQFT
    @endif
</td>

@php
    $displayStatus = $dayLeft < 1 ? 'Disabled' : $ad->ad_status_badge;
@endphp

<td>
    @if ($isActive)
        @if ($dayLeft >= 10)
            <span class="fw-500 green-text">{{ $dayLeft }} Days Left</span>
        @elseif ($dayLeft < 10 && $dayLeft > 0)
            @if ($dayLeft == 1)
                <span class="fw-500 yellow-text">{{ $dayLeft }} Day Left</span><br>
            @else
                <span class="fw-500 yellow-text">{{ $dayLeft }} Days Left</span><br>
            @endif
        @else
            <span class="fw-500 red-text">Expired</span><br>
        @endif
    @endif

    {{-- Show buttons based on status --}}
    @if ($isDisabled && $reactivatable)
        <a href="#" class="reactivate-marketing-btn"
           data-id="{{ $ad->id }}"
           data-action-url="{{ route('new-dashboard.property.reactivate-marketing', $ad->id) }}">
            <span class="badge badge-pill status-disabled">Re-Activate Marketing</span>
        </a>
    @elseif ($isActive)
        <a href="#" class="extend-market-btn" data-toggle="modal" data-target="#extendMarketModal"
           data-action-url="{{ route('new-dashboard.property.extend-marketing', $ad->id) }}"
           data-end-date="{{ $ad->end_date }}">
            <span class="badge badge-pill status-active">Extend Marketing</span>
        </a>

        {{-- <a href="#" class="extend-market-btn" data-toggle="modal" data-target="#extendMarketModal"
            data-action-url="{{ route('new-dashboard.property.extend-marketing', ['ad' => $ad->id]) }}"
            data-end-date="{{ $ad->end_date }}">
            <span class="badge badge-pill status-active">Extend Marketing</span>
        </a> --}}
    @elseif ($isNonReactivatableDisabled)
        <span class="badge badge-pill status-disabled">Expired</span>
    @endif
</td>

<td>
    <span class="badge badge-pill status-{{ strtolower($displayStatus) }}">
        {{ $displayStatus }}
    </span>
</td>

<td>
    <div class="d-inline">
        <!-- Action Dropdown -->
        <div class="btn-group">
            <button type="button" class="btn btn-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
                <i class="fa fa-ellipsis-v"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-right">
                <li><a href="{{ route('single_ad', $ad->slug) }}" target="_blank"><i class="fa fa-eye"></i> View
                        Listing</a></li>
                <li><a href="{{ route('new-dashboard.property.edit', ['step' => 'address', 'ad' => $ad->id]) }}"><i
                            class="fa fa-edit"></i> Edit</a></li>
                <li>
                    <a href="#" class="open-house-btn" data-toggle="modal" data-target="#openHouseModal"
                        data-date="@if ($ad->openhouse_date) {{ \Carbon\Carbon::parse($ad->openhouse_date)->format('Y-m-d') }} @endif"
                        data-start="{{ $ad->openhouse_time }}" data-end="{{ $ad->openhouse_finish }}"
                        data-action-url="{{ route('new-dashboard.property.store-open-house', $ad->id) }}">
                        <i class="fa fa-calendar-plus-o"></i> Add Open House </a>
                </li>
                <li class="share-dropdown">
                    <a href="#" class="btn-link share-button" data-toggle="modal" data-target="#shareModal"
                        data-ad="{{ json_encode([
                            'id' => $ad->id,
                            'image' => media_url($ad->feature_img),
                            'detail_page' => route('single_ad', $ad->slug),
                            'address' => abbreviateAddress($ad->street_num . ' ' . $ad->street_name . ' ' . $ad->street_type_text . "\n" .
                                $ad->city?->city_name . ', ' . $ad->state?->state_name . ' ' . $ad->zipcode),
                            'city' => $ad->city?->city_name,
                            'state' => $ad->state?->state_name,
                            'zip' => $ad->zipcode,
                            'price' => $ad->price,
                            'beds' => $ad->beds,
                            'baths' => (intval($totalBaths) == $totalBaths) ? intval($totalBaths) : $totalBaths,
                            'square_unit_space' => $ad->square_unit_space,
                            'sale_type' => $ad->sale_type,
                            'lot_size' => $ad->lot_size,
                            'lot_size_unit' => $ad->lot_size_unit,
                            'category' => $ad->category,
                            'building_size' => $ad->building_size,
                            'space_available' => $ad->space_available
                        ]) }}"
                        id="{{ $ad->id }}">
                        <i class="fa fa-share"></i> Share
                    </a>
                </li>
                <li>
                    <a href="#" class="submenu-toggle"><span class="status-indicator status-active"></span>Change
                        Status</a>
                    <ul class="dropdown-menu submenu"
                        data-url="{{ route('new-dashboard.property.change-status', $ad->id) }}">
                        @foreach (\App\Constants::AD_STATUS as $key => $status)
                            <li>
                                <a href="#" class="change-status @if($key === 1 && $isNonReactivatableDisabled) require-extension @endif" 
                                   data-status="{{ $key }}" 
                                   @if($key === 1 && $isNonReactivatableDisabled)
                                   data-ad-id="{{ $ad->id }}"
                                   data-end-date="{{ $ad->end_date }}"
                                   @endif>
                                    <span class="status-indicator status-{{ strtolower($status) }}"></span>{{ $status }}
                                </a>
                            </li>
                        @endforeach
                        
                    </ul>
                </li>
                <li><a href="#"><i class="fa fa-bar-chart"></i> View Stats</a></li>
                <li><a href="#" class="deleteAds" data-slug="{{ $ad->slug }}"><i class="fa fa-trash"></i>
                        Delete</a>
                </li>
                <li>
                    @if ($isNonReactivatableDisabled)
                        <a href="#" class="reactivate-extend-btn" data-toggle="modal" data-target="#extendMarketModal"
                            data-action-url="{{ route('new-dashboard.property.extend-marketing', $ad->id) }}"
                            data-end-date="{{ $ad->end_date }}"><img style="height:17px; margin-right:2px;" src="{{ asset('assets/img/reactivate.png') }}" alt="Icon">

                            Reactivate & <br> Extend
                        </a>
                    @endif
                </li>
            </ul>
        </div>
    </div>
</td>

<script>
    $(document).ready(function() {
        // Initialize the datepicker
        $(".datepicker").datepicker({
            dateFormat: 'mm/dd/yy', // Example date format
            autoClose: true
        });

        // Toggle the visibility of the extend marketing dropdown
        $(".extend-marketing").click(function(event) {
            event.stopPropagation(); // Prevent the click event from propagating to the document
            $(".extend-dropdown").toggle(); // Toggle the dropdown visibility
        });

        // Close the extend marketing dropdown and datepicker when clicking outside
        $(document).click(function(event) {
            // Close dropdown if the click is outside of the dropdown and date picker
            if (!$(event.target).closest('.extend-dropdown, .extend-marketing').length) {
                $(".extend-dropdown").fadeOut(); // Hide the dropdown
                $(".datepicker").datepicker("hide"); // Hide the datepicker if it's open
            }
        });

        // Prevent the click event from closing the dropdown if clicked inside the form
        $(".extend-dropdown").click(function(event) {
            event.stopPropagation();
        });
    });
</script>

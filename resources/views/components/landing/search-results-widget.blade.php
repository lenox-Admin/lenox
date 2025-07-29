@if ($ads->total() > 0)
    <div class="col-sm-12 col-md-8 col-sm-12 col-xs-12 property-card-map">
        @php
            $resultTitle = (request()->city ? ucwords(request()->city) . ", " : '');
            $resultTitle .= (request()->state ? ucwords(request()->state) : 'Rhode Island');
            if(request()->category == 'residential_rental') {
                $resultTitle .= ' Houses and Apartments for Rent.';
            } elseif (request()->category == 'commercial_rental') {
                $resultTitle .= ' Commercial Properties for Rent.';
            } elseif (request()->category == 'commercial_sale') {
                $resultTitle .= ' Commercial Properties for Sale.';
            } elseif (request()->category == 'land_sale') {
                $resultTitle .= ' Land for Sale.';
            } else {
                $resultTitle .= ' Residential Real Estate for Sale.';
            }
        @endphp
        <h3>{{ $resultTitle }}</h3>
        <div class="record-filter-block">
            <div class="sort-block">Sort
                <select class="form-control" name="sortBy" id="sortByDropdown" onchange="adjustWidth(this)">

                    @php
                        $sortOptions = [
                            'desc' => 'Newest',
                            'priceHL' => 'Price (High to Low)',
                            'priceLH' => 'Price (Low to High)',
                            'lot_size' => 'Lot Size',
                        ];

                        $firstAd = $ads->first();
                        if ($firstAd && ($firstAd->category == 'commercial_sale' || $firstAd->category == 'commercial_rental')) {
                            $sortOptions['building_size'] = 'Sq. Footage';
                        } else {
                            $sortOptions['square_unit_space'] = 'Sq. Footage';
                        }

                        $selectedSort = request('sortBy', 'desc');
                    @endphp
        
                    @foreach ($sortOptions as $key => $label)
                        <option value="{{ $key }}" {{ $selectedSort === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <span class="total-result">{{ $ads->total() }}
                @if ($ads->total() == 1)
                    result
                @else
                    results
                @endif
            </span>
        </div>
        
        <div class="ad-box-grid-view mt-3">
            <div class="centered">
                <section class="cards">
                    <input type="hidden" id="adsJsonForMap" value="{{ json_encode($ads->items()) }}">
                    @foreach ($ads as $ad)
                        <!-- <article class="card js-click-store border" style="width: 50rem;">   -->
                        <article class="card">
                            <div class="parent">
                                <a href="javascript:;" id="save_as_favorite_{{ $ad->id }}"
                                    class="save_as_favorite" data-slug="{{ $ad->slug }}">
                                    <span class="modern-save-indicator">
                                        @if (!$ad->is_my_favorite())
                                            <img src="{{ asset('assets/img/heart-rounded.svg') }}" alt="heart icon">
                                        @else
                                            <img src="{{ asset('assets/img/heart-rounded-checked.svg') }}" alt="heart icon">
                                        @endif
                                    </span>
                                </a>
                                <div>
                                    <div class="slider-container">
                                        <div class="slider">
                                            @if ($ad->media_img->count() != 0)
                                                @foreach ($ad->media_img->sortBy('image_order') as $img)
                                                    <div class="slide">
                                                        <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                            <img src="{{ media_url($img) }}" alt="{{ $ad->title }}">
                                                        </a>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="slide">
                                                    <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                        <img src="{{ asset('uploads/placeholder.png') }}" alt="{{ $ad->title }}">
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button" class="slide-prev">
                                            <img src="{{ asset('assets/img/slide-nav-arrow.svg') }}" alt="navigation arrow">
                                        </button>
                                        <button type="button" class="slide-next">
                                            <img src="{{ asset('assets/img/slide-nav-arrow.svg') }}" alt="navigation arrow">
                                        </button>
                                        <div class="slider-bottom">
                                        <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                            <div class="owner-details">
                                                <div class="img-container">
                                                    <div class="owner-image">
                                                        <img src="{{ @$ad->user->get_photo() }}"
                                                            alt="user image">
                                                    </div>
                                                    <div class="owner-company">
                                                        @if (!empty($ad->user->agent_logo))
                                                            <img src="{{ asset('uploads/avatar/' . $ad->user->agent_logo) }}" alt="logo">
                                                        @else
                                                            <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="owner-info">
                                                    <h4>{{ ucwords(@$ad->user->full_name) }}</h4>
                                                    @if (@$ad->user->is_landlord())
                                                        <span style="color: #7DACD6; font-weight:700">
                                                            {{ $ad->rent_or_sale_by_text }}
                                                        </span>
                                                    @else
                                                        <p>{{ ucwords(@$ad->user->company) }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                            </a>
                                            @if ($ad->openhouse_date && \Carbon\Carbon::parse($ad->openhouse_date)->toDateString() >= now()->toDateString())
                                                <div class="property-type-details">
                                                    <img src="{{ asset('assets/img/home-outline.svg') }}" alt="home">
                                                    @php
                                                        $formattedTime = formateOpenHouseTime($ad->openhouse_time, $ad->openhouse_finish);
                                                    @endphp
                                                    <div class="open-house">Open House: {{ date("m/d", strtotime($ad->openhouse_date)) }}{{ $formattedTime ? ', ' . $formattedTime : '' }} </div>
                                                </div>
                                            @endif
                                        </div>
                                        
                                    </div> 
                                </div>
                                <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                    <div class="inline-details listing">
                                        <h3 class="property-price">
                                            @if ($ad->price)
                                                ${{ number_format($ad->price) }}
                                                @if ($ad->category == 'commercial_rental')
                                                <span style="font-size:14px;">
                                                    {{ ($ad->price_unit == 'monthly') ? " per month" : " per sq ft" }}
                                                </span>
                                                @endif
                                            @else
                                                Call for price.
                                            @endif
                                        </h3>
                                        <div class="property-info">
                                            @if (in_array($ad->category, ['commercial_rental', 'commercial_sale', 'land_sale']))
                                                {{-- Land --}}
                                                @if ($ad->category == 'land_sale')
                                                    @if ($ad->lot_size)                                                    
                                                        <div class="additional-info">
                                                            <div class="info-value">{{ number_format($ad->lot_size) }}</div>
                                                            <p>{{ (@$ad->lot_size_unit == 'acre') ? 'acre' : 'sq. ft.' }}</p>
                                                        </div>
                                                    @endif
                                                @endif

                                                {{-- Commercial Rental --}}
                                                @if ($ad->category == 'commercial_rental')
                                                    @if ($ad->space_available)
                                                        <div class="additional-info">
                                                            <div class="info-value">{{ number_format($ad->space_available) }}</div>
                                                            <p>Sq Ft</p>
                                                        </div>
                                                    @endif
                                                    @if ($ad->sale_type_text)
                                                        <div class="additional-info">
                                                            <div class="info-value">{{ $ad->sale_type_text }}</div>
                                                            <p>type</p>
                                                        </div>
                                                    @endif
                                                @endif

                                                {{-- Commercial Sale --}}
                                                @if ($ad->category == 'commercial_sale')
                                                    @if ($ad->building_size)
                                                        <div class="additional-info">
                                                            <div class="info-value">{{ number_format($ad->building_size) }}</div>
                                                            <p>Sq Ft</p>
                                                        </div>
                                                    @endif
                                                    @if ($ad->sale_type_text)
                                                        <div class="additional-info">
                                                            <div class="info-value">{{ $ad->sale_type_text }}</div>
                                                            <p>type</p>
                                                        </div>
                                                    @endif
                                                @endif
                                            @else
                                                {{-- Residential / Condo --}}
                                                @if (isset($ad->beds) && $ad->beds !== '')
                                                    <div class="additional-info">
                                                        <div class="info-value">{{ ($ad->beds == 0) ? 'Studio' : $ad->beds }}</div>
                                                        <p>bed</p>
                                                    </div>
                                                @endif

                                                @php
                                                    $halfBath = (is_numeric($ad->half_bath) && $ad->category == 'residential_rental') ? ($ad->half_bath * 0.5) : (is_numeric($ad->half_bath) ? $ad->half_bath : 0);
                                                    $attachedBath = is_numeric($ad->attached_bath) ? $ad->attached_bath : 0;
                                                    $baths = $attachedBath + $halfBath;
                                                @endphp
                                                @if ($baths)
                                                    <div class="additional-info">
                                                        <div class="info-value">{{ $baths }}</div>
                                                        <p>bath</p>
                                                    </div>
                                                @endif

                                                @if ($ad->square_unit_space)
                                                    <div class="additional-info">
                                                        <div class="info-value">{{ number_format($ad->square_unit_space) }}</div>
                                                        <p>Sq Ft</p>
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </a>
                                <div class="inline-details sub-details">
                                    <div class="additional-info address-info">
                                        {{ abbreviateAddress($ad->street_num . ' ' . $ad->street_name . ' ' . $ad->street_type_text . "\n" .
                                            $ad->city?->city_name . ', ' . $ad->state?->state_name . ' ' . $ad->zipcode) }}
                                    </div>
                                    @if (!in_array($ad->category, ['commercial_rental', 'commercial_sale']))
                                        <div class="additional-info">
                                            {{ $ad->sale_type_text }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                    <div class="container">
                        <div class="col-xs-12" id="paginationLinks">
                            {{ $ads->links() }}
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-4">
        <div id="map" class="mobile-nav"></div>
        <a href="javascript:google.maps.event.trigger(markers[0],'click');">Open Info Window</a>
    </div>
@else
    <div class="no-result-found">
                        <img src="{{ asset('assets/img/search-grey.svg') }}" alt="search">
                        <h3 class="info-index">No results found.</h3>
                        <p>We couldn’t find anything matching your search criteria. Please search something else or clear filter.</p>
                    </div>
@endif

<script>
    /* select auto width */
    function adjustWidth($select) {
        let temp = $("<span>").css({
            "visibility": "hidden",
            "position": "absolute",
            "white-space": "nowrap",
            "font": $select.css("font")
        }).text($select.find(":selected").text()).appendTo("body");

        $select.width(temp.width() + 25); // Add some padding
        temp.remove();
    }

    $(document).ready(function() {
        let $dropdown = $("#sortByDropdown");
        adjustWidth($dropdown);

        $dropdown.on("change", function() {
            adjustWidth($(this));
        });
    });
</script>

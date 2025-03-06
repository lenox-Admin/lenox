@if ($ads->total() > 0)
    <div class="col-sm-12 col-md-8 col-sm-12 col-xs-12 property-card-map">
        @php
            $rentOrSaleText = in_array(request()->category, ['residential_rental', 'commercial_rental'])
                ? 'Rent'
                : 'Sale';
        @endphp
        <h3>Rhode Island Real Estate Properties For {{ $rentOrSaleText }}.</h3>
        <!-- <p>{{ $ads->total() }} Results</p> -->
        <div class="record-filter-block">
            <div class="sort-block">Sort
                <select class="form-control">
                    <option>Newest</option>
                    <option>Oldest</option>
                </select>
            </div>
            <span class="total-result">492 results</span>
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
                                            <img src="{{ asset('assets/img/heart-rounded-checked.svg') }}"
                                                alt="heart icon">
                                        @endif
                                    </span>
                                </a>
                                <!-- <a href="{{ route('single_ad', $ad->slug) }}" target="_blank"> -->
                                <div>
                                    <div class="slider-container">
                                        <div class="slider">
                                            <div class="slide"><img src="https://picsum.photos/id/237/420/280"
                                                    alt="Product 1">
                                            </div>
                                            <div class="slide"><img src="https://picsum.photos/id/237/420/280"
                                                    alt="Product 2">
                                            </div>
                                            <div class="slide"><img src="https://picsum.photos/id/237/420/280"
                                                    alt="Product 3">
                                            </div>
                                            <div class="slide"><img src="https://picsum.photos/id/237/420/280"
                                                    alt="Product 4">
                                            </div>
                                        </div>
                                        <button type="button" class="slide-prev"><img
                                                src="{{ asset('assets/img/slide-nav-arrow.svg') }}"
                                                alt="navigation arrow"></button>
                                        <button type="button" class="slide-next"><img
                                                src="{{ asset('assets/img/slide-nav-arrow.svg') }}"
                                                alt="navigation arrow"></button>
                                        <div class="slider-bottom">
                                            <div class="owner-details">
                                                <div class="img-container">
                                                    <div class="owner-image">
                                                        <img src="{{ asset('assets/img/user-img.jpg') }}"
                                                            alt="user image">
                                                    </div>
                                                    <div class="owner-company">
                                                        <img src="{{ asset('assets/img/logo-user.jpg') }}"
                                                            alt="logo">
                                                    </div>
                                                </div>
                                                <div class="owner-info">
                                                    <h4>Omar Valerio</h4>
                                                    <p>Sotheby’s Providence</p>
                                                </div>
                                            </div>
                                            <div class="property-type-details">
                                                <img src="{{ asset('assets/img/home-outline.svg') }}" alt="home">
                                                <div class="open-house">Open House: 2/12, 12-2pm</div>
                                            </div>
                                        </div>
                                    </div> 
                                    {{-- <ul class="bxslider" style="display:none">
                                        @if ($ad->media_img->count() != 0)
                                            @foreach ($ad->media_img->sortBy('image_order') as $img)
                                                <div class="img-hover-zoom--point-zoom">
                                                    <li><img src="{{ media_url($img, true) }}"
                                                            alt="{{ $ad->title }}" width="100%" />
                                                    </li>
                                                </div>
                                            @endforeach
                                        @else
                                        <div class="img-hover-zoom--point-zoom">
                                            <li>
                                                <img src="{{ asset('uploads/placeholder.png') }}"
                                                alt="RI Property Rentals">
                                            </li>
                                        </div>
                                        @endif
                                    </ul>--}}
                                </div>

                                {{-- <span class="modern-img-indicator">
                                    <i class="fa fa-file-image-o fa"> {{ $ad->media_img->count() }}
                                        Photos</i>
                                    @if (!empty($ad->user->agent_logo))
                                        <img src="{{ url('') }}/uploads/avatar/{{ $ad->user->agent_logo }}"
                                            class="img-logo" />
                                    @else
                                        <img src="{{ asset('assets/slider-containerimg/placeholder.png') }}"
                                            class="img-logo" />
                                    @endif
                                </span>--}}
                                <div class="inline-details">
                                    <h3 class="property-price">
                                        @if ($ad->price)
                                            ${{ number_format($ad->price) }}
                                        @else
                                            Call for price.
                                        @endif
                                    </h3>
                                    <div class="property-info">
                                        <div class="additional-info">
                                            <div class="info-value">5</div>
                                            <p>bed</p>
                                        </div>
                                        <div class="additional-info">
                                            <div class="info-value">2</div>
                                            <p>bath</p>
                                        </div>
                                        <div class="additional-info">
                                            <div class="info-value">2000</div>
                                            <p>sq.ft.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="inline-details sub-details">
                                    <div class="additional-info address-info">
                                        54 Highland Ave</br>
                                        Newport, RI 02845
                                    </div>
                                    <div class="additional-info">
                                        Single Family
                                    </div>

                                </div>

                                {{-- <p>
                                    &nbsp;
                                    @if (
                                        $ad->type == 'apartment' or
                                            $ad->type == 'condo' or
                                            $ad->type == 'loft' or
                                            $ad->type == 'single-family' or
                                            $ad->type == 'multi-family' or
                                            $ad->sale_type == 'Single-Family' or
                                            $ad->sale_type == 'Multi-Family' or
                                            $ad->sale_type == 'Condo')
                                        @if ($ad->beds)
                                            <i class="fa fa-bed"></i>&nbsp;{{ $ad->beds }}bd&nbsp;
                                        @endif
                                        @if ($ad->half_bath)
                                            <i
                                                class="fa fa-bath"></i>&nbsp;{{ $ad->attached_bath + $ad->half_bath * 0.5 }}ba
                                        @else
                                            <i class="fa fa-bath"></i>&nbsp;{{ $ad->attached_bath }}ba
                                        @endif
                                        @if ($ad->square_unit_space)
                                            <i
                                                class="fa fa-square"></i>&nbsp;{{ number_format($ad->square_unit_space) }}
                                            sqft
                                        @endif
                                    @elseif(
                                        $ad->type == 'office' or
                                            $ad->type == 'flex' or
                                            $ad->type == 'medical' or
                                            $ad->type == 'restaurant' or
                                            $ad->type == 'retail' or
                                            $ad->type == 'storefront' or
                                            $ad->type == 'industrial' or
                                            $ad->type == 'warehouse' or
                                            $ad->type == 'land' or
                                            $ad->type == 'other' or
                                            $ad->type == 'commercial')
                                        @if ($ad->type)
                                            <i class="fa fa-home"></i>&nbsp;{{ ucwords($ad->type) }}
                                        @endif
                                        @if ($ad->building_size)
                                            <i class="fa fa-building"></i>&nbsp;{{ number_format($ad->building_size) }}
                                            sqft
                                        @endif
                                        @if ($ad->square_unit_space)
                                            <i
                                                class="fa fa-square"></i>&nbsp;{{ number_format($ad->square_unit_space) }}
                                            sqft
                                        @endif
                                    @elseif($ad->sale_type == 'land_sale')
                                        Land Icons
                                    @else
                                        Other Icons
                                    @endif
                                </p> --}}

                                {{-- <p>&nbsp;{{ $ad->street_num }} @if ($ad->street_num2)
                                        - {{ $ad->street_num2 }}
                                    @endif {{ $ad->street_name }}
                                    {{ $ad->street_type }} <br />&nbsp;{{ @$ad->city->city_name }},
                                    {{ @$ad->state->state_name }} {{ $ad->zipcode }}</p>
                                &nbsp;{{ $ad->comment, 0, 64 }}</p>

                                <p style="color:#999999" ; align="center">Presented
                                    By:<br />{{ ucwords(@$ad->user->name) }}<br />
                                    {{ ucwords(@$ad->user->company) }} --}}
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
    <div class="alert alert-warning">
        <h2><i class="fa fa-info-circle"></i> @lang('app.search_not_found') </h2>
    </div>
@endif

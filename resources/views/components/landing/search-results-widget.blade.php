@if ($ads->total() > 0)
    <div class="col-sm-12 col-md-8 col-sm-12 col-xs-12">
        @php
            $rentOrSaleText = in_array(request()->category, ['residential_rental', 'commercial_rental']) ? 'Rent' : 'Sale';
        @endphp
        <h3 class="fw-600">Rhode Island Real Estate Properties For {{ $rentOrSaleText }}.</h3>
        <p>{{ $ads->total() }} Results</p>
        <div class="ad-box-grid-view mt-5">
            <div class="centered">
                <section class="cards">
                    <input type="hidden" id="adsJsonForMap" value="{{ json_encode($ads->items()) }}">
                    @foreach ($ads as $ad)
                        <article class="card js-click-store border" style="width: 18rem;">
                            <div class="parent">
                                <a href="javascript:;" id="save_as_favorite_{{ $ad->id }}" class="save_as_favorite" data-slug="{{ $ad->slug }}">
                                    <span class="modern-save-indicator">
                                        <font color="#fff">
                                            @if (!$ad->is_my_favorite())
                                                <i class="fa fa-star-o fa-2x"></i>
                                            @else
                                                <i class="fa fa-star fa-2x"></i>
                                            @endif
                                        </font>
                                    </span>
                                </a>
                                <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                    <ul class="bxslider" style="display:none">
                                        @if ($ad->media_img->count() != 0)
                                            @foreach ($ad->media_img->sortBy('image_order') as $img)

                                                <div class="img-hover-zoom--point-zoom">
                                                    <li><img src="{{ media_url($img, true) }}" alt="{{ $ad->title }}"
                                                            width="100%" /></li>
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
                                    </ul>
                                </a>

                                <span class="modern-img-indicator">
                                    <i class="fa fa-file-image-o fa"> {{ $ad->media_img->count() }}
                                        Photos</i>
                                    @if (!empty($ad->user->agent_logo))
                                        <img src="{{ url('') }}/uploads/avatar/{{ $ad->user->agent_logo }}"
                                            class="img-logo" />
                                    @else
                                        <img src="https://1-800.rmellodesign.com/assets/img/logo.jpg"
                                            class="img-logo" />
                                    @endif
                                </span>

                                <h3>
                                    @if ($ad->price)
                                        <b>${{ number_format($ad->price) }}</b>
                                    @else
                                        Call for price.
                                    @endif
                                </h3>

                                <p>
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
                                </p>

                                <p>&nbsp;{{ $ad->street_num }} @if ($ad->street_num2)
                                        - {{ $ad->street_num2 }}
                                    @endif {{ $ad->street_name }}
                                    {{ $ad->street_type }} <br />&nbsp;{{ @$ad->city->city_name }},
                                    {{ @$ad->state->state_name }} {{ $ad->zipcode }}</p>
                                &nbsp;{{ $ad->comment, 0, 64 }}</p>
                                
                                <p style="color:#999999"; align="center">Presented
                                    By:<br />{{ ucwords(@$ad->user->name) }}<br />
                                    {{ ucwords(@$ad->user->company) }}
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

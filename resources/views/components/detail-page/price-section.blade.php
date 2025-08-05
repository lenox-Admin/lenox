<div class="row">
    <div class="col-md-12">
        <div class="inline-property-details">
            <div class="property-info-left">
                @if (isset($ad->price))
                    <div class="top-row">
                    <h3 class="property-price">
                        ${{ number_format($ad->price) }}
                        @if ($ad->category == 'commercial_rental')
                        <span style="font-size:14px;">
                            {{ ($ad->price_unit == 'monthly') ? " per month" : " per sq ft" }}
                        </span>
                        @endif
                    </h3>
                    @include('components.detail-page.top-property-info')
                    </div>
                @endif
                <p class="additional-info address-info">
                    {{ abbreviateAddress($ad->street_num .' '. ($ad->street_num2 ? ' - ' . $ad->street_num2 : '') . ' ' . $ad->street_name . ' ' . $ad->street_type . "\n" .
                        $ad->city?->city_name . ', ' . $ad->state?->state_name . ' ' . $ad->zipcode) }}
                </p>
            </div>
            

            <div class="prop-right-icons">
                <div class="fav">
                    <a href="javascript:;" id="save_as_favorite_{{ $ad->id }}"
                        class="save_as_favorite" data-slug="{{ $ad->slug }}">
                        <span class="new-modern-save-indicator">
                            @if (!$ad->is_my_favorite())
                                <img src="{{ asset('assets/img/icon-prop-favorite.png') }}" height="35px" alt="heart icon">
                            @else
                                <img src="{{ asset('assets/img/icon-prop-favorite.png') }}" height="35px" alt="heart icon">
                            @endif
                        </span>
                        <span class="tooltiptext">Save your favorite</span>
                    </a>
                </div>
                <div class="share">
                    <a href="#" class="share-button" data-toggle="modal" data-target="#shareModal"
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
                            'baths' => $ad->attached_bath + ($ad->half_bath * 0.5), // Assuming half_bath exists
                            'square_unit_space' => $ad->square_unit_space,
                            'sale_type' => $ad->sale_type,
                            'lot_size' => $ad->lot_size,
                            'lot_size_unit' => $ad->lot_size_unit,
                            'category' => $ad->category,
                            'building_size' => $ad->building_size,
                            'space_available' => $ad->space_available
                        ]) }}"
                        id="{{ $ad->id }}">
                        <img src="{{ asset('assets/img/icon-prop-share.png') }}" height="35px" alt="Icon" class="tooltip" />
                        <span class="tooltiptext">Share</span>
                    </a>
                </div>
                <div class="contact-email">
                    <a href="#" data-toggle="modal" data-target="#replyByEmail">
                        <img src="{{ asset('assets/img/icon-prop-email.png') }}" height="35px" alt="Icon"
                            class="tooltip" />
                        <span class="tooltiptext">Send Email</span>
                    </a>
                </div>                
                <div class="report">
                    <a href="#" data-toggle="modal" data-target="#reportAdModal">
                        <img src="{{ asset('assets/img/icon-prop-report.png') }}" height="35px" alt="Icon" class="tooltip" />
                        <span class="tooltiptext">Report</span>
                    </a>
                </div>
                
            </div>
        </div>
    </div>
</div>
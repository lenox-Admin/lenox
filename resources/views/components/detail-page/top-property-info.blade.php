<div class="property-info">
@if ($ad->sale_type == 'Condo')
    @if (isset($ad->beds))
        <div class="additional-info">
            <div class="info-value">{{ $ad->beds }}</div>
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
@elseif (in_array($ad->category, ['land_sale']))
    @if ($ad->lot_size)        
        <div class="additional-info">
            <div class="info-value">
                {{ $ad->lot_size !== null ? rtrim(rtrim($ad->lot_size, '0'), '.') : '' }}
            </div>

            <p>{{ (@$ad->lot_size_unit == 'acre') ? 'acre' : 'Sq Ft' }}</p>
        </div>
    @endif
    @if ($ad->lot_frontage)        
        <div class="additional-info">
            <div class="info-value">{{ number_format($ad->lot_frontage) }} ft</div>
            <p>frontage</p>
        </div>
    @endif
@elseif (in_array($ad->category, ['commercial_rental']))
    @if ($ad->space_available)
        <div class="additional-info">
            <div class="info-value">{{ number_format($ad->space_available) }}</div>
            <p>Sq Ft</p>
        </div>
    @endif
    @if ($ad->property_type_text)
        <div class="additional-info">
            <div class="info-value">{{ $ad->property_type_text }}</div>
            <p>type</p>
        </div>
    @endif
@elseif (in_array($ad->category, ['commercial_sale']))
    @if ($ad->building_size)
        <div class="additional-info">
            <div class="info-value">{{ number_format($ad->building_size) }}</div>
            <p>Sq Ft Bldg</p>
        </div>
    @endif
    @if ($ad->property_type_text)
        <div class="additional-info">
            <div class="info-value">{{ $ad->property_type_text }}</div>
            <p>type</p>
        </div>
    @endif
@else
    @if (isset($ad->beds))
        <div class="additional-info">
            <div class="info-value">{{ ($ad->beds == 0) ? 'Studio' :  $ad->beds}}</div>
            <p>bed</p>
        </div>
    @endif
    @php
        $halfBath = ($ad->half_bath && $ad->category == 'residential_rental') ? ($ad->half_bath * 0.5) : $ad->half_bath;
        $baths = ($ad->half_bath) ? ($ad->attached_bath + $halfBath) : $ad->attached_bath;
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

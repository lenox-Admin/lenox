<div class="property-info">
@if ($ad->sale_type == 'Condo')
    @if (isset($ad->beds))
        <div class="additional-info">
            <div class="info-value">{{ $ad->beds }}</div>
            <p>bed</p>
        </div>
    @endif
    @php
        $baths = ($ad->half_bath) ? ($ad->attached_bath + $ad->half_bath * 0.5) : $ad->attached_bath;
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
            <p>sq.ft.</p>
        </div>
    @endif
    {{-- @if ($ad->total_units)
        <div class="additional-info">
            <div class="info-value">{{ $ad->total_units }}</div>
            <p>units</p>
        </div>
    @endif --}}
    {{-- @if ($ad->heating_type)
        <div class="additional-info">
            <div class="info-value">{{ $ad->heating_type }}</div>
            <p>heating</p>
        </div>
    @endif --}}
    {{-- @if ($ad->condo_fee)
        <div class="additional-info">
            <div class="info-value">${{ number_format((int) $ad->condo_fee) }}</div>
            <p>{{ $ad->assoc_fee }} HOA</p>
        </div>
    @endif --}}
@elseif (in_array($ad->category, ['land_sale']))
    @if ($ad->lot_size)        
        <div class="additional-info">
            <div class="info-value">{{ number_format($ad->lot_size) }}</div>
            <p>{{ (@$ad->lot_size_unit == 'acre') ? 'acre' : 'sq. ft.' }}</p>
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
            <p>available Sq Ft</p>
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
            <p>building Sq Ft</p>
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
        $baths = ($ad->half_bath) ? ($ad->attached_bath + $ad->half_bath * 0.5) : $ad->attached_bath;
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
            <p>sq.ft.</p>
        </div>
    @endif
@endif
</div>

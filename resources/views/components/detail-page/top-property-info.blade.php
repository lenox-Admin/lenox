@if ($ad->sale_type == 'Condo')
    <div class="property-info">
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
        @if ($ad->total_units)
            <div class="additional-info">
                <div class="info-value">{{ $ad->total_units }}</div>
                <p>units</p>
            </div>
        @endif
        @if ($ad->heating_type)
            <div class="additional-info">
                <div class="info-value">{{ $ad->heating_type }}</div>
                <p>heating</p>
            </div>
        @endif
        @if ($ad->condo_fee)
            <div class="additional-info">
                <div class="info-value">${{ number_format((int) $ad->condo_fee) }}</div>
                <p>{{ $ad->assoc_fee }} HOA</p>
            </div>
        @endif
    </div>
@else
    <div class="property-info">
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
    </div>
@endif

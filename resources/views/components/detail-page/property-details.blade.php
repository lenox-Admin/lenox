<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <h3>Property Details</h3>
        <div class="prop-detail-boxes">
            @php
                $features = [
                    'beds' => $ad->beds ? "{$ad->beds} Rooms" : null,
                    'num_park' => $ad->num_park ? "{$ad->num_park} Car Parking" : null,
                    'hw_fuel' => $ad->hw_fuel ? "{$ad->hw_fuel} Hot Water" : null,
                    'basement_type' => isset(\App\Constants::BASEMENT_TYPE[$ad->basement_type]) ? \App\Constants::BASEMENT_TYPE[$ad->basement_type] . " Basement" : null,
                    'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
                    'water' => $ad->water ? "{$ad->water} Water" : null,
                    'county' => $ad->county ? "{$ad->county} County" : null,
                    'tax_year' => $ad->tax_year ? "Tax Year {$ad->tax_year}" : null,
                    'sewer' => $ad->sewer ? "{$ad->sewer} Sewer" : null,
                    'pool' => $ad->pool_type ? (($ad->pool_type == 'None') ? 'No' : $ad->pool_type) . " Pool" : null,
                ];
            @endphp

            @foreach ($features as $feature)
                @if ($feature)
                    <div class="prop-detail-box w-25">{{ $feature }}</div>
                @endif
            @endforeach
            <div class="prop-detail-box w-25">Gas Heat</div>
        </div>
    </div>
</div>
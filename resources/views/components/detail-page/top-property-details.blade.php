<div class="col-md-6 col-sm-12 prop-detail-boxes">
    @if (!blank($ad->neighborhood))
        <div class="prop-detail-box w-100">{{ $ad->neighborhood }} Neighborhood</div>
    @endif

    @php
        // Define the property keys and display logic for different sale types.
        $properties = [];

        if ($ad->sale_type == 'Single-Family') {
            $properties = [
                'year_built' => 'Built ' . $ad->year_built,
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'sale_type_text' => $ad->sale_type_text,
                'lot_size' => $ad->lot_size ? "$ad->lot_size $ad->lot_size_unit_text Lot" : null,
                'style' => !empty(\App\Constants::PROPERTY_STYLE['Single-Family'][$ad->style])
                    ? \App\Constants::PROPERTY_STYLE['Single-Family'][$ad->style] : null,
            ];
        } elseif ($ad->sale_type == 'Rental') {
            $properties = [
                'utilities' => $ad->utilities,
                'parking' => $ad->parking,
                'heat' => $ad->heat ? $ad->heat . ' Heat' : null,
                'laundry' => $ad->laundry,
                'heating_fuel' => isset(\App\Constants::HEATING_FUEL[$ad->heating_fuel]) 
                    ? \App\Constants::HEATING_FUEL[$ad->heating_fuel] : null,
                'cats' => $ad->cats,
                'dogs' => $ad->dogs,
            ];
        } elseif ($ad->sale_type == 'Multi-Family') {
            $properties = [
                'year_built' => 'Built ' . $ad->year_built,
                'total_units' => ($ad->total_units ? $ad->total_units : 1) . " Family House",
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'type' => !empty(\App\Constants::PROPERTY_TYPE['Single-Family'][$ad->type])
                    ? \App\Constants::PROPERTY_TYPE['Single-Family'][$ad->type] : null,
                'lot_size' => $ad->lot_size ? "$ad->lot_size $ad->lot_size_unit_text Lot" : null,
                'heat' => $ad->heat ? $ad->heat . ' Heat' : null,
            ];
        } elseif ($ad->sale_type == 'land_sale') {
            $properties = [
                'year_built' => 'Built ' . $ad->year_built,
                'total_units' => ($ad->total_units ? $ad->total_units : 1) . " Family House",
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'type' => !empty(\App\Constants::PROPERTY_TYPE['Single-Family'][$ad->type])
                    ? \App\Constants::PROPERTY_TYPE['Single-Family'][$ad->type] : null,
                'lot_size' => $ad->lot_size ? "$ad->lot_size $ad->lot_size_unit_text Lot" : null,
                'heat' => $ad->heat ? $ad->heat . ' Heat' : null,
            ];
        } elseif ($ad->sale_type == 'Condo') {
            $properties = [
                'year_built' => 'Built ' . $ad->year_built,
                'Condominium' => 'Condominium',
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'style' => $ad->style,
                'total_units' => $ad->total_units ? $ad->total_units . " Units" : null,
                'condo_fee' => ($ad->condo_fee && $ad->assoc_fee)? "$ad->condo_fee $ad->assoc_fee" : null,
            ];
        }
    @endphp

    @foreach ($properties as $key => $value)
        @if (!blank($value))
            <div class="prop-detail-box w-50">{{ $value }}</div>
        @endif
    @endforeach
</div>

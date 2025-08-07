<div class="col-md-6 col-sm-12 prop-detail-boxes pt-0">
    @if (!blank($ad->neighborhood))
        <div class="prop-detail-box w-100">{{ $ad->neighborhood }} Neighborhood</div>
    @endif

    @php
        // Define the property keys and display logic for different sale types.
        $properties = [];

        if ($ad->sale_type == 'Single-Family') {
            $properties = [
                'year_built' => 'Built ' . $ad->year_built,
                'sale_type_text' => 'Single Family',
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'style' => !empty(\App\Constants::PROPERTY_STYLE['Single-Family'][$ad->style])
                    ? \App\Constants::PROPERTY_STYLE['Single-Family'][$ad->style] : null,
                'lot_size' => $ad->lot_size !== null ? rtrim(rtrim(number_format((float) $ad->lot_size, 2), '0'), '.') . ' ' . $ad->lot_size_unit_text . ' Lot' : null,
                'heating_type' => $ad->heating_type ? $ad->heating_type . ' Heat' : "No Heat",
            ];
        } elseif ($ad->sale_type == 'Rental') {
            $properties = [
                'utilities' => $ad->utilities,
                'parking' => $ad->parking,
                'heat' => $ad->heat ? $ad->heat . ' Heat' : "No Heat",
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
                // 'townhouse' => 'Townhouse',
                'type' => !empty($ad->property_type_text) ? $ad->property_type_text : null,
                'lot_size' => $ad->lot_size !== null ? rtrim(rtrim(number_format((float) $ad->lot_size, 2), '0'), '.') . ' ' . $ad->lot_size_unit_text . ' Lot' : null,
                'heat' => $ad->heating_type ? $ad->heating_type . ' Heat' : null,
                'tax_year' => $ad->tax_year ? "Tax Year {$ad->tax_year}" : null,
            ];
        } elseif ($ad->sale_type == 'land_sale') {
            $properties = [
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'county' => $ad->county ? "{$ad->county} County" : null,
                'tax_year' => $ad->tax_year ? "$ad->tax_year Tax Year": null,
                'approved_lots' => $ad->approved_lots ? "$ad->approved_lots Approved Lots": null,
                'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
                'prop_zoning' => !empty($ad->prop_zoning) ? "$ad->prop_zoning Zoning" : null,
            ];
        } elseif ($ad->sale_type == 'Commercial_Rental') {
            $properties = [
                'lease_type' => $ad->lease_type ? "{$ad->lease_type} Lease" : null,
                'building_size' => $ad->building_size ? number_format($ad->building_size) . ' Sq ft Bldg' : null,
                'year_built' => 'Built ' . $ad->year_built,
                'lot_size' => $ad->lot_size !== null ? rtrim(rtrim(number_format((float) $ad->lot_size, 2), '0'), '.') . ' ' . $ad->lot_size_unit_text . ' Lot' : null,


            ];
        } elseif ($ad->sale_type == 'Commercial_Sale') {
            $properties = [
                'year_built' => 'Built ' . $ad->year_built,
                'stories' => $ad->stories ? "{$ad->stories} Stories" : null,
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'lot_size' => $ad->lot_size !== null ? rtrim(rtrim(number_format((float) $ad->lot_size, 2), '0'), '.') . ' ' . $ad->lot_size_unit_text . ' Lot' : null,

                'tax_year' => $ad->tax_year ? "$ad->tax_year Tax Year": null,
                'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
            ];
        } elseif ($ad->sale_type == 'Condo') {
            $properties = [
                'year_built' => 'Built ' . $ad->year_built,
                'Condo' => 'Condo',
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'style' => $ad->condo_style,
                'total_units' => ($ad->total_units ? $ad->total_units : 0) . " Units",
                'condo_fee' => $ad->condo_fee_detail_text,
            ];
        }
    @endphp

    @foreach ($properties as $key => $value)
        @if (!blank($value))
            <div class="prop-detail-box w-50">{{ $value }}</div>
        @endif
    @endforeach
</div>

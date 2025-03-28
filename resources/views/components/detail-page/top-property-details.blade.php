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
                'sale_type_text' => 'Single Family For Sale',
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'style' => !empty(\App\Constants::PROPERTY_STYLE['Single-Family'][$ad->style])
                    ? \App\Constants::PROPERTY_STYLE['Single-Family'][$ad->style] : null,
                // 'sale_type_text' => $ad->sale_type_text,
                'lot_size' => $ad->lot_size ? "$ad->lot_size $ad->lot_size_unit_text Lot" : null,
                'heat' => $ad->heat ? $ad->heat . ' Heat' : null,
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
                'townhouse' => 'Townhouse',
                'type' => !empty($ad->property_type_text) ? $ad->property_type_text : null,
                'lot_size' => $ad->lot_size ? "$ad->lot_size $ad->lot_size_unit_text Lot" : null,
                'heat' => $ad->heating_type ? $ad->heating_type . ' Heat' : null,
            ];
        } elseif ($ad->sale_type == 'land_sale') {
            $properties = [
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'county' => $ad->county ? "{$ad->county} County" : null,
                'tax_year' => $ad->tax_year ? "$ad->tax_year Tax Year": null,
                'approved_lots' => $ad->approved_lots ? "$ad->approved_lots Approved Lots": null,
                'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
                'prop_zoning' => ($ad->prop_zoning ? $ad->prop_zoning : "No") . " Zoning",
            ];
        } elseif ($ad->sale_type == 'Commercial_Rental') {
            $properties = [
                'lease_type' => $ad->lease_type ? "{$ad->lease_type} Lease" : null,
                'building_size' => $ad->building_size ? $ad->building_size . ' sq. ft.' : null,
                'year_built' => 'Built ' . $ad->year_built,
                'lot_size' => $ad->lot_size ? "$ad->lot_size $ad->lot_size_unit_text Lot" : null,
            ];
        } elseif ($ad->sale_type == 'Commercial_Sale') {
            $properties = [
                'year_built' => 'Built ' . $ad->year_built,
                'stories' => $ad->stories ? "{$ad->stories} Stories" : null,
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'lot_size' => $ad->lot_size ? "$ad->lot_size $ad->lot_size_unit_text Lot" : null,
                'tax_year' => $ad->tax_year ? "$ad->tax_year Tax Year": null,
                'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
            ];
        } elseif ($ad->sale_type == 'Condo') {
            $properties = [
                'year_built' => 'Built ' . $ad->year_built,
                'Condominium' => 'Condominium',
                'taxes' => 'Taxes $' . number_format($ad->taxes),
                'style' => $ad->condo_style,
                'total_units' => ($ad->total_units ? $ad->total_units : 0) . " Units",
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

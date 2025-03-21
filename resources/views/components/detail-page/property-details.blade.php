<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <h3>
            @if ($ad->sale_type == 'Rental')
                Amenities
            @elseif ($ad->sale_type == 'land_sale')
                Available Utilities
            @else
                Property Details
            @endif
        </h3>
        <div class="prop-detail-boxes">
        @php
            $features = [];
            // For Condo For Sale
            if ($ad->sale_type == 'Condo') {
                $features = [
                    'beds' => $ad->beds ? "{$ad->beds} Rooms" : null,
                    'garage_type' => ($ad->garage_type && $ad->garage_type != 'none' && $ad->num_garage) 
                        ?  "$ad->num_garage Car " . ucfirst($ad->garage_type) ." Garage" : 'No Garage',
                    'heating_type' => $ad->heating_type ? "{$ad->heating_type} Heat" : null,
                    'water' => $ad->water ? "{$ad->water} Water" : null,

                    'num_levels' => $ad->num_levels ? "$ad->num_levels Levels" : 'No Levels',
                    'num_park' => $ad->num_park ? "{$ad->num_park} Car Parking" : 'No Car Parking',
                    'heating_fuel' => (isset(\App\Constants::HEATING_FUEL[$ad->heating_fuel]) && $ad->heating_fuel != 'none') 
                        ? \App\Constants::HEATING_FUEL[$ad->heating_fuel] . " Cooling" : 'No Heat Fuel',
                    'sewer' => $ad->sewer ? "{$ad->sewer} Sewer" : 'No Sewer',
                    
                    'basement_type' => isset(\App\Constants::BASEMENT_TYPE[$ad->basement_type]) ? \App\Constants::BASEMENT_TYPE[$ad->basement_type] . " Basement" : null,
                    'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
                    'cooling' => (isset(\App\Constants::COOLING_TYPE[$ad->cooling]) && $ad->cooling != 'none') 
                        ? \App\Constants::COOLING_TYPE[$ad->cooling] . " Cooling" : 'No AC',
                    'pool' => ($ad->pool_type && $ad->pool_type != 'None') ? $ad->pool_type ." Pool" : "No Pool",


                    'county' => $ad->county ? "{$ad->county} County" : null,
                    'tax_year' => $ad->tax_year ? "Tax Year {$ad->tax_year}" : null,
                    'hw_fuel' => $ad->hw_fuel ? "{$ad->hw_fuel} Hot Water" : null,
                    'reg_adult' => 'Registered Adult Community '. (($ad->reg_adult && $ad->reg_adult != 'No') ? 'Available' : 'Not Available'),
                ];

            // For Multi Family For Sale
            } else if ($ad->sale_type == 'Multi-Family') {
                $features = [
                    'beds' => $ad->beds ? "{$ad->beds} Rooms" : null,
                    'garage_type' => ($ad->garage_type && $ad->garage_type != 'none' && $ad->num_garage) 
                        ?  "$ad->num_garage Car " . ucfirst($ad->garage_type) ." Garage" : 'No Garage',
                    'heating_type' => $ad->heating_type ? "{$ad->heating_type} Heat" : null,
                    'cooling' => (isset(\App\Constants::COOLING_TYPE[$ad->cooling]) && $ad->cooling != 'none') 
                        ? \App\Constants::COOLING_TYPE[$ad->cooling] . " Cooling" : 'No AC',

                    'num_levels' => $ad->num_levels ? "$ad->num_levels Levels" : 'No Levels',
                    'num_park' => $ad->num_park ? "{$ad->num_park} Car Parking" : 'No Car Parking',
                    'heating_fuel' => (isset(\App\Constants::HEATING_FUEL[$ad->heating_fuel]) && $ad->heating_fuel != 'none') 
                        ? \App\Constants::HEATING_FUEL[$ad->heating_fuel] . " Cooling" : 'No Heat Fuel',
                    'owner_inc' => ($ad->owner_inc ? $ad->owner_inc : 'No') . " Income/yr",
                    
                    'basement_type' => isset(\App\Constants::BASEMENT_TYPE[$ad->basement_type]) ? \App\Constants::BASEMENT_TYPE[$ad->basement_type] . " Basement" : null,
                    'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
                    'cooling' => (isset(\App\Constants::COOLING_TYPE[$ad->cooling]) && $ad->cooling != 'none') 
                        ? \App\Constants::COOLING_TYPE[$ad->cooling] . " Cooling" : 'No AC',
                    'owner_exp' => ($ad->owner_exp ? $ad->owner_exp : 'No') . " Expenses/yr",

                    'county' => $ad->county ? "{$ad->county} County" : null,
                    'tax_year' => $ad->tax_year ? "Tax Year {$ad->tax_year}" : null,
                    'hw_fuel' => $ad->hw_fuel ? "{$ad->hw_fuel} Hot Water" : null,
                ];
            } else if (in_array($ad->sale_type, ['Commercial_Rental', 'Commercial_Sale']) ) {
                foreach (range(1,12) as $key) {
                    if(!empty($ad->{"pf$key"})) {
                        $features["pf$key"] = $ad->{"pf$key"};
                    }
                }
                if ($ad->sale_type == 'Commercial_Sale') {
                    $features += [
                        'total_units' => ($ad->total_units ? $ad->total_units : "0") . " Units",
                        'comm_units' => ($ad->comm_units ? $ad->comm_units : "0") . " Commercial Units",
                        'res_units' => ($ad->res_units ? $ad->res_units : "0") . " Residential Units",
                        'caprate' => ($ad->caprate ? $ad->caprate : "0") . "% Cap Rate",

                        'prop_zoning' => ($ad->prop_zoning ? $ad->prop_zoning : "No") . " Zoning",
                        'opercentage' => ($ad->opercentage ? $ad->opercentage : "0") . "% Occupancy",
                        'county' => ($ad->county ? $ad->county : "No") . " County",
                        'comm_sub' => ($ad->comm_sub ? $ad->comm_sub : null),
                    ];
                }
            } else if ($ad->sale_type == 'Rental') {
                foreach (\App\Constants::AMENITIES as $key => $value) {
                    if($ad->{$key}) {
                        $features[$key] = $value;
                    }
                }
            } else if ($ad->sale_type == 'land_sale') {
                foreach (\App\Constants::LAND_UTILITIES as $key => $value) {
                    if($ad->{$key}) {
                        $features[$key] = $value;
                    }
                }
            } else {
                $features = [
                    'beds' => $ad->beds ? "{$ad->beds} Rooms" : null,
                    'garage_type' => ($ad->garage_type && $ad->garage_type != 'none' && $ad->num_garage) 
                        ?  "$ad->num_garage Car " . ucfirst($ad->garage_type) ." Garage" : 'No Garage',
                    'heating_fuel' => (isset(\App\Constants::HEATING_FUEL[$ad->heating_fuel]) && $ad->heating_fuel != 'none') 
                        ? \App\Constants::HEATING_FUEL[$ad->heating_fuel] . " Heating" : 'No Heat Fuel',
                    'above' => $ad->above ? "$ad->above Above Grade Sq Ft" : null,

                    'num_levels' => $ad->num_levels ? "$ad->num_levels Levels" : 'No Levels',
                    'num_park' => $ad->num_park ? "{$ad->num_park} Car Parking" : 'No Car Parking',
                    'hw_fuel' => ($ad->hw_fuel && $ad->hw_fuel != 'None') ? "{$ad->hw_fuel} Hot Water" : 'No Hot Water',
                    'below' => $ad->below ? "$ad->below Below Grade Sq Ft" : null,

                    
                    'basement_type' => isset(\App\Constants::BASEMENT_TYPE[$ad->basement_type]) ? \App\Constants::BASEMENT_TYPE[$ad->basement_type] . " Basement" : null,
                    'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
                    'water' => $ad->water ? "{$ad->water} Water" : null,
                    'cooling' => (isset(\App\Constants::COOLING_TYPE[$ad->cooling]) && $ad->cooling != 'none') 
                        ? \App\Constants::COOLING_TYPE[$ad->cooling] . " Cooling" : 'No AC',

                    'county' => $ad->county ? "{$ad->county} County" : null,
                    'tax_year' => $ad->tax_year ? "Tax Year {$ad->tax_year}" : null,
                    'sewer' => $ad->sewer ? "{$ad->sewer} Sewer" : 'No Sewer',
                    // 'pool' => $ad->pool_type ? (($ad->pool_type == 'None') ? 'No' : $ad->pool_type) . " Pool" : null,
                ];
            }
        @endphp
            @foreach ($features as $feature)
                @if ($feature)
                    <div class="prop-detail-box w-25">{{ $feature }}</div>
                @endif
            @endforeach
        </div>
    </div>
</div>

@if ($ad->sale_type == 'Multi-Family')
    @include('components.detail-page.unit-details')
@endif
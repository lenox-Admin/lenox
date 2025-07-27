@php
    $features = [];
    $details = [];
    // For Condo For Sale
    if ($ad->sale_type == 'Condo') {
        $features = [
            'num_rooms' => $ad->num_rooms ? "{$ad->num_rooms} " . ($ad->num_rooms == 1 ? 'Room' : 'Rooms') : null,
            'garage_type' => ($ad->garage_type && $ad->garage_type != 'none' && $ad->num_garage)
                ?  "$ad->num_garage Car " . ucfirst($ad->garage_type) ." Garage" : null,
            'heating_type' => $ad->heating_type ? "{$ad->heating_type} Heating" : null,
            'water' => $ad->water_detail_text,

            'num_levels' => $ad->num_levels ? "{$ad->num_levels} " . ($ad->num_levels == 1 ? 'Level' : 'Levels') : 'No Levels',
            'num_park' => $ad->num_park ? "{$ad->num_park} Car Parking" : 'No Car Parking',
            'heating_fuel' => (isset(\App\Constants::HEATING_FUEL[$ad->heating_fuel]) && $ad->heating_fuel != 'none')
                ? \App\Constants::HEATING_FUEL[$ad->heating_fuel] . " Heat" : 'No Heat Fuel',
            'sewer' => $ad->sewer_detail_text,

            'basement_type' => $ad->basement_type === 'none' ? 'No Basement' : (isset(\App\Constants::BASEMENT_TYPE[$ad->basement_type]) ? \App\Constants::BASEMENT_TYPE[$ad->basement_type] . ' Basement' : null),
            'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
            'cooling' => (isset(\App\Constants::COOLING_TYPE[$ad->cooling]) && $ad->cooling != 'none')
                ? \App\Constants::COOLING_TYPE[$ad->cooling] . " A/C" : null,
            'pool' => ($ad->pool_type && $ad->pool_type != 'None') ? $ad->pool_type ." Pool" : "No Pool",


            'county' => $ad->county ? "{$ad->county} County" : null,
            'tax_year' => $ad->tax_year ? "Tax Year {$ad->tax_year}" : null,
            'hw_fuel' => $ad->hw_fuel ? "{$ad->hw_fuel} Hot Water" : null,
            'reg_adult' => ($ad->reg_adult && $ad->reg_adult != 'No') ? 'Adult Community' : null,
            'attached_bath' => $ad->attached_bath ? "{$ad->attached_bath} " . ($ad->attached_bath == 1 ? 'Full bath' : 'Full baths') : null,
            'half_bath' => $ad->half_bath ? "{$ad->half_bath} " . ($ad->half_bath == 1 ? 'Half bath' : 'Half baths') : null,
        ];

    // For Multi Family For Sale
    } else if ($ad->sale_type == 'Multi-Family') {
        $features = [
            'num_rooms' => $ad->num_rooms ? "{$ad->num_rooms} " . ($ad->num_rooms == 1 ? 'Room' : 'Rooms') : null,
            'garage_type' => ($ad->garage_type && $ad->garage_type != 'none' && $ad->num_garage)
                ?  "$ad->num_garage Car " . ucfirst($ad->garage_type) ." Garage" : null,
            'heating_fuel' => (isset(\App\Constants::HEATING_FUEL[$ad->heating_fuel]) && $ad->heating_fuel != 'none')
                ? \App\Constants::HEATING_FUEL[$ad->heating_fuel] . " Heat" : 'No Heat Fuel',

            'num_levels' => $ad->num_levels ? "{$ad->num_levels} " . ($ad->num_levels == 1 ? 'Level' : 'Levels') : 'No Levels',
            'num_park' => $ad->num_park ? "{$ad->num_park} Car Parking" : 'No Car Parking',
            'hw_fuel' => $ad->hw_fuel ? "{$ad->hw_fuel} Hot Water" : null,
            'owner_inc' => !empty($ad->owner_inc) ? "$ad->owner_inc Income/yr" : null,

            'basement_type' => $ad->basement_type === 'none' ? 'No Basement' : (isset(\App\Constants::BASEMENT_TYPE[$ad->basement_type]) ? \App\Constants::BASEMENT_TYPE[$ad->basement_type] . ' Basement' : null),
            'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
            'water' => $ad->water_detail_text,
            'owner_exp' => !empty($ad->owner_exp) ? "$ad->owner_exp Expenses/yr" : null,


            'county' => $ad->county ? "{$ad->county} County" : null,
            'cooling' => (isset(\App\Constants::COOLING_TYPE[$ad->cooling]) && $ad->cooling != 'none')
                ? \App\Constants::COOLING_TYPE[$ad->cooling] . " A/C" : null,
            'sewer' => $ad->sewer_detail_text,
            'attached_bath' => $ad->attached_bath ? "{$ad->attached_bath} " . ($ad->attached_bath == 1 ? 'Full bath' : 'Full baths') : null,
            'half_bath' => $ad->half_bath ? "{$ad->half_bath} " . ($ad->half_bath == 1 ? 'Half bath' : 'Half baths') : null,
        ];
    } else if (in_array($ad->sale_type, ['Commercial_Rental', 'Commercial_Sale']) ) {
        foreach (range(1,12) as $key) {
            if(!empty($ad->{"pf$key"})) {
                $features["pf$key"] = $ad->{"pf$key"};
            }
        }
        if ($ad->sale_type == 'Commercial_Sale') {
            $features += [
                //'total_units' => ($ad->total_units ? $ad->total_units : "0") . " Units",
                //'comm_units' => !empty($ad->comm_units) ? "$ad->comm_units Commercial Units" : null,
                //'res_units' => !empty($ad->res_units) ? "$ad->res_units Residential Units" : null,
                //'caprate' => ($ad->caprate ? "$ad->caprate % Cap Rate" : null),

                //'prop_zoning' => !empty($ad->prop_zoning) ? "$ad->prop_zoning Zoning" : null,
                //'opercentage' => ($ad->opercentage ? $ad->opercentage : "0") . "% Occupancy",
                //'county' => ($ad->county ? $ad->county : "No") . " County",
                //'comm_sub' => ($ad->comm_sub ? $ad->comm_sub : null),
                //'tenancy' => !empty($ad->tenancy) ? "$ad->tenancy Tenant" : null,
            ];
        }
        $details += [
                'total_units' => $ad->total_units
                    ? number_format($ad->total_units) . ' Units'
                    : '',

                'comm_units' => !empty($ad->comm_units)
                    ? number_format($ad->comm_units) . ' Commercial Unit' . ($ad->comm_units > 1 ? 's' : '')
                    : '',
                'res_units' => !empty($ad->res_units)
                    ? number_format($ad->res_units) . ' Residential Unit' . ($ad->res_units > 1 ? 's' : '')
                    : '',
                'caprate' => ($ad->caprate ? "$ad->caprate % Cap Rate" : ""),
                'prop_zoning' => !empty($ad->prop_zoning) ? "$ad->prop_zoning Zoning" : "",
                'opercentage' => !empty($ad->opercentage) ? "$ad->opercentage % Occupancy" : "",
                'county' => !empty($ad->county) ? $ad->county : "",
                'comm_sub' => !empty($ad->comm_sub) ? "$ad->comm_sub" : "",
                'building_size' => !empty($ad->building_size)
                    ? number_format($ad->building_size) . ' Sq Ft'
                    : '',
                'tenancy' => !empty($ad->tenancy) ? "$ad->tenancy Tenant" : null
            ];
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
            'num_rooms' => $ad->num_rooms ? "{$ad->num_rooms} " . ($ad->num_rooms == 1 ? 'Room' : 'Rooms') : null,
            'garage_type' => ($ad->garage_type && $ad->garage_type != 'none' && $ad->num_garage)
                ?  "$ad->num_garage Car " . ucfirst($ad->garage_type) ." Garage" : null,
            'heating_fuel' => (isset(\App\Constants::HEATING_FUEL[$ad->heating_fuel]) && $ad->heating_fuel != 'none')
                ? \App\Constants::HEATING_FUEL[$ad->heating_fuel] . " Heat" : 'No Heat Fuel',
            'above' => $ad->above ? "$ad->above Above Grade Sq Ft" : null,

            'num_levels' => $ad->num_levels ? "{$ad->num_levels} " . ($ad->num_levels == 1 ? 'Level' : 'Levels') : 'No Levels',
            'num_park' => $ad->num_park ? "{$ad->num_park} Car Parking" : 'No Car Parking',
            'hw_fuel' => ($ad->hw_fuel && $ad->hw_fuel != 'None') ? "{$ad->hw_fuel} Hot Water" : 'No Hot Water',
            'below' => $ad->below ? "$ad->below Below Grade Sq Ft" : null,

            'basement_type' => $ad->basement_type === 'none' ? 'No Basement' : (isset(\App\Constants::BASEMENT_TYPE[$ad->basement_type]) ? \App\Constants::BASEMENT_TYPE[$ad->basement_type] . ' Basement' : null),
            'assessment' => $ad->assessment ? "Assessment $" . number_format($ad->assessment) : null,
            'water' => $ad->water_detail_text,
            'cooling' => (isset(\App\Constants::COOLING_TYPE[$ad->cooling]) && $ad->cooling != 'none')
                ? \App\Constants::COOLING_TYPE[$ad->cooling] . " A/C" : null,

            'county' => $ad->county ? "{$ad->county} County" : null,
            'tax_year' => $ad->tax_year ? "Tax Year {$ad->tax_year}" : null,
            'sewer' => $ad->sewer_detail_text,
            'attached_bath' => $ad->attached_bath ? "{$ad->attached_bath} " . ($ad->attached_bath == 1 ? 'Full bath' : 'Full baths') : null,
            'half_bath' => $ad->half_bath ? "{$ad->half_bath} " . ($ad->half_bath == 1 ? 'Half bath' : 'Half baths') : null,
            // 'pool' => $ad->pool_type ? (($ad->pool_type == 'None') ? 'No' : $ad->pool_type) . " Pool" : null,
        ];
    }
@endphp
@if (!empty($features) && !in_array($ad->sale_type, ['Commercial_Sale', 'Commercial_Rental']))
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <h3>
                @if ($ad->sale_type == 'Rental')
                    Amenities
                @elseif ($ad->sale_type == 'land_sale')
                    Available Utilities
                @elseif (in_array($ad->sale_type, ['Commercial_Sale', 'Commercial_Rental']))
                    Property Features
                @else
                    Property Details
                @endif
            </h3>
            @php
                $hasFeatures = in_array($ad->sale_type, ['Commercial_Sale', 'Commercial_Rental']);
            @endphp
            <div class="prop-detail-boxes {{ $hasFeatures ? 'property-feature' : '' }}">

                @foreach ($features as $feature)
                    @if ($feature)
                        <div class="prop-detail-box w-25">{{ $feature }}</div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endif

@if (in_array($ad->sale_type, ['Commercial_Sale', 'Commercial_Rental']))
    @if (in_array($ad->sale_type, ['Commercial_Sale','Commercial_Rental']))
        @php
            $filteredArray = array_filter($features, function($value) {
                return !is_null($value) && $value !== '';
            });
        @endphp
        @if (!empty($filteredArray))
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <h3>Property Features</h3>
                    <div class="prop-detail-boxes property-feature">
                        @foreach ($features as $feature)
                            @if ($feature)
                                <div class="prop-detail-box w-50">{{ $feature }}</div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    @endif
    @if (in_array($ad->sale_type, ['Commercial_Sale']))
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <h3>Property Details</h3>
                <div class="prop-detail-boxes property-feature">
                    @foreach ($details as $key => $details)
                        @if ($details)
                            <div class="prop-detail-box w-50">{{ $details }}</div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endif

@if ($ad->sale_type == 'Multi-Family')
    @include('components.detail-page.unit-details')
@endif
<style>
    .prop-detail-boxes.property-feature .prop-detail-box:before{
        background : #000;
    }
</style>
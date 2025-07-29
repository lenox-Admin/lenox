@php
    $hasUnitData = false;

    if (!empty($ad->multi_type)) {
        foreach (range(1, $ad->total_units) as $unitNo) {
            $key = ($unitNo > 1) ? $unitNo : null;

            if (!empty($ad->{"multi_beds$key"}) || !empty($ad->{"multi_baths$key"}) || !empty($ad->{"multi_sqft$key"})) {
                $hasUnitData = true;
                break;
            }
        }
    }
@endphp

@if ($hasUnitData)
    <div class="row unit-info">
        <div class="col-md-12">
            <h3>Unit Information</h3>
        </div>
        @foreach(range(1, $ad->total_units) as $unitNo)
            @php
                $key = ($unitNo > 1) ? $unitNo : null;
            @endphp
            @if ($ad->{"multi_beds$key"} || $ad->{"multi_baths$key"} || $ad->{"multi_sqft$key"})    
                <div class="col-md-3 col-sm-6">
                    <div class="unit-box">
                        <h3>Unit {{ $unitNo }}</h3>
                        <p>
                            @if ($ad->{"multi_beds$key"})
                                {{ $ad->{"multi_beds$key"} . " bed" }}
                            @endif
                            @if ($ad->{"multi_baths$key"})
                                {{ $ad->{"multi_baths$key"} . " bath" }}
                            @endif
                            @if ($ad->{"multi_sqft$key"})
                                {{ $ad->{"multi_sqft$key"} . " sq. ft." }}
                            @endif
                        </p>
                        @if (!empty($ad->{"multi_rent$key"}) || !empty($ad->{"multi_lease$key"}))
                            <p>
                                @if (!empty($ad->{"multi_rent$key"}))
                                    ${{ $ad->{"multi_rent$key"} }} per mo.
                                @endif
                                @if (!empty($ad->{"multi_lease$key"}))
                                    {{ ucwords($ad->{"multi_lease$key"}) }}
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif

@if (!empty($ad->multi_type))    
    <div class="row unit-info">
        <div class="col-md-12">
            <h3>Unit Information</h3>
        </div>
        @foreach(range(1, $ad->total_units) as $unitNo)
            @php
                $key = ($unitNo > 1) ? $unitNo : null;
            @endphp
            @if ($ad->{"multi_beds$key"} || $ad->{"multi_baths$key"} || $ad->{"multi_sqft$key"})    
                <div class="col-md-3">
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
                        @if (!empty($ad->{"multi_rent$key"}) && !empty($ad->{"multi_lease$key"}))
                            <p>
                                ${{ $ad->{"multi_rent$key"} }} per mo. {{ ucwords($ad->{"multi_lease$key"}) }}
                            </p>
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif
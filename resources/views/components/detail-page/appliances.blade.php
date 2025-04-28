@php
$appliances = [];
foreach (\App\Constants::APPLIANCES as $key => $value) {
    if($ad->{$key}) {
        $appliances[] = $value;
    }
}   
@endphp
@if (!empty($appliances))    
    <div class="row mb-4 included-appliances">
        <div class="col-lg-4 col-md-4 col-sm-12">
            <h3>Included Appliances</h3>
        </div>
        <div class="col-lg-8 col-md-8 col-sm-12">
            <p>{!! implode(" , ", $appliances) !!}</p>
        </div>
    </div>
@endif
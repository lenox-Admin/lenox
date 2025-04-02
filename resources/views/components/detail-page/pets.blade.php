@php
$pets = [];
foreach (\App\Constants::PETS as $key => $value) {
    if($ad->{$key}) {
        $pets[] = $value;
    }
}   
@endphp
@if (!empty($pets))    
    <div class="row mb-4 included-appliances">
        <div class="col-lg-2 col-md-2 col-sm-12">
            <h3>Pets</h3>
        </div>
        <div class="col-lg-10 col-md-10 col-sm-12">
            <p>{!! implode(" , ", $pets) !!}</p>
        </div>
    </div>
@endif
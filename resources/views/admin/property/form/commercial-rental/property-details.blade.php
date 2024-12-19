<div class="col-sm-6">
    <div class="form-group">
        <label for="space_available">Space Available in Sq Ft *</label>
        <input type="number" class="form-control" name="space_available" id="space_available" 
            placeholder="Enter space available" value="{{ $ad->space_available ?? null }}" required>
        <div class="invalid-feedback">Please enter a valid space</div>
    </div>
</div>
<div class="col-sm-6">
    <div class="form-group">
        <label for="building_size">Building Size in Sq Ft</label>
        <input type="number" class="form-control" name="building_size" id="building_size" 
            placeholder="Enter building size" value="{{ $ad->building_size ?? null }}">
    </div>
</div>
<div class="col-sm-6">
    <div class="form-group">
        <label for="lot_size" class="form-label">Lot Size</label>
        <div class="input-group ">
            <input type="number" class="form-control" id="lot_size" name="lot_size" placeholder="Enter lot size" value="{{ $ad->lot_size ?? null }}">
            <select class="form-control lot-size-unit" id="lot_size_unit" name="lot_size_unit">
                <option value="sq_ft" selected>Sq Feet</option>
                <option value="acre">Acre</option>
            </select>
        </div>
    </div>
</div>
<div class="col-sm-6">
    <div class="form-group">
        <label for="year_built">Year Built</label>
        <input type="number" class="form-control" name="year_built" id="year_built" 
            placeholder="Enter Year Built" value="{{ $ad->year_built ?? null }}">
    </div>
</div>
<div class="col-sm-6">
    <div class="form-group">
        <label for="lease_type" class="form-label">Lease Type</label>
        <select class="form-control" id="lease_type" name="lease_type">
            <option value="" disabled selected>Select Lease Type</option>
            @foreach (\App\Constants::LEASE_TYPE as $key => $value)
                @php
                    $isSelected = ($ad->lease_type != $key) ?: 'selected';
                @endphp
                <option value="{{ $key }}" {{ $isSelected }}>{{ $value }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="col-sm-12">
    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Property Features</p>
</div>
<div class="col-sm-12 d-flex align-items-center form-group mb-5 addFeatures" id="addFeatures">
    <input type="text" class="form-control flex-grow-1" name="pf1" placeholder="Enter Feature" value="{{ $ad->pf1 ?? null }}">
    <button type="button" class="btn btn-default remove-property-btn ml-2" style="visibility: hidden;"><i class="fa fa-trash" aria-hidden="true"></i></button>
</div>

@foreach (range(2,6) as $item)
    @php
        $fieldName = "pf$item";
    @endphp
    @if ($ad->$fieldName)
        <div class="col-sm-12 d-flex align-items-center form-group mb-5 addFeatures">
            <input type="text" class="form-control flex-grow-1" name="{{ $fieldName }}" placeholder="Enter Feature" value="{{ $ad->$fieldName ?? null }}">
            <button type="button" class="btn btn-default remove-property-btn ml-2"><i class="fa fa-trash" aria-hidden="true"></i></button>
        </div>
    @endif
@endforeach

<div class="col-sm-12">
    <div class="form-group add-more">
        <button class="left-text" id="addMoreProperty">+ Add new feature</button>
    </div>
</div>

@section('page-js')
<script src="{{ asset('assets/js/property.js') }}"></script>

<script>
    let fieldCount = 1; // Start with pf1
    // Event listener for adding a new property field
    $('#addMoreProperty').on('click', function(e) {
        e.preventDefault();
        var currentFields = $('.addFeatures').length;
        // Only allow adding new property field if it's less than 6
        if (currentFields < 6) {
            var newProperty = $('#addFeatures').clone();
            fieldCount++;
            newProperty.find('input')
                .attr('name', 'pf' + fieldCount)
                .val('');
            newProperty.addClass('show-remove');

            $(this).closest('.col-sm-12').before(newProperty);
            
            newProperty.find('.remove-property-btn').on('click', function() {
                newProperty.remove();  // Remove the clicked property input field
            });
        } else {
            toastr.error('You cannot add more than 6 properties.');
        }
    });

    // Initial remove event listener for existing remove buttons
    $('.remove-property-btn').on('click', function() {
        $(this).closest('.form-group').remove();  // Remove the closest form-group (the input field and its button)
    });
</script>
@endsection
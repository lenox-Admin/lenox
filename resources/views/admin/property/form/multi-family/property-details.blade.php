<div class="col-sm-6">
    <div class="form-group">
        <label for="num-of-half-bathrooms" class="form-label">Number of half bathrooms</label>
        <select class="form-control" id="num-of-half-bathrooms" name="half_bath">
            <option value="" disabled selected>Select number of half bathrooms</option>
            @foreach (range(0, 10) as $item)
                <option value="{{ $item }}" 
                    @if($ad->half_bath !== null && @$ad->half_bath == $item) 
                        selected 
                    @endif>
                    {{ $item }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-sm-6">
    <div class="form-group">
        <label for="square_unit_space">Overall Square Footage *</label>
        <input type="text" data-type="number" class="form-control" name="square_unit_space" id="square_unit_space" 
            placeholder="Enter Overall Square Footage" value="{{ $ad->square_unit_space ?? null }}" required>
        <div class="invalid-feedback">Please enter a valid space</div>
    </div>
</div>
<div class="col-sm-6">
    <div class="form-group">
        <label for="lot_size" class="form-label">Lot Size *</label>
        <div class="input-group ">
            {{-- <input type="text" data-type="number" class="form-control" id="lot_size" name="lot_size" placeholder="Enter lot size" value="{{ $ad->lot_size ?? null }}"  required> --}}

            <input type="text" data-allow-decimal="true" class="form-control" id="lot_size" name="lot_size" value="{{ rtrim(rtrim(number_format($ad->lot_size ?? '', 2, '.', ''), '0'), '.') }}" placeholder="Enter lot size" required>
            <select class="form-control lot-size-unit" id="lot_size_unit" name="lot_size_unit">
                <option value="sq_ft" selected>Sq Ft.</option>
                <option value="acre" @if($ad->lot_size_unit == 'acre') selected @endif>Acre</option>
            </select>
        </div>
        <div class="invalid-feedback">Please enter a valid lot size and unit.</div>
    </div>
</div>
{{-- <div class="col-sm-6">
    <div class="form-group">
        <label for="leased_land" class="form-label">Leased Land</label>
        <select class="form-control" id="leased_land" name="leased_land">
            <option value="" disabled selected>Select Leased Land</option>
            @foreach (["Yes", "No"] as $item)
                <option value="{{ $item }}" @if(@$ad->leased_land == $item) selected @endif>{{ $item }}</option>
            @endforeach
        </select>
    </div>
</div> --}}
{{-- <div class="col-sm-6">
    <div class="form-group">
        <label for="pandl" class="form-label">P and L Statement</label>
        <select class="form-control" id="pandl" name="pandl">
            <option value="" disabled selected>Select P and L Statement</option>
            @foreach (["Yes", "No"] as $item)
                <option value="{{ $item }}" @if(@$ad->pandl == $item) selected @endif>{{ $item }}</option>
            @endforeach
        </select>
    </div>
</div> --}}
<div class="col-sm-6">
    <div class="form-group">
        <label for="owner_exp">Owner Annual Expenses</label>
        <input type="text" data-type="number" class="form-control" name="owner_exp" id="owner_exp" 
            placeholder="Enter Owner Annual Expenses" value="{{ $ad->owner_exp ?? null }}">
    </div>
</div>
<div class="col-sm-6">
    <div class="form-group">
        <label for="owner_inc">Owner Annual Income</label>
        <input type="text" data-type="number" class="form-control" name="owner_inc" id="owner_inc" 
            placeholder="Enter Owner Annual Income" value="{{ $ad->owner_inc ?? null }}">
    </div>
</div>
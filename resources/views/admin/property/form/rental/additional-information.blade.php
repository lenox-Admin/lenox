<div class="col-md-6">
    <div class="form-group">
        <label for="heat" class="form-label">Heat</label>
        <select class="form-control" id="heat" name="heat">
            <option value="" disabled selected>Select Heat</option>
            @foreach (\App\Constants::HEATING_TYPE as $key => $value)
                <option value="{{ $key }}" @if($ad->heat == $key) selected @endif>{{ $value }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback">Please select heating type.</div>
    </div>
</div>
{{-- <div class="col-md-6">
    <div class="form-group">
        <label for="year_built">Year Built</label>
        <input type="text" data-type="number" class="form-control validate-year" min="0" maxlength="4" name="year_built" id="year_built" 
            placeholder="Enter Year Built" value="{{ $ad->year_built ?? null }}">
        <div class="invalid-feedback">Please enter a valid year built.</div>
    </div>
</div> --}}
<div class="col-sm-6">
    <div class="form-group">
        <label for="heating_fuel" class="form-label">Heating Fuel</label>
        <select class="form-control" id="heating_fuel" name="heating_fuel">
            <option value="" disabled selected>Select Heating Fuel</option>
            @foreach (\App\Constants::HEATING_FUEL as $key => $value)
                <option value="{{ $key }}" @if ($ad->heating_fuel == $key) selected @endif>{{ $value }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="parking" class="form-label">Parking *</label>
        <select class="form-control" id="parking" name="parking" required>
            <option value="" disabled selected>Select parking</option>
            @foreach (\App\Constants::PARKING as $key => $value)
                <option value="{{ $key }}" @if($ad->parking == $key) selected @endif>{{ $value }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback">Please select parking.</div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="cats" class="form-label">Cats *</label>
        <select class="form-control" id="cats" name="cats" required>
            <option value="" disabled selected>Select cats</option>
            @foreach (\App\Constants::CATS as $key => $value)
                <option value="{{ $key }}" @if($ad->cats == $key) selected @endif>{{ $value }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback">Please select cats.</div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="dogs" class="form-label">Dogs *</label>
        <select class="form-control" id="dogs" name="dogs" required>
            <option value="" disabled selected>Select dogs</option>
            @foreach (\App\Constants::DOGS as $key => $value)
                <option value="{{ $key }}" @if($ad->dogs == $key) selected @endif>{{ $value }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback">Please select dogs.</div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="laundry" class="form-label">Laundry *</label>
        <select class="form-control" id="laundry" name="laundry" required>
            <option value="" disabled selected>Select laundry</option>
            @foreach (\App\Constants::LAUNDRY as $key => $value)
                <option value="{{ $key }}" @if($ad->laundry == $key) selected @endif>{{ $value }}</option>
            @endforeach
        </select>
        <div class="invalid-feedback">Please select laundry.</div>
    </div>
</div>

<div class="col-md-12">
    <p class="heading-line" style="font-size: 24px; margin-bottom:14px;">Amenities</p>
</div>
<div class="col-md-12">
    <div class="checkbox-group">
        @foreach (\App\Constants::AMENITIES as $key => $value)
            <label for="{{ $key }}" class="checkbox-label">
                <input type="checkbox" id="{{ $key }}" name="{{ $key }}" value="1" @if(@$ad->{$key} == 1) checked @endif>{{ $value }}
            </label>
        @endforeach
    </div>
</div>
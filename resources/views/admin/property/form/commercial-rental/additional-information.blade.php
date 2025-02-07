<div class="col-md-6">
    <div class="form-group">
        <label for="sqft_price">Price per sq. feet</label>
        <input type="number" class="form-control" name="sqft_price" id="sqft_price" 
            placeholder="Enter Price" value="{{ $ad->sqft_price ?? null }}">
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="comm_use">Property Use</label>
        <input type="number" class="form-control" name="comm_use" id="comm_use" 
            placeholder="Enter Property Use" value="{{ $ad->comm_use ?? null }}">
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="sqft_price">Location Description</label>
        <textarea name="location" class="form-control" id="location" cols="30" rows="4"></textarea>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="building_class">Building Class</label>
        <input type="number" class="form-control" name="building_class" id="building_class" 
            placeholder="Enter Building Class" value="{{ $ad->building_class ?? null }}">
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label for="year_built">Year Built</label>
        <select class="form-control" name="year_built" id="year_built">
            <option value="" selected disabled>Please select a year built</option>
            @foreach ($yearDropDownArray as $year)
                <option value="{{ $year }}" @if($ad->year_built == $year) selected @endif>{{ $year }}</option>
            @endforeach
        </select>
    </div>
</div>
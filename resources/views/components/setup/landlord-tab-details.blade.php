<!-- Tab 3: My Company - Landlord-->
<div class="row" id="landlordFormTab">
    <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Back </button>
    <p class="center-line">My Address
        <span>This is your residential address and not the address of the property you want to sell/lease. 
            You can also put in a secondary contact number and if you are an owner with multiple properties or if you have a website you can add it.</span>
    </p>
    <div class="company-container">
        <div class="col-sm-12">
            <div class="form-group">
                <label for="autocomplete" class="form-label">Find Your Address</label>
                <input id="autocomplete-landlord" class="form-control autocomplete" type="text" placeholder="Start typing an address (e.g., 1600 Amphitheatre Parkway)">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="street-number-id-1" class="form-label">Street Number *</label>
                <input type="text" class="form-control" id="street-number-id-1" name="street_num" autocomplete="address-line1" placeholder="ex: 94" required>
                <div class="invalid-feedback">Please enter a valid street number.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="street-name-id-1" class="form-label">Street Name *</label>
                <input type="text" class="form-control" id="street-name-id-1" name="street_name" placeholder="ex: Washington St" required>
                <div class="invalid-feedback">Please enter a valid street name.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="street-type-id-1" class="form-label">Street Type</label>
                <input type="text" id="street-type-id-1" class="form-control" name="street_type" placeholder="ex: Avenue">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="unit-num-id-1" class="form-label">Unit No</label>
                <input type="text" class="form-control" id="unit-num-id-1" name="unit_no" placeholder="Enter Unit Number">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="zip-id-1" class="form-label">Zip *</label>
                <input type="number" class="form-control" id="zip-id-1" name="zip" placeholder="ex: 10001" required>
                <div class="invalid-feedback">Please enter a valid zip code.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="city-select-id-1" class="form-label">City *</label>

                <select class="form-control city-select" name="city" required>
                    <option value="" disabled selected>Select a City</option>
                    @foreach (\App\City::getAllCities() as $item)
                        <option value="{{ $item->city_name }}" data-city="{{ $item->city_name }}" data-state="{{ $item->state->state_name ?? '' }}">
                            {{ $item->city_name }} ,&nbsp; {{ $item->state->state_name ?? '' }}
                        </option>
                    @endforeach
                </select>
                <div class="invalid-feedback">Please select a city.</div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <label for="state-select-id-1" class="form-label">State *</label>
                <select class="form-control state-select" name="state" required>
                    <option value="" disabled selected>Select a State</option>
                    @foreach (\App\State::getAllStates() as $item)
                        <option value="{{ $item->state_name }}">{{ $item->state_name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback">Please select a state.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="office-phone-id-1" class="form-label">Secondary No. *</label>
                <input type="tel" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" class="form-control mobile" id="office-phone-id-1" name="office" placeholder="ex: (555) 555-1234" required>
                <div class="invalid-feedback">Please enter a valid phone number.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="website-id-1" class="form-label">Website</label>
                <input type="text" class="form-control url-input" id="website-id-1" name="website" placeholder="Enter your website URL">
                <div class="invalid-feedback">Please enter a valid website URL.</div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <button class="form-control next-btn next-btn-click">Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
            </div>
        </div>
    </div>
</div>
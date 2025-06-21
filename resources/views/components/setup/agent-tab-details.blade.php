<!-- Tab 3: My Company - Agent -->
<div class="row" id="realtorFormTab">
    <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Back </button>
    <p class="center-line">My Company
        <span>Enter your companies address and not the address of the property you want to sell/lease. You can also put in a secondary contact number or office line and you can also link to your individual page or company website
        </span>
    </p>
    <div class="company-container">
        <div class="col-sm-12">
            <div class="form-group">
                <label for="company-name-id" class="form-label">Company Name *</label>
                <input type="text" class="form-control limit-20-alpha-numeric" id="company-name-id" name="company" placeholder="ex: Lenox Property" maxlength="20" required>
                <div class="invalid-feedback">Please enter a valid company name.</div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <label for="autocomplete" class="form-label">Find Your Companies Address</label>
                <input id="autocomplete-realtor" class="form-control autocomplete" type="text" placeholder="Start typing an address (e.g., 1600 Amphitheatre Parkway)">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="street-number-id" class="form-label">Street Number *</label>
                <input type="text" class="form-control" id="street-number-id" name="street_num" autocomplete="address-line1" placeholder="ex: 94" required>
                <div class="invalid-feedback">Please enter a valid street number.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="street-name-id" class="form-label">Street Name *</label>
                <input type="text" class="form-control" id="street-name-id" name="street_name" placeholder="ex: Washington St" required>
                <div class="invalid-feedback">Please enter a valid street name.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="street-type-id" class="form-label">Street Type</label>
                <input type="text" id="street-type-id" class="form-control" name="street_type" placeholder="ex: Avenue">
                <div class="invalid-feedback">Please select a street type.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="unit-num-id" class="form-label">Unit No</label>
                <input type="text" class="form-control" id="unit-num-id" name="unit_no" placeholder="Enter Unit Number">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="zip-id" class="form-label">Zip *</label>
                <input type="number" class="form-control" id="zip-id" name="zip" placeholder="ex: 10001" required>
                <div class="invalid-feedback">Please enter a valid zip code.</div>
            </div>
        </div>

        <div class="form-group">
            <div class="col-sm-6">
                <label for="city-select-id" class="form-label">City *</label>
                <select class="form-control city-select" id="city-select-id" name="city" required>
                    <option value="" disabled selected>Select a City</option>
                    @foreach (\App\City::getAllCities() as $item)
                        <option 
                            value="{{ $item->city_name }}" 
                            data-city="{{ $item->city_name }}" 
                            data-state="{{ $item->state->state_name ?? '' }}">
                            {{ $item->city_name }}, &nbsp;{{ $item->state->state_name ?? '' }}
                        </option>
                    @endforeach
                </select>
                <div class="invalid-feedback">Please select a city.</div>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group">
                <label for="state-select-id" class="form-label">State *</label>
                <select class="form-control state-select" id="state-select-id" name="state" required>
                    <option value="" disabled selected>Select a State</option>
                    @foreach (\App\State::getAllStates() as $state)
                        <option value="{{ $state->state_name }}">{{ $state->state_name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback">Please select a state.</div>
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group">
                <label for="office-phone-id" class="form-label">Office Phone</label>
                <input type="tel" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" class="form-control mobile" id="office-phone-id" name="office" placeholder="ex: (555) 555-1234">
                <div class="invalid-feedback">Please enter a valid phone number.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="website-id" class="form-label">Website</label>
                <input type="text" class="form-control url-input" id="website-id" name="website" placeholder="Enter your website URL">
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
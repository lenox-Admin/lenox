<!-- Tab 3: My Company - Business Owner-->
<div class="row" id="businessOwnerFormTab">
    <button class="back-btn"><i class="fa fa-solid fa-angle-left"></i> &nbsp; Back </button>
    <p class="center-line">My Business
        <span>Enter your companies address and not the address of the property you want to sell/lease. 
                You can also put in a secondary contact number or office line and you can link to your individual page or company website</span>
    </p>
    <div class="company-container">
        <div class="col-sm-12">
            <div class="form-group">
                <label for="select-professional" class="form-label">What type of professional are you *</label>
                <select class="form-control" id="select-professional" name="category" required>
                    <option value="" disabled selected>Select a category</option>
                    @foreach (\App\Constants::PROF_CATEGORY as $key => $value)
                        <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback">Please enter a valid category.</div>
            </div>
        </div>

        <div class="col-sm-12" id="subcat_wrap" style="display:none">
            <div class="form-group">
                <label for="subcat" class="form-label">Subcategory *</label>
                <select class="form-control" id="subcat" name="subcat" required>
                    <option value="">Subcategory Type</option>
                    <option value="alarms">Alarm Companies</option>
                    <option value="appliances">Appliances & Repair</option>
                    <option value="carpets">Carpet Install/Cleaning</option>
                    <option value="driveways">Driveway Paving/Sealing</option>
                    <option value="eletricians">Electrical Contractors</option>
                    <option value="fences">Fencing Contractors</option>
                    <option value="garages">Garage Doors</option>
                    <option value="gutters">Gutter Install/Cleaning</option>
                    <option value="handymen">Handymen</option>
                    <option value="theaters">Home Theater</option>
                    <option value="hvac">HVAC Specialists</option>
                    <option value="landscapers">Landscaping/Tree Service</option>
                    <option value="painters">Painting Companies</option>
                    <option value="pests">Pest Control</option>
                    <option value="pools">Pool Companies</option>
                    <option value="plumbers">Plumbing Companies</option>
                    <option value="roofers">Roofing Companies</option>
                    <option value="septic">Septic Services</option>
                    <option value="siding">Siding Companies</option>
                    <option value="tiles">Tile Contractors</option>
                    <option value="windows">Window Contractors</option>
                </select>
                <div class="invalid-feedback">Please enter a valid sub category.</div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <label for="company-name-id-2" class="form-label">Company Name *</label>
                <input type="text" class="form-control" id="company-name-id-2" name="company" placeholder="ex: Lenox Property" required>
                <div class="invalid-feedback">Please enter a valid company name.</div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <label for="autocomplete" class="form-label">Find Your Companies Address</label>
                <input id="autocomplete-business" class="form-control autocomplete" type="text" placeholder="Start typing an address (e.g., 1600 Amphitheatre Parkway)">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="street-number-id-2" class="form-label">Street Number *</label>
                <input type="text" class="form-control" id="street-number-id-2" name="street_num" autocomplete="address-line1" placeholder="ex: 94" required>
                <div class="invalid-feedback">Please enter a valid street number.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="street-name-id-2" class="form-label">Street Name *</label>
                <input type="text" class="form-control" id="street-name-id-2" name="street_name" placeholder="ex: Washington St" required>
                <div class="invalid-feedback">Please enter a valid street name.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="street-type-id-2" class="form-label">Street Type *</label>
                <input type="text" id="street-type-id-2" class="form-control" name="street_type" placeholder="ex: Avenue" required>
                <div class="invalid-feedback">Please select a street type.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="unit-num-id-2" class="form-label">Unit No</label>
                <input type="text" class="form-control" id="unit-num-id-2" name="unit_no" placeholder="Enter Unit Number">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="zip-id-2" class="form-label">Zip *</label>
                <input type="number" class="form-control" id="zip-id-2" name="zip" placeholder="ex: 10001" required>
                <div class="invalid-feedback">Please enter a valid zip code.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="city-select-id-2" class="form-label">City *</label>
                <select class="form-control" id="city-select-id-2" name="city" required>
                    <option value="" disabled selected>Select a City</option>
                    @foreach (\App\City::getAllCities() as $item)
                    <option value="{{ $item->city_name }}">{{ $item->city_name }}</option>
                @endforeach
                </select>
                <div class="invalid-feedback">Please select a city.</div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <label for="state-select-id-2" class="form-label">State *</label>
                <select class="form-control" id="state-select-id-2" name="state" required>
                    <option value="" disabled selected>Select a State</option>
                    <option value="Rhode Island">Rhode Island</option>
                </select>
                <div class="invalid-feedback">Please select a state.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="office-phone-id-2" class="form-label">Office Phone</label>
                <input type="tel" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" class="form-control input-phone" id="office-phone-id-2" name="office" placeholder="ex: (555) 555-1234">
                <div class="invalid-feedback">Please enter a valid phone number.</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="website-id-2" class="form-label">Website</label>
                <input type="text" class="form-control url-input" id="website-id-2" name="website" placeholder="Enter your website URL">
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
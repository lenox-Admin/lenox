<form action="{{ route('register_user') }}" method="POST">
    {{ csrf_field() }}

    <p class="It-appears-that-this">It appears this is your first time logging in. Let's get you set up!
        <br />Please select your main area of interest today from the choices below.</p>
    <div class="grid-container-admin"></div>
    <p class="I-am-looking-to ">I am looking to:</p>
    <div class="grid-container"></div>
    <div class="row">
        <div class="col-md-4" id="saveuser-select">
            <label>
                <input type="radio" name="user_type" value="saveuser">
                <img class="div-shadow" src="{{ asset('assets/img/buy-or-lease.jpg') }}" />
            </label>
        </div>
        <div class="col-md-4">
            <label>
                <input type="radio" name="user_type" value="seller_select" id="seller_select">
                <img class="div-shadow" src="{{ asset('assets/img/sell-or-lease.jpg') }}" />
            </label>
        </div>
        <div class="col-md-4" id="prof-select">
            <label>
                <input type="radio" name="user_type" value="prof">
                <img class="div-shadow" src="{{ asset('assets/img/advertise-my-business.jpg') }}" />
            </label>
        </div>
    </div>
    <div class="grid-container"></div>
    <div class="col-lg-12" id="seller-select" style="display:none;">
        <p class="I-am-looking-to ">Who are you?</p>
        <div class="grid-container"></div>
        <div class="col-md-3">
            &nbsp;
        </div>
        <div class="col-md-3">
            <label>
                <input type="radio" name="user_type" value="agent">
                <img class="div-shadow" src="{{ asset('assets/img/realtor.jpg') }}" />
            </label>
        </div>
        <div class="col-md-3">
            <label>
                <input type="radio" name="user_type" value="landlord">
                <img class="div-shadow" src="{{ asset('assets/img/owner.jpg') }}" />
            </label>
        </div>
        <div class="col-md-3">
            &nbsp;
        </div>
    </div>
    <div class="grid-container-admin"></div>
    <div class="form-group" id="start-profile" style="display:none;">
        <button type="submit" id="settings_save_btn" class="btn btn-primary"
            style="background-color:#29679d";>Start my profile</button>
    </div>

</form>
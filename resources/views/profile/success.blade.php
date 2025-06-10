<div class="container text-center">
    <!-- Main Box -->
    <div class="success-custom-box">
        <div class="row">
            <div class="col-sm-12 mb-5">
                <img class="div-shadow" src="{{ asset('assets/images/green-check.png') }}" />
                <h4>
                    Congratulations. <br> Your profile is complete</h4>
                @if($user->is_prof())
                    <p>Please check your ad to ensure the information is<br>
                        correct and that it is displaying correctly
                    </p>
                @else
                    <p>You can now enter your properties for sale or for rent for free!<br>
                        Make sure to double check your ads to ensure the information is correct<br>
                         and displaying correctly. Good luck!
                    </p>
                @endif
            </div>
            @if($user->is_prof())
                <div class="col-sm-5">
                    <div class="form-group">
                        <a href="{{ route('prof_ad', $user->id) }}" class="form-control later-btn">View your Ad</a>
                    </div>
                </div>
                <div class="col-sm-7">
                    <div class="form-group">
                        <a href="{{ route('profile.main') }}" class="form-control complete-btn">Edit your page</a>
                    </div>
                </div>
            @else
                <div class="col-sm-4">
                    <div class="form-group">
                        <a href="{{ route('new-dashboard') }}" class="form-control later-btn">I'll do it later</a>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-sm-8">
                        <a href="{{ route('new-dashboard.property.create', 'address') }}" class="form-control complete-btn">Add your first property</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
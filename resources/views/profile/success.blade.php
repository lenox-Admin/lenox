<div class="container text-center">
    <!-- Main Box -->
    <div class="success-custom-box">
        <div class="row">
            <div class="col-sm-12 mb-5">
                <img class="div-shadow" src="{{ asset('assets/images/green-check.png') }}" />
                <h4>
                    Congratulations. <br> Your profile is complete</h4>
                {{-- <p>
                    Display a message here that prompts <br>
                    users to add all of their properties
                </p> --}}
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
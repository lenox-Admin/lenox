@if ($user->is_agent() || $user->is_landlord())
    @php
        $adsCounts = $user->getAdsCounts();
    @endphp
    <div class="main-content">
        <div class="row">
            <div class="col-md-12 col-xs-12 owner-welcome-container">
                <div class="row align-center">
                    <div class="col-md-4 col-xs-12"></div>
                    <div class="col-md-4 col-xs-12">
                        <div class="signup-welcome-text text-center">
                            <span class="profile-icon-full">
                                <img src="{{ $user->getWelcomeImg() }}" alt="Icon Profile">
                            </span>
                            <p class="welcome-text">Welcome Back, <span class="text-blue">{{ $user->first_name }}!</span></p>
                        </div>
                    </div>
                    <div class="col-md-4 col-xs-12">
                        <a style="float: right; margin: 70px 0 0;" href="{{ route('new-dashboard.property.create', 'address') }}" class="btn btn-primary light-blue-button">Add Property</a>
                    </div>
                </div>

                <div class="mt-4">
                    <h4>Account Summary</h4>
                    <div class="row mt-5">
                        <div class="col-md-4">
                            <div class="summary-card total-properties">
                                <h3 class="text-primary">{{ $adsCounts['total_properties'] }}</h3>
                                <p>Total Properties</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="summary-card active-properties">
                                <h3 class="text-success">{{ $adsCounts['active_properties'] }}</h3>
                                <p>Active Properties</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="summary-card inactive-properties">
                                <h3 class="text-danger">{{ $adsCounts['inactive_properties'] }}</h3>
                                <p>Inactive Properties</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="main-content dashboard-main-content">
        <div class="row">
            <div class="col-md-6 col-xs-12">
                <div class="signup-welcome-text">
                    <span class="profile-icon-full">
                        <img src="{{ $user->getWelcomeImg() }}" alt="Icon Profile">
                    </span>
                    <p class="welcome-text">Welcome, <span class="text-blue">{{ $user->first_name }}!</span></p>
                    @if (session('signupCompleted'))
                        <h2>Congratulations!</h2>
                        <p>Your sign up is complete!</p>
                        {{ session()->forget('signupCompleted') }}
                    @endif
                </div>
                <div class="signup-text">
                    <p>You can now save properties and share them with your spouse, parents, loved ones or anyone else that you think may be interested. You can also be instantly notified when properties are newly entered into our system, by saving your search criteria which will result in our system instantly sending you an email with all the new listings within that criteria.</p>
                    <p>We encourage you to also research professionals such as local real estate agents, mortgage people, real estate attorneys, or home improvement pros who may guide you through the process. You can save these individuals on your dashboard as well and share them too.</p>
                    @if ($user->is_saveuser())
                        <a class="light-blue-button" href="{{ route('home') }}" target="_blank">
                            Start Searching
                            <span class="menu-icon">
                                <img src="{{ asset('assets/img/arrow-white.svg') }}" alt="Icon Arrow">
                            </span>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-md-6 col-xs-12">
                <img class="w-100" src="{{ asset('assets/img/dashboard-img.png') }}" alt="The Future of RealEstate is Here" />
            </div>
        </div>
    </div>
@endif

@php
    $successMessage = request()->query('success');
@endphp

@if ($successMessage)
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(function () {
            var successMessage = {!! json_encode($successMessage) !!};
            console.log('✅ Toastr success:', successMessage);
            toastr.options = {
                closeButton: true,
                progressBar: true,
                timeOut: 5000,
                positionClass: "toast-top-right"
            };
            toastr.success(successMessage, 'Success');
        });
    </script>

    <script>
        if (window.history.replaceState) {
            const url = new URL(window.location);
            url.searchParams.delete('success');
            window.history.replaceState({}, document.title, url.pathname + url.search);
        }
    </script>

@endif
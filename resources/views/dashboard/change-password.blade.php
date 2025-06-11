@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-profile.css?version=1.0.0') }}">
@endsection
@section('main')
    <main class="dashboard">
        <div class="container-fluid">
            <div class="row">
                @include('components.sidebar')
                <div class="main-content pt-3">
                    <form id="submitForm" class="needs-validation" novalidate action="{{ route('new-dashboard.change-password-post') }}" method="POST">
                        @csrf
                        <!-- Basic Info Section -->
                        <div class="card mt-5 mb-4">
                            <div class="card-body">
                                <h2 class="card-title mt-4 mb-6 text-center">Change Password</h2>
                                <div class="row g-3">
                                    <div class="col-sm-6 col-sm-offset-3 col-xs-12">
                                        <div class="col-md-12 mb-5">
                                            <label class="form-label">@lang('app.old_password') *</label>
                                            <input type="password" class="form-control" required placeholder="@lang('app.old_password')" name="old_password" id="old_password" value="">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-12 mb-5">
                                            <label class="form-label">@lang('app.new_password') *</label>
                                            <input type="password" class="form-control" required placeholder="@lang('app.new_password')" name="new_password" id="new_password" value="">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-12 mb-5">
                                            <label class="form-label">@lang('appOLD.confirm_new_password') *</label>
                                            <input type="password" class="form-control" required placeholder="@lang('appOLD.confirm_new_password')" name="new_password_confirmation" id="new_password_confirmation" value="">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" onclick="$('form').trigger('reset');" class="btn btn-lg btn-default btn-cancel">Cancel</button>
                        <button type="submit" class="btn btn-lg btn-primary btn-save">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script src="{{ asset('assets/js/admin-profile.js') }}"></script>
    <script src="{{ asset('assets/js/submit-form.js') }}"></script>
    @if($errors->any())
        <script>
            // Collect all errors into a JS array
            let errors = @json($errors->all());

            // Example: Show errors in alert
            toastr.error(errors.join("\n"));

            // Or you could do something else with the errors array here
            // e.g., display in a custom div, modal, console.log, etc.
        </script>
    @endif

    @if(session('success'))
        <script>
            // Get the success message from PHP and display it in alert or elsewhere
            let successMessage = @json(session('success'));
            //toastr.success(successMessage);

            // Or you could display it in a custom div or modal, etc.
            // Example: document.getElementById('successDiv').innerText = successMessage;
        </script>
    @endif
@endsection

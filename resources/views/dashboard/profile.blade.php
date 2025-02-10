@extends('layout-new.main')
@section('page-css')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/scss/mixins/_forms.scss" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/admin-profile.css?version=1.0.0') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection
@section('main')
<main class="dashboard">
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar')
            @if($userData->user_type == "saveuser")
            @include('components.profile.buyer-profile')
            @elseif ($userData->user_type == "prof")
            @include('components.profile.professional-profile')
            @else
            @include('components.profile.owner-profile')
            @endif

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

@endsection
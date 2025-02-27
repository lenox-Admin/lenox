@extends('layout-new.main')
@section('page-css')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/scss/mixins/_forms.scss" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/admin-profile.css?version=1.0.0') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/cropme.min.css') }}">
<style>
    .delete-icon{
    position: absolute;
    top: 0;
    right: 0;
    height: 32px;
    width: 32px;
    background: rgba(136, 145, 169, 1);
    color: #fff;
    font-size: 18px;
    border-radius: 50%;
    border: 3px solid rgba(255, 255, 255, 1);
    padding: 8px;
    cursor: pointer;
    z-index: 10000; /* Make sure the icon is on top */
    display: flex;
    align-items: center;
    justify-content: center;
}

.cropper-container {
    width: 150px;
    height: 150px;
    margin: auto;
    cursor: pointer;
    position: relative; /* Enable positioning for child elements */
}

.cropme-container {
    background-image: url('../images/profile-avatar.svg'); /* Default image */
    width: 150px;
    height: 150px;
    margin: auto;
    cursor: pointer;
    position: relative;
    /* border: 1px solid rgba(0, 0, 0, 0.5); Rounded border effect */
    border-radius: 50%;
    overflow: hidden;
    background-size: cover;
    background-position: center;
}

.image-wrapper .action-icons {
    display: flex;
    justify-content: space-around;
    font-size: 20px;
}
.loader {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 40px;
    border: 4px solid rgba(255, 255, 255, 0.3);
    border-top: 5px solid #3498db;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

</style>


@endsection
@section('main')
<main class="dashboard">
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar')
            @if($userData->is_saveuser())
                @include('components.profile.buyer-profile')
            @elseif ($userData->is_prof())
                @include('components.profile.professional-profile')
            @else
                @include('components.profile.owner-profile')
            @endif

        </div>
    </div>
</main>
@endsection

@section('page-js')

{{-- <script src="https://code.jquery.com/jquery-1.12.4.js"></script> --}}
{{-- <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> --}}



<!-- jQuery first, then Tether, then Bootstrap JS. -->
<script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="{{ asset('assets/js/cropme.min.js') }}"></script>
<script src="{{ asset('assets/js/admin-profile.js') }}"></script>

@endsection
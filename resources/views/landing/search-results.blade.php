@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
@endsection 
@section('main')
<main>
    @include('components.landing.search-filters-widget')
    <section>
        <div class="container-fluid">
            <div class="row" id="searchResults">
                {{-- @include('components.landing.search-results') --}}
            </div>
        </div>
    </section>
</main>
@endsection 
@section('page-js')
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>

<script src="{{ asset('assets/js/jquery.bxslider.js') }}"></script>
<script src="{{ asset('assets/js/jquery.backstretch.js') }}"></script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&loading=async"></script>
<script>
    // Load ads data
    const icon1 = "{{ asset('assets/img/house-icon.png') }}";
    const markers = [];
    const imageUrl = "{{ url('public/uploads/images') }}";
    // var ads = {};
</script>
<script src="{{ asset('assets/js/search-listing.js') }}"></script>
@endsection
@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/cubeportfolio/css/cubeportfolio.min.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection 
@section('main')
<main>
    @include('components.landing-banner')
</main>
@endsection 
    
@section('page-js')
@endsection

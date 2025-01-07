@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/cubeportfolio/css/cubeportfolio.min.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection
@section('main')
    <main class="dashboard">
        <div class="container-fluid mt-96">
            <div class="row">
                @include('components.sidebar')
                @include('components.dashboard')
            </div>
        </div>
    </main>
@endsection

@section('page-js')
@endsection

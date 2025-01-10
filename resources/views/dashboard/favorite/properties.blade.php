@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection
@section('main')
    <main class="dashboard">
        <div class="container-fluid mt-96">
            <div class="row">
                @include('components.sidebar')
                @include('components.datatable', [
                    'tableId' => 'propertiesId',
                ])
            </div>
        </div>
    </main>
@endsection

@section('page-js')
<script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.8.0/jquery.dataTables.min.js"></script>
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    
    <script>
        // var $j = jQuery.noConflict();
        $(document).ready(function() {

            $('#propertiesId').DataTable({
               
            });
        });
    </script>
@endsection

@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <style>
        .table {
            background-color: #fff;
            border-bottom: 1px solid #eee;
        }
        .table tbody tr:hover {
            cursor: pointer;
            background-color: #eee;
        }
        .table tbody tr td {
            padding: 10px;
            vertical-align: middle;
            border-top-color: #eee;
        }
        .table tbody tr.selected td {
            background-color: #eee;
        }
        .table tr td:first-child {
            width: 38px;
        }
        .table tr td:nth-child(2) {
            width: 35px;
        }
        .table .media-photo {
            width: 35px;
        }
        .table .media-body {
            display: block;
            /* Had to use this style to force the div to expand (wasn't necessary with my bootstrap version 3.3.6) */
        }
        .table .media-meta {
            font-size: 11px;
            color: #999;
        }
        .table .media .title {
            color: #2BBCDE;
            font-size: 14px;
            font-weight: bold;
            line-height: normal;
            margin: 0;
        }
        .table .media .title span {
            font-size: .8em;
            margin-right: 20px;
        }
        .table .media .title span.pagado {
            color: #5cb85c;
        }
        .table .media .title span.pendiente {
            color: #f0ad4e;
        }
        .table .media .title span.cancelado {
            color: #d9534f;
        }
        .table .media .summary {
            font-size: 14px;
        }
    </style>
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

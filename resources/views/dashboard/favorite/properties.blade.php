@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.8/css/dataTables.bootstrap.min.css">
    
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
        .status-active {
            background: rgba(13, 179, 197, 1);
        }
    </style>
@endsection
@section('main')
    <main class="dashboard">
        <div class="container-fluid mt-96">
            <div class="row">
                @include('components.sidebar')
                <div class="main-content">
                    <div class="row">
                        <div class="col-md-12">
                            <table id="propertiesId" class=" table-responsive table display table-striped">
                                <thead>
                                    <tr>
                                        <th>PHOTOS</th>
                                        <th>NAME</th>
                                        <th>ADDRESS</th>
                                        <th>PRICE</th>
                                        <th>STATUS</th>
                                        {{-- <th>ACTION</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ads as $ad)                
                                        <tr>
                                            <td>
                                                <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                    <img src="{{ media_url($ad->feature_img) }}" class="thumb-listing-table w-100" alt="">
                                                </a>
                                            </td>
                                            <td>
                                                <p class="text-muted">
                                                    {{ $ad->title }}
                                                </p>
                                            </td>
                                            <td>
                                                <p class="text-muted">
                                                    {{ $ad->street_num }} {{ $ad->street_name }} {{ $ad->street_type }} {{ $ad->new_city }}, {{ $ad->new_state }}
                                                </p>
                                            </td>
                                            <td>
                                                @if($ad->price != 0)
                                                    ${{ number_format($ad->price) }}
                                                @elseif($ad->sqft_price)
                                                    ${{ number_format($ad->sqft_price) }}/SQFT
                                                @endif
                                            </td>
                                            <td>
                                                {{-- <p class="text-muted">
                                                    {{ $ad->status }}
                                                </p> --}}
                                                <span class="badge badge-pill status-active">Active</span>
                                            </td>
                                            <td>
                                                <p class="text-primary">
                                                    Remove
                                                </p>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
    </main>
@endsection

@section('page-js')
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" defer="defer"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/dataTables.bootstrap.min.js" defer="defer"></script>

    <script>
        // var $j = jQuery.noConflict();
        $(document).ready(function() {

            $('#propertiesId').DataTable({});
        });
    </script>
@endsection

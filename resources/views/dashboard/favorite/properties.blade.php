@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.8/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-table.css?version=1.0.1') }}">
    @endsection
@section('main')
    <main class="dashboard">
        <div class="container-fluid">
            <div class="row">
                @include('components.sidebar')
                <div class="main-content pt-3">
                    <h3 class="fw-600">Favorite Properties</h3>
                    <div class="row mt-5">
                        <div class="col-md-12">
                            <table id="propertiesId" class="table-responsive table display">
                                <thead class="grey-text">
                                    <tr>
                                        <th>PHOTOS</th>
                                        <th>NAME</th>
                                        <th>ADDRESS</th>
                                        <th>PRICE</th>
                                        <th>STATUS</th>
                                        <th>ACTION</th>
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
                                                <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                    <h5 class="blue-text">{{ $ad->title }}</h5>
                                                </a>
                                                <p class="grey-text">
                                                    {{ $ad->category_text }}
                                                </p>
                                            </td>
                                            <td>
                                                <p class="text-left">
                                                    {{ $ad->street_num }} {{ $ad->street_name }} {{ $ad->street_type }},
                                                    <br>{{ $ad->city_text }}, {{ $ad->state_text }}
                                                    <br>{{ $ad->zipcode }}
                                                </p>
                                            </td>
                                            <td class="text-left blue-text fw-500">
                                                @if($ad->price != 0)
                                                    ${{ number_format($ad->price) }}
                                                @elseif($ad->sqft_price)
                                                    ${{ number_format($ad->sqft_price) }}/SQFT
                                                @endif
                                            </td>
                                            <td class="text-left">
                                                <span class="badge badge-pill status-{{ strtolower($ad->ad_status_badge) }}">{{ $ad->ad_status_badge }}</span>
                                            </td>
                                            <td class="text-left" data-share-url="{{ route('single_ad', $ad->slug) }}">
                                                <div class="d-inline">
                                                    <!-- Remove Icon -->
                                                    <a href="{{ route('new-dashboard.favorite.property.remove', $ad->id) }}" class="remove-icon" title="Remove">
                                                        <i class="glyphicon glyphicon-trash"></i>
                                                    </a>
                                                    
                                                    @include('dashboard.favorite.share-icon-component')
                                                </div>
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
    <script src="{{ asset('assets/js/favorite.js') }}"></script>

    <script>
        // var $j = jQuery.noConflict();
        $(document).ready(function() {

            $('#propertiesId').DataTable({
                "bLengthChange": false,
                "bFilter": false,
                "bInfo": false,
                "bSort": true,
                "order": [],  // Prevent any default sorting on load
                "columnDefs": [
                    {
                        orderable: false,
                        targets: [-1,0] // Disable sorting for the first and second columns
                    }
                ],
                language: {
                    paginate: {
                        previous: '<i class="glyphicon glyphicon-chevron-left"></i>', // Left arrow
                        next: '<i class="glyphicon glyphicon-chevron-right"></i>'   // left arrow
                    },
                    emptyTable: "You do not have any favorite property" // Message for no data
                },
                drawCallback: function (settings) {
                    const api = this.api();
                    const pagination = $(this).closest('.dataTables_wrapper').find('.dataTables_paginate');
                    // Check if the table has rows
                    if (api.rows().data().length === 0) {
                        pagination.hide(); // Hide pagination if no data
                    } else {
                        pagination.show(); // Show pagination if data is present
                    }
                }
            });
        });
    </script>
@endsection

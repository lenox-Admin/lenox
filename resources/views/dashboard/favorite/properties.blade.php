@extends('layout-new.main')
@section('page-css')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.8/css/dataTables.bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/custom-table.css?version=1.0.1') }}">
<link rel="stylesheet" href="{{ asset('assets/css/admin-profile.css?version=1.0.0') }}">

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
                        <table id="propertiesTableId" class="table-responsive table display">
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

                                            <!-- Share Icon with Dropdown -->
                                            <div class="btn-group share-dropdown">
                                                <button type="button" class="btn btn-link dropdown-toggle share-button" data-toggle="modal"
                                                    data-ad="{{ json_encode([
                                                        'id' => $ad->id,
                                                        'image' => media_url($ad->feature_img),
                                                        'detail_page' => route('single_ad', $ad->slug),
                                                        'address' => abbreviateAddress($ad->street_num . ' ' . $ad->street_name . ' ' . $ad->street_type_text . "\n" .
                                                            optional($ad->city)->city_name . ', ' . optional($ad->state)->state_name . ' ' . $ad->zipcode),
                                                        'city' => optional($ad->city)->city_name,
                                                        'state' => optional($ad->state)->state_name,
                                                        'zip' => $ad->zipcode,
                                                        'price' => $ad->price,
                                                        'beds' => $ad->beds,
                                                        'baths' => $ad->attached_bath + ($ad->half_bath * 0.5), // Assuming half_bath exists
                                                        'square_unit_space' => $ad->square_unit_space,
                                                        'sale_type' => $ad->sale_type,
                                                        'lot_size' => $ad->lot_size,
                                                        'lot_size_unit' => $ad->lot_size_unit,
                                                        'category' => $ad->category,
                                                        'building_size' => $ad->building_size,
                                                        'space_available' => $ad->space_available
                                                    ]) }}" data-target="#shareModal" aria-haspopup="true" aria-expanded="false" id="{{ $ad->id }}">
                                                    <i class="glyphicon glyphicon-share"></i>
                                                </button>
                                            </div>

                                            <!-- <div class="btn-group share-dropdown">
                                                        <button type="button" class="btn btn-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="glyphicon glyphicon-share"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a href="#" class="share-option" data-platform="facebook">
                                                                <i class="fa fa-facebook"></i>&nbsp;&nbsp; Facebook
                                                            </a></li>
                                                            <li><a href="#" class="share-option" data-platform="twitter">
                                                                <i class="fa fa-twitter"></i> Twitter
                                                            </a></li>
                                                            <li><a href="#" class="share-option" data-platform="linkedin">
                                                                <i class="fa fa-linkedin"></i> &nbsp;&nbsp; LinkedIn
                                                            </a></li>
                                                            <li><a href="#" class="share-option" data-platform="pinterest">
                                                                <i class="fa fa-pinterest"></i>&nbsp;&nbsp; Pinterest
                                                            </a></li>
                                                            <li><a href="#" class="share-option" data-platform="copy-url">
                                                                <i class="fa fa-link"></i>&nbsp;&nbsp; Copy URL
                                                            </a></li>
                                                        </ul>
                                                    </div> -->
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

@include('components.dashboard.share-property-modal')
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

        $('#propertiesTableId').DataTable({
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
            drawCallback: function(settings) {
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="{{ asset('assets/js/share-property.js?version=1.0.0') }}"></script>

@endsection
@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.8/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-table.css') }}">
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
                                <thead class="grey-text">
                                    <tr>
                                        <th>PHOTOS</th>
                                        <th>NAME</th>
                                        <th>ADDRESS</th>
                                        <th style="text-align: right">PRICE</th>
                                        <th style="text-align: right">STATUS</th>
                                        <th style="text-align: right">ACTION</th>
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
                                                <h5 class="blue-text">{{ $ad->title }}</h5>
                                                <p class="grey-text">
                                                    {{ $ad->category_text }}
                                                </p>
                                            </td>
                                            <td>
                                                <p class="text-center">
                                                    {{ $ad->street_num }} {{ $ad->street_name }} {{ $ad->street_type }},
                                                    <br>{{ $ad->city_text }}, {{ $ad->state_text }}
                                                </p>
                                            </td>
                                            <td class="text-center blue-text">
                                                @if($ad->price != 0)
                                                    ${{ number_format($ad->price) }}
                                                @elseif($ad->sqft_price)
                                                    ${{ number_format($ad->sqft_price) }}/SQFT
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-pill status-{{ strtolower($ad->ad_status_badge) }}">{{ $ad->ad_status_badge }}</span>
                                            </td>
                                            <td class="text-center">
                                                <a class="blue-text" href="{{ route('new-dashboard.favorite.property.remove', $ad->id) }}">
                                                    Remove
                                                </a>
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

            $('#propertiesId').DataTable({
                "bLengthChange": false,
                "bFilter": false,
                "bInfo": false,
                "bSort": false
            });
        });
    </script>
@endsection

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
                    <h3 class="fw-600">Leads</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <table id="leadsTableID" class="table-responsive table display">
                                <thead class="grey-text">
                                    <tr>
                                        <th style="width: 5%">Name</th>
                                        <th style="width: 5%">Email</th>
                                        <th style="width: 10%">Property</th>
                                        <th style="width: 10%">Address</th>
                                        <th style="width: 25%">Message</th>
                                        <th style="width: 10%">Created At</th>
                                        <th style="width: 5%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($leads as $item)
                                        <tr>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->email }}</td>
                                            <td>
                                                @if (!empty($item->slug))
                                                    <a href="{{ route('single_ad', ['ad' => $item->slug]) }}" target="_blank">
                                                        {{ $item->ad->title ?? '-' }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>
                                                @if (!empty($item->ad))
                                                    <p class="text-left">
                                                        {{ $item->ad->street_num }} {{ $item->ad->street_name }} {{ $item->ad->street_type }},
                                                        <br>{{ $item->ad->city_text }}, {{ $item->ad->state_text }}
                                                    </p>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $item->message }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->toDayDateTimeString() }}</td>
                                            <td class="text-left">
                                                <!-- Remove Icon -->
                                                <a href="{{ route('new-dashboard.leads.remove', $item->id) }}" class="remove-icon" title="Remove">
                                                    <i class="glyphicon glyphicon-trash"></i>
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

            $('#leadsTableID').DataTable({
                "bLengthChange": false,
                "bFilter": false,
                "bInfo": false,
                "bSort": false,
                language: {
                    paginate: {
                        previous: '<i class="glyphicon glyphicon-chevron-left"></i>', // Left arrow
                        next: '<i class="glyphicon glyphicon-chevron-right"></i>' // Right arrow
                    },
                    emptyTable: "You do not have any lead" // Message for no data
                },
                drawCallback: function(settings) {
                    const api = this.api();
                    const pagination = $(this).closest('.dataTables_wrapper').find(
                        '.dataTables_paginate');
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

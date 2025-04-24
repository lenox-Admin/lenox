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
                    <h3 class="fw-600">Favorite Agents</h3>
                    <div class="row mt-5">
                        <div class="col-md-12">
                            <table id="usersTableId" class="table-responsive table display">
                                <thead class="grey-text ">
                                    <tr>
                                        <th style="width: 20%">NAME</th>
                                        <th style="width: 20%">CRITERIA SUMMARY</th>
                                        <th style="width: 30%">ALERT FREQUENCY</th>
                                        <th style="text-align:center">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($saveSearch as $row)                
                                        <tr>
                                            <td>
                                            <a href="{{ url('/search-results?category=residential_sale&' . $row->query_param) }}" target="_blank">
                                               {{ $row->name }}
                                            </a>
                                            </td>
                                            <td>
                                                {{ $row->data }}
                                            </td>
                                            <td>
                                                {{ $row->alert }}
                                            </td>
                                            
                                            <td>
                                                <div class="d-inline">
                                                    <!-- Action Dropdown -->
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-ellipsis-v"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-right">
                                                            <li><a href="#" data-target="#editSavedSearchModal-{{ $row->id }}" data-toggle="modal" data-id="{{ $row->id }}"><i class="fa fa-edit"></i> Edit</a></li>
                                                            <li><a href="{{ route('new-dashboard.property.saved-searches.remove', $row->id) }}" class="deleteAds"><i class="fa fa-trash"></i>
                                                                    Delete</a></li>
                                                        </ul>

                                                    </div>
                                                </div>
                                            </td>
                                            <!-- Modal for Editing (specific to this row) -->
                                            <div class="modal fade" id="editSavedSearchModal-{{ $row->id }}" tabindex="-1" role="dialog" aria-labelledby="editSavedSearchModalLabel-{{ $row->id }}" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <form method="POST" action="{{ route('new-dashboard.property.saved-searches.edit', $row->id) }}" class="edit-saved-search-form">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $row->id }}">

                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="editSavedSearchModalLabel-{{ $row->id }}">Edit Save Searched</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label>Name</label>
                                                                    <input type="text" name="name" class="form-control" value="{{ $row->name }}">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Criteria Summary</label>
                                                                    <input type="text" readonly class="form-control-plaintext bg-light p-2 rounded" value="{{ $row->data }}">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Alert Frequency</label>
                                                                    <select name="alert_frequency" class="form-control">
                                                                        <option value="rightAway" {{ trim($row->alert) == 'rightAway' ? 'selected' : '' }}>Right Away</option>
                                                                        <option value="daily" {{ trim($row->alert) == 'daily' ? 'selected' : '' }}>Daily</option>
                                                                        <option value="weekly" {{ trim($row->alert) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-primary">Apply Changes</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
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

            $('#usersTableId').DataTable({
                "bLengthChange": false,
                "bFilter": false,
                "bInfo": false,
                "bSort": true, // Enable sorting
                "order": [],  // Prevent any default sorting on load
                "columnDefs": [
                    {
                        orderable: false,
                        targets: [0, 1, -1] // Disable sorting for the first and second columns
                    }
                ],
                language: {
                    paginate: {
                        previous: '<i class="glyphicon glyphicon-chevron-left"></i>', // Left arrow
                        next: '<i class="glyphicon glyphicon-chevron-right"></i>'   // Right arrow
                    },
                    emptyTable: "You do not have any favorite agents" // Message for no data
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

            $('form.edit-saved-search-form').on('submit', function (e) {
                e.preventDefault(); // Prevent normal form submission

                const $form = $(this);
                const formData = $form.serialize();
                const actionUrl = $form.attr('action');

                $.ajax({
                    url: actionUrl,
                    method: 'POST',
                    data: formData,
                    success: function (response) {
                        // ✅ Close the modal
                        $form.closest('.modal').modal('hide');

                        // ✅ Optional: Show success toast or reload the row/table
                        // location.reload(); // uncomment if needed
                        alert('Changes saved successfully!');
                    },
                    error: function (xhr) {
                        alert('Something went wrong. Please try again.');
                    }
                });
            });
        });
    </script>
@endsection

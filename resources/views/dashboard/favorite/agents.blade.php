@extends('layout-new.main')
@section('page-css')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.8/css/dataTables.bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/custom-table.css?version=1.0.1') }}">
<link rel="stylesheet" href="{{ asset('assets/css/admin-profile.css?version=1.0.0') }}">
<style>
    span#email-error,label#email-error {
        color: red;
        display: block;
    }
</style>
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
                                    <th style="width: 18%">PHOTO</th>
                                    <th style="width: 20%">Name</th>
                                    <th style="width: 23%">Company Name</th>
                                    <th style="width: 34%">ADDRESS</th>
                                    <th style="text-align:center; width: 5%;">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($favUsers as $user)
                                <tr>
                                    <td>
                                        <a href="{{ route('agent_ad', $user->id) }}" target="_blank">
                                            <img src="{{ $user->get_photo() }}" class="thumb-listing-table w-100" alt="">
                                        </a>
                                    </td>
                                    <td>
                                        <p class="text-left">{{ $user->name }}</p>
                                    </td>
                                    <td>
                                        <p class="text-left">{{ $user->company }}</p>
                                    </td>
                                    <td>
                                        @if(!empty($user->state && $user->city))
                                            <p class="text-left">
                                                {{ $user->street_num }} {{ $user->street_name }} {{ $user->street_type }},
                                                <br>{{ $user->city }}, {{ $user->state }}
                                                <br>{{ $user->zipcode }}
                                            </p>
                                        @else
                                            <p>-</p>
                                        @endif
                                    </td>

                                    <td class="text-center" data-share-url="{{ route('agent_ad', $user->id) }}">
                                        <div class="d-inline">
                                            <!-- Remove Icon -->
                                            <a href="{{ route('new-dashboard.favorite.user.remove', $user->id) }}" class="remove-iconagent-modal agent-modal" data-id="{{$user->id}}" title="Remove">
                                                <i class="glyphicon glyphicon-trash"></i>
                                            </a>
                                        
                                            <div class="btn-group share-dropdown">
                                                <button type="button" class="btn btn-link dropdown-toggle agent-modal" data-id="{{$user->id}}" data-target="#shareAgentModal" aria-haspopup="true" aria-expanded="false">
                                                    <i class="glyphicon glyphicon-share"></i>
                                                </button>
                                            </div>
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
    <div class="modal fade" id="shareAgentModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel">
        <div class="modal-dialog modal-800" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="shareModalLabel">Share this Agent</h4>
                </div>
                <div class="modal-body" id="agentModalContent">

                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-js')
<!-- jQuery first, then Tether, then Bootstrap JS. -->
<script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
<script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" defer="defer"></script>
<script src="https://cdn.datatables.net/1.10.8/js/dataTables.bootstrap.min.js" defer="defer"></script>
<script src="{{ asset('assets/js/favorite.js') }}"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script>
    // var $j = jQuery.noConflict();
    $(document).ready(function() {

        $('#usersTableId').DataTable({
            "bLengthChange": false,
            "bFilter": false,
            "bInfo": false,
            "bSort": true, // Enable sorting
            "order": [], // Prevent any default sorting on load
            "columnDefs": [{
                orderable: false,
                targets: [0, -1] // Disable sorting for the first and second columns
            }],
            language: {
                paginate: {
                    previous: '<i class="glyphicon glyphicon-chevron-left"></i>', // Left arrow
                    next: '<i class="glyphicon glyphicon-chevron-right"></i>' // Right arrow
                },
                emptyTable: "You do not have any favorite agents" // Message for no data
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

        $('.agent-modal').click(function() {
            var id = $(this).data('id');

            $.ajax({
                url: '/shareagent/' + id,
                type: 'GET',
                success: function(response) {
                    $('#agentModalContent').html(response); // inject HTML
                    $('#shareAgentModal').modal('show'); // show modal
                    $('#shareAgentModal').addClass('in show').css('display', 'block');
                    $('#shareAgentModal').on('shown.bs.modal', function () {
                    // Check if form is present before applying validation
                    if ($('#shareForm').length) {
                        $("#shareForm").validate({
                            rules: {
                                email: {
                                    required: true,
                                    multipleMails: true
                                },
                                description: "required"
                            },
                            messages: {
                                email: {
                                    required: "Please enter at least one email address",
                                    multipleMails: "Please enter valid email addresses separated by semicolons"
                                },
                                description: "Please enter a description"
                            }
                        });
                    }
                });
                },
                error: function(xhr) {
                    //$('#modalContent').html('<p class="text-danger">Something went wrong.</p>');
                    //$('#ajaxModal').modal('show');
                }
            });
        });
    });
</script>
@endsection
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
                                        <th style="width: 20%">PHOTO</th>
                                        <th style="width: 20%">COMPANY LOGO</th>
                                        <th style="width: 30%">ADDRESS</th>
                                        <th style="text-align:center">ACTION</th>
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
                                                <img src="{{ $user->get_agent_logo() }}" class="thumb-listing-table w-100" alt="">
                                            </td>
                                            <td>
                                                <p class="text-left">
                                                    {{ $user->street_num }} {{ $user->street_name }} {{ $user->street_type }},
                                                    <br>{{ $user->city }}, {{ $user->state }}
                                                    <br>{{ $user->zipcode }}
                                                </p>
                                            </td>
                                            
                                            <td class="text-center" data-share-url="{{ route('agent_ad', $user->id) }}">
                                                <div class="d-inline">
                                                    <!-- Remove Icon -->
                                                    <a href="{{ route('new-dashboard.favorite.user.remove', $user->id) }}" class="remove-icon" title="Remove">
                                                        <i class="glyphicon glyphicon-trash"></i>
                                                    </a>
                                                    
                                                    <!-- Share Icon with Dropdown -->
                                                    <div class="btn-group share-dropdown">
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
@endsection

@section('page-js')
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" defer="defer"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/dataTables.bootstrap.min.js" defer="defer"></script>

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

            // Handle social media share actions
            $('#usersTableId').on('click', '.share-option', function(e) {
                e.preventDefault();

                // Get the ad slug from the parent row
                var row = $(this).closest('td');
                var shareUrl = row.data('share-url'); // Retrieve ad slug from row's data attribute

                // Construct the current URL for the ad (replace with your route logic if needed)
                var shareText = "Check out this amazing ad!"; // Customize share text as needed

                var platform = $(this).data('platform');
                
                switch(platform) {
                    case 'facebook':
                        window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(shareUrl), '_blank');
                        break;
                    case 'twitter':
                        window.open('https://twitter.com/intent/tweet?url=' + encodeURIComponent(shareUrl) + '&text=' + encodeURIComponent(shareText), '_blank');
                        break;
                    case 'linkedin':
                        window.open('https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(shareUrl) + '&title=' + encodeURIComponent(shareText), '_blank');
                        break;
                    case 'pinterest':
                        window.open('https://pinterest.com/pin/create/button/?url=' + encodeURIComponent(shareUrl), '_blank');
                        break;
                    case 'copy-url':
                        // Attempt to copy URL to clipboard with fallback for unsupported browsers
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(shareUrl).then(function() {
                                alert("URL copied to clipboard!");
                            }).catch(function(err) {
                                alert("Failed to copy URL: " + err);
                            });
                        } else {
                            // Fallback for browsers that don't support Clipboard API
                            var textArea = document.createElement('textarea');
                            textArea.value = shareUrl;
                            document.body.appendChild(textArea);
                            textArea.select();
                            try {
                                var successful = document.execCommand('copy');
                                alert("URL copied to clipboard!");
                            } catch (err) {
                                alert('Fallback: Unable to copy URL');
                            }
                            document.body.removeChild(textArea);
                        }
                        break;
                    default:
                        console.log("Unknown platform");
                        break;
                }
            });
        });
    </script>
@endsection

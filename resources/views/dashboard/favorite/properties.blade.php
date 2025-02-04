@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.8/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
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
        $(document).on("ready", function() {
            console.log("Document Ready"); // Debugging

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
                        next: '<i class="glyphicon glyphicon-chevron-left"></i>'   // left arrow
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

            // Handle social media share actions
            $('#propertiesTableId').on('click', '.share-option', function(e) {
                e.preventDefault();

                // Get the ad slug from the parent row
                var row = $(this).closest('td');
                var shareUrl = row.data('share-url'); // Retrieve ad slug from row's data attribute

                var shareText = "Check out this amazing property!"; // Customize share text as needed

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
            
            $(document).on("click", ".submenu-toggle", function(e) {
                console.log('asdasd');
                
                var submenu = $(this).next(".dropdown-menu");
                $(".dropdown-menu").not(submenu).hide(); // Hide other dropdowns
                submenu.toggle(); // Toggle submenu visibility
                e.stopPropagation(); // Stop event from closing menu
                e.preventDefault();
            });

            // $(document).on("show.bs.dropdown", ".btn-group", function () {
            //     var $dropdown = $(this).find(".dropdown-menu");
            //     var dropdownWidth = $dropdown.outerWidth();
            //     var windowWidth = $(window).width();
            //     var offset = $(this).offset().left;

            //     // If dropdown goes beyond screen, align it to the left
            //     if (offset + dropdownWidth > windowWidth) {
            //         $dropdown.addClass("dropdown-menu-right");
            //     } else {
            //         $dropdown.removeClass("dropdown-menu-right");
            //     }
            // });

        });


    </script>
@endsection

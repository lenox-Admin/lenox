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

                                            <!-- Share Icon with Dropdown -->
                                            <div class="btn-group share-dropdown">
                                                <button type="button" class="btn btn-link dropdown-toggle" data-toggle="modal" data-target="#shareModal" aria-haspopup="true" aria-expanded="false" id="{{ $ad->id }}">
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

<!-- Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="shareModalLabel">SHARE THIS LISTING</h4>
            </div>
            <div class="modal-body">
                <form id="shareForm">
                    @csrf
                    <input type="hidden" id="adId" name="adId">
                    <div class="form-group">
                        <label for="email">Email address*</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" required>
                        <small id="emailHelp" class="form-text text-muted">Note: to send this property to multiple individuals, insert a semi-colon between each recipient's email address.</small>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description" required></textarea>
                    </div>
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" id="send_me_copy" name="send_me_copy">
                            Send me copy
                        </label>
                    </div>
                    <p class="p-warning">Lenox Properties has taken a strong stance against the practice of sending unsolicited commercial emails, also known as "spam". Please send these emails only to people you know who would be interested in this property. If someone asks you not to send these emails to them, please comply.</p>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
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

<script>
    // var $j = jQuery.noConflict();
    $(document).ready(function() {

        $('#propertiesId').DataTable({
            "bLengthChange": false,
            "bFilter": false,
            "bInfo": false,
            "bSort": true,
            "order": [], // Prevent any default sorting on load
            "columnDefs": [{
                orderable: false,
                targets: [-1, 0] // Disable sorting for the first and second columns
            }],
            language: {
                paginate: {
                    previous: '<i class="glyphicon glyphicon-chevron-left"></i>', // Left arrow
                    next: '<i class="glyphicon glyphicon-chevron-left"></i>' // left arrow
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

        // Handle social media share actions
        $('#propertiesId').on('click', '.share-option', function(e) {
            e.preventDefault();

            // Get the ad slug from the parent row
            var row = $(this).closest('td');
            var shareUrl = row.data('share-url'); // Retrieve ad slug from row's data attribute

            var shareText = "Check out this amazing property!"; // Customize share text as needed

            var platform = $(this).data('platform');

            switch (platform) {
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
        var shareButtons = $('.share-dropdown button');
        var adIdInput = $('#adId');

        shareButtons.on('click', function() {
            adIdInput.val($(this).attr('id'));
        });

        $.validator.addMethod("multipleMails", function(value, element) {
            if (this.optional(element)) {
                return true;
            }
            var emails = value.split(';');
            var valid = true;
            for (var i = 0; i < emails.length; i++) {
                value = emails[i].trim();
                valid = valid && $.validator.methods.email.call(this, value, element);
            }
            return valid;
        }, "Please enter valid email addresses separated by semicolons");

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
            },
            submitHandler: function(form) {
                var formData = $(form).serialize();

                $.ajax({
                    url: "{{ url('/new-dashboard/favorite/share-property') }}",
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert('Property shared successfully!');
                            $('#shareModal').modal('hide');
                            form.reset();
                        } else {
                            alert('Error sharing property. Please try again.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                    }
                });
            }
        });
    });
</script>

@endsection
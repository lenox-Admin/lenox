@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.8/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-table.css?version=1.0.1') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" integrity="sha512-gp+RQIipEa1X7Sq1vYXnuOW96C4704yI1n0YB9T/KqdvqaEgL6nAuTSrKufUX3VBONq/TPuKiXGLVgBKicZ0KA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

@endsection
@section('main')
    <main class="dashboard">
        <div class="container-fluid">
            <div class="row">
                @include('components.sidebar')
                <div class="main-content pt-3">
                    <h3 class="fw-600">My Property</h3>
                    <!-- Filters -->
                    <div class="row mt-5 mb-4" id="search-filter">
                        {{-- <div class="col-md-12 mb-5">
                            <input type="password" class="form-control" required placeholder="@lang('app.old_password')" name="old_password" id="old_password" value="">
                            <div class="invalid-feedback">{{ $errors->first('old_password') }}</div>
                        </div> --}}
                        <div class="col-md-3">
                            <input type="text" id="search" class="form-control" placeholder="Search">
                        </div>
                        <div class="col-md-3 col-md-offset-2">
                            <select id="property_type" class="form-control">
                                <option value="">All Property Types</option>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="sold">Sold</option>
                                <option value="disabled">Disabled</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex">
                            <a href="{{ route('v1.property.create', 'address') }}" class="btn btn-primary btn-save">Add Property</a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <table id="propertiesTableId" class="table-responsive table display">
                                <thead class="grey-text">
                                    <tr>
                                        <th>PHOTOS</th>
                                        <th style="width:20%">NAME</th>
                                        <th>ADDRESS</th>
                                        <th>DAYS OF MARKET</th>
                                        <th>PRICE</th>
                                        <th>MARKET ONLINE</th>
                                        <th>STATUS</th>
                                        <th>ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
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
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" defer="defer"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/dataTables.bootstrap.min.js" defer="defer"></script>

    <script>
        // var $j = jQuery.noConflict();
        $(document).ready(function() {
            console.log(typeof $.fn.daterangepicker);

            let table = $('#propertiesTableId').DataTable({
                processing: true,
                serverSide: true,
                bLengthChange: false,
                bFilter: false,
                bInfo: false,
                ajax: {
                    url: '{{ route('new-dashboard.property.list') }}',
                    data: function(d) {
                        d.search = $('#search').val();
                        d.property_type = $('#property_type').val();
                        d.status = $('#status').val();
                    }
                },
                 columns: [
                    { data: 'row_html', orderable: false, searchable: false }
                ],
                createdRow: function(row, data, dataIndex) {
                    $(row).html(data.row_html);
                },
                "initComplete": function(settings, json) {
                    initializeDatePickers();
                }
            });

            $('#search-filter input, #search-filter input').on('change keyup', function() {
                table.ajax.reload();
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
                e.preventDefault();
                var submenu = $(this).next('.dropdown-menu');

                // Hide all other open submenus before toggling the clicked one
                $('.dropdown-menu').not(submenu).hide();

                // Toggle the clicked submenu
                submenu.toggle();
            });
            // Prevent hiding when clicking inside the submenus
            $(document).on("click", ".dropdown-menu", function(e) {
                e.stopPropagation();
            });
            // Close submenus when clicking outside
    $(document).on("click", function(e) {
        if (!$(e.target).closest('.dropdown-submenu').length) {
            $('.dropdown-menu').hide();
        }
    });

            function initializeDatePickers() {
                $('.open-house-date').daterangepicker({
                    singleDatePicker: true,
                    timePicker: true,
                    timePicker24Hour: false,
                    timePickerIncrement: 15,
                    locale: {
                        format: 'M/DD hh:mm A'
                    }
                });
            }
        });
    </script>
@endsection

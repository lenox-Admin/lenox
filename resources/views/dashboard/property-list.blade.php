@extends('layout-new.main')
@section('page-css')
    {{-- <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css"> --}}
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
                        <div class="col-md-3">
                            <input type="text" id="search" class="form-control" placeholder="Search">
                        </div>
                        <div class="col-md-6 col-md-offset-3 d-flex gap-15">
                            <select id="sale_type" class="form-control-select" name="sale_type">
                                <option value="0" selected>Select Property Type</option>
                                @foreach (\App\Constants::SALE_TYPE as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                            <select id="status" class="form-control-select" style="width: 250px;">
                                <option value="" selected>All Status</option>
                                @foreach (\App\Constants::AD_STATUS as $key => $status)
                                    <option value="{{ $key }}">{{ $status }}</option>
                                @endforeach
                            </select>
                            <a href="{{ route('new-dashboard.property.create', 'address') }}" class="btn btn-primary btn-save">Add Property</a>
                        </div>
                        {{-- <div class="col-md-2">
                            <a href="{{ route('new-dashboard.property.create', 'address') }}" class="btn btn-primary btn-save">Add Property</a>
                        </div> --}}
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
            let table = $('#propertiesTableId').DataTable({
                processing: true,
                serverSide: true,
                bLengthChange: false,
                bFilter: false,
                bInfo: false,
                bSort: false,
                ajax: {
                    url: '{{ route('new-dashboard.property.list') }}',
                    data: function(d) {
                        d.search = $('#search').val();
                        d.sale_type = $('#sale_type').val();
                        d.status = $('#status').val();
                    }
                },
                columns: [
                    { data: 'row_html', orderable: false, searchable: false }
                ],
                createdRow: function(row, data, dataIndex) {
                    $(row).html(data.row_html);
                },
                language: {
                    paginate: {
                        previous: '<i class="glyphicon glyphicon-chevron-left"></i>', // Left arrow
                        next: '<i class="glyphicon glyphicon-chevron-right"></i>'   // left arrow
                    },
                    emptyTable: "You do not have any property" // Message for no data
                },
                fnDrawCallback: function(oSettings) {
                    if (oSettings._iRecordsTotal === 0) {
                        $('.dataTables_paginate').hide(); // Hide pagination if no records
                        
                        // Get the number of columns in the table
                        let columnCount = $('#propertiesTableId thead th').length;
                        
                        // Set colspan dynamically
                        $('#propertiesTableId tbody tr td.dataTables_empty').attr('colspan', columnCount);
                    } else {
                        $('.dataTables_paginate').show(); // Show pagination otherwise
                    }
                }
            });

            $('#search-filter input, #search-filter select').on('change keyup', function() {
                table.ajax.reload();
            });

            $(document).on("click", ".change-status" , function(e) {
                $.ajax({
                    url: $(this).closest('ul').data('url'),
                    type: "POST",
                    data: {'status': $(this).data('status')},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        toastr.success(data.message)
                        table.ajax.reload();
                    }
                });
            });

            $(document).on("click", ".deleteAds" , function(e) {
                if (!confirm('{{ trans('app.are_you_sure') }}')) {
                    return '';
                }
                var selector = $(this);
                var slug = selector.data('slug');
                $.ajax({
                    url: '{{ route('delete_ads') }}',
                    type: "POST",
                    data: {slug: slug, _token: '{{ csrf_token() }}'},
                    success: function (data) {
                        if (data.success == 1) {
                            table.ajax.reload();
                            toastr.success(data.msg, '@lang('app.success')', toastr_options);
                        }
                    }
                });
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

            // function initializeDatePickers() {
            //     $('.open-house-date').daterangepicker({
            //         singleDatePicker: true,
            //         timePicker: true,
            //         timePicker24Hour: false,
            //         timePickerIncrement: 15,
            //         locale: {
            //             format: 'M/DD hh:mm A'
            //         }
            //     });
            // }
        });
    </script>
@endsection

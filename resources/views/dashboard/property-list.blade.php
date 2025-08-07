@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.8/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-table.css?version=1.0.2') }}">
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
                        <div class="col-md-6 col-md-offset-3 d-flex gap-15 form-group">
                            <div class="select-wrapper">
                                <select id="sale_type" class="form-control-select" name="sale_type">
                                    <option value="0" selected>Select Property Type</option>
                                    @foreach (\App\Constants::SALE_TYPE as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="select-wrapper" style="width: 250px;">
                                <select id="status" class="form-control-select">
                                    <option value="" selected>Status</option>
                                    @foreach (\App\Constants::AD_STATUS as $key => $status)
                                        <option value="{{ $key }}">{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <a href="{{ route('new-dashboard.property.create', 'address') }}" class="btn btn-primary btn-save">Add Property</a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <table id="propertiesTableId" class="table-responsive table display">
                                <thead class="grey-text">
                                    <tr>
                                        <th style="width:10%">PHOTOS</th>
                                        <th style="width:15%">NAME</th>
                                        <th style="width:20%">ADDRESS</th>
                                        <th style="width:15%">DAYS ON MARKET</th>
                                        <th style="width:10%">PRICE</th>
                                        <th style="width:15%">MARKETING</th>
                                        <th style="width:10%">STATUS</th>
                                        <th style="width:5%">ACTIONS</th>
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

<!-- Modal -->
<div class="modal fade" id="openHouseModal" tabindex="-1" role="dialog" aria-labelledby="openHouseModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="openHouseModalLabel">Add Open House</h4>
            </div>
            <div class="modal-body">
                <form id="openHouseModalForm">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group  position-relative">
                                <label for="openhouse_date">Date:</label>
                                <input type="text" class="form-control" id="openhouse_date" name="openhouse_date" autocomplete="off">
                                <i class="fa fa-calendar-plus-o calendar-icon"></i>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Start Time</label>
                                <input type="time" class="form-control" value="09:00" name="openhouse_time" id="openhouse_time">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Finish Time</label>
                                <input type="time" class="form-control" value="18:00" name="openhouse_finish" id="openhouse_finish">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Extend Market Modal -->
<div class="modal fade" id="extendMarketModal" tabindex="-1" role="dialog" aria-labelledby="extendMarketModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 12px;">
      <div class="modal-body p-4">
        <h4 class="modal-title mb-3" id="extendMarketModalLabel">Extend Marketing Period?</h4>
        <p class="mb-4">Would you like to extend this marketing campaign by 30 days?</p>

        <form id="extendMarketingForm" method="POST">
          @csrf

          <!-- Hidden field for selected date -->
          <input type="hidden" name="marketing_date" id="marketingDateInput" value="">

          <!-- 30 Days Option -->
          <div class="form-check mb-3 d-flex align-items-center">
            <input class="form-check-input mb-3" type="radio" name="durationOption" id="extend30" value="30">
            <label class="form-check-label pl-3" for="extend30">
              Extend by 30 days
            </label>
          </div>

          <!-- Custom Duration Option -->
          <div class="form-check mb-3 d-flex align-items-center">
            <input class="form-check-input mb-3" type="radio" name="durationOption" id="customDuration" value="custom">
            <label class="form-check-label pl-3 pr-3" for="customDuration">
              Custom duration
            </label>

            <!-- Date Picker Input -->
            <input type="date" class="form-control mt-2" id="customDateInput" name="custom_date" style="display: none; max-width: 220px;">
          </div>

          <p class="mt-3"><strong>New end date:</strong> <span id="newEndDate"></span></p>

          <div class="mt-4 d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Confirm &amp; Extend</button>
            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Script -->


@include('components.dashboard.share-property-modal')

@endsection

@section('page-js')
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

    <script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" defer="defer"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/dataTables.bootstrap.min.js" defer="defer"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
    <script src="{{ asset('assets/js/share-property.js?version=1.0.0') }}"></script>

    <script>
        // var $j = jQuery.noConflict();
        $(document).ready(function() {
            function initDatepickers() {
                $(".datepicker").datepicker("destroy").datepicker({
                    dateFormat: "yy-mm-dd",
                    changeMonth: true,
                    minDate: new Date(),
                    changeYear: true
                });
            }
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
                    },
                    error: function(xhr, error, thrown) {
                        console.error("Error loading data:", error, thrown);
                        // location.reload(); // Reload the page on error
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
                    // Initialize datepicker every time table redraws
                    initDatepickers();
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

            $("#openhouse_date").datepicker({
                dateFormat: "yy-mm-dd", // Customize date format if needed
                changeMonth: true, // Allow month selection
                minDate: new Date(),
                changeYear: true  // Allow year selection
            });

            $(document).on('click', '.open-house-btn', function() {
                var date = $(this).data('date') || '';
                var start = $(this).data('start') || '09:00';
                var end = $(this).data('end') || '18:00';
                var actionUrl = $(this).data('actionUrl');
                $('#openHouseModalForm').attr('action', actionUrl);                
                // Set the values inside the modal
                $('#openhouse_date').val(date);
                $('#openhouse_time').val(start);
                $('#openhouse_finish').val(end);
            });

            $(document).on('shown.bs.modal', function () {
                // Hide all open dropdowns
                $('.btn-group.show').removeClass('show').find('.dropdown-menu').removeClass('show');
            });


            // If you are using a submit handler
            $('#openHouseModalForm').submit(function(event) {
                event.preventDefault(); // Prevent default form submission
                $.ajax({
                    url: $(this).attr('action'),
                    type: "POST",
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if(data.success) {
                            toastr.success(data.message);
                            $("#openHouseModal").modal('hide');
                            $("#openHouseModal").removeAttr('aria-hidden').removeClass('in'); 
                        }
                    }, 
                    error: function(xhr) {
                        if (xhr.status === 422) { // Laravel validation error
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                toastr.error(value[0]); // Show each error as a Toastr message
                            });
                        } else {
                            toastr.error("Something went wrong. Please try again.");
                        }
                    }
                });
            });

            $('#openHouseModal').on('hidden.bs.modal', function () {       
                console.log('callled');
                         
                $(this).removeAttr('aria-hidden'); 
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

            //reactivate property

            $(document).on("click", ".reactivate-marketing-btn", function (e) {
                e.preventDefault();

                const url = $(this).data('action-url');
                
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (data) {
                        toastr.success(data.message);
                        $('#propertiesTableId').DataTable().ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        toastr.error('Something went wrong. Please try again.');
                    }
                });
            });

            $('#extendMarketModal').on('hidden.bs.modal', function () {
                $('#reactivateMode').remove();
            });

            $(document).on('submit', '#extendMarketingForm', function(event) {
                event.preventDefault();

                let form = $(this);
                let formData = form.serialize();
                $.ajax({
                    url: form.attr('action'),
                    type: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data?.success) {
                            toastr.success(data.message || 'Success!');
                            if (typeof table !== 'undefined') {
                                $('#extendMarketModal').modal('hide');
                                table.ajax.reload(); // If you're using DataTables instance
                            }
                        } else {
                            toastr.error(data.message || 'Something went wrong.');
                        }
                    },
                    error: function(xhr) {
                        toastr.error("Something went wrong");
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

            $(document).on('click', '.extend-marketing', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const $dropdown = $(this).siblings('.extend-dropdown');

                // Hide all other dropdowns
                $('.extend-dropdown').not($dropdown).hide();

                // Toggle current dropdown
                $dropdown.toggle();
            });

            // Prevent click inside the dropdown from bubbling up
            $(document).on('click', '.extend-dropdown', function (e) {
                e.stopPropagation();
            });

            // Hide dropdowns when clicking outside
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.extend-dropdown, .extend-marketing, .ui-datepicker').length) {
                    $('.extend-dropdown').hide();
                }
            });

            // document.addEventListener("DOMContentLoaded", function () {
            const extend30 = document.getElementById('extend30');
            const customDuration = document.getElementById('customDuration');
            const customDateInput = document.getElementById('customDateInput');
            const newEndDate = document.getElementById('newEndDate');
            const marketingDateInput = document.getElementById('marketingDateInput');
            const form = document.getElementById('extendMarketingForm');

            function formatDate(date) {
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                return date.toLocaleDateString('en-US', options);
            }

            function setMarketingDate(date) {
                if (!isNaN(date.getTime())) {
                const isoDate = date.toISOString().split('T')[0];
                marketingDateInput.value = isoDate;
                newEndDate.textContent = formatDate(date);
                }
            }

            // Handle modal open and reset values
            $(document).on('click', '.extend-market-btn', function () {
                const actionUrl = $(this).data('action-url');
                const endDateRaw = $(this).data('end-date');
                form.setAttribute('action', actionUrl);

                const originalDate = new Date(endDateRaw);
                const extendedDate = new Date(originalDate);
                extendedDate.setDate(originalDate.getDate() + 30);

                extend30.checked = true;
                customDateInput.style.display = 'none';

                setMarketingDate(extendedDate);

                // Cleanup in case previous modal used reactivate
                $('#reactivateMode').remove();

                $('#extendMarketModal').modal('show');
            });

            $(document).on('click', '.reactivate-extend-btn', function () {
                const actionUrl = $(this).data('action-url');
                form.setAttribute('action', actionUrl);

                // Set the extended date to 30 days from today
                const today = new Date();
                const extendedDate = new Date(today);
                extendedDate.setDate(today.getDate() + 30);

                // Check the 30-day option and hide custom input
                extend30.checked = true;
                customDateInput.style.display = 'none';

                // Set the marketing date input
                setMarketingDate(extendedDate);

                $('#reactivateMode').remove();

                $('#extendMarketingForm').append('<input type="hidden" id="reactivateMode" name="reactivate_mode" value="1">');

                $('#extendMarketModal').modal('show');
            });

            // On 30 days selected
            extend30.addEventListener('change', function () {
                if (this.checked) {
                customDateInput.style.display = 'none';
                const today = new Date();
                today.setDate(today.getDate() + 30);
                setMarketingDate(today);
                }
            });

            // On custom duration selected
            customDuration.addEventListener('change', function () {
                if (this.checked) {
                customDateInput.style.display = 'block';

                const today = new Date();
                const todayStr = today.toISOString().split('T')[0];
                customDateInput.value = todayStr;
                setMarketingDate(today);
                }
            });

            // When a custom date is selected
            customDateInput.addEventListener('change', function () {
                const selectedDate = new Date(this.value);
                setMarketingDate(selectedDate);
            });
        });
    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var dateInput = document.getElementById('customDateInput');

            var today = new Date();
            
            // Set min date = today + 1 day
            var minDate = new Date();
            minDate.setDate(today.getDate() + 1);
            
            // Set max date = today + 365 days
            var maxDate = new Date();
            maxDate.setDate(today.getDate() + 365);

            // Format dates to yyyy-mm-dd
            var minDateStr = minDate.toISOString().split('T')[0];
            var maxDateStr = maxDate.toISOString().split('T')[0];

            dateInput.min = minDateStr;
            dateInput.max = maxDateStr;
        });
    </script>
@endsection

@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.8/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-table.css?version=1.0.1') }}">
    <style>
    .edit-popup {
      position: absolute;
      display: none;
      width: 320px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      padding: 20px;
      z-index: 9999;
    }

    .popup-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }

    .popup-header h5 {
      margin: 0;
      font-size: 16px;
      font-weight: 600;
    }

    .close-btn {
      background: none;
      border: none;
      font-size: 20px;
      cursor: pointer;
      line-height: 1;
    }

    .popup-body .form-group {
      margin-bottom: 15px;
    }
    .edit-popup .form-control {
    padding: 23px 12px;
    }
    .edit-popup input#editCriteria {
        background: #00000033;
        color: #666666;
        font-size: 14px;
    }
    .edit-popup {
        width: 450px;
    }
    .edit-popup select.form-control {
        padding: 0 12px;
        min-height: 48px;
        height: 100%;
    }
    button.btn-primary {
        font-size: 20px;
        padding: 16px 12px;
        border-radius: 8px;
        border: 1px solid #0db3c5;
        background: #2a4089;
        transition: background 0.3s ease;
        width: 100%;
        padding: 12px 12px;
    }
    button.btn-primary:hover, button.btn-primary:focus {
        background: #0db3c5;
        border-color: #0db3c5;
        box-shadow: none;
        outline: none !important;
   }


  </style>
    @endsection
@section('main')
    <main class="dashboard">
        <div class="container-fluid">
            <div class="row">
                @include('components.sidebar')
                <div class="main-content pt-3">
                    <h3 class="fw-600">Saved Searches</h3>
                    <div class="row mt-5">
                        <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="usersTableId" class="table display">
                                <thead class="grey-text ">
                                    <tr>
                                        <th style="width: 20%">NAME</th>
                                        <th style="width: 35%">CRITERIA SUMMARY</th>
                                        <th style="width: 35%">ALERT FREQUENCY</th>
                                        <th style="text-align:center; width: 5%">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($saveSearch as $row)
                                        <tr>
                                            <td>
                                                <a href="{{ url('/search-results?' . $row->query_param) }}" target="_blank">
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
                                                            <li><a href="#"
                                                                onclick="event.preventDefault(); openEditPopup(this, '{{ $row->id }}','{{ $row->name }}', '{{ $row->data }}', '{{ $row->alert }}');">
                                                                <i class="fa fa-edit"></i> Edit
                                                                </a>
                                                        </li>
                                                            <li><a href="{{ route('new-dashboard.property.saved-searches.remove', $row->id) }}" class="deleteAds"><i class="fa fa-trash"></i>
                                                                    Delete</a></li>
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
                <div id="editPopup" class="edit-popup">
                <form method="POST" action="" class="edit-saved-search-form">
                    @csrf
                    <input type="hidden" name="id" id="editId">

                    <div class="popup-header">
                        <h5>Edit Saved Search</h5>
                    </div>

                    <div class="popup-body">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" id="editName">
                        </div>

                        <div class="form-group">
                            <label>Criteria Summary</label>
                            <input type="text" class="form-control" id="editCriteria" disabled>
                        </div>

                        <div class="form-group">
                            <label>Alert Frequency</label>
                            <select name="alert_frequency" class="form-control" id="editAlert">
                                <option value="rightAway">Right Away</option>
                                <option value="daily">Once a Day</option>
                                <option value="no">No email notification please</option>
                            </select>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Apply Changes</button>
                        </div>
                    </div>
                </form>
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
$(document).ready(function() {

    // Map database values to display values
    const alertFrequencyMap = {
            'rightAway': 'Right Away',
            'daily': 'Once a Day',
            'no': 'No email notification please'
        };

        // Format alert frequency display in the table
        $('.table tbody tr').each(function() {
            const alertCell = $(this).find('td:nth-child(3)');
            const dbValue = alertCell.text().trim();

            // Update the display value if a mapping exists
            if (alertFrequencyMap[dbValue]) {
                alertCell.text(alertFrequencyMap[dbValue]);
            }
        });
        console.log("Rows count:", $('#usersTableId tbody tr').length);
$('#usersTableId tbody tr').each(function(index) {
    console.log(`Row ${index} - columns:`, $(this).find('td').length);
});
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
                emptyTable: "You do not have any saved search" // Message for no data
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

        // Track which dropdown is currently open
    let activeDropdown = null;

// Handle dropdown toggle clicks
$('.dropdown-toggle').on('click', function(e) {
    activeDropdown = $(this).closest('.btn-group');
});

// Handle edit link clicks
$(document).on('click', '.dropdown-menu a[href="#"]', function(e) {
    e.preventDefault();
    e.stopPropagation(); // Prevent the event from bubbling up
    // Don't close the dropdown
    $(this).closest('.dropdown-menu').addClass('show');
});

// Handle document clicks to close dropdown and popup
$(document).on('click', function(e) {
    const popup = $('#editPopup');
    const target = $(e.target);

    // If clicking outside both the popup and the dropdown
    if (!popup.is(e.target) &&
        popup.has(e.target).length === 0 &&
        !target.closest('.dropdown-menu').length &&
        !target.hasClass('dropdown-toggle')) {

        popup.hide();
        // Close all dropdowns
        $('.dropdown-menu').removeClass('show');
        activeDropdown = null;
    }
});

// Prevent popup clicks from closing dropdown
$('#editPopup').on('click', function(e) {
    e.stopPropagation();
});
    });
    function openEditPopup(button,id, name, criteria, alertValue) {
        const popup = document.getElementById("editPopup");
        document.getElementById("editName").value = name;
        document.getElementById("editCriteria").value = criteria;
        document.getElementById("editAlert").value = alertValue;
        document.getElementById("editId").value = id;
        const $form = $('.edit-saved-search-form');
        $form.attr('action', "{{ route('new-dashboard.property.saved-searches.edit',"+ id+") }}");

        // Get position of the clicked button
        const rect = button.getBoundingClientRect();
        popup.style.top = `${window.scrollY + rect.top}px`;
        const popupWidth = 450; // Same as .edit-popup width
        popup.style.left = `${window.scrollX + rect.left - popupWidth - 10}px`;

        // Show popup
        popup.style.display = "block";
    }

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
                    if(response.status == 0) {
                        toastr.error(response.msg);
                    } else {
                        toastr.success(response.msg);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    }
                },
                error: function (xhr) {
                    toastr.error("Something went wrong. Please try again.");
                }
            });
        });

    </script>
@endsection

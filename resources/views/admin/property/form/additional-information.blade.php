@extends('layout-new.main')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
<link rel="stylesheet" href="{{ asset('assets/css/profile-complete.css?version=1.0.0') }}">
<link rel="stylesheet" href="{{ asset('assets/css/property.css?version=1.0.1') }}">
@endsection

@section('main')
<main class="dashboard">
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar')
            <div class="main-content pt-3">
                <div id="page-wrapper">
                    <div class="container-fluid">
                        <div class="row">
                            @include('admin.property.include.sidebar')
                            <!-- Main Content -->
                            <div class="col-md-10">
                                <div class="custom-box">
                                    <form action="{{ url()->current() }}" method="POST" id="propertyForm" enctype="multipart/form-data">
                                        @csrf
                                        <p class="heading-line">Additional Information
                                            {{-- <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span> --}}
                                        </p>
                                        <div class="property-container">
                                            <div class="row">
                                                @if (@$ad->sale_type == 'Rental')
                                                    @include('admin.property.form.rental.additional-information')
                                                @elseif (@$ad->sale_type == 'Commercial_Rental')
                                                    @include('admin.property.form.commercial-rental.additional-information')
                                                @else
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="taxes">Taxes *</label>
                                                            <input type="text" data-type="number" class="form-control" name="taxes" id="taxes"
                                                                placeholder="Enter Taxes" value="{{ $ad->taxes ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter taxes.</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="tax_year">Tax Year</label>
                                                            <input type="number" class="form-control validate-year" min="0" maxlength="4" name="tax_year" id="tax_year"
                                                                placeholder="Enter Property Tax Year" value="{{ $ad->tax_year ?? null }}">
                                                            <div class="invalid-feedback">Please enter a valid tax year.</div>
                                                        </div>
                                                    </div>
                                                    @if (@$ad->sale_type != 'land_sale')
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="year_built">Year Built *</label>
                                                                <input type="number" class="form-control validate-year" min="0" maxlength="4" name="year_built" id="year_built"
                                                                    placeholder="Enter Year Built" value="{{ $ad->year_built ?? null }}" required>
                                                                <div class="invalid-feedback">Please enter a valid year built.</div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="assessment">Assessment *</label>
                                                            <input type="text" data-type="number" class="form-control" name="assessment" id="assessment"
                                                                placeholder="Enter Assessment" value="{{ $ad->assessment ?? null }}" required>
                                                            <div class="invalid-feedback">Please enter assesment</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="county">County</label>
                                                            <input type="text" class="form-control" name="county" id="county"
                                                                placeholder="Enter County" value="{{ $ad->county ?? null }}">
                                                            <div class="invalid-feedback"></div>
                                                        </div>
                                                    </div>
                                                    @if ($ad->sale_type != 'land_sale' && $ad->sale_type != 'Commercial_Sale')
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="water" class="form-label">Water *</label>
                                                                <select class="form-control" id="water" name="water" required>
                                                                    <option value="" disabled selected>Please select water</option>
                                                                    @foreach (\App\Constants::WATER as $key => $value)
                                                                        @php
                                                                            $isSelected = (@$ad->water != $key) ?: 'selected';
                                                                        @endphp
                                                                        <option value="{{ $key }}" {{ $isSelected }}>{{ $value }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <div class="invalid-feedback">Please select water.</div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if ($ad->sale_type != 'land_sale' && $ad->sale_type != 'Commercial_Sale')
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="sewer" class="form-label">Sewer *</label>
                                                                <select class="form-control" id="sewer" name="sewer" required>
                                                                    <option value="" disabled selected>Please select sewer</option>
                                                                    @foreach (\App\Constants::SEWER as $key => $value)
                                                                        @php
                                                                            $isSelected = (@$ad->sewer != $key) ?: 'selected';
                                                                        @endphp
                                                                        <option value="{{ $key }}" {{ $isSelected }}>{{ $value }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <div class="invalid-feedback">Please select sewer.</div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="col-md-12">
                                                        <p class="heading-line mb-5" style="font-size: 24px; margin-bottom:14px;">Supporting Documents
                                                            <span style="font-size: 20px;">Add upto three additional documents such as Disclosures, Property Tax Cards, Lot Layouts which you feel will help perspective buyers want to buy your house.</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="pdf_title2">PDF 1</label>
                                                            {{-- <div class="file-input-container">
                                                                <button class="choose-pdf-btn">Select File</button>
                                                                <span class="file-name">No file chosen</span>
                                                                <span class="remove-file-icon" style="display: none; cursor: pointer;">✖</span>
                                                                <input type="file" class="hidden-file-input" accept="application/pdf" data-target="pdf_title" name="company_pdf" value="{{ $ad->company_pdf }}">
                                                            </div> --}}
                                                            {{-- @if (!empty($ad->company_pdf))
                                                                <p class="file-name">Uploaded: {{ basename($ad->company_pdf) }}</p>
                                                                <input type="hidden" name="company_pdf_existing" value="{{ $ad->company_pdf }}">
                                                            @else
                                                                <div class="file-input-container">
                                                                    <button class="choose-pdf-btn">Select File</button>
                                                                    <span class="file-name">No file chosen</span>
                                                                    <span class="remove-file-icon" style="display: none; cursor: pointer;">✖</span>
                                                                    <input type="file" class="hidden-file-input" accept="application/pdf" data-target="pdf_title" name="company_pdf" value="{{ $ad->company_pdf }}">
                                                                </div>
                                                            @endif --}}

                                                            <div class="file-input-container">
                                                                <button class="choose-pdf-btn">Select File</button>
                                                                
                                                                @if (!empty($ad->company_pdf))
                                                                    <span class="file-name">{{ basename($ad->company_pdf) }}</span>
                                                                    <span class="remove-file-icon" style="display: inline; cursor: pointer;">✖</span>
                                                                    <input type="hidden" name="company_pdf_existing" value="{{ $ad->company_pdf }}">
                                                                @else
                                                                    <span class="file-name">No file chosen</span>
                                                                    <span class="remove-file-icon" style="display: none; cursor: pointer;">✖</span>
                                                                @endif

                                                                <input type="file"
                                                                    class="hidden-file-input"
                                                                    accept="application/pdf"
                                                                    data-target="pdf_title"
                                                                    name="company_pdf"
                                                                    value="">
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="pdf_title">PDF Title</label>
                                                            <input type="text" class="form-control" name="pdf_title" id="pdf_title"
                                                                placeholder="Enter PDF Title" value="{{ $ad->pdf_title ?? null }}" maxlength="30">
                                                            <div class="invalid-feedback">Please enter PDF title.</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="pdf_title2">PDF 2</label>
                                                            {{-- <div class="file-input-container">
                                                                <button class="choose-pdf-btn">Select File</button>
                                                                <span class="file-name">No file chosen</span>
                                                                <span class="remove-file-icon" style="display: none; cursor: pointer;">✖</span>
                                                                <input type="file" class="hidden-file-input" accept="application/pdf" data-target="pdf_title2" name="company_pdf2">
                                                            </div> --}}

                                                            <div class="file-input-container">
                                                                <button class="choose-pdf-btn">Select File</button>
                                                                
                                                                @if (!empty($ad->company_pdf2))
                                                                    <span class="file-name">{{ basename($ad->company_pdf2) }}</span>
                                                                    <span class="remove-file-icon" style="display: inline; cursor: pointer;">✖</span>
                                                                    <input type="hidden" name="company_pdf2_existing" value="{{ $ad->company_pdf2 }}">
                                                                @else
                                                                    <span class="file-name">No file chosen</span>
                                                                    <span class="remove-file-icon" style="display: none; cursor: pointer;">✖</span>
                                                                @endif

                                                                <input type="file"
                                                                    class="hidden-file-input"
                                                                    accept="application/pdf"
                                                                    data-target="pdf_title"
                                                                    name="company_pdf2"
                                                                    value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="pdf_title2">PDF Title</label>
                                                            <input type="text" class="form-control" name="pdf_title2" id="pdf_title2"
                                                                placeholder="Enter PDF Title" value="{{ $ad->pdf_title2 ?? null }}" maxlength="30">
                                                            <div class="invalid-feedback">Please enter PDF title.</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="pdf_title2">PDF 3</label>
                                                            {{-- <div class="file-input-container">
                                                                <button class="choose-pdf-btn">Select File</button>
                                                                <span class="file-name">No file chosen</span>
                                                                <span class="remove-file-icon" style="display: none; cursor: pointer;">✖</span>
                                                                <input type="file" class="hidden-file-input" accept="application/pdf" data-target="pdf_title3" name="company_pdf3">
                                                            </div> --}}
                                                            <div class="file-input-container">
                                                                <button class="choose-pdf-btn">Select File</button>
                                                                
                                                                @if (!empty($ad->company_pdf3))
                                                                    <span class="file-name">{{ basename($ad->company_pdf3) }}</span>
                                                                    <span class="remove-file-icon" style="display: inline; cursor: pointer;">✖</span>
                                                                    <input type="hidden" name="company_pdf3_existing" value="{{ $ad->company_pdf3 }}">
                                                                @else
                                                                    <span class="file-name">No file chosen</span>
                                                                    <span class="remove-file-icon" style="display: none; cursor: pointer;">✖</span>
                                                                @endif

                                                                <input type="file"
                                                                    class="hidden-file-input"
                                                                    accept="application/pdf"
                                                                    data-target="pdf_title"
                                                                    name="company_pdf3"
                                                                    value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="pdf_title3">PDF Title</label>
                                                            <input type="text" class="form-control" name="pdf_title3" id="pdf_title3"
                                                                placeholder="Enter PDF Title" value="{{ $ad->pdf_title3 ?? null }}" maxlength="30">
                                                            <div class="invalid-feedback">Please enter PDF title.</div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @include('admin.property.include.buttons')
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('page-js')
<script src="{{ asset('assets/js/property.js?version=1.0.1') }}"></script>

<script>
    $(document).ready(function () {
        // Handle the click event on the "Select File" button
        $(".choose-pdf-btn").on("click", function (e) {
            e.preventDefault();
            $(this).siblings(".hidden-file-input").trigger("click");
        });

        // Update the file name when a file is selected
        $(".hidden-file-input").on("change", function () {
            if(this.files[0]) {
                const fileName = this.files[0].name ;
                const $titleElement = $("#" + $(this).data('target'));
                $(this).siblings(".file-name").text(fileName);
                $(this).siblings(".remove-file-icon").show();
                makeRequired($titleElement);
            }
        });

        // Remove selected file
        $(".remove-file-icon").on("click", function () {
            const fileInput = $(this).siblings(".hidden-file-input");
            const fileNameElement = $(this).siblings(".file-name");
            const $titleElement = $("#" + fileInput.data('target'));
            makeRequired($titleElement, true);
            fileInput.val(""); // Clear the file input
            fileNameElement.text("No file chosen");
            $(this).hide(); // Hide the remove icon
        });
    });

    function makeRequired($titleElement, $revert = false) {
        if(!$revert) {
            $titleElement.prop("required", true)
            $titleElement.parent().find('label').text("PDF Title*");
        } else {
            $titleElement.val('');
            $titleElement.prop("required", false)
            $titleElement.parent().find('label').text("PDF Title");
        }
    }

</script>
@endsection

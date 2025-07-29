@include('layout-new.header')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection

<style>
    .upload-container {
        margin-top: 100px;
        padding: 30px;
    }

    .upload-box {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 25px;
        margin-bottom: 30px;
        height: 100%;
    }

    .upload-box h4 {
        font-weight: 600;
        margin-bottom: 20px;
    }

    .sample-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        padding: 10px;
        border: 1px dashed #ccc;
        border-radius: 6px;
        background-color: #f8f9fa;
    }

    .sample-row h5 {
        margin: 0;
        font-size: 16px;
    }

    .sample-row .btn-group {
        display: flex;
        gap: 5px;
    }

    .section-title {
        font-size: 22px;
        font-weight: 700;
        border-bottom: 2px solid #007bff;
        padding-bottom: 10px;
        margin-bottom: 25px;
    }

    .custom-file-upload-wrapper {
        display: flex;
        align-items: center;
        border: 1px solid #6a1b9a;
        border-radius: 8px;
        overflow: hidden;
        height: 38px;
        width: 100%;
        max-width: 100%;
    }

    .custom-file-upload {
        background-color: #e0e0e0;
        font-weight: bold;
        padding: 8px 50px;
        cursor: pointer;
        border: none;
        height: 111%;
        display: flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
    }

    .file-name-display {
        font-style: italic;
        padding: 0 12px;
        flex-grow: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 14px;
        color: #444;
        height: 100%;
        display: flex;
        align-items: center;
        background-color: #fff;
    }

    input[type="file"].hidden-input {
        display: none;
    }

</style>

<div class="container upload-container">
    <div class="row">
        <!-- Left: Agent Upload -->
        <div class="col-md-6">
            <div class="upload-box">
                <h4 class="section-title">Upload Agents</h4>

                @if(session('agentErrors'))
                    <div class="alert alert-danger">
                        <strong>{{ session('agentErrorCount') }} agent rows failed to upload:</strong>
                        <ul>
                            @foreach(session('agentErrors') as $row => $rowErrors)
                                <li><strong>Row {{ $row }}</strong>
                                    <ul>
                                        @foreach($rowErrors as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('agentSuccessCount') > 0)
                    <div class="alert alert-success">
                        {{ session('agentSuccessCount') }} agents uploaded successfully.
                    </div>
                @endif

                <form id="agentUploadForm" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label for="agent_file">Upload Agents</label>
                        <div class="custom-file-upload-wrapper">
                            <label for="agent_file" class="custom-file-upload">Select File</label>
                            <span class="file-name-display" id="agent-file-name">No file chosen</span>
                        </div>
                        <input type="file" name="agent_file" id="agent_file" class="hidden-input" accept=".csv,.xlsx,.xls">
                        <span style="font-size: 10px">(Only CSV or Excel (xlsx) files are allowed)</span>
                    </div>

                    <button type="submit" class="btn btn-primary">Upload Agents</button>

                    <div id="agentProgressContainer" style="display:none; margin-top: 10px;">
                        <div style="width:100%; background:#e0e0e0; height:20px; border-radius:5px;">
                            <div id="agentProgressBar" style="width:0%; height:100%; background:blue; text-align:center; color:white;">0%</div>
                        </div>
                    </div>

                </form>

                <div id="uploadStatus" style="margin-top: 10px;"></div>
                <div id="agent-response" style="margin-top: 10px;"></div>

                <hr>

                <h5>Download Agent Sample</h5>
                <div class="sample-row">
                    <h5>Agent Template</h5>
                    <div class="btn-group">
                        <a href="{{ route('agents.sample-download') }}" class="btn btn-success btn-sm"><i class="fa fa-download"></i> Download </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Property Upload -->
        <div class="col-md-6">
            <div class="upload-box">
                <h4 class="section-title">Upload Properties</h4>

                @if(session('errors'))
                    <div class="alert alert-danger">
                        <strong>{{ session('errorCount') }} property rows failed to upload:</strong>
                        <ul>
                            @foreach(session('errors') as $row => $rowErrors)
                                <li><strong>Row {{ $row }}</strong>
                                    <ul>
                                        @foreach($rowErrors as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('successCount') > 0)
                    <div class="alert alert-success">
                        {{ session('successCount') }} properties uploaded successfully.
                    </div>
                @endif

                <form id="propertyUploadForm" enctype="multipart/form-data">
                    @csrf
                   
                    <div class="form-group">
                        <label for="property_file">Upload Properties</label>
                        <div class="custom-file-upload-wrapper">
                            <label for="property_file" class="custom-file-upload">Select File</label>
                            <span class="file-name-display" id="property-file-name">No file chosen</span>
                        </div>
                        <input type="file" name="property_file" id="property_file" class="hidden-input" accept=".csv,.xlsx,.xls">
                        <span style="font-size: 10px">(Only CSV or Excel (xlsx) files are allowed)</span>
                    </div>

                    <button type="submit" class="btn btn-primary">Upload Properties</button>

                    <div id="propertyProgressContainer" style="display:none; margin-top: 10px;">
                        <div style="width:100%; background:#e0e0e0; height:20px; border-radius:5px;">
                            <div id="propertyProgressBar" style="width:0%; height:100%; background:blue; text-align:center; color:white;">0%</div>
                        </div>
                    </div>

                </form>

                <div id="property-response" style="margin-top: 10px;"></div>

                <hr>

                <h5>Download Property Sample Templates</h5>
                @php
                    $propertyTypes = [
                        'residential_sale' => 'Residential for sale',
                        'residential_rental' => 'Residential for rent',
                        'commercial_rental' => 'Commercial for rent',
                        'commercial_sale' => 'Commercial for sale',
                        'land_sale' => 'Land for sale',
                    ];
                @endphp

                @foreach ($propertyTypes as $key => $label)
                    <div class="sample-row">
                        <h5>{{ $label }}</h5>
                        <div class="btn-group">
                            <a href="{{ route('sample.download', ['type' => $key, 'action' => 'download']) }}" class="btn btn-success btn-sm"><i class="fa fa-download"></i> Download</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>

<script>
    $(document).ready(function () {
        function validateFileType(fileName) {
            const allowedExtensions = ['csv', 'xlsx', 'xls'];
            const fileExt = fileName.split('.').pop().toLowerCase();
            return allowedExtensions.includes(fileExt);
        }

        function handleFileChange(inputSelector, labelSelector, responseSelector) {
            const input = $(inputSelector)[0];
            const file = input.files[0];
            const fileName = file?.name || 'No file chosen';
            $(labelSelector).text(fileName);

            if (file && !validateFileType(fileName)) {
                $(responseSelector).html('<div class="alert alert-danger">Invalid file type. Only CSV or Excel (xlsx, xls) files are allowed.</div>');
                $(inputSelector).val('');
                $(labelSelector).text('No file chosen');
            } else {
                $(responseSelector).html('');
            }
        }

        $('#agent_file').on('change', function () {
            handleFileChange('#agent_file', '#agent-file-name', '#agent-response');
        });

        $('#property_file').on('change', function () {
            handleFileChange('#property_file', '#property-file-name', '#property-response');
        });

        function uploadFile(formId, fileInputId, progressBarId, responseDivId, uploadUrl) {
            const fileInput = $(fileInputId)[0];
            if (!fileInput.files.length) {
                $(responseDivId).html('<div class="alert alert-warning">Please select a file to upload.</div>');
                return;
            }

            const formData = new FormData();
            formData.append('file', fileInput.files[0]);
            formData.append('_token', $('input[name="_token"]').val());

            $(progressBarId).css('width', '0%').text('0%');
            $(progressBarId).closest('#progressContainer').show();
            $(responseDivId).html('<div class="alert alert-info">Uploading...</div>');

            $.ajax({
                xhr: function () {
                    const xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function (evt) {
                        if (evt.lengthComputable) {
                            const percentComplete = Math.round((evt.loaded / evt.total) * 100);
                            $(progressBarId).css('width', percentComplete + '%').text(percentComplete + '%');
                        }
                    }, false);
                    return xhr;
                },
                url: uploadUrl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    let html = '';
                    if (res.success > 0) {
                        html += '<div class="alert alert-success">' + res.success + ' uploaded successfully.</div>';
                    }

                    if (res.errors && Object.keys(res.errors).length) {
                        html += '<div class="alert alert-danger"><strong>Errors:</strong><ul>';
                        $.each(res.errors, function (row, errors) {
                            html += '<li><strong>Row ' + row + '</strong><ul>';
                            $.each(errors, function (i, msg) {
                                html += '<li>' + msg + '</li>';
                            });
                            html += '</ul></li>';
                        });
                        html += '</ul></div>';
                    }

                    $(responseDivId).html(html);
                    $(progressBarId).css('width', '100%').text('100%');

                    setTimeout(() => {
                        $(progressBarId).closest('#progressContainer').fadeOut();
                    }, 1000);
                },
                error: function (xhr) {
                    let errorMessage = '<div class="alert alert-danger"><strong>Error:</strong><ul>';

                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function (field, messages) {
                            $.each(messages, function (i, msg) {
                                errorMessage += '<li>' + msg + '</li>';
                            });
                        });
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage += '<li>' + xhr.responseJSON.message + '</li>';
                    } else {
                        errorMessage += '<li>An unexpected error occurred. Please try again.</li>';
                    }

                    errorMessage += '</ul></div>';

                    $(responseDivId).html(errorMessage);
                    $(progressBarId).closest('#progressContainer').fadeOut();
                }
            });
        }

        // AGENT upload
        $('#agentUploadForm').on('submit', function (e) {
            e.preventDefault();
            uploadFile(
                '#agentUploadForm',
                '#agent_file',
                '#agentProgressBar',
                '#agent-response',
                '{{ route("agents.upload") }}'
            );
        });

        // PROPERTY upload
        $('#propertyUploadForm').on('submit', function (e) {
            e.preventDefault();
            uploadFile(
                '#propertyUploadForm',
                '#property_file',
                '#propertyProgressBar',
                '#property-response',
                '{{ route("properties.bulk-upload.handle") }}'
            );
        });
    });
</script>
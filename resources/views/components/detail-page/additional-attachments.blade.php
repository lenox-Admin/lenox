@php
    $pdfs = [
        ['file' => $ad->company_pdf, 'title' => $ad->pdf_title],
        ['file' => $ad->company_pdf2, 'title' => $ad->pdf_title2],
        ['file' => $ad->company_pdf3, 'title' => $ad->pdf_title3],
    ];
@endphp

@if (array_filter(array_column($pdfs, 'file'))) {{-- Check if any PDF exists --}}
    <div class="row additional-attachments-section">
        <div class="col-md-12">
            <h3>Additional Attachments</h3>
            <div class="attachments-list">
                @foreach ($pdfs as $pdf)
                    @if (!empty($pdf['file']))
                        <a class="btn btn-small btn-primary-bordered" href="{{ url('pdf/' . $pdf['file']) }}" target="_blank">
                            <img src="{{ asset('/assets/img/icon-pdf-red.png') }}" height="24px" alt="pdf" />{{ $pdf['title'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endif

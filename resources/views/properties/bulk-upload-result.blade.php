@section('content')
<div class="container">
    <h2>Bulk Upload Results</h2>
    <p><strong>{{ $successCount }}</strong> properties successfully uploaded.</p>
    <p><strong>{{ $errorCount }}</strong> rows failed to upload.</p>

    @if ($errorCount > 0)
        <h4>Errors:</h4>
        <ul>
            @foreach ($errors as $row => $rowErrors)
                <li><strong>Row {{ $row }}:</strong>
                    <ul>
                        @foreach ($rowErrors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
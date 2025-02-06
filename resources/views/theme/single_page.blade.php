@extends('layout-new.main')
@section('title') @if( ! empty($title)) {{ $title }} | @endif

@section('page-css')
@endsection

@section('main')
<main>
    <div class="container">
        <div class="row pt-5">
            <div class="col-md-12">
                <div class="page_wrapper page-{{ $page->id }}">
                    {!! $page->post_content !!}
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('page-js')
    <script>
        @if(session('success'))
            toastr.success('{{ session('success') }}', '<?php echo trans('app.success') ?>', toastr_options);
        @endif
    </script>
@endsection
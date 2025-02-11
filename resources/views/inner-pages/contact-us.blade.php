
@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection

@section('main')
    <main class="innerpage innerpage-content">
        @include('components.contact-us.top-banner')
        @include('components.contact-us.contact-form')
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script src="{{ asset('assets/js/submit-form.js') }}"></script>
    <script>
        const reloadCaptcha = () => {
            $.ajax({
                type: 'GET',
                url: "{{ route('reload_captcha') }}",
                success: function(data) {
                    $("#captchaSpan").html(data.captcha);
                }
            });
        }
        $('#reload').on('click', reloadCaptcha);
</script>
   
@endsection

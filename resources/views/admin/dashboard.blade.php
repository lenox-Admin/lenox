@extends('layout.main')

@section('page-css')
    <style>
        /* HIDE RADIO */
        [type=radio] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        /* IMAGE STYLES */
        [type=radio]+img {
            cursor: pointer;
        }

        /* CHECKED STYLES */
        [type=radio]:checked+img {
            outline: 2px solid #081F51;
        }

        .div-shadow {
            width: 220px;
            height: 170px;
            border: solid 1px #1C3881;
            background-color: #eed;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);
            -moz-box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);
            -webkit-box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);
            -o-box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);
        }

        button {
            width: 137px;
            height: 45px;
            object-fit: contain;
            box-shadow: 0 2px 4px 0 rgba(192, 192, 192, 0.5);
            background-color: #29679d;
            font-family: Roboto;
            font-size: 16px;
            font-stretch: normal;
            font-style: normal;
            line-height: normal;
            letter-spacing: normal;
            color: #ffffff;
        }

        .Set-up-your-Profile {
            opacity: 0.8;
            font-family: Roboto;
            font-size: 28px;
            font-weight: bold;
            font-stretch: normal;
            font-style: normal;
            line-height: normal;
            letter-spacing: normal;
            color: #000000;
        }

        .It-appears-that-this {
            opacity: 0.8;
            font-family: Roboto;
            font-size: 16px;
            font-weight: normal;
            font-stretch: normal;
            font-style: normal;
            line-height: 1.63;
            letter-spacing: normal;
            color: #000000;
        }

        .I-am-looking-to {
            font-family: Roboto;
            font-size: 24px;
            font-weight: 600;
            font-stretch: normal;
            font-style: normal;
            line-height: normal;
            letter-spacing: normal;
            color: #000000;
        }

        .new-background {
            background-image: url("https://1-800.lenoxproperty.com/assets/img/background.jpg");
            background-attachment: scroll;
            background-position: bottom right;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            position: relative;
            height: 100%;
        }
    </style>
@endsection

@section('main')

    @if (!$lUser->is_basic())
        @include('admin.sidebar_menu')
    @endif

    <div id="page-wrapper">
        <div class="grid-container-admin"></div>
        <div class="row">
            <div class="col-lg-12">
                <p class="Set-up-your-Profile">
                    @if ($lUser->is_basic())
                        Set Up Your Profile!
                    @else
                        @if (!$lUser->is_pmc())
                            @lang('app.dashboard')
                        @else
                            PMC Dashboard
                        @endif
                    @endif
                </p>
            </div>
        </div>

        @if ($lUser->is_basic())
            @include('admin.include.basic-user-setup')
            <div class="grid-container-admin"></div>
            <div class="grid-container-admin"></div>
    </div>
    @endif

    @if (!$lUser->is_basic() and !$lUser->is_admin() and !$lUser->is_prof() and !$lUser->is_saveuser())
        @include('admin.include.listing-instruction')
    @endif

    </div>

@endsection

@section('page-js')
    <script type="text/javascript">
        $('#seller_select').click(function() {
            $("#seller-select").fadeToggle("slow", "linear");
            $("#start-profile").show();
        });
        $('#saveuser-select').click(function() {
            $("#seller-select").hide();
            $("#start-profile").show();
        });
        $('#pmc-select').click(function() {
            $("#seller-select").hide();
            $("#start-profile").show();
        });
        $('#prof-select').click(function() {
            $("#seller-select").hide();
            $("#start-profile").show();
        });
    </script>
@endsection

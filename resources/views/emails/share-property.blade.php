<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <title>Lenox Properties</title>
</head>

<body
    style="margin:0;background: #ccc;color:#495865;font-family:'Open Sans', Segoe,'Segoe UI','DejaVu Sans','Trebuchet MS',Verdana,sans-serif;">
    <table style="width:100%;background-color:'#ccc';border-collapse: collapse;" border="0" aria-describedby="lenox">
        <tbody>
            <tr>
                <td>
                    <table border="0"
                        style="width:100%!important;max-width:600px!important;margin:0 auto; background: #ffffff"
                        aria-describedby="lenox">
                        <tbody>
                            <tr>
                                <td style="text-align: center;">
                                    <a href="#" target="_blank"><img
                                            style="border:0px none;height:auto;max-width: 100%;text-align:center;"
                                            alt="Logo" src="{{ asset('assets/img/logo.png') }}"></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                    <table border="0"
                        style="width:100%!important;max-width:600px!important;text-align:center;margin:0 auto;background: #fff"
                        aria-describedby="lenox">
                        <tbody>
                            <tr>
                                <td style="padding:20px 30px">
                                    <div
                                        style="text-align:left; margin:0 auto; font-size: 16px;font-weight: bold;padding-bottom: 40px;color: #000000;">
                                        Lenox Property listing from {{ $ad->pivot->pivotParent->name }}</div>
                                    <div
                                        style="text-align:left; margin:0 auto; font-size: 16px;padding-bottom: 10px;color: #000000;">
                                        <strong>{{ $ad->pivot->pivotParent->name }}</strong> ({{ $ad->pivot->pivotParent->email }}) sent you general listing
                                    </div>
                                    <div
                                        style="text-align:left; margin:0 auto; font-size: 16px;padding-bottom: 10px;color: #000000;">
                                        <p>{{ $ad->pivot->pivotParent->ame }} Wrote:</p>
                                        <p>Please take a look at {{ $ad->title }}</p>
                                    </div>
                                    <div style="width: 30%; float: left; padding: 5px;"><img src="{{ media_url($ad->feature_img) }}"
                                            alt="Property Image" style="max-width: 100%;"></div>
                                    <div style="float: right; width: 65%; text-align: left; padding: 0px 0px;">
                                        <h3 style="color: #d32f2f; text-decoration: none; margin: 0px;">{{ $ad->title }}
                                        </h3>
                                        <p>{{ $ad->street_num }} {{ $ad->street_name }} {{ $ad->street_type }},
                                            <br>{{ $ad->city_text }}, {{ $ad->state_text }}
                                            <br>{{ $ad->zipcode }}
                                        </p>
                                        <p><strong> @if($ad->price != 0)
                                                ${{ number_format($ad->price) }}
                                                @elseif($ad->sqft_price)
                                                ${{ number_format($ad->sqft_price) }}/SQFT
                                                @endif</strong></p>
                                        <p>Property Type: {{ $ad->type }}</p>
                                        <p>Property Size: {{ number_format($ad->lot_size) }} SQFT</p>
                                        <a href="{{ route('single_ad', $ad->slug) }}"
                                            style="display: inline-block; background-color: #2A4089; color: #fff; padding: 10px 20px; text-decoration: none;">View
                                            Listing Details</a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                    <table border="0"
                        style="width:100%!important;max-width:600px!important;text-align:center;margin:0 auto;background: #eeeeee;"
                        aria-describedby="lenox">
                        <tbody>
                            <tr>
                                <td
                                    style="font-size:12px;line-height:20px;color: #000000;font-family:'Open Sans', Segoe,'Segoe UI','DejaVu Sans','Trebuchet MS',Verdana,sans-serif;font-weight:300;padding:0 30px;">
                                    <table style="width:100%;" aria-describedby="lenox">
                                        <tbody>
                                            <tr>
                                                <td style="font-size:12px;text-align: center;padding: 10px 0 10px;">(C)
                                                    Copyrights {{ date('Y') }} Lenox Properties All rights reserved.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
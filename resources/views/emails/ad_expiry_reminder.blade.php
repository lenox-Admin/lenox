<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Template</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;700&display=swap"
        rel="stylesheet">
</head>
<body
    style="margin: 0; padding: 20px; background-color: #f5f5f5; text-align: center; font-family: 'Plus Jakarta Sans', sans-serif;">
    <table width="850" align="center" style="background: #ffffff; border-radius: 8px; padding: 30px; border-collapse: collapse; font-family: 'Plus Jakarta Sans', sans-serif;">
        <!-- Header -->
        <tr>
            <td style="border-bottom: 1px solid #ddd; padding: 30px; text-align: center;">
                <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo" style="height: 60px; width: auto;">
            </td>
        </tr>

        <!-- Main Content -->
        <tr>
            <td>
                <img src="{{ asset('assets/img/alert-triangle.png') }}" alt="Logo" style="height: 50px; width: auto; text-align: center; margin-top: 30px;">
                <h3 style="font-size: 24px; line-height:36px; font-weight: 700; text-align: center; color: #000000;">Is your property still for {{ in_array($ad->sale_type, ['Rental', 'Commercial_Rental']) ? 'rent' : 'sell' }}?</h3>
                <p style="font-size: 20px; line-height:30px; font-weight: 400; text-align: center; color: #000000; width:80%; margin: 0 auto;">If you have already {{ in_array($ad->sale_type, ['Rental', 'Commercial_Rental']) ? 'rented' : 'sold' }} your property please disable it. if it is still available you can extend the listing with one click!</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td>
                            <h3 style="font-size: 20px; text-align: left;">Property details</h3>
                        </td>
                    </tr>
                    <tr style="border-radius: 8px; overflow: hidden; background: #fff; margin-bottom: 30px;">
                        <td style="width:30%; vertical-align: top;">
                            <div style="position: relative;border-radius: 12px; overflow: hidden;">
                                @php
                                    $propertyImg = asset('uploads/placeholder.png');
                                    $ad->load('media_img');
                                    if ($ad->media_img->count() != 0) {
                                        $propertyImg = media_url($ad->media_img->first());
                                    }
                                @endphp
                                <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                    <img src="{{ $propertyImg }}" alt="Property Image" style="width: 100%; display: block;">
                                </a>
                            </div>
                        </td>
                        <td style="width: 70%; padding-left: 30px; vertical-align: top;">
                            <table width="100%" style="border-collapse: collapse;">
                                <tr>
                                    <td>
                                        <table width="100%" style="border-collapse: collapse;">
                                            <tr>
                                                <td style="width: 70%; vertical-align: top; text-align: left;">
                                                    <h3 style="font-size:24px; margin: 0; color: #2A4089;">{{ @$ad->title }}</h3>
                                                    <p style="color: #666666; font-size: 20px; margin: 0 0 15px;">
                                                        {{ $ad->sale_type_text }}</p>
                                                    <p style="color: #666666; font-size: 16px; margin: 0 0 15px;">
                                                        Expiring
                                                        on: <span
                                                            style="color: #DB4D44; font-weight: 700;">{{ \Carbon\Carbon::parse($ad->end_date)->format('d/m/Y') }}
                                                        </span>
                                                    </p>
                                                </td>
                                                <td style="width: 30%; vertical-align: top; text-align: right;">
                                                    <p
                                                        style="color: #2A4089; font-size: 20px; margin: 0 0 15px; text-align: right;">
                                                        ${{ number_format($ad->price) }}
                                                        @if ($ad->category == 'commercial_rental')
                                                            <span style="font-size:14px;">
                                                                {{ ($ad->price_unit == 'monthly') ? " per month" : " per sq ft" }}
                                                            </span>
                                                        @endif
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table width="100%" style="border-collapse: collapse;">
                                            <tr>
                                                <td style="width: 48%;margin-right: 2%;">
                                                    <a style="background: #021A47; border: 2px solid #0DB3C5;border-radius: 12px; font-size: 16px; font-weight: 700; color: #fff;display: block; padding: 8px 10px;
                                                text-decoration: none; margin-right: 7px; text-align:center;" href="{{ route('extendExpiryFromEmail', ['ad' => $ad->id, 'token' => $ad->extend_token]) }}">Yes, I would like to extend</a>
                                                </td>
                                                <td style="width: 48%;margin-left: 2%;">
                                                    <a style="background: #fff; border: 2px solid #0DB3C5;border-radius: 12px; font-size: 16px; font-weight: 700; color: #2A4089;display: block; padding: 8px 10px;
                                                text-decoration: none; margin-left: 7px; text-align:center;" href="{{ route('disablePropertyFromEmail', ['ad' => $ad->id, 'token' => $ad->extend_token]) }}">Disable listing</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>

            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 30px; text-align: left; border-top: 1px solid #ddd;">
                <table width="100%">
                    <tr>
                        <td width="50%" style="text-align: left;">
                            <img src="{{ asset('assets/img/logo.svg') }}" alt="Small Logo" style="max-width: 175px; display: block;">
                            <p style="margin: 5px 0; font-size: 14px; color: #000;">1-800RealEstate.com Inc. 380
                                </br>Broadway Providence RI 02909</p>
                        </td>
                        <td width="50%" style="text-align: right;">
                            <a href="{{ url('/page/privacy-policy') }}" style="font-size: 14px; color: #000; text-decoration: none;">Privacy
                                Policy</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Copyright -->
    <p style="margin-top: 10px; font-size: 14px; color: #777;">© 2025. All Rights Reserved.</p>
</body>

</html>

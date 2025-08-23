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
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" style="height: 60px; width: auto;">
            </td>
        </tr>

        <!-- Main Content -->
        <!-- Main Content -->
        <tr>
            <td>
                <img src="{{ asset('assets/img/alert-triangle.png') }}" alt="Alert Icon" style="height: 50px; width: auto; text-align: center; margin-top: 30px;">
                <h3 style="font-size: 24px; line-height:36px; font-weight: 700; text-align: center; color: #000000;">
                    Is {{ $ad->street_num }} {{ $ad->street_name }} still available for {{ in_array($ad->sale_type, ['Rental', 'Commercial_Rental']) ? 'rent' : 'sale' }}?
                </h3>
                <p style="font-size: 18px; line-height:28px; font-weight: 400; text-align: center; color: #333; width:80%; margin: 15px auto;">
                    We were just checking with you to see if you're still marketing 
                    <strong>{{ $ad->street_num }} {{ $ad->street_name }}</strong>. If you’ve already found someone for it, please deactivate the listing. 
                    If you're still looking, simply hit <strong>“Extend Marketing”</strong> and we’ll make sure it stays active on the site.
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td>
                            <h3 style="font-size: 20px; text-align: left;">Property Details</h3>
                        </td>
                    </tr>
                    <tr style="border-radius: 8px; overflow: hidden; background: #fff; margin-bottom: 30px;">
                        <td style="width:30%; vertical-align: top;">
                            <div style="position: relative; border-radius: 12px; overflow: hidden;">
                                @php
                                    $propertyImg = asset('uploads/placeholder.png');

                                    // Feature image
                                    if ($ad->feature_img) {
                                        $propertyImg = media_url_without_public($ad->feature_img);
                                    }
                                    // Else fallback to first media image
                                    elseif ($ad->media_img && $ad->media_img->isNotEmpty()) {
                                        $propertyImg = media_url_without_public($ad->media_img->first());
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
                                    <td style="width: 70%; vertical-align: top; text-align: left;">
                                        <h3 style="font-size:24px; margin: 0; color: #2A4089;">{{ @$ad->title }}</h3>
                                        <p style="color: #666666; font-size: 20px; margin: 0 0 15px;">
                                            {{ $ad->sale_type_text }}
                                        </p>
                                        <p style="color: #666666; font-size: 16px; margin: 0 0 15px;">
                                            Expiring on: 
                                            <span style="color: #DB4D44; font-weight: 700;">
                                                {{ \Carbon\Carbon::parse($ad->end_date)->format('m/d/Y') }}
                                            </span>
                                        </p>
                                    </td>
                                    <td style="width: 30%; vertical-align: top; text-align: right;">
                                        <p style="color: #2A4089; font-size: 20px; margin: 0 0 15px; text-align: right;">
                                            ${{ number_format($ad->price) }}
                                            @if ($ad->category == 'commercial_rental')
                                                <span style="font-size:14px;">
                                                    {{ ($ad->price_unit == 'monthly') ? " per month" : " per sq ft" }}
                                                </span>
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <table width="100%" style="border-collapse: collapse; margin-top: 10px;">
                                            <tr>
                                                <td style="width: 48%; padding-right: 2%;">
                                                    <a style="background: #021A47; border: 2px solid #0DB3C5; border-radius: 12px; font-size: 16px; font-weight: 700; color: #fff; display: block; padding: 10px 15px; text-decoration: none; text-align:center;" 
                                                    href="{{ route('extendExpiryFromEmail', ['ad' => $ad->id, 'token' => $ad->extend_token]) }}">
                                                        Extend Marketing
                                                    </a>
                                                </td>
                                                <td style="width: 48%; padding-left: 2%;">
                                                    <a style="background: #fff; border: 2px solid #0DB3C5; border-radius: 12px; font-size: 16px; font-weight: 700; color: #2A4089; display: block; padding: 10px 15px; text-decoration: none; text-align:center;" 
                                                    href="{{ route('disablePropertyFromEmail', ['ad' => $ad->id, 'token' => $ad->extend_token]) }}">
                                                        Deactivate Listing
                                                    </a>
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
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 30px; text-align: left; border-top: 1px solid #ddd;">
                <table width="100%">
                    <tr>
                        <td width="50%" style="text-align: left;">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Small Logo" style="max-width: 175px; display: block;">
                            <p style="margin: 5px 0; font-size: 14px; color: #000;">1-800RealEstate.com Inc. 380 Broadway Providence RI 02909</p>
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

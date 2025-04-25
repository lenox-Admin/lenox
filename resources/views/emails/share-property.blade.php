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
    <table width="850" align="center"
        style="background: #ffffff; border-radius: 8px; padding: 30px; border-collapse: collapse; font-family: 'Plus Jakarta Sans', sans-serif;">
        <!-- Header -->
        <tr>
            <td style="border-bottom: 1px solid #ddd; padding: 30px; text-align: center;">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" style="height: 60px; width: auto;">
            </td>
        </tr>

        <!-- Main Content -->
        <tr>
            <td>
                <p style="font-size: 24px;font-style: normal;font-weight: 400;line-height: 36px;color:#000000"><span
                        style="color: #2A4089; font-weight: 700;">{{ $user->first_name }}</span> thought you should look
                    at this listing.
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding: 20px; text-align: center;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td width="5%" style="padding: 10px; text-align: left; vertical-align: top;">
                        </td>
                        <td width="90%" style="padding: 10px;">
                            <div style="border-radius: 8px; overflow: hidden; background: #fff;">
                                <div style="position: relative;border-radius: 12px; overflow: hidden;">
                                    @php
                                        $propertyImg = asset('uploads/placeholder.png');
                                        if ($ad->media_img->count() != 0) {
                                            $propertyImg = media_url($ad->media_img->first());
                                        }
                                    @endphp
                                    <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                        <img src="{{ $propertyImg }}" alt="Property Image" style="width: 100%; display: block;">
                                    </a>
                                    <div
                                        style="position: absolute; bottom: 0; left: 0; width: 100%;padding: 10px 15px;box-sizing: border-box;">
                                        <div style="float: left; text-align: left;">
                                            <div style="position: relative; display: inline-block; margin-bottom: 5px;">
                                                <img style="width: 68px; height: 68px; object-fit: cover; border-radius:50%; border: 1px solid #ffffff;"
                                                    src="{{ $ad->user->get_photo() }}" alt="" />
                                                    @php
                                                        if (!empty($ad->user->agent_logo)) {
                                                            $logoImg = asset('uploads/avatar/' . $ad->user->agent_logo);
                                                        }else {
                                                            $logoImg = asset('assets/img/lenox-round-logo.svg');
                                                        }
                                                    @endphp
                                                <img style="width: 34px; height: 34px; object-fit: cover; border-radius:50%; border: 1px solid #ffffff; position: absolute;right: 0;bottom: -3px;"
                                                    src="{{ $logoImg }}" alt="">
                                            </div>
                                            <p style="margin: 0; font-weight: 600; font-size: 20px; color: #ffffff;">
                                                {{ ucwords(@$ad->user->full_name) }}
                                            </p>
                                            <p style="margin: 0; font-weight: 600; font-size: 13px; color: #ffffff;">
                                                @if (@$ad->user->is_landlord())
                                                    {{ $ad->rent_or_sale_by_text }}
                                                @else
                                                    {{ ucwords(@$ad->user->company) }}
                                                @endif
                                            </p>
                                        </div>
                                        @if ($ad->openhouse_date && \Carbon\Carbon::parse($ad->openhouse_date)->toDateString() >= now()->toDateString())
                                            @php
                                                $formattedTime = formateOpenHouseTime($ad->openhouse_time, $ad->openhouse_finish);
                                            @endphp
                                            <div style="float: right; margin-top: 90px;position: relative;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="41" height="30"
                                                    viewBox="0 0 41 30" fill="none">
                                                    <path
                                                        d="M6.36415 10.2062L1.92682 12.7136L1.07799 12.4658L0.925781 11.7087L8.46964 7.23817C8.76625 6.02834 8.13987 1.02512 8.68624 0.332395C8.87357 0.0943322 9.10578 0.0845756 9.37896 0.0494515C10.0112 -0.0344559 14.6144 -0.0090885 14.95 0.154824C15.6642 0.502161 15.2193 2.44764 15.3403 3.17939C15.5237 3.38623 19.602 0.701197 20.2167 0.533383C20.564 0.437767 20.8099 0.398741 21.1377 0.597777L40.2257 11.5701C40.4559 14.4893 36.122 10.5379 34.8536 10.2062V28.8414C34.8536 28.8746 34.5531 29.1848 34.4595 29.2278H6.75637C6.66466 29.1848 6.3622 28.8746 6.3622 28.8414V10.2062H6.36415ZM13.7792 1.62028H10.0717V6.30348L13.6797 4.15506L13.7792 1.62028ZM33.2926 27.7682V9.32805L20.5113 2.07884L7.92522 9.32805V27.7682H15.7306V19.8653C15.7306 19.6174 16.3413 19.4028 16.5989 19.3677C18.1873 19.153 22.7749 19.1999 24.4257 19.3657C24.7145 19.395 25.4872 19.516 25.4872 19.8653V27.7682H33.2926ZM23.9262 20.9385H17.2916V27.7682H23.9262V20.9385Z"
                                                        fill="white" />
                                                </svg>
                                                <label
                                                    style="position: absolute;bottom: 3px;right: 0;font-size: 10px; color: #ffffff; background: #021A47; border: 1px solid #D9D9D9;width: 132px; padding: 0 3px;border-radius: 3px;">
                                                    Open House: {{ date("m/d", strtotime($ad->openhouse_date)) }}{{ $formattedTime ? ', ' . $formattedTime : '' }}</label>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div style="padding: 10px 10px;">
                                    <div style="display: table;width: 100%;">
                                        @php
                                            $baths = ($ad->half_bath) ? ($ad->attached_bath + $ad->half_bath * 0.5) : $ad->attached_bath;
                                        @endphp
                                        <p style="margin: 0; font-weight: bold; font-size: 24px; float: left; margin-top: 10px; color: #2A4089;">
                                            ${{ number_format($ad->price) }}
                                            @if ($ad->category == 'commercial_rental')
                                                <span style="font-size:14px;">
                                                    {{ ($ad->price_unit == 'monthly') ? " per month" : " per sq ft" }}
                                                </span>
                                            @endif
                                        </p>
                                        <p style="margin: 5px 0; font-size: 16px; color: #777; float: right;">
                                            <label style="color: #9A9A9A; text-align: center;display: inline-block;">
                                                <span style="color: #2A4089; display: block;">{{ ($ad->beds == 0) ? 'Studio' :  $ad->beds}}</span> bed
                                            </label>
                                            @if ($baths)
                                                <span style="color: #DB4D44">|</span> 
                                                <label
                                                    style="color: #9A9A9A; text-align: center;display: inline-block;">
                                                    <span style="color: #2A4089; display: block;">{{ $baths }}</span> bath
                                                </label>
                                            @endif
                                            @if ($ad->square_unit_space)
                                                <span style="color: #DB4D44">|</span> 
                                                <label
                                                    style="color: #9A9A9A; text-align: center; display: inline-block;">
                                                    <span style="color: #2A4089; display: block;">{{ number_format($ad->square_unit_space) }}</span> sq. ft.
                                                </label>
                                            @endif
                                        </p>
                                    </div>
                                    <div style="display: table;width: 100%;">
                                        <p
                                            style="margin: 5px 0; font-size: 16px; color: #2A4089; font-weight: 200; float: left; max-width: 200px; text-align: left;">
                                            {{ abbreviateAddress(
                                                $ad->street_num .
                                                    ' ' .
                                                    $ad->street_name .
                                                    ' ' .
                                                    $ad->street_type_text .
                                                    "\n" .
                                                    optional($ad->city)->city_name .
                                                    ', ' .
                                                    optional($ad->state)->state_name .
                                                    ' ' .
                                                    $ad->zipcode,
                                            ) }}
                                        </p>
                                        <p
                                            style="margin: 5px 0; font-size: 16px; color: #717171;text-transform: uppercase;font-size: 13px; font-weight: 200; float: right;">
                                            {{ $ad->sale_type_text }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td width="5%" style="padding: 10px; text-align: left; vertical-align: top;">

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
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Small Logo"
                                style="max-width: 80px; display: block;">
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
    <p style="margin-top: 10px; font-size: 14px; color: #666;">© 2025. All Rights Reserved...</p>
</body>

</html>

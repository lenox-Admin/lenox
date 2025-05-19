<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Property Expiration Notice</title>
</head>

<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color: #EDF0F2;">
    <table width="100%" cellpadding="120px" cellspacing="0" border="0" align="center" style="background-color:#EDF0F2;">
        <tr>
            <td align="center">
                <table width="850px" cellpadding="0px" cellspacing="30px" border="0" align="center"
                    style="background-color:#ffffff;">
                    <tr>
                        <td align="center">
                            <table width="100%" cellpadding="0px" cellspacing="0px" border="0">
                                <tr>
                                    <td align="center" style="padding: 0px 0 30px;">
                                        <img src="{{ asset('assets/img/logo.svg') }}" alt="RealEstate Logo"
                                            width="335" style="display: block;">
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="border-top:1px solid #d1d1d1; padding: 30px 30px 0px;">
                                        <p
                                            style="font-size:24px; color:#000000; font-weight: 600; margin: 5px 0 0px; line-height: 36px;">
                                             New property for You 
                                            {{-- </br> search:
                                            {{ $saveSearch->name }}</p> --}}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center"
                                        style="padding: 15px 15px 60px; font-size:20px; font-weight: 400; line-height: 30px; color:#000000;">
                                        @php
                                            $forSaleOrRent = (strpos($request->category, 'sale') === false) ? 'for sale' : 'for rent'; 
                                        @endphp
                                        <p style="margin: 0;">New Listing {{ $forSaleOrRent }} in Rhode Island from
                                            1-800RealEstate.com
                                        </p>
                                        <p style="margin: 0;">Here are the latest listings based on your preferences:
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 0 15px;">
                                        <p style="font-size:20px; color:#000000; line-height: 30px; font-weight: bold; text-align: left; margin: 0 0 15px;">
                                            Property details
                                        </p>
                                    </td>
                                </tr>
                                <!-- Property Block - Repeat this for multiple properties -->
                                @if (!empty($ads))
                                    @foreach ($ads as $ad)
                                        <tr>
                                            <td align="center" style="border-bottom: 1px solid #e5e5e5;">
                                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                    <tr>
                                                        <td width="270" style="padding:15px;">
                                                            <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                                @php
                \Log::channel('saveSearchEmails')->info("------ shared images ------ " . media_url_without_public($ad->feature_img));

                                                                @endphp
                                                                {{-- <img src="{{ media_url_without_public($ad->feature_img) }}" alt="Property Image" width="270" style="display: block; border-radius: 6px;"> --}}
                                                                <img src="{{ media_url_without_public($ad->feature_img) }}" alt="Property Image" width="270" style="display: block; border-radius: 6px;">
                                                            </a>
                                                        </td>
                                                        <td style="padding:15px; vertical-align: top;">
                                                            <p
                                                                style="margin:0; font-size:24px; font-weight: 600; line-height: 36px; color: #2A4089;">
                                                                    $   {{ number_format($ad->price) }}
                                                                    @if ($ad->category == 'commercial_rental')
                                                                    <span style="font-size:15px;">
                                                                        {{ ($ad->price_unit == 'monthly') ? " per month" : " per sq ft" }}
                                                                    </span>
                                                                @endif
                                                            </p>
        
                                                            <p style="margin:0; font-size:20px; color:#666666; font-weight: 400; line-height: 30px; margin-bottom: 16px;">
                                                                {{ abbreviateAddress($ad->street_num . ' ' . $ad->street_name . ' ' . $ad->street_type_text . "\n" .
                                                                    optional($ad->city)->city_name . ', ' . optional($ad->state)->state_name . ' ' . $ad->zipcode) }}
                                                            </p>
                                                            <p style="margin:0; font-size:18px; font-weight: 400; line-height: 24px; color:#666666;">
                                                                @if ($ad->beds != '')                                                                    
                                                                    Beds: 
                                                                    <span style="color:#2A4089; font-weight: 700;">{{ ($ad->beds == 0) ? 'Studio' :  $ad->beds}}</span>,
                                                                @endif
                                                                @php
                                                                    $halfBath = (is_numeric($ad->half_bath) && $ad->category == 'residential_rental') ? ($ad->half_bath * 0.5) : (is_numeric($ad->half_bath) ? $ad->half_bath : 0);
                                                                    $attachedBath = is_numeric($ad->attached_bath) ? $ad->attached_bath : 0;
                                                                    $baths = $attachedBath + $halfBath;
                                                                @endphp
                                                                @if ($baths)
                                                                    Baths:
                                                                    <span style="color:#2A4089; font-weight: 700;">{{ $baths }}</span>,
                                                                @endif
                                                                @php
                                                                    $sqFtValue = '';
                                                                    if ($ad->category == 'commercial_rental' && $ad->space_available) {
                                                                        $sqFtValue = $ad->space_available;
                                                                    } else if ($ad->category == 'commercial_sale' && $ad->building_size) {
                                                                        $sqFtValue = $ad->building_size;
                                                                    } else if ($ad->square_unit_space) {
                                                                        $sqFtValue = $ad->square_unit_space;
                                                                    }
                                                                @endphp
                                                                @if ($sqFtValue)                                                                    
                                                                    Sq Ft:
                                                                    <span style="color:#2A4089; font-weight: 700;">{{ $sqFtValue }}</span>
                                                                @endif
                                                                <br>
                                                                Property Type:
                                                                <span style="color:#2A4089; font-weight: 700;">{{ $ad->sale_type_text }}</span>
                                                            </p>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td align="center" style="border-bottom: 1px solid #e5e5e5;">
                                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                <tr>
                                                    <td width="270" style="padding:15px;">
                                                        <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                                            {{-- <img src="{{ media_url_without_public($ad->feature_img) }}" alt="Property Image" width="270" style="display: block; border-radius: 6px;"> --}}
                                                            <img src="{{ media_url($ad->feature_img) }}" alt="Property Image" width="270" style="display: block; border-radius: 6px;">
                                                        </a>
                                                    </td>
                                                    <td style="padding:15px; vertical-align: top;">
                                                        <p
                                                            style="margin:0; font-size:24px; font-weight: 600; line-height: 36px; color: #2A4089;">
                                                                $   {{ number_format($ad->price) }}
                                                                @if ($ad->category == 'commercial_rental')
                                                                <span style="font-size:15px;">
                                                                    {{ ($ad->price_unit == 'monthly') ? " per month" : " per sq ft" }}
                                                                </span>
                                                            @endif
                                                        </p>

                                                        <p style="margin:0; font-size:20px; color:#666666; font-weight: 400; line-height: 30px; margin-bottom: 16px;">
                                                            {{ abbreviateAddress($ad->street_num . ' ' . $ad->street_name . ' ' . $ad->street_type_text . "\n" .
                                                                optional($ad->city)->city_name . ', ' . optional($ad->state)->state_name . ' ' . $ad->zipcode) }}
                                                        </p>
                                                        <p style="margin:0; font-size:18px; font-weight: 400; line-height: 24px; color:#666666;">
                                                            @if ($ad->beds != '')                                                                    
                                                                Beds: 
                                                                <span style="color:#2A4089; font-weight: 700;">{{ ($ad->beds == 0) ? 'Studio' :  $ad->beds}}</span>,
                                                            @endif
                                                            @php
                                                                $halfBath = (is_numeric($ad->half_bath) && $ad->category == 'residential_rental') ? ($ad->half_bath * 0.5) : (is_numeric($ad->half_bath) ? $ad->half_bath : 0);
                                                                $attachedBath = is_numeric($ad->attached_bath) ? $ad->attached_bath : 0;
                                                                $baths = $attachedBath + $halfBath;
                                                            @endphp
                                                            @if ($baths)
                                                                Baths:
                                                                <span style="color:#2A4089; font-weight: 700;">{{ $baths }}</span>,
                                                            @endif
                                                            @php
                                                                $sqFtValue = '';
                                                                if ($ad->category == 'commercial_rental' && $ad->space_available) {
                                                                    $sqFtValue = $ad->space_available;
                                                                } else if ($ad->category == 'commercial_sale' && $ad->building_size) {
                                                                    $sqFtValue = $ad->building_size;
                                                                } else if ($ad->square_unit_space) {
                                                                    $sqFtValue = $ad->square_unit_space;
                                                                }
                                                            @endphp
                                                            @if ($sqFtValue)                                                                    
                                                                Sq Ft:
                                                                <span style="color:#2A4089; font-weight: 700;">{{ $sqFtValue }}</span>
                                                            @endif
                                                            <br>
                                                            Property Type:
                                                            <span style="color:#2A4089; font-weight: 700;">{{ $ad->sale_type_text }}</span>
                                                        </p>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                @endif

                                <!-- End Property Block -->

                                <!-- Repeat the above block for each property -->

                                <tr>
                                    <td align="center"
                                        style="padding: 20px 0; border-top:1px solid #ccc; margin-top: 100px;">
                                        <table width="100%">
                                            <tr>
                                                <td>
                                                    <img src="{{ asset('assets/img/logo.svg') }}" alt="RealEstate Logo"
                                                        width="178" style="display:block; margin-bottom:5px;">
                                                    <p
                                                        style="margin:0; font-size:13px; color:#000000; font-weight: 400; line-height: 20px;">
                                                        1-800RealEstate.com Inc. 380</br> Broadway Providence RI 02909
                                                    </p>
                                                </td>
                                                <td align="right">
                                                    <p
                                                        style="margin:0; font-size:13px; color:#666666; font-weight: 400; line-height: 20px;">
                                                        <a href="{{ url('/page/privacy-policy') }}"
                                                            style="color:#000000; text-decoration:none;">Privacy
                                                            Policy</a>
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <p style="margin:10px 0 0; font-size:11px; color:#999999;">© 2025. Lenox
                    Properties, All
                    Rights Reserved.</p>
            </td>
        </tr>
    </table>
</body>

</html>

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
                <h3 style="font-size: 24px; line-height:36px; font-weight: 700; text-align: center; color: #000000;">
                    <span style="color: #2A4089;">{{ $user->first_name }}</span> thought you should look at this listing.
                </h3>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td style="width: 5%;"></td>
                        <td>
                            <img style="border-radius: 20px; width: 100%; height: auto;" src="prop-image.png" alt="">

                            @php
                                        $propertyImg = asset('uploads/placeholder.png');
                                        if ($ad->media_img->count() != 0) {
                                            $propertyImg = media_url($ad->media_img->first());
                                        }
                                    @endphp
                                    <a href="{{ route('single_ad', $ad->slug) }}" target="_blank">
                                        <img src="{{ $propertyImg }}" alt="Property Image" style="width: 100%; display: block;">
                                    </a>

                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="padding: 10px 10px 0;">
                            <table width="100%" style="border-collapse: collapse;">
                                <tr>
                                    <td style="text-align: left; width: 30%;">
                                        <h3
                                            style="margin: 0; text-align: left; font-size: 24px; font-weight: 700; color: #2A4089;">
                                           ${{ number_format($ad->price) }}</h3>
                                    </td>
                                    <td style="text-align: center; width: 40%;">
                                    </td>
                                    <td style="text-align: center; width: 30%;">
                                        <table width="100%" style="border-collapse: collapse;">
                                            <tr>
                                                <td
                                                    style="border-right:1px solid #DB4D44; font-size: 16px; font-weight:600; color: #2A4089;">
                                                    {{ ($ad->beds == 0) ? 'Studio' :  $ad->beds}}
                                                </td>

                                                @php
                                                        $baths = ($ad->half_bath) ? ($ad->attached_bath + $ad->half_bath * 0.5) : $ad->attached_bath;
                                                    @endphp


                                                    @if ($baths)
                                                <td
                                                
                                                    style="border-right:1px solid #DB4D44; font-size: 16px; font-weight:600; color: #2A4089;">
                                                       
                                                        <span>{{ $baths }}</span> bath
                                                   
                                                </td>
                                                @endif


                                                @if ($ad->square_unit_space)
                                                <td style="font-size: 16px; font-weight:600; color: #2A4089;">
                                                

                                                 <span>{{ number_format($ad->square_unit_space) }}</span>

                                                </td>

                                                @endif


                                            </tr>
                                            <tr>
                                                <td
                                                    style="border-right:1px solid #DB4D44; font-size: 16px; font-weight:600; color: #9A9A9A;">
                                                    bed
                                                </td>


                                                @if ($baths)

                                                <td
                                                    style="border-right:1px solid #DB4D44; font-size: 16px; font-weight:600; color: #9A9A9A;">
                                                    @php
                                                        $baths = ($ad->half_bath) ? ($ad->attached_bath + $ad->half_bath * 0.5) : $ad->attached_bath;
                                                    @endphp
                                                </td>

                                                @endif

                                                @if ($ad->square_unit_space)

                                                <td style="font-size: 16px; font-weight:600; color: #9A9A9A;">
                                                    sq. ft.
                                                </td>
                                                @endif
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td
                                        style="text-align: left; width: 30%; font-size: 14px; line-height: 20px; color: #2A4089;">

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

                                        <!-- 54 Highland Ave Newport, RI 02845 -->
                                    </td>
                                    <td style="text-align: center; width: 40%;">
                                    </td>
                                    <td style="text-align: center; width: 30%;">
                                    </td>
                                </tr>
                                <tr>
                                    <td
                                        style="text-align: left; width: 30%; font-size: 14px; line-height: 20px; color: #2A4089; text-transform: uppercase;">
                                       
                                        {{ $ad->sale_type_text }}
                                        <!-- Single Family -->
                                    </td>
                                    <td style="text-align: center; width: 40%;">
                                    </td>
                                    <td style="text-align: center; width: 30%;">
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="padding: 0 10px 0;">
                            <hr style="border: 1px solid rgb(0 0 0 / 10%); margin: 30px 0; display: block;width: 100%;">
                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="padding: 0 10px 0;">
                            <table width="100%" style="border-collapse: collapse;">
                                <tr>
                                    <td style="text-align: left; width: 30%;">
                                        <h3
                                            style="margin: 0; text-align: left; font-size: 14px; font-weight: 700; color: #2A4089; margin-bottom: 20px;">
                                            
                                            
                                            @php
                                                $userType = (@$ad->user->is_landlord()) ? 'Listing Owner' : 'Listing Agent';
                                                $listingTypeText = (@$ad->user->is_landlord()) ? $ad->rent_or_sale_by_text : 'Listing Agent';
                                            @endphp

                                            {{ $userType }}
                                        
                                        </h3>
                                    </td>
                                    <td style="text-align: center; width: 40%;">
                                    </td>
                                    <td style="text-align: center; width: 30%;">
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table width="100%" style="border-collapse: collapse;">
                                            <tr>
                                                <td
                                                    style="text-align: left; width: 30%; font-size: 14px; line-height: 20px; color: #2A4089;">
                                                    <img style="height: 60px;width: 60px; border: 1px solid #2A4089; border-radius: 100%;"
                                                        src="{{ $ad->user->get_photo() }}" alt="">


                                                </td>
                                                <td>
                                                    <h4
                                                        style="margin: 0; padding: 0; color: #2A4089; font-size: 20px; line-height: 30px; font-weight: 600; ">
                                                        {{ ucwords(@$ad->user->full_name) }}
                                                    </h4>
                                                    <p
                                                        style="margin: 0; padding: 0; color: #2A4089; font-size: 13px; font-weight: 600; line-height: 20px;">
                                                        
                                
                                                        @if (@$ad->user->is_landlord())
                                                            {{ $ad->rent_or_sale_by_text }}
                                                        @else
                                                            {{ ucwords(@$ad->user->company) }}
                                                        @endif
                                                    
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                    <td style="text-align: center; width: 40%;">
                                    </td>
                                    <td style="text-align: center; width: 30%;">
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                </table>
            </td>

            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 30px; text-align: left; border-top: 1px solid #ddd;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td>
                            <table width="100%" style="border-collapse: collapse;">
                                <tr>

                                </tr>
                            </table>
                        </td>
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
    <p style="margin-top: 10px; font-size: 14px; color: #777;">© 2025. All Rights Reserved.</p>
</body>












</html>

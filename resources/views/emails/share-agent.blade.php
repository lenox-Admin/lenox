<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Template</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 20px; background-color: #f5f5f5; text-align: center; font-family: 'Plus Jakarta Sans', sans-serif;">
    <table width="850" align="center" style="background: #ffffff; border-radius: 8px; padding: 30px; border-collapse: collapse; font-family: 'Plus Jakarta Sans', sans-serif;">
        <!-- Header -->
        <tr>
            <td style="border-bottom: 1px solid #ddd; padding: 30px; text-align: center;">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" style="height: 60px; width: auto;">
            </td>
        </tr>

        <!-- Main Content -->
        <tr>
            <td>
                @php
                    $categories = \App\Constants::PROF_EMAIL_CATEGORY;
                    $displayCategory = $categories[$user->category] ?? ucwords(str_replace('_', ' ', $user->category));
                @endphp


                <h3 style="font-size: 24px; line-height:36px; font-weight: 700; text-align: center; color: #000000;">
                    <span style="color: #2A4089;">{{ ucwords($loginUser->first_name) }}</span>
                    thought you should look at this
                    {{ $user->is_agent() ? 'Agent' : $displayCategory . ' Company' }}.
                </h3>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td style="width: 5%;"></td>
                        <td>
                            <a href="{{ route('agent_ad', $user->id) }}" target="_blank">
                                <img src="{{ $user->get_photo() }}" alt="User Image" style="width: 100%; display: block;">
                            </a>
                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                    
                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="text-align: left; width: 30%;">
                            @if ($user->user_type == 'prof')
                                <h3 style="margin: 0 0 4px 0; text-align: left; font-size: 24px; font-weight: 700; color: #2A4089;">
                                    {{ ucwords($user->company) }}
                                </h3>
                            @else
                                <h3 style="margin: 0 0 4px 0; text-align: left; font-size: 24px; font-weight: 700; color: #2A4089;">
                                    {{ ucwords($user->full_name ?? $user->name) }}
                                </h3>
                            @endif
                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="padding: 6px 10px;">
                            <table width="100%" style="border-collapse: collapse;">
                                <tr>
                                    <td style="text-align: left; width: 80%; font-size: 14px; line-height: 18px; color: #2A4089;">
                                        @if ($user->user_type == 'agent')
                                            <p style="margin: 0 0 2px 0;">{{ ucwords($user->company) }}</p>
                                        @elseif (($user->user_type == 'prof'))
                                            <p style="margin: 0 0 2px 0;">{{ ucwords($user->title) }}</p>
                                        @endif
                                        <p style="margin: 0 0 2px 0;">{{ ucwords(abbreviateAddress($user->street_num . ' ' . $user->street_name . ' ' . $user->street_type_text . ' ' . $user->city . ', ' . $user->state . ' ' . $user->zipcode)) }}</p>
                                        <p style="margin: 0;">{{ $user->mobile }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td style="width: 5%;"></td>
                    </tr>

                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="padding: 0 10px 0;">
                            <hr style="border: 1px solid rgb(0 0 0 / 10%); margin: 30px 0; display: block; width: 100%;">
                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 30px; text-align: left; border-top: 1px solid #ddd;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td width="50%" style="text-align: left;">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Small Logo"
                            style="max-width: 80px; display: block;">

                            <p style="margin: 5px 0; font-size: 14px; color: #000;">1-800RealEstate.com Inc. 380 Broadway Providence RI 02909</p>
                        </td>
                        <td width="50%" style="text-align: right;">
                            <a href="{{ url('/page/privacy-policy') }}" style="font-size: 14px; color: #000; text-decoration: none;">
                                Privacy Policy
                            </a>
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

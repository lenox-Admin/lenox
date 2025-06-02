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
                <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo" style="height: 60px; width: auto;">
            </td>
        </tr>

        <!-- Main Content -->
        <tr>
            <td>
                <h3 style="font-size: 24px; line-height:36px; font-weight: 700; text-align: center; color: #000000;">
                    <span style="color: #2A4089;">{{ $loginUser->first_name }}</span> thought you should look at {{ $user->is_agent() ? 'agent' : 'professional' }}.
                </h3>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td style="width: 5%;"></td>
                        <td>
                            <img style="border-radius: 0px; width: 100%; height: auto;" src="prop-image.png" alt="">

                            <a href="{{ route('agent_ad', $user->id) }}" target="_blank">
                                <img src="{{ $user->get_photo() }}" alt="Property Image" style="width: 100%; display: block;">
                            </a>

                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="text-align: left; width: 30%;">
                            <h3
                                style="margin: 0; text-align: left; font-size: 24px; font-weight: 700; color: #2A4089;">
                                {{ !empty($user->full_name) ? $user->full_name : $user->name }}
                            </h3>
                        </td>
                        <td style="width: 5%;"></td>
                    </tr>
                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="padding: 10px 10px 0;">
                            <table width="100%" style="border-collapse: collapse;">
                                <tr>
                                    <td
                                        style="text-align: left; width: 30%; font-size: 14px; line-height: 20px; color: #2A4089;">
                                        <p>{{ ucwords($user->company) }}</p>
                                        <p> {{ abbreviateAddress($user->street_num . ' ' . $user->street_name . ' ' . $user->street_type_text . "\n" .
                                            $user->city . ', ' . $user->state . ' ' . $user->zipcode) }}</p>
                                        <p class="d-flex align-items-center" style="gap: 10px">
                                            {{ $user->mobile }}
                                        </p>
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

                            <img src="{{ asset('assets/img/logo.svg') }}" alt="Small Logo"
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

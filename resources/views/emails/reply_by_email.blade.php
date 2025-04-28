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
            <td style="padding: 30px;">
                <table width="100%" style="border-collapse: collapse;">
     
                    <tr>
                        <td style="width: 5%;"></td>
                        <td style="padding: 0 10px 0;">
                            <table width="100%" style="border-collapse: collapse;">
                                <tr>
                                    <td style="text-align: left; width: 20%;">
                                        <h3
                                            style="margin: 0; text-align: left; font-size: 14px; font-weight: 700; color: #2A4089;">
                                            Name: </h3>
                                    </td>
                                    <td style="text-align: left; width: 40%;">
                                    {{ $data['name'] }}
                                    </td>
                                    <td style="text-align: center; width: 40%;">
                                    </td>
                                </tr>


                                <tr>
                                    <td style="text-align: left; width: 20%;">
                                        <h3
                                            style="margin: 0; text-align: left; font-size: 14px; font-weight: 700; color: #2A4089;">
                                            Email:</h3>
                                    </td>
                                    <td style="text-align: left; width: 40%;">
                                    {{ $data['email'] }}
                                    </td>
                                    <td style="text-align: center; width: 40%;">
                                    </td>
                                </tr>


                                <tr>
                                    <td style="text-align: left; width: 20%;">
                                        <h3
                                            style="margin: 0; text-align: left; font-size: 14px; font-weight: 700; color: #2A4089;">

                                            @if (!empty($data['phone_number']))
                                                Phone Number : {{ $data['phone_number'] }} <br />
                                            @endif
                                            @if (!empty($data['question']))
                                                Question : {{ $data['question'] }} <br />
                                            @endif
                                        
                                        </h3>
                                    </td>
                                    <td style="text-align: left; width: 40%;">
                                    @if (!empty($data['phone_number']))
                                         {{ $data['phone_number'] }} <br />
                                    @endif
                                    @if (!empty($data['question']))
                                        {{ $data['question'] }} <br />
                                    @endif
                                    </td>
                                    <td style="text-align: center; width: 40%;">
                                    </td>
                                </tr>


                                <tr>
                                    <td style="text-align: left; width: 20%;">
                                        <h3
                                            style="margin: 0; text-align: left; font-size: 14px; font-weight: 700; color: #2A4089;">
                                            Message:</h3>
                                    </td>
                                    <td style="text-align: left; width: 40%;">
                                    {!!  $data['message'] !!}
                                    </td>
                                    <td style="text-align: center; width: 40%;">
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
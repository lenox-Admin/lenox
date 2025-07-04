<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Ad Notification</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>

<body style="margin: 0; padding: 20px; background-color: #f5f5f5; text-align: center; font-family: 'Plus Jakarta Sans', sans-serif;">
    <table width="850" align="center" style="background: #ffffff; border-radius: 8px; padding: 30px; border-collapse: collapse; font-family: 'Plus Jakarta Sans', sans-serif;">
        <!-- Header -->
        <tr>
            <td style="border-bottom: 1px solid #ddd; padding: 30px; text-align: center;">
                <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo" style="height: 60px; width: auto;">
            </td>
        </tr>

        <!-- Main Content -->
        <tr>
            <td style="padding: 30px;">
                <h2 style="text-align: left; color: #2A4089;">A Property Has Been Reported</h2>

                <table width="100%" style="margin-top: 20px;">
                    <tr>
                        <td style="text-align: left; width: 25%; font-weight: 700; color: #2A4089;">Property Title:</td>
                        <td style="text-align: left;">{{ $ad->title }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; font-weight: 700; color: #2A4089;">Address:</td>
                        <td style="text-align: left;">{{ $ad->address ?? 'N/A' }}</td>
                        <td>{{ abbreviateAddress($ad->street_num . ' ' . $ad->street_name . ' ' . $ad->street_type_text . ', ' . $ad->city?->city_name . ', ' . $ad->state?->state_name . ' ' . $ad->zipcode) }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; font-weight: 700; color: #2A4089;">Slug:</td>
                        <td style="text-align: left;">{{ $ad->slug }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; font-weight: 700; color: #2A4089;">Reported By:</td>
                        <td style="text-align: left;">{{ $report->email }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; font-weight: 700; color: #2A4089;">Reason:</td>
                        <td style="text-align: left;">{{ $report->reason }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; font-weight: 700; color: #2A4089;">Message:</td>
                        <td style="text-align: left;">{!! nl2br(e($report->message)) !!}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; font-weight: 700; color: #2A4089;">Reported At:</td>
                        <td style="text-align: left;">{{ $report->created_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 30px; text-align: left; border-top: 1px solid #ddd;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td width="50%">
                            <img src="{{ asset('assets/img/logo.svg') }}" alt="Small Logo" style="max-width: 80px; display: block;">
                            <p style="margin: 5px 0; font-size: 14px; color: #000;">1-800RealEstate.com Inc. <br> 380 Broadway Providence RI 02909</p>
                        </td>
                        <td width="50%" style="text-align: right;">
                            <a href="{{ url('/page/privacy-policy') }}" style="font-size: 14px; color: #000; text-decoration: none;">Privacy Policy</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <p style="margin-top: 10px; font-size: 14px; color: #777;">© 2025. All Rights Reserved.</p>
</body>

</html>

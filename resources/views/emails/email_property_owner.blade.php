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

        <!-- Title and Property Address -->
        <tr>
            <td style="padding: 30px 30px 10px;">
                <h1 style="color: #2A4089; font-size: 26px; font-weight: 710; margin: 0;">Lead</h1>
                <p style="margin: 10px 0 0; font-size: 16px; color: #000;">{{ $data['property_address'] ?? '' }}</p>
            </td>
        </tr>

        <!-- Contact Info -->
        <tr>
            <td style="padding: 10px 30px 30px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td style="text-align: left; padding: 8px 0;"><strong style="color: #2A4089;">Name:</strong> {{ $data['name'] }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; padding: 8px 0;"><strong style="color: #2A4089;">Email:</strong> {{ $data['email'] }}</td>
                    </tr>
                    @if (!empty($data['phone_number']))
                        <tr>
                            <td style="text-align: left; padding: 8px 0;"><strong style="color: #2A4089;">Phone Number:</strong> {{ $data['phone_number'] }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="text-align: left; padding: 8px 0;"><strong style="color: #2A4089;">Message:</strong> {!! nl2br(e($data['message'])) !!}</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Property Summary Section -->
        <tr>
            <td style="padding: 30px; background-color: #f9f9f9; border-top: 1px solid #ddd;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <!-- Property Image -->
                        <td style="width: 40%; padding-right: 20px;">
                            <img src="{{ $data['property_image'] ?? asset('uploads/placeholder.png') }}" alt="Property Image" style="width: 100%; border-radius: 10px;">
                        </td>

                        <!-- Property Details -->
                        <td style="width: 60%; text-align: left; vertical-align: top;">
                            <h3 style="margin: 0 0 10px; font-size: 18px; color: #2A4089;">Property Details</h3>

                            <p style="margin: 6px 0;"><strong>Price:</strong> {{ $data['price'] ?? 'N/A' }}</p>
                            <p style="margin: 6px 0;"><strong>Beds:</strong> {{ $data['beds'] ?? 'N/A' }}</p>
                            <p style="margin: 6px 0;"><strong>Baths:</strong> {{ $data['baths'] ?? 'N/A' }}</p>
                            <p style="margin: 6px 0;"><strong>Address:</strong> {{ $data['property_address'] ?? '' }}</p>
                        </td>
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
                            <img src="{{ asset('assets/img/logo.png') }}" alt="Small Logo" style="max-width: 80px; display: block;">
                            <p style="margin: 5px 0; font-size: 14px; color: #000;">1-800RealEstate.com Inc. <br>380 Broadway, Providence RI 02909</p>
                        </td>
                        <td width="50%" style="text-align: right;">
                            <a href="{{ url('/page/privacy-policy') }}" style="font-size: 14px; color: #000; text-decoration: none;">Privacy Policy</a>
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

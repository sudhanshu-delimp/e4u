<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Notebox Removed</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding: 20px 0;">
        <tr>
            <td align="center">
                <!-- Main container -->
                <table width="600" cellpadding="0" cellspacing="0"
                    style="background-color:#ffffff; border:1px solid #dddddd; font-family:Arial, sans-serif; color:#2b3d50;">
                    <!-- Header with background and logo -->
                    <tr>
                        <td style="background-color:#0c223d; padding: 20px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="text-align: left;">
                                        <img src="{{ asset('images/logo.png') }}" alt="E4U Logo"
                                            style="height: 50px;">
                                    </td>
                                    <td style="text-align: right; color: #ffffff; font-size: 16px; font-weight: bold;">
                                        <h1 style="margin: 0; font-size: 16px; font-weight: bold; color:#ffffff; text-align: right;">
                                            Notebox - Withdrawn
                                        </h1>
                                        <span style="font-size: 13px; color: #cccccc;">
                                            Member ID: {{ $body['member_id'] ?? '' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 30px;">
                            <!-- Greeting -->
                            <p style="font-size: 18px; margin: 0 0 15px 0;">
                                <b>Dear {{ $body['member_id'] ?? 'Member' }},</b>
                            </p>

                            <p style="font-size: 15px; line-height: 1.6; margin-bottom: 15px;">
                                Your Notebox created on {{ $body['create_date'] ?? '' }} for {{ $body['escort_member_id'] ?? '' }}
                                has been removed at the discretion of management. The grounds for removal are that some of the
                                comments you applied to the summary are considered inappropriate.
                            </p>

                            <p style="font-size: 15px; line-height: 1.6; margin-bottom: 15px;">
                                Should you create a new Notebox regarding {{ $body['escort_member_id'] ?? '' }}, when completing
                                your Summary please apply your comments in a more considered way.
                            </p>

                            <!-- Email info component -->
                            <x-email-info/>
                            <!-- End -->
                        </td>
                    </tr>
                </table>

                <!-- Footer -->
                <table width="600" cellpadding="0" cellspacing="0"
                    style="background-color:#0c223d; font-family:Arial, sans-serif; color:#ffffff; font-size:12px; text-align:center;">
                    <tr>
                        <td>
                            <x-email-footer/>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
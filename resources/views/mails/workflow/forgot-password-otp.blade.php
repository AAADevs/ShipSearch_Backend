<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html charset=UTF-8">
    <title>ShipSearch Password Reset Request</title>
    <style>
        .ExternalClass p,
        .ExternalClass span,
        .ExternalClass font,
        .ExternalClass td {
            line-height: 100%;
            mso-line-height-rule: exactly;
        }

        .ExternalClass {
            width: 100%;
        }

        @media only screen and (max-width: 640px) {
            .header img {
                width: 80px !important;
            }

            .content-heading {
                font-size: 16px !important;
            }

            .content img {
                width: 120px !important;
                height: 90px !important;
            }

            .content-p h3 {
                font-size: 14px !important;
            }

            .content-p p {
                font-size: 11px !important;
            }

            .button a {
                font-size: 12px !important;
            }

            .contact {
                padding-bottom: 2px !important;
                font-size: 10px !important;
            }

            .social {
                padding-top: 2px !important;
                padding-bottom: 2px !important;
                font-size: 10px !important;
            }

            .links {
                padding-top: 2px !important;
                padding-bottom: 2px !important;
            }

            .links a {
                font-size: 10px !important;
            }

            .f-logo {
                padding-top: 2px !important;
                padding-bottom: 2px !important;
                width: 40px !important;
            }

            .copyright {
                padding-top: 2px !important;
                font-size: 10px !important;
            }
        }
    </style>
</head>

<body style="font-family: Helvetica Neue, Helvetica, Arial, sans-serif;background-color:#f5f5f5;margin:0;padding:0;">
    <table class="container" cellspacing="0" cellpadding="0"
        style="max-width:600px;margin:0 auto;background-color:#ffff;border:1px solid #dddddd;">
        <tr>
            <td>
                <table width="100%" cellspacing="0" cellpadding="0">
                    <tr>
                        <td class="header"
                            style="text-align: left; padding-left: 12px; padding-top: 20px;padding-bottom: 10px;">
                            <img class="image" alt="Logo"
                                src="https://cdn.shipsearch.com/img/ship-search-logo-green.png" style="width: 110px;">
                        </td>
                    </tr>
                    <tr>
                        <td class="content" style="padding-left:12px;padding-right: 12px; text-align:left;color: black">
                            <table style="width:100%;border-collapse:collapse;">
                                <tr>
                                    <td style="width: 50%; text-align: left;">
                                        <h2 class="content-heading"
                                            style="font-family: Helvetica Neue, Helvetica, Arial, sans-serif;  font-size: 20px;font-weight: bold;">
                                            ShipSearch Password Reset Request
                                        </h2>
                                    </td>
                                    <td style="width: 50%; text-align: center;">
                                        <img alt="Image" src="https://cdn.shipsearch.com/img/vessel-tides.png">
                                    </td>
                                </tr>
                            </table>
                            <table class="content-p" style="border-collapse:collapse;">
                                <tr>
                                    <td style="text-align: left;">
                                        <h3
                                            style="font-family: Helvetica Neue, Helvetica, Arial, sans-serif;  font-size: 18px;font-weight: bold;padding-top: 10px;">
                                            Dear
                                            {{ $details['first_name'] ?? 'User' }},</h3>
                                        <p
                                            style="font-family: Helvetica Neue, Helvetica, Arial, sans-serif;  font-size: 14px;">
                                            We have received a request to reset your ShipSearch password. Use the below OTP
                                            to reset your password.
                                        </p>
                                        @if (!empty($details['otp']))
                                            <p
                                                style="
                                            margin-top: 30px;
                                            margin-bottom: 50px;
                                            font-family: Helvetica Neue, Helvetica, Arial, sans-serif;
                                            letter-spacing: 5px;
                                            font-size: 20px;
                                            display: flex;
                                            justify-content: center;
                                            align-items: center;
                                            ">
                                                <strong
                                                    style="
                                            padding: 10px; 
                                            border: 1px solid #009CA4;
                                            ">{{ $details['otp'] ?? '' }}</strong>
                                            </p>
                                        @endif
                                        <p
                                            style="font-family: Helvetica Neue, Helvetica, Arial, sans-serif;  font-size: 16px;">
                                            Thank
                                            you,</p>
                                        <h3
                                            style="font-weight: bold;font-family: Helvetica Neue, Helvetica, Arial, sans-serif;  font-size: 18px;font-weight: bold;padding-bottom: 10px;">
                                            ShipSearch Team</h3>
                                        <p
                                            style="font-family: Helvetica Neue, Helvetica, Arial, sans-serif;  font-size: 12px; justify-content: center; align-items: center; display: flex;">
                                            <i style="color: gray;">If you did not request this change, you can ignore
                                                this
                                                email or let us know.</i>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 11.5px; width: 100%;">
                            <table style="background-color: #023D4C; width: 100%;">
                                <tr>
                                    <td class="contact"
                                        style="color: white;padding-bottom: 5px;padding-top: 20px;font-size: 11.5px;font-family: Helvetica Neue, Helvetica, Arial, sans-serif;padding-left:12px;padding-right:12px;">
                                        <b>Contact Us:</b> support@shipsearch.com | +1 (832) 234-4046
                                    </td>
                                </tr>
                                <tr>
                                    <td class="social"
                                        style="color: white; padding-top: 5px; padding-bottom: 5px; font-size: 11.5px; font-family: Helvetica Neue, Helvetica, Arial, sans-serif; padding-left: 12px; padding-right: 12px; text-align: left;">
                                        <span style="display: inline-block; vertical-align: center;">
                                            <b>Follow Us: </b>
                                        </span>
                                        <a href="https://www.instagram.com/"
                                            style="display: inline-block; vertical-align: middle;">
                                            <img alt="Instagram" src="https://cdn.shipsearch.com/img/insta-bw-icon.png"
                                                style="margin-left: 5px; filter: invert(1);">
                                        </a>
                                        <a href="https://twitter.com/"
                                            style="display: inline-block; vertical-align: middle;">
                                            <img alt="Twitter"
                                                src="https://cdn.shipsearch.com/img/twitter-small-icon.png"
                                                style="margin-left: 5px; filter: invert(1);">
                                        </a>
                                        <a href="https://www.facebook.com/"
                                            style="display: inline-block; vertical-align: middle;">
                                            <img alt="Facebook" src="https://cdn.shipsearch.com/img/fb-small-icon.png"
                                                style="margin-left: 5px; filter: invert(1);">
                                        </a>
                                        <a href="https://www.facebook.com/"
                                            style="display: inline-block; vertical-align: middle;">
                                            <img alt="Facebook" src="https://cdn.shipsearch.com/img/fb-small-icon.png"
                                                style="margin-left: 5px; filter: invert(1);">
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="links"
                                        style="padding-top: 5px;padding-bottom: 5px;padding-left:12px;padding-right:12px;">

                                        <a href="https://next.shipsearch.com/privacypolicy"
                                            style="font-size: 11.5px;font-family: Helvetica Neue, Helvetica, Arial, sans-serif;text-decoration: none;color: white;">
                                            Help .</a>

                                        <a href="https://next.shipsearch.com/privacypolicy"
                                            style="font-size: 11.5px;font-family: Helvetica Neue, Helvetica, Arial, sans-serif;text-decoration: none;color: white;">
                                            Privacy Policy .</a>

                                        <a href="https://next.shipsearch.com/privacypolicy"
                                            style="font-size: 11.5px;font-family: Helvetica Neue, Helvetica, Arial, sans-serif;text-decoration: none;color: white;">
                                            Terms & Conditions</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="f-logo"
                                        style="padding-top: 5px;padding-bottom: 5px;padding-left:12px;padding-right:12px;">
                                        <img alt="Logo"
                                            src="https://cdn.shipsearch.com/img/ship-search-logo-green.png"
                                            style="width: 60px;">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="copyright"
                                        style="color: white;font-size: 11.5px;font-family: Helvetica Neue, Helvetica, Arial, sans-serif;padding-top: 5px;padding-bottom: 15px;padding-left:12px;padding-right:12px;">
                                        © 2024 ShipSearch | All Rights Reserved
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
    </table>
</body>

</html>

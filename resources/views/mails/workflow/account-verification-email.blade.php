<p>Dear User,</p>
<p>To activate your ShipSearch account, please verify your email address by clicking the link or use the OTP provided
    below: </p>
@if (!empty($details['otp']))
    <p><strong>{{ $details['otp'] ?? '' }}</strong></p>
    <br>
@endif
@if (!empty($details['link']))
    <a href="{{ $details['link'] }}" target="_blank" class="v-button"
        style="
            box-sizing: border-box;
            display: inline-block;
            text-decoration: none;
            -webkit-text-size-adjust: none;
            text-align: center;
            color: #ffffff;
            background-color: #d96e4a;
            border-radius: 1px;
            -webkit-border-radius: 1px;
            -moz-border-radius: 1px;
            width: auto;
            max-width: 100%;
            overflow-wrap: break-word;
            word-break: break-word;
            word-wrap: break-word;
            mso-border-alt: none;
            font-size: 14px;
        ">
        <span style="display: block; padding: 15px 40px; line-height: 120%;">
            <span style="font-size: 12px; line-height: 14.4px;">Verify Email</span>
        </span>
    </a>
    <br>
@endif
<br>
<p>Thank you for joining ShipSearch!</p>
<br>
<p>Best regards,</p>
<p><strong>The ShipSearch Team</strong></p>

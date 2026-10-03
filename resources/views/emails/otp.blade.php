<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediCare OTP</title>
  <style>
    body { margin:0; padding:0; background:#f5f7fb; font-family:'Segoe UI',sans-serif; }
    .wrapper { max-width:520px; margin:40px auto; background:#fff; border-radius:20px;
               box-shadow:0 10px 40px rgba(0,0,0,.1); overflow:hidden; }
    .header  { background:linear-gradient(135deg,#16a34a,#22c55e); padding:35px 40px; text-align:center; color:#fff; }
    .header h1 { margin:0; font-size:26px; font-weight:700; }
    .header p  { margin:6px 0 0; font-size:14px; opacity:.85; }
    .body    { padding:35px 40px; }
    .body p  { color:#555; font-size:15px; line-height:1.6; }
    .otp-box { background:#f0fdf4; border:2px dashed #22c55e; border-radius:14px;
               text-align:center; padding:20px; margin:25px 0; }
    .otp-box span { font-size:42px; font-weight:700; color:#16a34a; letter-spacing:10px; }
    .note    { background:#fff7ed; border-left:4px solid #f97316; border-radius:8px;
               padding:12px 16px; font-size:13px; color:#92400e; }
    .footer  { text-align:center; padding:20px; font-size:12px; color:#aaa; }
  </style>
</head>
<body>
  <div class="wrapper">

    <div class="header">
      <h1>&#x1F493; MediCare</h1>
      <p>
        @if($type === 'password_reset')
          Password Reset Request
        @elseif($type === 'register')
          Email Verification
        @else
          Login Verification
        @endif
      </p>
    </div>

    <div class="body">
      <p>Hi{{ $userName ? ' ' . $userName : '' }},</p>

      @if($type === 'password_reset')
        <p>We received a request to reset your MediCare password. Use the code below to continue:</p>
      @elseif($type === 'register')
        <p>Thanks for registering! Use the code below to verify your email address and complete your account setup:</p>
      @else
        <p>Use the code below to complete your login:</p>
      @endif

      <div class="otp-box">
        <span>{{ $otp }}</span>
      </div>

      <div class="note">
        &#x23F1; This code expires in <strong>10 minutes</strong>. Do not share it with anyone.
      </div>

      <p style="margin-top:25px;">
        If you didn't request this, you can safely ignore this email.
      </p>
    </div>

    <div class="footer">
      &copy; {{ date('Y') }} MediCare System. All rights reserved.
    </div>

  </div>
</body>
</html>

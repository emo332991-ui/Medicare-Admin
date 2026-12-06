<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MediCare – Health Notification</title>
  <style>
    body { margin:0; padding:0; background:#f5f7fb; font-family:'Segoe UI',sans-serif; }
    .wrapper { max-width:560px; margin:40px auto; background:#fff; border-radius:20px;
               box-shadow:0 10px 40px rgba(0,0,0,.1); overflow:hidden; }
    .header  { background:linear-gradient(135deg,#0f766e,#14b8a6); padding:35px 40px; text-align:center; color:#fff; }
    .header h1 { margin:0; font-size:26px; font-weight:700; }
    .header p  { margin:6px 0 0; font-size:14px; opacity:.85; }
    .body    { padding:35px 40px; }
    .body p  { color:#444; font-size:15px; line-height:1.7; }
    .risk-badge {
      display: inline-block;
      padding: 6px 18px;
      border-radius: 50px;
      font-weight: 700;
      font-size: 15px;
      color: #fff;
      margin: 4px 0;
    }
    .risk-low      { background: #10b981; }
    .risk-medium   { background: #f59e0b; }
    .risk-high     { background: #3b82f6; }
    .risk-critical { background: #ef4444; }
    .stats-table { width:100%; border-collapse:collapse; margin:20px 0; border-radius:12px; overflow:hidden; }
    .stats-table th { background:#0f766e; color:#fff; padding:12px 16px; text-align:left; font-size:13px; }
    .stats-table td { padding:12px 16px; font-size:14px; color:#333; border-bottom:1px solid #f0f4f8; }
    .stats-table tr:last-child td { border-bottom:none; }
    .stats-table tr:nth-child(even) td { background:#f8fffe; }
    .message-box { background:#f0fdfc; border-left:4px solid #14b8a6; border-radius:8px;
                   padding:16px 20px; margin:20px 0; font-size:14px; color:#0f4c48; line-height:1.7; }
    .note-box { background:#fff7ed; border-left:4px solid #f97316; border-radius:8px;
                padding:12px 16px; font-size:13px; color:#92400e; margin-top:20px; }
    .footer { text-align:center; padding:20px; font-size:12px; color:#aaa;
              border-top:1px solid #f0f4f8; }
  </style>
</head>
<body>
  <div class="wrapper">

    <div class="header">
      <h1>🏥 MediCare</h1>
      <p>Health Status Notification</p>
    </div>

    <div class="body">
      <p>Dear <strong>{{ $patient->name }}</strong>,</p>

      <p>We are reaching out from the <strong>MediCare Medical Research Team</strong> with an important update regarding your current health status.</p>

      {{-- Risk Badge --}}
      <p>
        Your current risk assessment level is:
        <br>
        <span class="risk-badge risk-{{ strtolower($riskLevel) }}">
          @if($riskLevel === 'Critical') ⚠️ @elseif($riskLevel === 'High') 🔴 @elseif($riskLevel === 'Medium') 🟡 @else 🟢 @endif
          {{ $riskLevel }} Risk
        </span>
      </p>

      {{-- Medical Stats --}}
      <table class="stats-table">
        <tr>
          <th colspan="2">Your Latest Medical Readings</th>
        </tr>
        <tr>
          <td>🩺 Disease Type</td>
          <td><strong>{{ $patient->disease_type }}</strong></td>
        </tr>
        <tr>
          <td>💓 Blood Pressure</td>
          <td>{{ $patient->blood_pressure ?? '—' }} mmHg</td>
        </tr>
        <tr>
          <td>🩸 Sugar Level</td>
          <td>{{ $patient->sugar_level ?? '—' }} mg/dL</td>
        </tr>
        <tr>
          <td>⚖️ BMI</td>
          <td>{{ $patient->bmi ?? '—' }}</td>
        </tr>
        <tr>
          <td>🎂 Age</td>
          <td>{{ $patient->age }} years</td>
        </tr>
      </table>

      {{-- Custom Message from Doctor --}}
      @if($customMessage)
      <p style="margin-top:24px;font-weight:600;color:#0f766e;">Message from your care team:</p>
      <div class="message-box">
        {{ $customMessage }}
      </div>
      @endif

      @if($riskLevel === 'Critical' || $riskLevel === 'High')
      <div class="note-box">
        ⚠️ <strong>Important:</strong> Based on your readings, we strongly recommend scheduling an appointment with your doctor as soon as possible.
      </div>
      @endif

      <p style="margin-top:25px; color:#555;">
        This notification was sent by <strong>{{ $senderName }}</strong> via the MediCare system.<br>
        If you have any questions, please contact your healthcare provider.
      </p>
    </div>

    <div class="footer">
      &copy; {{ date('Y') }} MediCare Medical Research System. All rights reserved.
    </div>

  </div>
</body>
</html>

@php
    $s = $submission;
    $rows = [
        'Name' => $s->full_name ?: '(not given)',
        'Email' => $s->email,
        'Phone' => $s->phone,
        'Company' => $s->company_name ?: '(not given)',
        'Service' => $s->service,
        'Heard about us' => $s->referral_source ?: '(not given)',
        'Received' => $s->created_at?->timezone(config('app.timezone'))->format('j M Y, g:i a'),
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>New enquiry</title></head>
<body style="margin:0;background:#EEF1F4;font-family:Arial,Helvetica,sans-serif;color:#0E1620;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#EEF1F4;padding:32px 12px;">
    <tr><td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;">
            <tr><td style="background:#0E1620;padding:24px 32px;color:#ffffff;font-size:18px;font-weight:bold;">
                {{ config('site.name') }} <span style="color:#8DC63F;font-weight:normal;">· new enquiry</span>
            </td></tr>
            <tr><td style="padding:28px 32px 8px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;line-height:1.5;">
                    @foreach ($rows as $label => $value)
                        <tr>
                            <td style="padding:6px 16px 6px 0;color:#6B7280;white-space:nowrap;vertical-align:top;width:130px;">{{ $label }}</td>
                            <td style="padding:6px 0;vertical-align:top;">{{ $value }}</td>
                        </tr>
                    @endforeach
                </table>
            </td></tr>
            <tr><td style="padding:16px 32px 32px;">
                <p style="margin:0 0 8px;color:#6B7280;font-size:13px;text-transform:uppercase;letter-spacing:1px;">Project details</p>
                <div style="background:#F6F7F9;border-radius:12px;padding:16px 18px;font-size:15px;line-height:1.6;">{!! nl2br(e($s->project_details)) !!}</div>
                <p style="margin:24px 0 0;font-size:13px;color:#6B7280;">Reply to this email to answer {{ $s->full_name ?: 'the sender' }} directly.</p>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>

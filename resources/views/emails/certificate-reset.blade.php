@extends('emails.layout')

@section('title', 'Your certificate claim has been re-opened')
@section('preheader', 'Your claim for ' . $event . ' is back in review.')
@section('eyebrow', 'Claim re-opened')
@section('heading', 'Your claim is back in review')
@section('footnote', 'This email was sent about your certificate claim. Reply to it if you have questions.')

@section('content')
    <p style="margin:0 0 20px;">
        Hi {{ $name }}, we looked at your claim again and re-opened it for review.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #EEECE7;border-bottom:1px solid #EEECE7;margin:0 0 24px;">
        <tr>
            <td style="padding:14px 0;font-size:13px;color:#8C8980;width:40%;">Event</td>
            <td style="padding:14px 0;font-size:15px;color:#1C1B18;">{{ $event }}</td>
        </tr>
    </table>

    <p style="margin:0 0 24px;">
        No action is needed for now. Our team will review it shortly, and you can check the status at any time.
        If you have more proof of attendance, reply to this email.
    </p>

    <a href="{{ $trackUrl }}" style="display:inline-block;background:#3478F6;color:#FFFFFF;font-size:14px;font-weight:600;text-decoration:none;padding:12px 22px;border-radius:8px;">Track claim status</a>
@endsection

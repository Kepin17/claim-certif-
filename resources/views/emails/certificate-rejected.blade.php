@extends('emails.layout')

@section('title', 'Your certificate claim was not approved')
@section('preheader', 'We reviewed your claim for ' . $event . ' and could not approve it.')
@section('eyebrow', 'Claim not approved')
@section('eyebrowColor', '#C2410C')
@section('heading', 'We couldn’t approve your claim')
@section('footnote', 'You received this email because a certificate was claimed under your account.')

@section('content')
    <p style="margin:0 0 20px;">
        Hi {{ $name }}, thank you for submitting a certificate claim for <strong style="color:#1C1B18;">{{ $event }}</strong>. After reviewing it, we’re unable to approve it at this time.
    </p>

    <div style="margin:0 0 24px;padding:16px 18px;background:#FBF4EF;border-left:3px solid #C2410C;border-radius:0 8px 8px 0;">
        <p style="margin:0 0 6px;font-size:12px;font-weight:600;color:#9A3412;">Reason</p>
        <p style="margin:0;font-size:14px;line-height:1.65;color:#1C1B18;">{{ $rejectionReason }}</p>
    </div>

    <p style="margin:0 0 8px;font-weight:600;color:#1C1B18;">What you can do</p>
    <p style="margin:0 0 6px;">1. Check the reason above and make sure your submission meets the requirements.</p>
    <p style="margin:0;">2. If you think this is a mistake, reply to this email with any supporting documents.</p>
@endsection

@extends('emails.layout')

@section('title', $subject ?? 'Verification code')
@section('preheader', 'Your verification code is ' . $otp . '. It expires in 10 minutes.')
@section('eyebrow', $subject ?? 'Security verification')
@section('heading', 'Your verification code')
@section('footnote', 'If you didn’t request this code, you can ignore this email. Someone may have typed your address by mistake.')

@section('content')
    <p style="margin:0 0 24px;">
        Hi{{ isset($name) ? ' ' . $name : '' }}, {{ $body ?? 'use the code below to finish signing in. It expires in 10 minutes.' }}
    </p>

    <div class="otp" style="margin:0 0 24px;padding:18px 0;background:#F7F6F2;border-radius:8px;text-align:center;font-family:'SFMono-Regular',Menlo,Consolas,monospace;font-size:32px;font-weight:600;letter-spacing:10px;color:#1C1B18;">{{ $otp }}</div>

    <p style="margin:0;font-size:13px;color:#8C8980;">The code expires in 10 minutes. Never share it with anyone, including our team.</p>
@endsection

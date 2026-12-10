@extends('emails.layout')

@section('title', 'Reset your password')
@section('preheader', 'Use this link to set a new password. It expires in 60 minutes.')
@section('eyebrow', 'Account security')
@section('heading', 'Reset your password')
@section('footnote', 'If you didn’t request a password reset, you can ignore this email. Your password won’t change.')

@section('content')
    <p style="margin:0 0 24px;">
        Hi {{ $name }}, we received a request to reset the password for your account. The link below expires in 60 minutes.
    </p>

    <a href="{{ $url }}" style="display:inline-block;background:#3478F6;color:#FFFFFF;font-size:14px;font-weight:600;text-decoration:none;padding:12px 22px;border-radius:8px;">Set a new password</a>

    <p style="margin:28px 0 4px;font-size:13px;color:#8C8980;">Button not working? Paste this link into your browser:</p>
    <p style="margin:0;font-size:13px;word-break:break-all;"><a href="{{ $url }}" style="color:#3478F6;text-decoration:none;">{{ $url }}</a></p>
@endsection

@extends('emails.layout')

@php
    $rank = ['juara1' => 'Juara 1', 'juara2' => 'Juara 2', 'juara3' => 'Juara 3'][$awardType] ?? null;
@endphp

@section('lang', 'id')
@section('title', 'Sertifikat Anda telah terbit')
@section('preheader', 'Sertifikat ' . ($rank ?? 'partisipasi') . ' untuk ' . $event . ' terlampir di email ini.')
@section('eyebrow', $rank ? 'Sertifikat penghargaan · ' . $rank : 'Sertifikat partisipasi')
@section('heading', 'Selamat, ' . $name)
@section('footnote', 'Email ini dikirim otomatis oleh sistem Certificate Claim. Sertifikat dapat diverifikasi keasliannya secara online.')

@section('content')
    <p style="margin:0 0 24px;">
        @if($rank)
            Anda meraih <strong style="color:#1C1B18;">{{ $rank }}</strong> pada kegiatan di bawah ini. Sertifikat penghargaan Anda sudah terbit dan kami lampirkan dalam format PDF.
        @else
            Terima kasih telah mengikuti kegiatan di bawah ini. Sertifikat partisipasi Anda sudah terbit dan kami lampirkan dalam format PDF.
        @endif
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #EEECE7;margin:0 0 28px;">
        <tr>
            <td style="padding:14px 0;border-bottom:1px solid #EEECE7;font-size:13px;color:#8C8980;width:40%;">Kegiatan</td>
            <td style="padding:14px 0;border-bottom:1px solid #EEECE7;font-size:15px;color:#1C1B18;">{{ $event }}</td>
        </tr>
        <tr>
            <td style="padding:14px 0;border-bottom:1px solid #EEECE7;font-size:13px;color:#8C8980;">Nomor sertifikat</td>
            <td style="padding:14px 0;border-bottom:1px solid #EEECE7;font-size:15px;color:#1C1B18;font-family:'SFMono-Regular',Menlo,Consolas,monospace;">{{ $certificateNumber }}</td>
        </tr>
        @if(!empty($certificateType))
        <tr>
            <td style="padding:14px 0;border-bottom:1px solid #EEECE7;font-size:13px;color:#8C8980;">Kategori</td>
            <td style="padding:14px 0;border-bottom:1px solid #EEECE7;font-size:15px;color:#1C1B18;">{{ $certificateType }}</td>
        </tr>
        @endif
    </table>

    @if(!empty($customMessage))
        <div style="margin:0 0 28px;padding:16px 18px;background:#F7F6F2;border-radius:8px;">
            <p style="margin:0 0 6px;font-size:12px;font-weight:600;color:#8C8980;">Pesan dari panitia</p>
            <p style="margin:0;font-size:14px;line-height:1.65;color:#1C1B18;white-space:pre-line;">{{ $customMessage }}</p>
        </div>
    @endif

    <a href="{{ $downloadUrl }}" style="display:inline-block;background:#3478F6;color:#FFFFFF;font-size:14px;font-weight:600;text-decoration:none;padding:12px 22px;border-radius:8px;">Unduh sertifikat</a>

    <p style="margin:24px 0 0;font-size:13px;color:#8C8980;">
        File PDF juga terlampir di email ini. Jika ada kendala, cukup balas email ini.
    </p>
@endsection

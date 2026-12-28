@extends('emails.layout')

@section('title', 'New contact message')
@section('preheader', $data['name'] . ': ' . \Illuminate\Support\Str::limit($data['message'], 80))

@php
$phone = $data['phone'] ?? null;
$wa = filled($phone) ? 'https://wa.me/' . preg_replace('/\D+/', '', $phone) : null;
@endphp

@section('content')

<p style="margin:0;font-size:14px;color:#6B5848;">New contact message</p>
<h1 style="margin:4px 0 0;font-family:Georgia,'Times New Roman',serif;font-size:28px;line-height:1.2;color:#2B1D14;">
    {{ $data['name'] }}
</h1>

<p style="margin:20px 0 0;padding:16px;background-color:#FBF6EE;border-left:4px solid #E3A84A;border-radius:6px;font-size:17px;">
    {!! nl2br(e($data['message'])) !!}
</p>

<p style="margin:20px 0 0;font-size:13px;color:#6B5848;">Email</p>
<p style="margin:2px 0 0;font-size:18px;font-weight:bold;word-break:break-word;">{{ $data['email'] }}</p>

@if ($phone)
<p style="margin:18px 0 0;font-size:13px;color:#6B5848;">WhatsApp</p>
<p style="margin:2px 0 0;font-size:18px;font-weight:bold;">{{ $phone }}</p>
@endif

<a href="mailto:{{ $data['email'] }}"
    style="display:block;margin-top:28px;background-color:#C2562B;color:#FFFFFF;font-weight:bold;font-size:17px;text-align:center;text-decoration:none;padding:16px;border-radius:10px;">
    Reply by email
</a>

@if ($wa)
<a href="{{ $wa }}"
    style="display:block;margin-top:12px;color:#A8431F;font-weight:bold;font-size:16px;text-align:center;text-decoration:none;padding:14px;border:2px solid #C2562B;border-radius:10px;">
    Open WhatsApp chat
</a>
@endif
@endsection

@section('footer')
Sent from the Nuvora Travel contact form
@endsection
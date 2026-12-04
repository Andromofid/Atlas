@extends('emails.layout')

@section('title', 'New booking ' . $booking->reference)
@section('preheader', $booking->customer_name . ' · ' . $booking->excursion->title('en') . ' · ' . $booking->service_date->format('d/m/Y'))

@php
$wa = 'https://wa.me/' . preg_replace('/\D+/', '', $booking->customer_phone);

$fields = [
['Excursion', $booking->excursion->title('en')],
['Date', $booking->service_date->format('d/m/Y')],
['Passengers', $booking->passengers],
['Pickup', $booking->pickup_location],
['Name', $booking->customer_name],
['WhatsApp', $booking->customer_phone],
['Email', $booking->customer_email],
];
@endphp

@section('content')

<p style="margin:0;font-size:14px;color:#6B5848;">New booking request</p>
<h1 style="margin:4px 0 0;font-family:Georgia,'Times New Roman',serif;font-size:28px;line-height:1.2;color:#2B1D14;">
    {{ $booking->reference }}
</h1>

{{-- Total --}}
<p style="margin:20px 0 0;padding:14px 16px;background-color:#FBF6EE;border-radius:8px;font-size:15px;color:#6B5848;">
    Total, paid to the driver:
    <strong style="display:block;font-size:26px;color:#A8431F;">{{ number_format($booking->total_mad) }} MAD</strong>
</p>

{{-- Details: label above value --}}
@foreach ($fields as [$label, $value])
<p style="margin:18px 0 0;font-size:13px;color:#6B5848;">{{ $label }}</p>
<p style="margin:2px 0 0;font-size:18px;font-weight:bold;word-break:break-word;">{{ $value }}</p>
@endforeach

@if (filled($booking->notes))
<p style="margin:18px 0 0;font-size:13px;color:#6B5848;">Notes</p>
<p style="margin:2px 0 0;font-size:17px;">{!! nl2br(e($booking->notes)) !!}</p>
@endif

{{-- Buttons --}}
<a href="{{ $wa }}"
    style="display:block;margin-top:28px;background-color:#C2562B;color:#FFFFFF;font-weight:bold;font-size:17px;text-align:center;text-decoration:none;padding:16px;border-radius:10px;">
    Open WhatsApp chat
</a>
<a href="mailto:{{ $booking->customer_email }}?subject={{ rawurlencode('Your Atlas booking ' . $booking->reference) }}"
    style="display:block;margin-top:12px;color:#A8431F;font-weight:bold;font-size:16px;text-align:center;text-decoration:none;padding:14px;border:2px solid #C2562B;border-radius:10px;">
    Reply by email
</a>
@endsection

@section('footer')
Status: {{ $booking->status }} · Received {{ $booking->created_at->format('d/m/Y H:i') }}
@endsection
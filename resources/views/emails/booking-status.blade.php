@extends('emails.layout')

@php
$fr = $booking->locale === 'fr';
$t = fn (string $en, string $frText) => $fr ? $frText : $en;
$confirmed = $status === 'confirmed';

$wa = 'https://wa.me/' . config('atlas.whatsapp') . '?text=' . rawurlencode(
$t('Hello, about my booking ' . $booking->reference, 'Bonjour, au sujet de ma réservation ' . $booking->reference)
);

$fields = [
[$t('Reference', 'Référence'), $booking->reference],
[$t('Excursion', 'Excursion'), $booking->excursion->title($booking->locale)],
[$t('Date', 'Date'), $booking->service_date->format('d/m/Y')],
[$t('Passengers', 'Passagers'), $booking->passengers],
[$t('Pickup', 'Prise en charge'), $booking->pickup_location],
];
@endphp

@section('title', $confirmed ? $t('Booking confirmed', 'Réservation confirmée') : $t('Booking cancelled', 'Réservation annulée'))
@section('preheader', $booking->excursion->title($booking->locale) . ' · ' . $booking->service_date->format('d/m/Y'))

@section('content')

<h1 style="margin:0;font-family:Georgia,'Times New Roman',serif;font-size:28px;line-height:1.2;color:#2B1D14;">
    @if ($confirmed)
    {{ $t('Your booking is confirmed', 'Votre réservation est confirmée') }}
    @else
    {{ $t('Your booking has been cancelled', 'Votre réservation a été annulée') }}
    @endif
</h1>

<p style="margin:16px 0 0;">{{ $t('Hello', 'Bonjour') }} {{ $booking->customer_name }},</p>

<p style="margin:8px 0 0;">
    @if ($confirmed)
    {{ $t('Good news! We have confirmed your trip. Here are the details.', 'Bonne nouvelle ! Nous avons confirmé votre excursion. Voici les détails.') }}
    @else
    {{ $t('Your booking ' . $booking->reference . ' has been cancelled.', 'Votre réservation ' . $booking->reference . ' a été annulée.') }}
    @endif
</p>

{{-- Optional personal message from the admin --}}
@if (filled($note))
<p style="margin:20px 0 0;padding:14px 16px;background-color:#FBF6EE;border-left:4px solid #E3A84A;border-radius:6px;">
    {!! nl2br(e($note)) !!}
</p>
@endif

{{-- Details --}}
@foreach ($fields as [$label, $value])
<p style="margin:18px 0 0;font-size:13px;color:#6B5848;">{{ $label }}</p>
<p style="margin:2px 0 0;font-size:18px;font-weight:bold;word-break:break-word;">{{ $value }}</p>
@endforeach

@if ($confirmed)
<p style="margin:20px 0 0;padding:14px 16px;background-color:#FBF6EE;border-radius:8px;font-size:15px;color:#6B5848;">
    {{ $t('Total, paid to the driver on the day:', 'Total à payer au chauffeur le jour même :') }}
    <strong style="display:block;font-size:26px;color:#A8431F;">{{ number_format($booking->total_mad) }} MAD</strong>
</p>
@else
<p style="margin:20px 0 0;">
    {{ $t('If this is a mistake, or you would like to choose another date, just message us.', 'S\'il s\'agit d\'une erreur, ou si vous souhaitez choisir une autre date, écrivez-nous simplement.') }}
</p>
@endif

<a href="{{ $wa }}"
    style="display:block;margin-top:28px;background-color:#C2562B;color:#FFFFFF;font-weight:bold;font-size:17px;text-align:center;text-decoration:none;padding:16px;border-radius:10px;">
    {{ $t('Message us on WhatsApp', 'Écrivez-nous sur WhatsApp') }}
</a>
@endsection

@section('footer')
{{ $t('Questions? Reply to this email or message us on WhatsApp.', 'Une question ? Répondez à cet e-mail ou écrivez-nous sur WhatsApp.') }}
@endsection
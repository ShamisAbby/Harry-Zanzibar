<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking {{ $booking->reference }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        h1 { color: #0F172A; font-size: 20px; margin-bottom: 4px; }
        .subtitle { color: #64748b; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        td { padding: 6px 4px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        td.label { width: 160px; color: #64748b; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; background: #0E7490; color: #fff; font-size: 11px; }
        .footer { margin-top: 40px; font-size: 10px; color: #94a3b8; }
    </style>
</head>
<body>
    <h1>Booking confirmation</h1>
    <div class="subtitle">Reference: <strong>{{ $booking->reference }}</strong> &middot; Status: <span class="badge">{{ ucfirst($booking->status) }}</span></div>

    <table>
        <tr><td class="label">Customer</td><td>{{ $booking->customer_name }}</td></tr>
        <tr><td class="label">E-Mail</td><td>{{ $booking->customer_email }}</td></tr>
        <tr><td class="label">Phone</td><td>{{ $booking->customer_phone ?? '—' }}</td></tr>
        <tr><td class="label">Tour</td><td>{{ $booking->tour?->title ?? '—' }}</td></tr>
        <tr><td class="label">Preferred date</td><td>{{ optional($booking->preferred_date)->format('d M Y') ?? '—' }}</td></tr>
        <tr><td class="label">Travellers</td><td>{{ $booking->travelers_count ?? '—' }}</td></tr>
        <tr><td class="label">Price</td><td>{{ $booking->total_price ? number_format($booking->total_price, 2).' €' : 'On request' }}</td></tr>
        @if ($booking->coupon_code)
            <tr><td class="label">Coupon code</td><td>{{ $booking->coupon_code }}</td></tr>
        @endif
        @if ($booking->message)
            <tr><td class="label">Message</td><td>{{ $booking->message }}</td></tr>
        @endif
    </table>

    <div class="footer">
        {{ \App\Models\Setting::get('site_name', 'Harry Zanzibar') }} &middot; {{ \App\Models\Setting::get('contact_email', '') }} &middot; {{ \App\Models\Setting::get('contact_phone', '') }}
    </div>
</body>
</html>

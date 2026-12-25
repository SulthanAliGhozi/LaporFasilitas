<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f5f7; padding: 24px; color: #1e293b;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="background: #b6252a; color: #ffffff; padding: 20px 24px;">
            <h2 style="margin: 0; font-size: 18px;">LaporFasilitas</h2>
            <p style="margin: 4px 0 0; font-size: 13px; opacity: 0.9;">Pembaruan Status Tiket {{ $ticketCode }}</p>
        </div>
        <div style="padding: 24px;">
            <p style="margin-top: 0;">Halo <strong>{{ $toName }}</strong>,</p>
            <p>Laporan kamu <strong>{{ $title }}</strong> ({{ $ticketCode }}) saat ini berstatus: <strong>{{ $statusLabel }}</strong>.</p>
            <div style="background: #f8fafc; border-left: 4px solid #b6252a; padding: 12px 16px; margin: 16px 0; font-size: 14px;">
                {{ $note }}
            </div>
            <p style="font-size: 12px; color: #64748b; margin-bottom: 0;">
                Email ini dikirim otomatis oleh sistem LaporFasilitas.
            </p>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ticketCode }} — {{ $statusLabel }}</title>
</head>
@php
    $normalizedStatus = strtolower($statusLabel);
    if (str_contains($normalizedStatus, 'selesai')) {
        $statusColor = '#047857';
    } elseif (str_contains($normalizedStatus, 'tolak')) {
        $statusColor = '#b91c1c';
    } elseif (str_contains($normalizedStatus, 'tugas baru') || str_contains($normalizedStatus, 'ditangani') || str_contains($normalizedStatus, 'dikerjakan')) {
        $statusColor = '#0369a1';
    } else {
        $statusColor = '#b45309';
    }

    if (str_contains($normalizedStatus, 'laporan baru')) {
        $ctaLabel = 'Buka Panel Admin';
        $ctaPath = '/admin/tickets';
        $intro = 'Ada laporan fasilitas baru yang menunggu ditinjau dan ditugaskan.';
    } elseif (str_contains($normalizedStatus, 'tugas baru')) {
        $ctaLabel = 'Buka Daftar Tugas';
        $ctaPath = '/teknisi/assigned-tickets';
        $intro = 'Kamu ditugaskan menangani laporan fasilitas berikut.';
    } else {
        $ctaLabel = 'Lihat Tiket';
        $ctaPath = '/tickets/' . rawurlencode($ticketCode);
        $intro = 'Status tiket fasilitas berikut baru saja diperbarui.';
    }

    $portalBase = rtrim((string) config('services.portal_url', 'http://127.0.0.1:8000'), '/');
    $ctaUrl = $portalBase . $ctaPath;
    $logoUrl = (string) config('services.email_logo_url', 'https://raw.githubusercontent.com/SulthanAliGhozi/LaporFasilitas/main/public/images/logo-light.png');
@endphp
<body style="margin: 0; padding: 0; background-color: #f4f4f5; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif; color: #18181b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f4f5; padding: 40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 560px; background-color: #ffffff; border: 1px solid #e4e4e7; border-top: 3px solid #b6252a; border-radius: 6px;">
                    <tr>
                        <td style="padding: 24px 32px 20px; border-bottom: 1px solid #f0f0f2;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td valign="middle">
                                        <img src="{{ $logoUrl }}" alt="LaporFasilitas FIT" height="36" style="display: block; height: 36px; width: auto; max-width: 190px; border: 0; font-size: 15px; font-weight: 700; color: #18181b;">
                                    </td>
                                    <td align="right" valign="middle" style="font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; color: #71717a;">
                                        {{ $ticketCode }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 28px 32px 32px;">
                            <h1 style="margin: 0 0 12px; font-size: 20px; font-weight: 600; letter-spacing: -0.015em; color: #18181b; line-height: 1.35;">
                                {{ $title }}
                            </h1>

                            <p style="margin: 0 0 6px; font-size: 14px; color: #3f3f46; line-height: 1.6;">
                                Halo {{ $toName }},
                            </p>
                            <p style="margin: 0 0 24px; font-size: 14px; color: #52525b; line-height: 1.6;">
                                {{ $intro }}
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top: 1px solid #e4e4e7; border-bottom: 1px solid #e4e4e7; margin-bottom: 24px;">
                                <tr>
                                    <td width="110" valign="top" style="padding: 12px 12px 12px 0; font-size: 13px; color: #71717a; border-bottom: 1px solid #f4f4f5;">
                                        Status
                                    </td>
                                    <td valign="top" style="padding: 12px 0; font-size: 13px; font-weight: 600; color: {{ $statusColor }}; border-bottom: 1px solid #f4f4f5;">
                                        {{ $statusLabel }}
                                    </td>
                                </tr>
                                <tr>
                                    <td width="110" valign="top" style="padding: 12px 12px 12px 0; font-size: 13px; color: #71717a; border-bottom: 1px solid #f4f4f5;">
                                        Kode
                                    </td>
                                    <td valign="top" style="padding: 12px 0; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 13px; color: #18181b; border-bottom: 1px solid #f4f4f5;">
                                        {{ $ticketCode }}
                                    </td>
                                </tr>
                                <tr>
                                    <td width="110" valign="top" style="padding: 12px 12px 12px 0; font-size: 13px; color: #71717a;">
                                        Catatan
                                    </td>
                                    <td valign="top" style="padding: 12px 0; font-size: 13px; color: #27272a; line-height: 1.55;">
                                        {{ $note }}
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td style="background-color: #18181b; border-radius: 6px;">
                                        <a href="{{ $ctaUrl }}" style="display: inline-block; padding: 11px 20px; font-size: 13px; font-weight: 600; color: #ffffff; text-decoration: none;">
                                            {{ $ctaLabel }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 18px 32px; background-color: #fafafa; border-top: 1px solid #f0f0f2;">
                            <p style="margin: 0; font-size: 12px; color: #71717a; line-height: 1.5;">
                                LaporFasilitas · Fakultas Ilmu Terapan, Telkom University.<br>
                                Email ini dikirim otomatis, tidak perlu membalas pesan ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

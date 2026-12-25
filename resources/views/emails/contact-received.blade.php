<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $contactMessage->subject }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #18181B; background-color: #FAFAFA; margin: 0; padding: 24px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border: 1px solid #E4E4E7; border-radius: 10px; padding: 24px;">
        <h2 style="margin: 0 0 16px 0; color: #0D1C2F; font-size: 20px;">Pesan Baru dari Formulir Kontak RAKAMA</h2>

        <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 16px;">
            <tr>
                <td style="padding: 6px 0; color: #71717A; width: 120px;"><strong>Nama</strong></td>
                <td style="padding: 6px 0; color: #18181B;">{{ $contactMessage->name }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #71717A;"><strong>Surel</strong></td>
                <td style="padding: 6px 0; color: #18181B;">{{ $contactMessage->email }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #71717A;"><strong>Perihal</strong></td>
                <td style="padding: 6px 0; color: #18181B;">{{ $contactMessage->subject }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #71717A;"><strong>Waktu</strong></td>
                <td style="padding: 6px 0; color: #18181B;">{{ optional($contactMessage->created_at)->format('d M Y H:i') }}</td>
            </tr>
        </table>

        <div style="border-top: 1px solid #E4E4E7; padding-top: 16px; font-size: 14px; line-height: 1.6; color: #3F3F46; white-space: pre-line;">{{ $contactMessage->message }}</div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi E-Advokat</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333333; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eeeeee; }
        .header { background-color: #1a5c3e; color: white; padding: 15px; text-align: center; font-weight: bold; font-size: 18px; }
        .content { padding: 20px; }
        .table-detail { margin: 15px 0; width: 100%; border-collapse: collapse; }
        .table-detail td { padding: 8px; border-bottom: 1px solid #dddddd; }
        .table-detail td.label { font-weight: bold; width: 40%; }
        .footer { font-size: 12px; color: #777777; text-align: center; margin-top: 20px; border-top: 1px solid #eeeeee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            E-ADVOKAT PENGADILAN TINGGI PALEMBANG
        </div>
        <div class="content">
            <p>Yth. <strong>{{ $permohonan->nama_lengkap }}</strong>,</p>
            
            <p>Permohonan penyumpahan advokat Anda telah berhasil diajukan ke sistem E-Advokat.</p>
            
            <p>Berikut adalah rincian permohonan Anda:</p>
            <table class="table-detail">
                <tr>
                    <td class="label">Nomor Permohonan</td>
                    <td>: {{ $noSuratAsli }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal Pengajuan</td>
                    <td>: {{ $permohonan->created_at->format('d-m-Y H:i') }} WIB</td>
                </tr>
                <tr>
                    <td class="label">Organisasi Advokat</td>
                    <td>: {{ $permohonan->organisasi }}</td>
                </tr>
            </table>
            
            <p>Saat ini permohonan Anda sedang dalam antrean untuk proses verifikasi oleh operator. Silakan memantau status permohonan secara berkala melalui akun aplikasi E-Advokat Anda.</p>
            
            <p>Terima kasih.</p>
        </div>
        <div class="footer">
            Email ini dikirim otomatis oleh Sistem E-Advokat Pengadilan Tinggi Palembang.<br>
            Harap tidak membalas email ini.
        </div>
    </div>
</body>
</html>
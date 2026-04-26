<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran PAMSIMAS</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; }
        .content { margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .table th { background-color: #f4f4f4; }
        .total-row { font-weight: bold; }
        .footer { text-align: center; margin-top: 40px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PAMSIMAS "SUMBER MAKMUR"</h1>
        <p>Desa Contoh, Kecamatan Contoh</p>
        <p>Struk Pembayaran Rekening Air</p>
    </div>

    <div class="content">
        <table width="100%">
            <tr>
                <td width="120"><b>No. Pelanggan</b></td>
                <td>: {{ $customer->meter_number }}</td>
                <td width="120"><b>Tanggal Bayar</b></td>
                <td>: {{ $payment ? $payment->payment_date->format('d/m/Y') : '-' }}</td>
            </tr>
            <tr>
                <td><b>Nama Pelanggan</b></td>
                <td>: {{ $customer->name }}</td>
                <td><b>Bulan Tagihan</b></td>
                <td>: {{ date('F', mktime(0, 0, 0, $invoice->meterReading->period_month, 1)) }} {{ $invoice->meterReading->period_year }}</td>
            </tr>
            <tr>
                <td><b>Golongan</b></td>
                <td>: {{ $customer->category->name }}</td>
                <td><b>Status</b></td>
                <td>: LUNAS</td>
            </tr>
        </table>

        <table class="table">
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th style="text-align: right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Biaya Pemakaian (Meter: {{ $invoice->meterReading->start_meter }} - {{ $invoice->meterReading->end_meter }})</td>
                    <td style="text-align: right">Rp {{ number_format($invoice->usage_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Biaya Administrasi</td>
                    <td style="text-align: right">Rp {{ number_format($invoice->admin_fee, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td>TOTAL TAGIHAN</td>
                    <td style="text-align: right">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>JUMLAH DIBAYAR</td>
                    <td style="text-align: right">Rp {{ number_format($payment ? $payment->amount_paid : 0, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Terima kasih atas pembayaran Anda.</p>
        <p>Harap simpan struk ini sebagai bukti pembayaran yang sah.</p>
        <p><i>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</i></p>
    </div>
</body>
</html>

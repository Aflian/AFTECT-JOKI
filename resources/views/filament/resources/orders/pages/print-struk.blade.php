<div>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.5;
            color: #000;
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px dashed #000;
        }
        .header h1 { font-size: 18px; text-transform: uppercase; letter-spacing: 2px; }
        .header .brand { font-size: 14px; font-weight: bold; margin-bottom: 5px; }
        .header .order-number { font-size: 14px; font-weight: bold; margin-top: 5px; }
        .section-title { font-weight: bold; margin: 8px 0 4px; }
        .info-table { width: 100%; margin-bottom: 5px; }
        .info-table td { padding: 1px 0; }
        .info-table td:last-child { text-align: right; }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        .items-table th, .items-table td { padding: 3px 0; text-align: left; }
        .items-table th { border-bottom: 1px solid #000; }
        .items-table td:last-child { text-align: right; }
        .items-table td:first-child { text-align: left; }
        .total {
            text-align: right;
            font-weight: bold;
            font-size: 14px;
            margin: 5px 0;
            padding: 5px 0;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }
        .footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px dashed #000;
            font-size: 10px;
        }
        .footer p { margin: 3px 0; }
        .status-text {
            font-weight: bold;
            text-transform: uppercase;
            padding: 2px 8px;
            border: 1px solid #000;
        }
        .files-list { margin: 5px 0; }
        .files-list li { list-style: none; font-size: 10px; padding: 1px 0; }
        .notes-box {
            margin: 5px 0;
            padding: 5px;
            border: 1px dashed #000;
            font-size: 11px;
        }
        @media print {
            @page { margin: 0; size: 80mm auto; }
            body { margin: 0; padding: 4mm; }
            .no-print { display: none !important; }
        }
    </style>

    <div class="no-print" style="text-align:center; margin-bottom:10px;">
        <button onclick="window.print()" style="padding:8px 20px; font-size:13px; cursor:pointer; margin-right:5px;">Cetak / Simpan PDF</button>
        <button onclick="window.close()" style="padding:8px 20px; font-size:13px; cursor:pointer;">Tutup</button>
    </div>

    <div class="header">
        <div class="brand">{{ config('app.name') }}</div>
        <p style="font-size:10px;">E-Struk Pesanan</p>
        <div class="order-number">#{{ $record->order_number }}</div>
    </div>

    <table class="info-table">
        <tr><td>Tanggal</td><td>{{ $record->created_at->isoFormat('D MMMM Y HH:mm') }}</td></tr>
        <tr><td>Status</td><td><span class="status-text">{{ ucfirst($record->status) }}</span></td></tr>
        <tr><td>Pelanggan</td><td>{{ $record->user->name }}</td></tr>
        <tr><td>Email</td><td>{{ $record->user->email }}</td></tr>
        <tr><td>Pembayaran</td><td>{{ $record->paymentMethod->name ?? '-' }}</td></tr>
        @if ($record->completed_at)
            <tr><td>Selesai</td><td>{{ $record->completed_at->isoFormat('D MMMM Y HH:mm') }}</td></tr>
        @endif
    </table>

    <div class="divider"></div>

    <div class="section-title">Detail Pesanan</div>
    <table class="items-table">
        <tr><th>Layanan</th><th>Harga</th></tr>
        <tr>
            <td>{{ $record->service->name }}</td>
            <td>Rp {{ number_format($record->total_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="total">
        Total: Rp {{ number_format($record->total_amount, 0, ',', '.') }}
    </div>

    @if ($record->notes)
        <div class="section-title">Catatan</div>
        <div class="notes-box">{{ $record->notes }}</div>
    @endif

    @if ($record->orderfiles->count() > 0)
        <div class="divider"></div>
        <div class="section-title">File</div>
        <div class="files-list">
            @foreach ($record->orderfiles as $file)
                <li>{{ strtoupper($file->type) }}: {{ $file->file_name }}</li>
            @endforeach
        </div>
    @endif

    @if ($record->revisis->count() > 0)
        <div class="divider"></div>
        <div class="section-title">Riwayat Revisi</div>
        <div class="files-list">
            @foreach ($record->revisis as $revisi)
                <li>#{{ $revisi->revision_number }} - {{ $revisi->status }}: {{ Str::limit($revisi->notes, 60) }}</li>
            @endforeach
        </div>
    @endif

    <div class="footer">
        <p>Terima kasih telah menggunakan layanan kami</p>
        <p style="font-size:8px;">E-Struk #{{ $record->order_number }} | Dicetak: {{ now()->isoFormat('D MMMM Y HH:mm') }}</p>
    </div>

    <script>
        window.onload = function() { window.print(); }
    </script>
</div>

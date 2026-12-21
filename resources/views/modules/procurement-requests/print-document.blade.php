@php
    $items = $procurementRequest->items;
    $totalEstimate = $items->sum(fn ($item) => (float) ($item->est_price ?? 0) * $item->qty_requested);
    $hasEstimate = $items->contains(fn ($item) => $item->est_price !== null);
    $isEmbed = request()->boolean('embed');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Pengadaan - {{ $procurementRequest->number }}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm 14mm; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #111; line-height: 1.45; background: #525659; }
        body.embed { background: #fff; }

        .toolbar { padding: 10px 14px; border-bottom: 1px solid #ddd; background: #f7f7f7; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        .toolbar button { font-size: 12px; padding: 6px 12px; border: 1px solid #bbb; background: #fff; color: #111; border-radius: 4px; cursor: pointer; }
        .toolbar .primary { background: #C9402F; color: #fff; border-color: #C9402F; }
        .toolbar span { margin-left: auto; font-size: 11px; color: #666; }

        /* Kertas A4 di layar, dengan margin sama seperti hasil cetak */
        .page { width: 100%; max-width: 210mm; min-height: 297mm; margin: 0 auto; padding: 15mm 14mm; background: #fff; }
        body:not(.embed) .page { margin: 20px auto; box-shadow: 0 2px 12px rgba(0,0,0,.35); }

        .kop { text-align: center; border-bottom: 3px double #111; padding-bottom: 10px; }
        .kop .instansi { font-size: 13px; font-weight: bold; text-transform: uppercase; }
        .kop .unit { font-size: 17px; font-weight: bold; text-transform: uppercase; }
        .kop .alamat { font-size: 10px; color: #444; margin-top: 3px; }

        .doc-title { text-align: center; margin: 18px 0; }
        .doc-title h1 { margin: 0; font-size: 14px; text-transform: uppercase; text-decoration: underline; text-underline-offset: 3px; }
        .doc-title .nomor { margin-top: 4px; }

        .meta { width: 100%; table-layout: fixed; border-collapse: collapse; margin-bottom: 14px; }
        .meta td { padding: 3px 0; vertical-align: top; overflow-wrap: anywhere; }
        .meta .label { color: #444; }
        .meta .right { padding-left: 16px; }
        .status { font-weight: bold; text-transform: uppercase; }

        table.items { width: 100%; table-layout: fixed; border-collapse: collapse; font-variant-numeric: tabular-nums; }
        table.items th, table.items td { border: 1px solid #555; padding: 7px 8px; vertical-align: middle; overflow-wrap: anywhere; }
        table.items th { background: #efefef; font-size: 10px; text-transform: uppercase; }
        table.items thead { display: table-header-group; }
        table.items tfoot { display: table-row-group; }
        table.items tr { break-inside: avoid; }
        table.items .center { text-align: center; }
        table.items .money { text-align: right; white-space: nowrap; }
        .book-title { font-weight: bold; }
        .book-meta { color: #555; font-size: 10px; }

        .note { margin-top: 12px; }
        .sign { margin-top: 36px; display: flex; justify-content: space-between; gap: 20px; break-inside: avoid; }
        .sign .box { width: 220px; text-align: center; }
        .sign .space { height: 68px; }
        .sign .name { font-weight: bold; text-decoration: underline; }
        .footer { margin-top: 28px; padding-top: 6px; border-top: 1px solid #ccc; font-size: 9px; color: #666; display: flex; justify-content: space-between; gap: 12px; }

        @media print {
            .toolbar { display: none !important; }
            body, body.embed { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .page, body:not(.embed) .page { max-width: none; min-height: 0; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body class="{{ $isEmbed ? 'embed' : '' }}">
    @unless($isEmbed)
    <div class="toolbar">
        <button class="primary" onclick="window.print()">Cetak / Simpan PDF</button>
        <button onclick="window.close()">Tutup</button>
        <span>Ukuran A4 potret. Pilih "Save as PDF" pada dialog cetak.</span>
    </div>
    @endunless

    <div class="page">
        <div class="kop">
            <div class="instansi">{{ $school?->name ?: 'Nama Sekolah' }}</div>
            <div class="unit">Perpustakaan Sekolah</div>
            <div class="alamat">
                {{ collect([$school?->address, $school?->phone ? 'Telp. '.$school->phone : null, $school?->email])->filter()->implode(' | ') ?: 'Dokumen internal pengajuan koleksi perpustakaan' }}
            </div>
        </div>

        <div class="doc-title">
            <h1>Formulir Pengajuan Pengadaan</h1>
            <div class="nomor">Nomor: {{ $procurementRequest->number }}</div>
        </div>

        <table class="meta">
            <colgroup>
                <col style="width:18%"><col style="width:2%"><col style="width:32%">
                <col style="width:22%"><col style="width:2%"><col style="width:24%">
            </colgroup>
            <tr>
                <td class="label">Judul Pengajuan</td><td>:</td><td>{{ $procurementRequest->title }}</td>
                <td class="label right">Status</td><td>:</td><td><span class="status">{{ $procurementRequest->status->label() }}</span></td>
            </tr>
            <tr>
                <td class="label">Pemohon</td><td>:</td><td>{{ $procurementRequest->requester?->name ?: '-' }}</td>
                <td class="label right">Disetujui Oleh</td><td>:</td><td>{{ $procurementRequest->approver?->name ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label">Target Pengguna</td><td>:</td><td>{{ $procurementRequest->target_group ?: '-' }}</td>
                <td class="label right">Tanggal Dibutuhkan</td><td>:</td><td>{{ $procurementRequest->needed_by?->translatedFormat('d M Y') ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Pengajuan</td><td>:</td><td>{{ $procurementRequest->created_at?->translatedFormat('d M Y') ?: '-' }}</td>
                <td class="label right">Tanggal Persetujuan</td><td>:</td><td>{{ $procurementRequest->approved_at?->translatedFormat('d M Y H.i') ?: '-' }}</td>
            </tr>
        </table>

        <table class="items">
            <colgroup>
                <col style="width:7%"><col style="width:45%"><col style="width:8%">
                <col style="width:20%"><col style="width:20%">
            </colgroup>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku / ISBN / Penerbit</th>
                    <th>Qty</th>
                    <th>Est. Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td>
                            <div class="book-title">{{ $item->title }}</div>
                            <div class="book-meta">{{ $item->isbn ?: 'Tanpa ISBN' }}@if($item->publisher) &middot; {{ $item->publisher }}@endif</div>
                        </td>
                        <td class="center">{{ $item->qty_requested }}</td>
                        <td class="money">{{ $item->est_price !== null ? 'Rp '.number_format((float) $item->est_price, 0, ',', '.') : '-' }}</td>
                        <td class="money">{{ $item->est_price !== null ? 'Rp '.number_format((float) $item->est_price * $item->qty_requested, 0, ',', '.') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="center">Belum ada item pengajuan.</td>
                    </tr>
                @endforelse
            </tbody>
            @if ($items->isNotEmpty())
                <tfoot>
                    <tr>
                        <th colspan="2" class="money">Total Estimasi</th>
                        <th class="center">{{ $items->sum('qty_requested') }}</th>
                        <th></th>
                        <th class="money">{{ $hasEstimate ? 'Rp '.number_format($totalEstimate, 0, ',', '.') : '-' }}</th>
                    </tr>
                </tfoot>
            @endif
        </table>

        <div class="note">
            <strong>Catatan:</strong> {{ $procurementRequest->note ?: '-' }}
            @if($procurementRequest->closed_reason)
                <br><strong>Alasan penutupan:</strong> {{ $procurementRequest->closed_reason }}
            @endif
        </div>

        <div class="sign">
            <div class="box">
                <div>Mengetahui,</div>
                <div>Kepala Perpustakaan</div>
                <div class="space"></div>
                <div class="name">________________________</div>
            </div>
            <div class="box">
                <div>Diajukan oleh,</div>
                <div>Pemohon</div>
                <div class="space"></div>
                <div class="name">{{ $procurementRequest->requester?->name ?: '________________________' }}</div>
            </div>
        </div>

        <div class="footer">
            <span>SIMPUS &bull; {{ $procurementRequest->number }}</span>
            <span>Dicetak {{ now()->translatedFormat('d M Y H.i') }} oleh {{ auth()->user()?->name ?? '-' }}</span>
        </div>
    </div>
</body>
</html>
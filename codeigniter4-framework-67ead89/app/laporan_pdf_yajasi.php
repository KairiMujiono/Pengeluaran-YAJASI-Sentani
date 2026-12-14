<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengeluaran Operasional - YAJASI</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #eef2f7;
            color: #0f172a;
            font-size: 11px;
        }

        .sheet {
            max-width: 1120px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 14px;
            padding: 28px 32px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        }

        .toolbar {
            max-width: 1120px;
            margin: 18px auto 0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 9px 16px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary {
            background: #0284c7;
            color: #ffffff;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #1e293b;
        }

        /* Header / Kop Laporan */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #0f172a;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand img {
            height: 46px;
            width: auto;
            object-fit: contain;
        }

        .brand-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #0f172a;
            margin: 0;
        }

        .brand-sub {
            font-size: 11px;
            color: #0284c7;
            font-weight: 700;
            margin-top: 2px;
        }

        .meta {
            text-align: right;
            font-size: 11px;
            color: #475569;
            line-height: 1.5;
        }

        .meta strong {
            color: #0f172a;
            font-size: 13px;
        }

        /* Summary Cards */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 22px;
        }

        .summary-card {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 14px;
            background: #f8fafc;
        }

        .summary-card.highlight {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .summary-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 700;
            color: #64748b;
        }

        .summary-card.highlight .summary-label {
            color: #38bdf8;
        }

        .summary-sub {
            font-size: 10px;
            color: #475569;
            margin-top: 2px;
        }

        .summary-card.highlight .summary-sub {
            color: #cbd5e1;
        }

        .summary-val {
            font-size: 14px;
            font-weight: 800;
            margin-top: 6px;
            font-variant-numeric: tabular-nums;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #0f172a;
            color: #ffffff;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 9px 10px;
            border: 1px solid #0f172a;
            text-align: left;
        }

        tbody td {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .mono {
            font-family: Consolas, 'Courier New', monospace;
            font-size: 10.5px;
            font-variant-numeric: tabular-nums;
        }
        .badge-armada {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 5px;
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
            font-size: 10px;
        }
        .badge-kat {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 5px;
            background: #f1f5f9;
            color: #334155;
            font-size: 10px;
            font-weight: 600;
        }

        tfoot td {
            background: #e2e8f0;
            font-weight: 800;
            border: 1px solid #94a3b8;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
            padding: 9px 10px;
        }

        .footer {
            margin-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 10.5px;
            color: #64748b;
        }

        .sign-box {
            text-align: center;
            min-width: 180px;
            color: #0f172a;
        }

        .sign-line {
            margin-top: 44px;
            border-top: 1px solid #475569;
            padding-top: 4px;
            font-weight: 700;
        }

        @media print {
            body {
                background: #ffffff;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                margin: 0;
                padding: 0;
                border-radius: 0;
                box-shadow: none;
                max-width: none;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar no-print">
        <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">← Kembali ke Dashboard</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div class="brand">
                <img src="<?= base_url('assets/logo-yajasi.png') ?>" alt="Logo YAJASI">
                <div>
                    <h1 class="brand-title">YAJASI — YAYASAN JASA AVIASI INDONESIA</h1>
                    <div class="brand-sub">LAPORAN REKAPITULASI &amp; RINCIAN PENGELUARAN OPERASIONAL ARMADA</div>
                </div>
            </div>
            <div class="meta">
                <strong>DOKUMEN OPERASIONAL</strong><br>
                Dicetak: <?= esc($tanggal ?? date('d F Y, H:i') . ' WIT') ?><br>
                Total Baris Transaksi: <?= count($transaksi ?? []) ?> data
            </div>
        </div>

        <div class="summary-grid">
            <?php foreach (array_slice($rekapPesawat ?? [], 0, 3) as $rp): ?>
                <div class="summary-card">
                    <div class="summary-label"><?= esc($rp['kode_registrasi']) ?></div>
                    <div class="summary-sub"><?= esc($rp['tipe_pesawat']) ?></div>
                    <div class="summary-val mono">Rp <?= number_format((float)$rp['total_pengeluaran'], 0, ',', '.') ?></div>
                </div>
            <?php endforeach; ?>

            <div class="summary-card highlight">
                <div class="summary-label">Total Keseluruhan</div>
                <div class="summary-sub">Akumulasi Biaya Tercatat</div>
                <div class="summary-val mono">Rp <?= number_format((float)($totalPengeluaran ?? 0), 0, ',', '.') ?></div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 36px;" class="text-center">No</th>
                    <th style="width: 115px;">No. Nota</th>
                    <th style="width: 95px;" class="text-center">Tanggal</th>
                    <th style="width: 95px;" class="text-center">Pesawat</th>
                    <th>Item Operasional</th>
                    <th style="width: 120px;">Kategori</th>
                    <th style="width: 55px;" class="text-center">Qty</th>
                    <th style="width: 125px;" class="text-right">Harga Satuan</th>
                    <th style="width: 135px;" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $totalQty = 0;
                    $grandSub = 0;
                ?>
                <?php if (!empty($transaksi)): ?>
                    <?php foreach ($transaksi as $i => $row): ?>
                        <?php
                            $qty = (float)($row['jumlah'] ?? 0);
                            $harga = (float)($row['harga_satuan'] ?? 0);
                            $sub = (float)($row['subtotal'] ?? ($qty * $harga));
                            $totalQty += $qty;
                            $grandSub += $sub;
                        ?>
                        <tr>
                            <td class="text-center mono"><?= $i + 1 ?></td>
                            <td class="mono"><strong><?= esc($row['no_nota']) ?></strong></td>
                            <td class="text-center mono"><?= esc($row['tanggal_nota']) ?></td>
                            <td class="text-center"><span class="badge-armada"><?= esc($row['kode_registrasi']) ?></span></td>
                            <td><?= esc($row['nama_item']) ?></td>
                            <td><span class="badge-kat"><?= esc($row['kategori']) ?></span></td>
                            <td class="text-center mono"><?= $qty ?></td>
                            <td class="text-right mono">Rp <?= number_format($harga, 0, ',', '.') ?></td>
                            <td class="text-right mono"><strong>Rp <?= number_format($sub, 0, ',', '.') ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center" style="padding: 20px; color: #64748b;">
                            Belum ada data transaksi pengeluaran operasional.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="text-right">GRAND TOTAL</td>
                    <td class="text-center mono"><?= $totalQty ?></td>
                    <td class="text-right mono">-</td>
                    <td class="text-right mono">Rp <?= number_format($grandSub, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <div>
                Dokumen ini dihasilkan otomatis oleh sistem <strong>YAJASI Aviation Command</strong>.<br>
                Gunakan tombol <em>Cetak / Simpan PDF</em> atau <code>Ctrl + P</code> (pilih <strong>Save as PDF</strong>, orientasi <strong>Landscape</strong>).
            </div>
            <div class="sign-box">
                <div>Mengetahui, Staf Operasional</div>
                <div class="sign-line"><?= esc(session()->get('username') ?? 'Admin YAJASI') ?></div>
            </div>
        </div>
    </div>

</body>
</html>
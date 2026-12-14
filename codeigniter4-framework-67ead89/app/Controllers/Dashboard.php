<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // 1. Ambil Total Pengeluaran Keseluruhan
        $totalPengeluaran = $db->table('transaksi_detail')->selectSum('subtotal')->get()->getRow()->subtotal ?? 0;

        // 2. Ambil Rekap Pengeluaran Per Pesawat
        $rekapPesawat = $db->query("
            SELECT p.id_pesawat, p.kode_registrasi, p.tipe_pesawat, COALESCE(SUM(td.subtotal), 0) AS total_pengeluaran 
            FROM pesawat p 
            LEFT JOIN nota_header nh ON p.id_pesawat = nh.id_pesawat 
            LEFT JOIN transaksi_detail td ON nh.id_nota = td.id_nota 
            GROUP BY p.id_pesawat, p.kode_registrasi, p.tipe_pesawat
            ORDER BY p.id_pesawat ASC
        ")->getResultArray();

        // 3. Ambil Rekap Pengeluaran Per Bulan (Tahun Berjalan)
        $rekapBulanan = $db->query("
            SELECT 
                MONTH(nh.tanggal_nota) AS bulan, 
                COALESCE(SUM(td.subtotal), 0) AS total 
            FROM nota_header nh 
            JOIN transaksi_detail td ON nh.id_nota = td.id_nota 
            WHERE YEAR(nh.tanggal_nota) = YEAR(CURRENT_DATE()) 
            GROUP BY MONTH(nh.tanggal_nota) 
            ORDER BY bulan ASC
        ")->getResultArray();

        // Format data 12 bulan untuk Line Chart
        $dataBulanan = array_fill(1, 12, 0);
        foreach ($rekapBulanan as $rb) {
            $dataBulanan[(int)$rb['bulan']] = (float)$rb['total'];
        }

        // 4. Ambil data transaksi terbaru untuk tabel di dashboard
        $transaksi = $db->query("
            SELECT 
                nh.id_nota,
                nh.no_nota,
                nh.tanggal_nota,
                p.kode_registrasi,
                ip.nama_item,
                ip.kategori,
                td.jumlah,
                td.harga_satuan,
                td.subtotal
            FROM transaksi_detail td
            JOIN nota_header nh ON td.id_nota = nh.id_nota
            JOIN pesawat p ON nh.id_pesawat = p.id_pesawat
            JOIN item_pengeluaran ip ON td.id_item = ip.id_item
            ORDER BY nh.tanggal_nota DESC
            LIMIT 10
        ")->getResultArray();

        // Data untuk dropdown modal
        $pesawatList = $db->table('pesawat')->get()->getResultArray();
        $itemList    = $db->table('item_pengeluaran')->get()->getResultArray();

        $data = [
            'totalPengeluaran' => $totalPengeluaran,
            'rekapPesawat'     => $rekapPesawat,
            'chartBulanan'     => array_values($dataBulanan),
            'transaksi'        => $transaksi,
            'pesawatList'      => $pesawatList,
            'itemList'         => $itemList
        ];

        return view('dashboard_yajasi', $data);
    }

    public function simpan_pengeluaran()
    {
        $db = \Config\Database::connect();

        $noNota      = $this->request->getPost('no_nota');
        $tanggalNota = $this->request->getPost('tanggal_nota');
        $idPesawat   = $this->request->getPost('id_pesawat');
        $namaItem    = $this->request->getPost('nama_item');
        $kategori    = $this->request->getPost('kategori');
        $jumlah      = $this->request->getPost('jumlah');
        $hargaSatuan = $this->request->getPost('harga_satuan');
        $subtotal    = $jumlah * $hargaSatuan;

        // 1. Simpan item pengeluaran baru ke tabel item_pengeluaran
        $db->table('item_pengeluaran')->insert([
            'nama_item' => $namaItem,
            'kategori'  => $kategori,
        ]);
        $idItem = $db->insertID();

        // 2. Simpan ke tabel nota_header
        $db->table('nota_header')->insert([
            'no_nota'      => $noNota,
            'tanggal_nota' => $tanggalNota,
            'id_pesawat'   => $idPesawat,
        ]);
        $idNota = $db->insertID();

        // 3. Simpan ke tabel transaksi_detail
        $db->table('transaksi_detail')->insert([
            'id_nota'      => $idNota,
            'id_item'      => $idItem,
            'jumlah'       => $jumlah,
            'harga_satuan' => $hargaSatuan,
            'subtotal'     => $subtotal,
        ]);

        return redirect()->to('/dashboard')->with('success', 'Pengeluaran berhasil ditambahkan!');
    }

    public function hapus($id_nota)
    {
        $db = \Config\Database::connect();
        $db->table('nota_header')->where('id_nota', $id_nota)->delete();

        return redirect()->to('/dashboard')->with('success', 'Nota pengeluaran berhasil dihapus!');
    }

    public function export_excel()
    {
        $db = \Config\Database::connect();
        $transaksi = $db->query("
            SELECT 
                nh.no_nota,
                nh.tanggal_nota,
                p.kode_registrasi,
                ip.nama_item,
                ip.kategori,
                td.jumlah,
                td.harga_satuan,
                td.subtotal
            FROM transaksi_detail td
            JOIN nota_header nh ON td.id_nota = nh.id_nota
            JOIN pesawat p ON nh.id_pesawat = p.id_pesawat
            JOIN item_pengeluaran ip ON td.id_item = ip.id_item
            ORDER BY nh.tanggal_nota DESC, nh.id_nota DESC
        ")->getResultArray();

        $filename = "Laporan_Pengeluaran_YAJASI_" . date('Ymd_His') . ".xls";

        header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        $totalQty = 0;
        $grandTotal = 0;

        echo "\xEF\xBB\xBF";
        echo '<html><head><meta charset="UTF-8"><style>
            body { font-family: Calibri, Arial, sans-serif; color: #0f172a; }
            .title { font-size: 16pt; font-weight: bold; color: #0f172a; }
            .subtitle { font-size: 10pt; color: #475569; }
            table { border-collapse: collapse; width: 100%; }
            th {
                background-color: #0f172a;
                color: #ffffff;
                font-weight: bold;
                border: 1px solid #1e293b;
                padding: 8px 10px;
                text-align: left;
            }
            td {
                border: 1px solid #cbd5e1;
                padding: 7px 10px;
                vertical-align: middle;
            }
            tr.zebra td { background-color: #f8fafc; }
            .num { text-align: right; mso-number-format: "\#\,\#\#0"; }
            .qty { text-align: center; mso-number-format: "0"; }
            .center { text-align: center; }
            .total-row td {
                background-color: #e2e8f0;
                font-weight: bold;
                border-top: 2px solid #0f172a;
                border-bottom: 2px solid #0f172a;
            }
        </style></head><body>';

        echo '<table>';
        echo '<tr><td colspan="8" style="border:none; padding:4px 0;"><div class="title">YAJASI — LAPORAN PENGELUARAN OPERASIONAL ARMADA</div><div class="subtitle">Dicetak pada: ' . date('d/m/Y H:i') . ' WIT</div></td></tr>';
        echo '<tr><td colspan="8" style="border:none; height:8px;"></td></tr>';
        echo '<tr>
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th class="center">Pesawat</th>
                <th>Item Operasional</th>
                <th>Kategori</th>
                <th class="qty">Qty</th>
                <th class="num">Harga Satuan (Rp)</th>
                <th class="num">Subtotal (Rp)</th>
              </tr>';

        foreach ($transaksi as $index => $row) {
            $qty = (float)($row['jumlah'] ?? 0);
            $harga = (float)($row['harga_satuan'] ?? 0);
            $subtotal = (float)($row['subtotal'] ?? ($qty * $harga));

            $totalQty += $qty;
            $grandTotal += $subtotal;

            $zebraClass = ($index % 2 === 1) ? ' class="zebra"' : '';

            echo '<tr' . $zebraClass . '>
                    <td>' . htmlspecialchars((string)$row['no_nota'], ENT_QUOTES, 'UTF-8') . '</td>
                    <td class="center">' . htmlspecialchars((string)$row['tanggal_nota'], ENT_QUOTES, 'UTF-8') . '</td>
                    <td class="center"><strong>' . htmlspecialchars((string)$row['kode_registrasi'], ENT_QUOTES, 'UTF-8') . '</strong></td>
                    <td>' . htmlspecialchars((string)$row['nama_item'], ENT_QUOTES, 'UTF-8') . '</td>
                    <td>' . htmlspecialchars((string)$row['kategori'], ENT_QUOTES, 'UTF-8') . '</td>
                    <td class="qty">' . $qty . '</td>
                    <td class="num">' . number_format($harga, 0, ',', '.') . '</td>
                    <td class="num">' . number_format($subtotal, 0, ',', '.') . '</td>
                  </tr>';
        }

        echo '<tr class="total-row">
                <td colspan="5" style="text-align:right;">TOTAL KESELURUHAN</td>
                <td class="qty">' . $totalQty . '</td>
                <td class="num">-</td>
                <td class="num">' . number_format($grandTotal, 0, ',', '.') . '</td>
              </tr>';

        echo '</table></body></html>';
        exit;
    }
    public function export_pdf()
    {
        $db = \Config\Database::connect();

        $transaksi = $db->query("
            SELECT 
                nh.no_nota,
                nh.tanggal_nota,
                p.kode_registrasi,
                p.tipe_pesawat,
                ip.nama_item,
                ip.kategori,
                td.jumlah,
                td.harga_satuan,
                td.subtotal
            FROM transaksi_detail td
            JOIN nota_header nh ON td.id_nota = nh.id_nota
            JOIN pesawat p ON nh.id_pesawat = p.id_pesawat
            JOIN item_pengeluaran ip ON td.id_item = ip.id_item
            ORDER BY nh.tanggal_nota DESC, nh.id_nota DESC
        ")->getResultArray();

        $rekapPesawat = $db->query("
            SELECT 
                p.kode_registrasi,
                p.tipe_pesawat,
                COALESCE(SUM(td.subtotal), 0) AS total_pengeluaran
            FROM pesawat p
            LEFT JOIN nota_header nh ON p.id_pesawat = nh.id_pesawat
            LEFT JOIN transaksi_detail td ON nh.id_nota = td.id_nota
            GROUP BY p.id_pesawat, p.kode_registrasi, p.tipe_pesawat
            ORDER BY p.id_pesawat ASC
        ")->getResultArray();

        $totalPengeluaran = array_sum(array_map(fn($r) => (float)$r['total_pengeluaran'], $rekapPesawat));
        $tanggal = date('d F Y, H:i') . ' WIT';
        $logoUrl = base_url('assets/logo-yajasi.png');
        $dashboardUrl = base_url('dashboard');
        $petugas = htmlspecialchars((string)(session()->get('username') ?? 'Admin YAJASI'), ENT_QUOTES, 'UTF-8');

        $rekapHtml = '';
        foreach (array_slice($rekapPesawat, 0, 3) as $rp) {
            $rekapHtml .= '<div class="summary-card">'
                . '<div class="summary-label">' . htmlspecialchars((string)$rp['kode_registrasi'], ENT_QUOTES, 'UTF-8') . '</div>'
                . '<div class="summary-sub">' . htmlspecialchars((string)$rp['tipe_pesawat'], ENT_QUOTES, 'UTF-8') . '</div>'
                . '<div class="summary-val mono">Rp ' . number_format((float)$rp['total_pengeluaran'], 0, ',', '.') . '</div>'
                . '</div>';
        }

        $rowsHtml = '';
        $totalQty = 0;
        $grandSub = 0;

        if (!empty($transaksi)) {
            foreach ($transaksi as $i => $row) {
                $qty = (float)($row['jumlah'] ?? 0);
                $harga = (float)($row['harga_satuan'] ?? 0);
                $sub = (float)($row['subtotal'] ?? ($qty * $harga));
                $totalQty += $qty;
                $grandSub += $sub;

                $rowsHtml .= '<tr>'
                    . '<td class="text-center mono">' . ($i + 1) . '</td>'
                    . '<td class="mono"><strong>' . htmlspecialchars((string)$row['no_nota'], ENT_QUOTES, 'UTF-8') . '</strong></td>'
                    . '<td class="text-center mono">' . htmlspecialchars((string)$row['tanggal_nota'], ENT_QUOTES, 'UTF-8') . '</td>'
                    . '<td class="text-center"><span class="badge-armada">' . htmlspecialchars((string)$row['kode_registrasi'], ENT_QUOTES, 'UTF-8') . '</span></td>'
                    . '<td>' . htmlspecialchars((string)$row['nama_item'], ENT_QUOTES, 'UTF-8') . '</td>'
                    . '<td><span class="badge-kat">' . htmlspecialchars((string)$row['kategori'], ENT_QUOTES, 'UTF-8') . '</span></td>'
                    . '<td class="text-center mono">' . $qty . '</td>'
                    . '<td class="text-right mono">Rp ' . number_format($harga, 0, ',', '.') . '</td>'
                    . '<td class="text-right mono"><strong>Rp ' . number_format($sub, 0, ',', '.') . '</strong></td>'
                    . '</tr>';
            }
        } else {
            $rowsHtml = '<tr><td colspan="9" class="text-center" style="padding:20px;color:#64748b;">Belum ada data transaksi pengeluaran operasional.</td></tr>';
        }

        $jumlahData = count($transaksi);
        $totalFormatted = number_format($totalPengeluaran, 0, ',', '.');
        $grandFormatted = number_format($grandSub, 0, ',', '.');

        return $this->response->setContentType('text/html; charset=UTF-8')->setBody(<<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengeluaran Operasional - YAJASI</title>
    <style>
        @page { size: A4 landscape; margin: 14mm; }
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; background: #eef2f7; color: #0f172a; font-size: 11px; }
        .toolbar { max-width: 1120px; margin: 18px auto 0; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { border: none; border-radius: 8px; padding: 9px 16px; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-primary { background: #0284c7; color: #ffffff; }
        .btn-secondary { background: #e2e8f0; color: #1e293b; }
        .sheet { max-width: 1120px; margin: 14px auto 24px; background: #ffffff; border-radius: 14px; padding: 28px 32px; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #0f172a; padding-bottom: 16px; margin-bottom: 20px; }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand img { height: 46px; width: auto; object-fit: contain; }
        .brand-title { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0; }
        .brand-sub { font-size: 11px; color: #0284c7; font-weight: 700; margin-top: 2px; }
        .meta { text-align: right; font-size: 11px; color: #475569; line-height: 1.5; }
        .meta strong { color: #0f172a; font-size: 13px; }
        .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 22px; }
        .summary-card { border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px 14px; background: #f8fafc; }
        .summary-card.highlight { background: #0f172a; border-color: #0f172a; color: #ffffff; }
        .summary-label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.6px; font-weight: 700; color: #64748b; }
        .summary-card.highlight .summary-label { color: #38bdf8; }
        .summary-sub { font-size: 10px; color: #475569; margin-top: 2px; }
        .summary-card.highlight .summary-sub { color: #cbd5e1; }
        .summary-val { font-size: 14px; font-weight: 800; margin-top: 6px; font-variant-numeric: tabular-nums; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #0f172a; color: #ffffff; font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.4px; padding: 9px 10px; border: 1px solid #0f172a; text-align: left; }
        tbody td { padding: 8px 10px; border: 1px solid #cbd5e1; vertical-align: middle; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .mono { font-family: Consolas, 'Courier New', monospace; font-size: 10.5px; font-variant-numeric: tabular-nums; }
        .badge-armada { display: inline-block; padding: 2px 7px; border-radius: 5px; background: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 10px; }
        .badge-kat { display: inline-block; padding: 2px 6px; border-radius: 5px; background: #f1f5f9; color: #334155; font-size: 10px; font-weight: 600; }
        tfoot td { background: #e2e8f0; font-weight: 800; border: 1px solid #94a3b8; border-top: 2px solid #0f172a; border-bottom: 2px solid #0f172a; padding: 9px 10px; }
        .footer { margin-top: 24px; display: flex; justify-content: space-between; align-items: flex-end; font-size: 10.5px; color: #64748b; }
        .sign-box { text-align: center; min-width: 180px; color: #0f172a; }
        .sign-line { margin-top: 44px; border-top: 1px solid #475569; padding-top: 4px; font-weight: 700; }
        @media print {
            body { background: #ffffff; }
            .no-print { display: none !important; }
            .sheet { margin: 0; padding: 0; border-radius: 0; box-shadow: none; max-width: none; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="{$dashboardUrl}" class="btn btn-secondary">← Kembali ke Dashboard</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>
    <div class="sheet">
        <div class="header">
            <div class="brand">
                <img src="{$logoUrl}" alt="Logo YAJASI">
                <div>
                    <h1 class="brand-title">YAJASI — YAYASAN JASA AVIASI INDONESIA</h1>
                    <div class="brand-sub">LAPORAN REKAPITULASI &amp; RINCIAN PENGELUARAN OPERASIONAL ARMADA</div>
                </div>
            </div>
            <div class="meta">
                <strong>DOKUMEN OPERASIONAL</strong><br>
                Dicetak: {$tanggal}<br>
                Total Baris Transaksi: {$jumlahData} data
            </div>
        </div>
        <div class="summary-grid">
            {$rekapHtml}
            <div class="summary-card highlight">
                <div class="summary-label">Total Keseluruhan</div>
                <div class="summary-sub">Akumulasi Biaya Tercatat</div>
                <div class="summary-val mono">Rp {$totalFormatted}</div>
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
            <tbody>{$rowsHtml}</tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="text-right">GRAND TOTAL</td>
                    <td class="text-center mono">{$totalQty}</td>
                    <td class="text-right mono">-</td>
                    <td class="text-right mono">Rp {$grandFormatted}</td>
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
                <div class="sign-line">{$petugas}</div>
            </div>
        </div>
    </div>
</body>
</html>
HTML);
    }
}
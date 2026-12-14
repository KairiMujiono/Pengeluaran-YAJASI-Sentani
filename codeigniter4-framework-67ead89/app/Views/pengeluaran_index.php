<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengeluaran - YAJASI Aerospace Command</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #030712; color: #f8fafc; }
        .font-mono-tech { font-family: 'JetBrains Mono', monospace; }
        .aero-grid {
            background-size: 48px 48px;
            background-image:
                linear-gradient(to right, rgba(56, 189, 248, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(56, 189, 248, 0.06) 1px, transparent 1px);
            animation: gridMove 24s linear infinite;
        }
        @keyframes gridMove { 0% { background-position: 0 0; } 100% { background-position: 48px 48px; } }
        @keyframes radarSpin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .radar-sweep { background: conic-gradient(from 0deg, rgba(56, 189, 248, 0.35), rgba(56, 189, 248, 0.0) 45%); animation: radarSpin 4s linear infinite; }
        @keyframes scanLine { 0% { transform: translateX(-100%); } 100% { transform: translateX(200%); } }
        .scan-effect::after {
            content: ""; position: absolute; top: 0; left: 0; width: 50%; height: 2px; pointer-events: none;
            background: linear-gradient(90deg, transparent, #38bdf8, #818cf8, transparent);
            animation: scanLine 3.5s ease-in-out infinite;
        }
        .hud-panel {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.8), rgba(9, 14, 28, 0.94));
            backdrop-filter: blur(18px);
            border: 1px solid rgba(56, 189, 248, 0.16);
            box-shadow: 0 20px 50px -20px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }
        .hud-panel:hover { border-color: rgba(56, 189, 248, 0.4); }

        /* Modal */
        .modal-backdrop { background: rgba(2, 6, 23, 0.75); backdrop-filter: blur(6px); }
        .modal-card {
            background: linear-gradient(160deg, #0b1222, #070c18);
            border: 1px solid rgba(56, 189, 248, 0.25);
            box-shadow: 0 30px 80px -20px rgba(0, 0, 0, 0.9);
        }
        .field {
            width: 100%; border-radius: 0.75rem; background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.15); color: #fff; font-size: 0.875rem;
            padding: 0.7rem 1rem;
        }
        .field:focus { outline: none; border-color: #22d3ee; }
        .field::placeholder { color: #64748b; }
        .lbl { display: block; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #cbd5e1; margin-bottom: 0.4rem; }
        input[type="date"] { color-scheme: dark; }
        select option { background: #0f172a; color: #f8fafc; }

        @media (prefers-reduced-motion: reduce) {
            .aero-grid, .radar-sweep, .scan-effect::after { animation: none; }
        }
    </style>
</head>
<body class="aero-grid min-h-screen relative overflow-x-hidden selection:bg-cyan-500 selection:text-slate-950">

    <?php
        $listPengeluaran = $transaksi ?? $pengeluaran ?? [];
        $totalNilai = array_sum(array_map(
            fn($r) => (float)($r['subtotal'] ?? (((float)($r['jumlah'] ?? 0)) * ((float)($r['harga_satuan'] ?? 0)))),
            $listPengeluaran
        ));

        $pesawatList  = $pesawatList ?? [];
        $itemList     = $itemList ?? [];
        $kategoriList = $kategoriList ?? [];

        $qVal        = $q ?? request()->getGet('q') ?? '';
        $pesawatSel  = $pesawatFilter ?? request()->getGet('pesawat') ?? '';
        $kategoriSel = $kategoriFilter ?? request()->getGet('kategori') ?? '';
        $dariVal     = $dari ?? request()->getGet('dari') ?? '';
        $sampaiVal   = $sampai ?? request()->getGet('sampai') ?? '';
        $filterAktif = ($qVal !== '' || $pesawatSel !== '' || $kategoriSel !== '' || $dariVal !== '' || $sampaiVal !== '');

        // Buka modal otomatis bila simpan gagal validasi (input lama dikembalikan)
        $bukaModalLagi = (bool) old('no_nota') && session()->getFlashdata('error');
    ?>

    <div class="relative z-10 min-h-screen flex flex-col lg:flex-row">

        <!-- SIDEBAR -->
        <aside class="w-full lg:w-72 bg-slate-950/90 backdrop-blur-xl border-b lg:border-b-0 lg:border-r border-cyan-500/15 flex flex-col justify-between shrink-0">
            <div>
                <div class="p-6 border-b border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-slate-900 border border-cyan-400/30 p-1.5 flex items-center justify-center">
                            <img src="<?= base_url('assets/logo-yajasi.png') ?>" alt="YAJASI" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h1 class="font-extrabold text-base tracking-wide text-white flex items-center gap-1.5">
                                YAJASI <span class="text-[10px] px-1.5 py-0.5 rounded bg-cyan-500/15 text-cyan-300 font-mono-tech">OPS</span>
                            </h1>
                            <p class="text-[11px] text-slate-400">Aviation Command</p>
                        </div>
                    </div>
                    <div class="relative w-9 h-9 rounded-full border border-cyan-400/40 bg-cyan-950/40 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 radar-sweep rounded-full"></div>
                        <div class="w-1.5 h-1.5 rounded-full bg-cyan-300 shadow-[0_0_8px_#38bdf8] relative z-10"></div>
                    </div>
                </div>

                <div class="p-4">
                    <p class="px-3 mb-2.5 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Flight Systems</p>
                    <nav class="space-y-2 text-sm font-semibold">
                        <a href="<?= base_url('dashboard') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-400 hover:text-white hover:bg-white/5 border border-transparent hover:border-white/10 transition-all">
                            <i class="fa-solid fa-gauge-high w-4 text-center text-cyan-400"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="<?= base_url('pengeluaran') ?>" class="flex items-center justify-between px-4 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600/90 to-cyan-600/90 text-white shadow-[0_0_25px_rgba(14,165,233,0.35)] border border-cyan-300/30">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-file-invoice-dollar w-4 text-center"></i>
                                <span>Pengeluaran</span>
                            </span>
                            <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                        </a>
                        <a href="<?= base_url('pesawat') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-400 hover:text-white hover:bg-white/5 border border-transparent hover:border-white/10 transition-all">
                            <i class="fa-solid fa-plane-up w-4 text-center text-indigo-400"></i>
                            <span>Armada Pesawat</span>
                        </a>
                    </nav>
                </div>
            </div>

            <div class="p-4 border-t border-white/10">
                <div class="p-3.5 rounded-2xl bg-slate-900/90 border border-white/10 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-600 text-slate-950 font-extrabold text-xs flex items-center justify-center shrink-0">ST</div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-white truncate">Staf Operasional</p>
                            <p class="text-[11px] font-mono-tech text-emerald-400 truncate"><?= esc(session()->get('email') ?? session()->get('username') ?? 'staf@yajasi.or.id') ?></p>
                        </div>
                    </div>
                    <a href="<?= base_url('auth/logout') ?>" title="Logout" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-rose-500/20 text-slate-400 hover:text-rose-400 flex items-center justify-center transition-all shrink-0">
                        <i class="fa-solid fa-power-off text-xs"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-5 sm:p-8 lg:p-10 max-w-[1600px] mx-auto w-full space-y-6 min-w-0">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="flex items-center justify-between gap-4 rounded-xl border border-emerald-400/30 bg-emerald-500/10 text-emerald-300 text-sm px-4 py-3">
                    <span><i class="fa-solid fa-circle-check mr-2"></i><?= esc(session()->getFlashdata('success')) ?></span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-300 hover:text-white" aria-label="Tutup pesan"><i class="fa-solid fa-xmark"></i></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="flex items-center justify-between gap-4 rounded-xl border border-rose-400/30 bg-rose-500/10 text-rose-300 text-sm px-4 py-3">
                    <span><i class="fa-solid fa-triangle-exclamation mr-2"></i><?= esc(session()->getFlashdata('error')) ?></span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-300 hover:text-white" aria-label="Tutup pesan"><i class="fa-solid fa-xmark"></i></button>
                </div>
            <?php endif; ?>

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-400/25 text-cyan-300 text-[11px] font-mono-tech mb-2">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                        <span>LOGISTICS &amp; EXPENSE LEDGER</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-100 to-cyan-200 bg-clip-text text-transparent">
                        Daftar Pengeluaran Operasional
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">Kelola dan filter seluruh catatan pengeluaran logistik penerbangan YAJASI.</p>
                </div>

                <div class="flex items-stretch gap-3 shrink-0">
                    <div class="hud-panel scan-effect relative overflow-hidden rounded-2xl px-5 py-3.5">
                        <span class="text-[10px] font-mono-tech uppercase tracking-widest text-slate-400 block">Total Pengeluaran<?= $filterAktif ? ' (terfilter)' : '' ?></span>
                        <span class="text-xl sm:text-2xl font-extrabold font-mono-tech text-cyan-300">
                            Rp <span class="count-up" data-target="<?= $totalNilai ?>">0</span>
                        </span>
                    </div>
                    <button type="button" id="btnBuka" onclick="bukaModal()" class="inline-flex items-center justify-center gap-2 px-5 rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold text-sm shadow-lg shadow-cyan-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">
                        <i class="fa-solid fa-plus text-xs"></i>
                        <span>Input Pengeluaran</span>
                    </button>
                </div>
            </div>

            <!-- FILTER BAR -->
            <form method="get" action="<?= base_url('pengeluaran') ?>" id="formFilter" class="hud-panel rounded-2xl p-4 flex flex-wrap items-center gap-3">
                <div class="relative flex-1 min-w-[220px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="q" value="<?= esc($qVal) ?>" placeholder="Cari No Nota, Nama Item, Kategori..." class="w-full rounded-xl bg-slate-950/80 border border-white/15 text-white text-sm pl-10 pr-4 py-2.5 focus:outline-none focus:border-cyan-400">
                </div>

                <select name="pesawat" onchange="this.form.submit()" aria-label="Filter pesawat" class="rounded-xl bg-slate-950/80 border border-white/15 text-white text-sm px-4 py-2.5 focus:outline-none focus:border-cyan-400">
                    <option value="">-- Semua Pesawat --</option>
                    <?php foreach ($pesawatList as $p): ?>
                        <?php $kodeP = $p['kode_registrasi'] ?? ''; ?>
                        <option value="<?= esc($kodeP) ?>" <?= ($pesawatSel === $kodeP) ? 'selected' : '' ?>>
                            <?= esc($kodeP) ?> - <?= esc($p['tipe_pesawat'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="kategori" onchange="this.form.submit()" aria-label="Filter kategori" class="rounded-xl bg-slate-950/80 border border-white/15 text-white text-sm px-4 py-2.5 focus:outline-none focus:border-cyan-400">
                    <option value="">-- Semua Kategori --</option>
                    <?php foreach ($kategoriList as $k): ?>
                        <?php $namaK = $k['kategori'] ?? ''; ?>
                        <option value="<?= esc($namaK) ?>" <?= ($kategoriSel === $namaK) ? 'selected' : '' ?>><?= esc($namaK) ?></option>
                    <?php endforeach; ?>
                </select>

                <div class="flex items-center gap-2">
                    <input type="date" name="dari" value="<?= esc($dariVal) ?>" onchange="this.form.submit()" title="Dari tanggal" aria-label="Dari tanggal" class="rounded-xl bg-slate-950/80 border border-white/15 text-white text-sm font-mono-tech px-3 py-2.5 focus:outline-none focus:border-cyan-400">
                    <span class="text-slate-500 text-xs">s/d</span>
                    <input type="date" name="sampai" value="<?= esc($sampaiVal) ?>" onchange="this.form.submit()" title="Sampai tanggal" aria-label="Sampai tanggal" class="rounded-xl bg-slate-950/80 border border-white/15 text-white text-sm font-mono-tech px-3 py-2.5 focus:outline-none focus:border-cyan-400">
                </div>

                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold text-sm shadow-lg shadow-cyan-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-filter text-xs"></i>
                    <span>Filter</span>
                </button>
                <?php if ($filterAktif): ?>
                    <a href="<?= base_url('pengeluaran') ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 text-sm font-semibold transition-all">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                        <span>Reset</span>
                    </a>
                <?php endif; ?>
            </form>

            <p class="text-xs text-slate-400 px-1">
                Menampilkan <span class="font-mono-tech font-bold text-cyan-300"><?= count($listPengeluaran) ?></span> catatan<?= $filterAktif ? ' sesuai filter' : '' ?>.
            </p>

            <!-- TABLE -->
            <div class="hud-panel scan-effect relative overflow-hidden rounded-3xl p-5 sm:p-6">
                <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-950/60">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-white/10 text-[11px] font-mono-tech uppercase text-slate-400 bg-white/[0.03]">
                                <th class="py-3.5 px-4">No. Nota</th>
                                <th class="py-3.5 px-4">Tanggal</th>
                                <th class="py-3.5 px-4">Pesawat</th>
                                <th class="py-3.5 px-4">Item Operasional</th>
                                <th class="py-3.5 px-4">Kategori</th>
                                <th class="py-3.5 px-4 text-center">Qty</th>
                                <th class="py-3.5 px-4 text-right">Harga Satuan</th>
                                <th class="py-3.5 px-4 text-right">Subtotal</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-slate-200">
                            <?php if (!empty($listPengeluaran)): ?>
                                <?php foreach ($listPengeluaran as $row): ?>
                                    <?php
                                        $qty = (float)($row['jumlah'] ?? 0);
                                        $harga = (float)($row['harga_satuan'] ?? 0);
                                        $sub = (float)($row['subtotal'] ?? ($qty * $harga));
                                        $idNotaRow = $row['id_nota'] ?? '';
                                        $idDetailRow = $row['id_detail'] ?? '';
                                    ?>
                                    <tr class="hover:bg-cyan-500/[0.04] transition-colors">
                                        <td class="py-3.5 px-4 font-mono-tech font-bold text-cyan-300 whitespace-nowrap"><?= esc($row['no_nota'] ?? '-') ?></td>
                                        <td class="py-3.5 px-4 font-mono-tech text-xs text-slate-400 whitespace-nowrap"><?= esc($row['tanggal_nota'] ?? '-') ?></td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="px-2.5 py-1 rounded-lg bg-blue-500/15 border border-blue-400/25 text-blue-300 font-mono-tech text-xs font-bold">
                                                <?= esc($row['kode_registrasi'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-white"><?= esc($row['nama_item'] ?? '-') ?></td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 border border-emerald-400/20 text-emerald-300 text-xs font-semibold">
                                                <?= esc($row['kategori'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 font-mono-tech text-center"><?= rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.') ?></td>
                                        <td class="py-3.5 px-4 font-mono-tech text-right text-slate-300 whitespace-nowrap">Rp <?= number_format($harga, 0, ',', '.') ?></td>
                                        <td class="py-3.5 px-4 font-mono-tech font-bold text-right text-cyan-300 whitespace-nowrap">Rp <?= number_format($sub, 0, ',', '.') ?></td>
                                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                            <?php if ($idNotaRow !== '' || $idDetailRow !== ''): ?>
                                                <button type="button"
                                                        onclick="konfirmasiHapus(this)"
                                                        data-id-detail="<?= esc($idDetailRow) ?>"
                                                        data-id-nota="<?= esc($idNotaRow) ?>"
                                                        data-nota="<?= esc($row['no_nota'] ?? '') ?>"
                                                        data-item="<?= esc($row['nama_item'] ?? '') ?>"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-rose-500/10 hover:bg-rose-500/25 border border-rose-500/20 text-rose-400 transition-all cursor-pointer"
                                                        title="Hapus" aria-label="Hapus">
                                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="py-10 px-4 text-center text-slate-400 text-xs">
                                        Tidak ada catatan pengeluaran yang sesuai dengan filter.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- MODAL INPUT PENGELUARAN -->
    <div id="modalInput" class="hidden fixed inset-0 z-50 modal-backdrop overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="modalJudul">
        <div class="min-h-full flex items-center justify-center p-4" data-backdrop>
            <div class="modal-card w-full max-w-2xl rounded-3xl p-7 sm:p-8">
                <div class="flex items-center justify-between pb-5 mb-5 border-b border-white/10">
                    <h3 id="modalJudul" class="text-xl font-extrabold text-white">Input Pengeluaran Operasional</h3>
                    <button type="button" onclick="tutupModal()" aria-label="Tutup" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 flex items-center justify-center transition-all cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form method="post" action="<?= base_url('pengeluaran/simpan') ?>" id="formInput" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?= csrf_field() ?>

                    <div>
                        <label class="lbl" for="fNota">No. Nota</label>
                        <input type="text" id="fNota" name="no_nota" required value="<?= old('no_nota') ?>" class="field font-mono-tech" placeholder="Contoh: INV-2026-001">
                    </div>

                    <div>
                        <label class="lbl" for="fTanggal">Tanggal Nota</label>
                        <input type="date" id="fTanggal" name="tanggal_nota" required value="<?= old('tanggal_nota') ?: date('Y-m-d') ?>" class="field font-mono-tech">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="lbl" for="fArmada">Unit Armada</label>
                        <input type="text" id="fArmada" name="armada_label" list="dlArmada" autocomplete="off" required value="<?= old('armada_label') ?>" class="field" placeholder="Ketik kode atau tipe pesawat, mis. PC-6">
                        <input type="hidden" name="id_pesawat" id="fArmadaId" value="<?= old('id_pesawat') ?>">
                        <datalist id="dlArmada">
                            <?php foreach ($pesawatList as $p): ?>
                                <option value="<?= esc(($p['kode_registrasi'] ?? '') . ' - ' . ($p['tipe_pesawat'] ?? '')) ?>" data-id="<?= esc($p['id_pesawat'] ?? '') ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>

                    <div>
                        <label class="lbl" for="fItem">Nama Item</label>
                        <input type="text" id="fItem" name="nama_item" list="dlItem" autocomplete="off" required value="<?= old('nama_item') ?>" class="field" placeholder="Contoh: Avtur / Suku Cadang">
                        <datalist id="dlItem">
                            <?php foreach ($itemList as $it): ?>
                                <option value="<?= esc($it['nama_item'] ?? '') ?>" label="<?= esc($it['kategori'] ?? '') ?>" data-kategori="<?= esc($it['kategori'] ?? '') ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>

                    <div>
                        <label class="lbl" for="fKategori">Kategori</label>
                        <input type="text" id="fKategori" name="kategori" list="dlKategori" autocomplete="off" required value="<?= old('kategori') ?>" class="field" placeholder="Contoh: Bahan Bakar / Maintenance">
                        <datalist id="dlKategori">
                            <?php foreach ($kategoriList as $k): ?>
                                <option value="<?= esc($k['kategori'] ?? '') ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>

                    <div>
                        <label class="lbl" for="fQty">Jumlah (Qty)</label>
                        <input type="number" id="fQty" name="jumlah" required min="0.01" step="any" value="<?= old('jumlah') ?: '1' ?>" class="field font-mono-tech">
                    </div>

                    <div>
                        <label class="lbl" for="fHarga">Harga Satuan (Rp)</label>
                        <input type="number" id="fHarga" name="harga_satuan" required min="0" step="any" value="<?= old('harga_satuan') ?>" placeholder="0" class="field font-mono-tech">
                    </div>

                    <div class="sm:col-span-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4 pt-2">
                        <p class="text-sm text-slate-400">
                            Subtotal: <span id="previewSubtotal" class="font-mono-tech font-bold text-cyan-300">Rp 0</span>
                        </p>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="tutupModal()" class="px-5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-slate-200 font-bold text-sm transition-all cursor-pointer">Batal</button>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold text-sm shadow-lg shadow-cyan-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">Simpan Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="modalHapus" class="hidden fixed inset-0 z-[60] modal-backdrop overflow-y-auto" role="alertdialog" aria-modal="true" aria-labelledby="hapusJudul">
        <div class="min-h-full flex items-center justify-center p-4" data-backdrop>
            <div class="modal-card w-full max-w-md rounded-3xl p-7">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-2xl bg-rose-500/10 border border-rose-500/25 text-rose-400 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <div>
                        <h3 id="hapusJudul" class="text-lg font-extrabold text-white">Hapus catatan ini?</h3>
                        <p class="text-sm text-slate-400 mt-1">
                            <span id="hapusInfo" class="text-slate-200 font-semibold"></span> akan dihapus permanen dan tidak bisa dikembalikan.
                        </p>
                    </div>
                </div>

                <form method="post" action="<?= base_url('pengeluaran/hapus') ?>" class="mt-6 flex justify-end gap-3">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_detail" id="hapusIdDetail">
                    <input type="hidden" name="id_nota" id="hapusIdNota">
                    <button type="button" onclick="tutupHapus()" class="px-5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-slate-200 font-bold text-sm transition-all cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-rose-500 to-red-600 text-white font-bold text-sm shadow-lg shadow-rose-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT 1: Modal (berdiri sendiri, tidak bergantung script lain) -->
    <script>
        function bukaModal() {
            var m = document.getElementById('modalInput');
            m.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            var f = document.getElementById('fNota');
            if (f) f.focus();
        }
        function tutupModal() {
            document.getElementById('modalInput').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        function konfirmasiHapus(btn) {
            document.getElementById('hapusIdDetail').value = btn.getAttribute('data-id-detail') || '';
            document.getElementById('hapusIdNota').value = btn.getAttribute('data-id-nota') || '';
            document.getElementById('hapusInfo').textContent =
                (btn.getAttribute('data-item') || 'Item') + ' pada nota ' + (btn.getAttribute('data-nota') || '-');
            document.getElementById('modalHapus').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
        function tutupHapus() {
            document.getElementById('modalHapus').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // Klik area gelap di luar kartu = tutup
        document.querySelectorAll('[data-backdrop]').forEach(function (el) {
            el.addEventListener('mousedown', function (e) {
                if (e.target !== el) return;
                if (el.closest('#modalHapus')) tutupHapus(); else tutupModal();
            });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            tutupHapus();
            tutupModal();
        });

        <?php if ($bukaModalLagi): ?>
        bukaModal();
        <?php endif; ?>
    </script>

    <!-- SCRIPT 2: Animasi total -->
    <script>
        document.querySelectorAll('.count-up').forEach(function (el) {
            var target = parseFloat(el.getAttribute('data-target')) || 0;
            var duration = 1100;
            var start = performance.now();
            function tick(now) {
                var p = Math.min((now - start) / duration, 1);
                var ease = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.floor(target * ease).toLocaleString('id-ID');
                if (p < 1) requestAnimationFrame(tick);
                else el.textContent = target.toLocaleString('id-ID');
            }
            requestAnimationFrame(tick);
        });
    </script>

    <!-- SCRIPT 3: Logika form input -->
    <script>
        (function () {
            var form = document.getElementById('formInput');
            var fArmada = document.getElementById('fArmada');
            var fArmadaId = document.getElementById('fArmadaId');
            var fItem = document.getElementById('fItem');
            var fKategori = document.getElementById('fKategori');
            var fQty = document.getElementById('fQty');
            var fHarga = document.getElementById('fHarga');
            var preview = document.getElementById('previewSubtotal');

            // ---- Unit Armada: cocokkan teks dengan id_pesawat (boleh ketik kode saja) ----
            function cariArmada(val) {
                var v = val.trim().toLowerCase();
                if (!v) return null;
                var opts = document.querySelectorAll('#dlArmada option');
                for (var i = 0; i < opts.length; i++) {
                    var label = opts[i].value.toLowerCase();
                    if (label === v || label.split(' - ')[0] === v) return opts[i];
                }
                return null;
            }
            function syncArmada() {
                var opt = cariArmada(fArmada.value);
                fArmadaId.value = opt ? opt.getAttribute('data-id') : '';
                fArmada.setCustomValidity(opt ? '' : 'Pilih unit armada dari daftar');
                return opt;
            }
            fArmada.addEventListener('input', syncArmada);
            fArmada.addEventListener('blur', function () {
                var opt = syncArmada();
                if (opt) fArmada.value = opt.value; // rapikan ke format lengkap
            });
            if (fArmada.value) syncArmada();

            // ---- Nama Item: isi kategori otomatis, tapi tidak menimpa ketikan manual ----
            var kategoriOtomatis = false;
            fKategori.addEventListener('input', function () { kategoriOtomatis = false; });
            fItem.addEventListener('input', function () {
                var v = fItem.value.trim().toLowerCase();
                var opts = document.querySelectorAll('#dlItem option');
                for (var i = 0; i < opts.length; i++) {
                    if (opts[i].value.toLowerCase() === v) {
                        var kat = opts[i].getAttribute('data-kategori');
                        if (kat && (fKategori.value === '' || kategoriOtomatis)) {
                            fKategori.value = kat;
                            kategoriOtomatis = true;
                        }
                        break;
                    }
                }
            });

            // ---- Preview subtotal ----
            function hitung() {
                var total = (parseFloat(fQty.value) || 0) * (parseFloat(fHarga.value) || 0);
                preview.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
            }
            fQty.addEventListener('input', hitung);
            fHarga.addEventListener('input', hitung);
            hitung();

            // ---- Pastikan armada valid sebelum kirim ----
            form.addEventListener('submit', function (e) {
                if (!syncArmada()) {
                    e.preventDefault();
                    fArmada.reportValidity();
                }
            });
        })();
    </script>
</body>
</html>
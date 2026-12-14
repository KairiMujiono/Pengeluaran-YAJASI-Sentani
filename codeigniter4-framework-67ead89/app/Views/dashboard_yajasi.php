<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YAJASI Aerospace Command Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #030712;
            color: #f8fafc;
        }
        .font-mono-tech {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Animated Aerospace Grid Background */
        .aero-grid {
            background-size: 48px 48px;
            background-image:
                linear-gradient(to right, rgba(56, 189, 248, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(56, 189, 248, 0.06) 1px, transparent 1px);
            animation: gridMove 24s linear infinite;
        }
        @keyframes gridMove {
            0% { background-position: 0 0; }
            100% { background-position: 48px 48px; }
        }

        /* Radar Sweep Animation */
        @keyframes radarSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .radar-sweep {
            background: conic-gradient(from 0deg, rgba(56, 189, 248, 0.35), rgba(56, 189, 248, 0.0) 45%);
            animation: radarSpin 4s linear infinite;
        }

        /* Floating Orbs */
        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(20px, -18px) scale(1.08); }
        }
        .orb-animate {
            animation: orbFloat 9s ease-in-out infinite;
        }

        /* Shimmer Border Sweep */
        @keyframes scanLine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(200%); }
        }
        .scan-effect::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 50%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #38bdf8, #818cf8, transparent);
            animation: scanLine 3.5s ease-in-out infinite;
        }

        /* Ticker Animation */
        @keyframes tickerScroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-ticker {
            display: flex;
            width: max-content;
            animation: tickerScroll 28s linear infinite;
        }
        .animate-ticker:hover {
            animation-play-state: paused;
        }

        /* Glass HUD Panel */
        .hud-panel {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.78), rgba(9, 14, 28, 0.92));
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(56, 189, 248, 0.16);
            box-shadow: 0 20px 50px -20px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }
        .hud-panel:hover {
            border-color: rgba(56, 189, 248, 0.45);
            box-shadow: 0 24px 60px -18px rgba(14, 165, 233, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }

        /* Staggered Entrance */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .enter-1 { animation: fadeUp 0.5s ease-out forwards; }
        .enter-2 { animation: fadeUp 0.65s ease-out forwards; }
        .enter-3 { animation: fadeUp 0.8s ease-out forwards; }
    </style>
</head>
<body class="aero-grid min-h-screen relative overflow-x-hidden selection:bg-cyan-500 selection:text-slate-950">

    <!-- Ambient Glow Orbs -->
    <div class="pointer-events-none fixed -top-32 -left-32 w-[450px] h-[450px] rounded-full bg-blue-600/20 blur-[120px] orb-animate"></div>
    <div class="pointer-events-none fixed bottom-0 right-0 w-[420px] h-[420px] rounded-full bg-cyan-500/15 blur-[120px] orb-animate" style="animation-delay: 3s;"></div>

    <?php
        $rekapList = $rekapPesawat ?? [];
        $armadaCards = [];
        for ($i = 0; $i < 3; $i++) {
            $row = $rekapList[$i] ?? null;
            $armadaCards[] = [
                'kode'  => $row['kode_registrasi'] ?? ($i === 0 ? 'PK-YJS' : ($i === 1 ? 'PK-YJT' : 'PK-YJU')),
                'tipe'  => $row['tipe_pesawat'] ?? ($i === 0 ? 'Pilatus PC-6 Porter' : ($i === 1 ? 'DHC-6 Twin Otter' : 'Cessna 208 Caravan')),
                'total' => isset($row['total_pengeluaran']) ? (float)$row['total_pengeluaran'] : ($i === 0 ? 11500000.0 : 0.0),
            ];
        }

        $grandTotal = isset($totalPengeluaran)
            ? (float)$totalPengeluaran
            : array_sum(array_column($armadaCards, 'total'));

        $detailMap = $detailPengeluaran ?? [];
        foreach ($transaksi ?? [] as $trx) {
            $kodeTrx = $trx['kode_registrasi'] ?? '';
            if ($kodeTrx !== '') {
                $detailMap[$kodeTrx][] = [
                    'tanggal'  => ($trx['tanggal_nota'] ?? '-') . ' • ' . ($trx['no_nota'] ?? '-'),
                    'item'     => ($trx['nama_item'] ?? '-') . ' (x' . ($trx['jumlah'] ?? 1) . ')',
                    'kategori' => $trx['kategori'] ?? 'Operasional',
                    'nominal'  => (float)($trx['subtotal'] ?? 0),
                ];
            }
        }

        if (empty($detailMap['PK-YJS']) && (float)$armadaCards[0]['total'] === 11500000.0) {
            $detailMap['PK-YJS'] = [
                ['tanggal' => '2026-10-12 • INV-001', 'item' => 'Pengisian Avtur & Bahan Bakar Operasional', 'kategori' => 'Logistik Udara', 'nominal' => 7500000],
                ['tanggal' => '2026-11-05 • INV-002', 'item' => 'Perawatan Berkala & Suku Cadang Mesin', 'kategori' => 'Maintenance', 'nominal' => 4000000],
            ];
        }

        // ===== Data untuk mode filter (autocomplete) di modal input =====
        // Unit armada: dari $pesawatList, atau fallback bawaan
        $armadaOpts = [];
        if (!empty($pesawatList)) {
            foreach ($pesawatList as $p) {
                $armadaOpts[] = [
                    'id'    => $p['id_pesawat'] ?? '',
                    'label' => ($p['kode_registrasi'] ?? '') . ' - ' . ($p['tipe_pesawat'] ?? ''),
                ];
            }
        } else {
            $armadaOpts = [
                ['id' => 1, 'label' => 'PK-YJS - Pilatus PC-6 Porter'],
                ['id' => 2, 'label' => 'PK-YJT - DHC-6 Twin Otter'],
                ['id' => 3, 'label' => 'PK-YJU - Cessna 208 Caravan'],
            ];
        }

        // Nama item => kategori (dari $itemList; ditambah dari transaksi yang tampil)
        $itemSug = [];
        foreach (($itemList ?? []) as $it) {
            if (!empty($it['nama_item'])) {
                $itemSug[$it['nama_item']] = $it['kategori'] ?? '';
            }
        }
        foreach (($transaksi ?? []) as $t) {
            if (!empty($t['nama_item']) && !isset($itemSug[$t['nama_item']])) {
                $itemSug[$t['nama_item']] = $t['kategori'] ?? '';
            }
        }

        // Daftar kategori unik
        $kategoriSug = [];
        foreach (($kategoriList ?? []) as $k) {
            $kategoriSug[] = $k['kategori'] ?? '';
        }
        foreach ($itemSug as $kat) {
            $kategoriSug[] = $kat;
        }
        $kategoriSug = array_values(array_unique(array_filter($kategoriSug)));
    ?>

    <div class="relative z-10 min-h-screen flex flex-col lg:flex-row">

        <!-- SIDEBAR COCKPIT -->
        <aside class="w-full lg:w-72 bg-slate-950/90 backdrop-blur-xl border-b lg:border-b-0 lg:border-r border-cyan-500/15 flex flex-col justify-between shrink-0">
            <div>
                <!-- Logo & Radar -->
                <div class="p-6 border-b border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-3.5">
                        <div class="relative w-11 h-11 rounded-2xl bg-slate-900 border border-cyan-400/30 p-1.5 flex items-center justify-center overflow-hidden">
                            <img src="<?= base_url('assets/logo-yajasi.png') ?>" alt="YAJASI" class="w-full h-full object-contain relative z-10">
                        </div>
                        <div>
                            <h1 class="font-extrabold text-base tracking-wide text-white flex items-center gap-1.5">
                                YAJASI
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-cyan-500/15 text-cyan-300 font-mono-tech">OPS</span>
                            </h1>
                            <p class="text-[11px] text-slate-400">Aviation Command</p>
                        </div>
                    </div>

                    <!-- Mini Animated Radar -->
                    <div class="relative w-9 h-9 rounded-full border border-cyan-400/40 bg-cyan-950/40 flex items-center justify-center overflow-hidden" title="Telemetry Active">
                        <div class="absolute inset-0 radar-sweep rounded-full"></div>
                        <div class="w-1.5 h-1.5 rounded-full bg-cyan-300 shadow-[0_0_8px_#38bdf8] relative z-10"></div>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="p-4">
                    <p class="px-3 mb-2.5 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Flight Systems</p>
                    <nav class="space-y-2 text-sm font-semibold">
                        <a href="<?= base_url('dashboard') ?>" class="relative overflow-hidden flex items-center justify-between px-4 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600/90 to-cyan-600/90 text-white shadow-[0_0_25px_rgba(14,165,233,0.35)] border border-cyan-300/30">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-gauge-high w-4 text-center"></i>
                                <span>Dashboard</span>
                            </span>
                            <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                        </a>

                        <a href="<?= base_url('pengeluaran') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-400 hover:text-white hover:bg-white/5 border border-transparent hover:border-white/10 transition-all">
                            <i class="fa-solid fa-file-invoice-dollar w-4 text-center text-cyan-400"></i>
                            <span>Pengeluaran</span>
                        </a>

                        <a href="<?= base_url('pesawat') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-400 hover:text-white hover:bg-white/5 border border-transparent hover:border-white/10 transition-all">
                            <i class="fa-solid fa-plane-up w-4 text-center text-indigo-400"></i>
                            <span>Armada Pesawat</span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Operator Card -->
            <div class="p-4 border-t border-white/10">
                <div class="p-3.5 rounded-2xl bg-gradient-to-r from-slate-900 to-slate-900/60 border border-white/10 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-600 text-slate-950 font-extrabold text-xs flex items-center justify-center shadow-lg shadow-cyan-500/20 shrink-0">
                            ST
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-white truncate">Staf Operasional</p>
                            <p class="text-[11px] font-mono-tech text-emerald-400 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                <?= esc(session()->get('username') ?? 'admin') ?>
                            </p>
                        </div>
                    </div>
                    <a href="<?= base_url('auth/logout') ?>" title="Logout" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-rose-500/20 text-slate-400 hover:text-rose-400 flex items-center justify-center transition-all shrink-0">
                        <i class="fa-solid fa-power-off text-xs"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- MAIN COMMAND AREA -->
        <main class="flex-1 flex flex-col min-w-0">

            <!-- LIVE TELEMETRY TICKER BAR -->
            <div class="bg-slate-950/80 border-b border-cyan-500/15 py-2.5 overflow-hidden">
                <div class="animate-ticker text-xs font-mono-tech text-slate-300 flex items-center gap-10">
                    <?php foreach ($armadaCards as $arm): ?>
                        <span class="flex items-center gap-2">
                            <span class="text-cyan-400">● <?= esc($arm['kode']) ?></span>
                            <?= esc(strtoupper($arm['tipe'])) ?> —
                            <span class="text-emerald-400">Rp <?= number_format($arm['total'], 0, ',', '.') ?></span>
                        </span>
                    <?php endforeach; ?>
                    <span class="flex items-center gap-2">
                        <span class="text-amber-400">● TOTAL BUDGET</span>
                        AKUMULASI <?= date('Y') ?>:
                        <span class="text-white font-bold">Rp <?= number_format($grandTotal, 0, ',', '.') ?></span>
                    </span>
                    <?php foreach ($armadaCards as $arm): ?>
                        <span class="flex items-center gap-2">
                            <span class="text-cyan-400">● <?= esc($arm['kode']) ?></span>
                            <?= esc(strtoupper($arm['tipe'])) ?> —
                            <span class="text-emerald-400">Rp <?= number_format($arm['total'], 0, ',', '.') ?></span>
                        </span>
                    <?php endforeach; ?>
                    <span class="flex items-center gap-2">
                        <span class="text-amber-400">● TOTAL BUDGET</span>
                        AKUMULASI <?= date('Y') ?>:
                        <span class="text-white font-bold">Rp <?= number_format($grandTotal, 0, ',', '.') ?></span>
                    </span>
                </div>
            </div>

            <!-- CONTENT WRAPPER -->
            <div class="p-5 sm:p-8 lg:p-10 max-w-[1600px] mx-auto w-full space-y-8">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="p-4 rounded-2xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-200 text-sm font-semibold flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-400"></i>
                            <span><?= esc(session()->getFlashdata('success')) ?></span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-300 hover:text-white">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- HEADER -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 enter-1">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-400/25 text-cyan-300 text-[11px] font-mono-tech mb-2">
                            <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                            <span>REAL-TIME FLIGHT EXPENSE TELEMETRY</span>
                        </div>
                        <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-100 to-cyan-200 bg-clip-text text-transparent">
                            Ringkasan Operasional
                        </h2>
                        <p class="text-sm text-slate-400 mt-1">
                            Monitoring transaksi logistik dan biaya operasional armada YAJASI secara langsung. Klik kartu armada untuk melihat rincian biaya.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="<?= base_url('dashboard/export_excel') ?>" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/15 text-slate-200 font-bold text-xs sm:text-sm transition-all">
                            <i class="fa-solid fa-file-csv text-emerald-400"></i>
                            <span>Export CSV</span>
                        </a>
                        <a href="<?= base_url('dashboard/export_pdf') ?>" target="_blank" class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/15 text-slate-200 font-bold text-xs sm:text-sm transition-all">
                            <i class="fa-solid fa-file-pdf text-rose-400"></i>
                            <span>Export PDF</span>
                        </a>
                        <button type="button" onclick="openModalPengeluaran()" class="group relative inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-cyan-500 via-blue-600 to-indigo-600 text-white font-bold text-sm shadow-[0_0_30px_rgba(14,165,233,0.4)] hover:shadow-[0_0_40px_rgba(14,165,233,0.65)] hover:-translate-y-0.5 transition-all cursor-pointer">
                            <i class="fa-solid fa-plus transition-transform duration-300 group-hover:rotate-90"></i>
                            <span>Tambah Pengeluaran</span>
                        </button>
                    </div>
                </div>

                <!-- 3 ANIMATED AIRCRAFT HUD CARDS -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 enter-2">
                    <?php
                        $themes = [
                            ['badge' => 'bg-cyan-500/15 border-cyan-400/30 text-cyan-300', 'icon' => 'fa-plane-departure text-cyan-300 bg-cyan-500/10 border-cyan-400/20', 'bar' => 'from-cyan-400 to-blue-500', 'ring' => 'hover:ring-cyan-400/50'],
                            ['badge' => 'bg-blue-500/15 border-blue-400/30 text-blue-300', 'icon' => 'fa-plane text-blue-300 bg-blue-500/10 border-blue-400/20', 'bar' => 'from-blue-400 to-indigo-500', 'ring' => 'hover:ring-blue-400/50'],
                            ['badge' => 'bg-indigo-500/15 border-indigo-400/30 text-indigo-300', 'icon' => 'fa-plane-arrival text-indigo-300 bg-indigo-500/10 border-indigo-400/20', 'bar' => 'from-indigo-400 to-purple-500', 'ring' => 'hover:ring-indigo-400/50'],
                        ];
                    ?>
                    <?php foreach ($armadaCards as $idx => $arm): ?>
                        <?php
                            $th = $themes[$idx % count($themes)];
                            $pct = $grandTotal > 0 ? round(($arm['total'] / $grandTotal) * 100) : 0;
                        ?>
                        <div onclick="openDetailArmada('<?= esc($arm['kode'], 'js') ?>', '<?= esc($arm['tipe'], 'js') ?>', <?= (float)$arm['total'] ?>)"
                             title="Klik untuk melihat rincian biaya <?= esc($arm['kode']) ?>"
                             class="hud-panel scan-effect relative rounded-3xl p-6 overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:ring-2 <?= $th['ring'] ?> group cursor-pointer">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-lg border font-mono-tech text-xs font-bold <?= $th['badge'] ?>">
                                    <?= esc($arm['kode']) ?>
                                </span>
                                <div class="w-11 h-11 rounded-2xl border flex items-center justify-center group-hover:scale-110 group-hover:rotate-12 transition-transform duration-300 <?= $th['icon'] ?>">
                                    <i class="fa-solid <?= explode(' ', $th['icon'])[0] ?>"></i>
                                </div>
                            </div>
                            <h3 class="text-lg font-bold text-white mt-4"><?= esc($arm['tipe']) ?></h3>
                            <p class="text-2xl sm:text-3xl font-extrabold font-mono-tech text-white mt-2 underline decoration-cyan-400/40 underline-offset-4 group-hover:text-cyan-300 transition-colors">
                                Rp <span class="count-up" data-target="<?= (float)$arm['total'] ?>">0</span>
                            </p>
                            <div class="mt-5">
                                <div class="flex justify-between text-[11px] font-mono-tech text-slate-400 mb-1.5">
                                    <span>Share Operasional • <span class="text-cyan-300/90">Lihat Rincian</span></span>
                                    <span class="text-cyan-300"><?= $pct ?>%</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-slate-800 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r <?= $th['bar'] ?> transition-all duration-1000" style="width: <?= $pct ?>%"></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- CHARTS SECTION -->
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 enter-3">
                    <!-- Line Chart -->
                    <div class="xl:col-span-8 hud-panel rounded-3xl p-6 sm:p-7">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                            <div>
                                <h3 class="text-lg font-extrabold text-white">Tren Pengeluaran Operasional</h3>
                                <p class="text-xs text-slate-400 mt-0.5">Visualisasi gelombang alokasi dana bulanan</p>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-xl bg-cyan-500/10 border border-cyan-400/25 text-cyan-300 font-mono-tech text-xs font-bold">
                                FY <?= date('Y') ?>
                            </span>
                        </div>
                        <div class="h-72 sm:h-80 relative">
                            <canvas id="trenChart"></canvas>
                        </div>
                    </div>

                    <!-- Doughnut Chart with Center Total -->
                    <div class="xl:col-span-4 hud-panel rounded-3xl p-6 sm:p-7 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-extrabold text-white">Proporsi per Armada</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Distribusi persentase unit pesawat</p>
                        </div>

                        <div class="relative h-60 flex items-center justify-center my-4">
                            <canvas id="proporsiChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center px-6">
                                <span class="text-[10px] font-mono-tech uppercase tracking-widest text-slate-400">Total Biaya</span>
                                <span class="text-sm sm:text-base font-extrabold font-mono-tech text-white mt-0.5">
                                    Rp <?= number_format($grandTotal / 1000000, 1, ',', '.') ?> Jt
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2 pt-4 border-t border-white/10 text-center text-xs font-mono-tech">
                            <?php foreach ($armadaCards as $arm): ?>
                                <div class="p-2 rounded-xl bg-cyan-500/10 text-cyan-300 border border-cyan-500/20 truncate">
                                    <?= esc($arm['kode']) ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- TABEL TRANSAKSI TERBARU -->
                <div class="hud-panel rounded-3xl p-6 sm:p-7 enter-3">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div>
                            <h3 class="text-lg font-extrabold text-white">Riwayat Transaksi Terbaru</h3>
                            <p class="text-xs text-slate-400 mt-0.5">10 catatan pengeluaran operasional terakhir</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-950/50">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] font-mono-tech uppercase text-slate-400 bg-white/[0.03]">
                                    <th class="py-3.5 px-4">No. Nota</th>
                                    <th class="py-3.5 px-4">Tanggal</th>
                                    <th class="py-3.5 px-4">Armada</th>
                                    <th class="py-3.5 px-4">Item / Kategori</th>
                                    <th class="py-3.5 px-4 text-right">Subtotal</th>
                                    <th class="py-3.5 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5 text-slate-200">
                                <?php if (!empty($transaksi)): ?>
                                    <?php foreach ($transaksi as $row): ?>
                                        <tr class="hover:bg-white/[0.03] transition-colors">
                                            <td class="py-3 px-4 font-mono-tech text-xs text-cyan-300 whitespace-nowrap"><?= esc($row['no_nota']) ?></td>
                                            <td class="py-3 px-4 font-mono-tech text-xs text-slate-400 whitespace-nowrap"><?= esc($row['tanggal_nota']) ?></td>
                                            <td class="py-3 px-4 font-mono-tech text-xs font-bold text-white whitespace-nowrap"><?= esc($row['kode_registrasi']) ?></td>
                                            <td class="py-3 px-4">
                                                <span class="font-semibold text-white"><?= esc($row['nama_item']) ?></span>
                                                <span class="ml-2 px-2 py-0.5 rounded bg-cyan-500/10 text-cyan-300 text-[10px] font-mono-tech"><?= esc($row['kategori']) ?></span>
                                                <span class="text-xs text-slate-400 ml-1">(<?= (int)$row['jumlah'] ?> x Rp <?= number_format((float)$row['harga_satuan'], 0, ',', '.') ?>)</span>
                                            </td>
                                            <td class="py-3 px-4 font-mono-tech font-bold text-right text-emerald-300 whitespace-nowrap">
                                                Rp <?= number_format((float)$row['subtotal'], 0, ',', '.') ?>
                                            </td>
                                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                                <a href="<?= base_url('dashboard/hapus/' . $row['id_nota']) ?>"
                                                   onclick="return confirm('Hapus nota <?= esc($row['no_nota'], 'js') ?>?')"
                                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-rose-500/10 hover:bg-rose-500/25 text-rose-400 transition-colors"
                                                   title="Hapus">
                                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="py-8 px-4 text-center text-slate-400 text-xs">
                                            Belum ada data transaksi pengeluaran tercatat.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL INPUT PENGELUARAN -->
    <div id="modalPengeluaran" onclick="if(event.target === this) closeModalPengeluaran()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 backdrop-blur-md p-4">
        <div class="hud-panel rounded-3xl max-w-lg w-full p-6 border border-cyan-400/30">
            <div class="flex items-center justify-between pb-4 border-b border-white/10">
                <h3 class="text-lg font-extrabold text-white">Input Pengeluaran Operasional</h3>
                <button type="button" onclick="closeModalPengeluaran()" class="w-8 h-8 rounded-xl bg-white/5 text-slate-400 hover:text-white flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="formPengeluaran" action="<?= base_url('dashboard/simpan_pengeluaran') ?>" method="post" class="mt-4 space-y-4 text-sm">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">No. Nota</label>
                        <input type="text" name="no_nota" required placeholder="Contoh: INV-2026-001" class="w-full rounded-xl bg-slate-900 border border-white/15 text-white font-mono-tech px-3.5 py-2.5 focus:outline-none focus:border-cyan-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Tanggal Nota</label>
                        <input type="date" name="tanggal_nota" value="<?= date('Y-m-d') ?>" required class="w-full rounded-xl bg-slate-900 border border-white/15 text-white font-mono-tech px-3.5 py-2.5 focus:outline-none focus:border-cyan-400">
                    </div>
                </div>

                <!-- UNIT ARMADA (ketik untuk mencari) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Unit Armada</label>
                    <input type="text" id="inputArmada" list="armadaSuggestions" autocomplete="off" required placeholder="Ketik kode / tipe pesawat..." class="w-full rounded-xl bg-slate-900 border border-white/15 text-white px-3.5 py-2.5 focus:outline-none focus:border-cyan-400">
                    <input type="hidden" name="id_pesawat" id="inputArmadaId">
                    <datalist id="armadaSuggestions">
                        <?php foreach ($armadaOpts as $opt): ?>
                            <option value="<?= esc($opt['label']) ?>" data-id="<?= esc($opt['id']) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Nama Item</label>
                        <input type="text" name="nama_item" id="inputItem" list="itemSuggestions" autocomplete="off" required placeholder="Contoh: Avtur / Suku Cadang" class="w-full rounded-xl bg-slate-900 border border-white/15 text-white px-3.5 py-2.5 focus:outline-none focus:border-cyan-400">
                        <datalist id="itemSuggestions">
                            <?php foreach ($itemSug as $namaItem => $katItem): ?>
                                <option value="<?= esc($namaItem) ?>" data-kategori="<?= esc($katItem) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Kategori</label>
                        <input type="text" name="kategori" id="inputKategori" list="kategoriSuggestions" autocomplete="off" required placeholder="Contoh: Bahan Bakar / Maintenance" class="w-full rounded-xl bg-slate-900 border border-white/15 text-white px-3.5 py-2.5 focus:outline-none focus:border-cyan-400">
                        <datalist id="kategoriSuggestions">
                            <?php foreach ($kategoriSug as $kat): ?>
                                <option value="<?= esc($kat) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Jumlah (Qty)</label>
                        <input type="number" name="jumlah" value="1" min="1" required class="w-full rounded-xl bg-slate-900 border border-white/15 text-white font-mono-tech px-3.5 py-2.5 focus:outline-none focus:border-cyan-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan" required min="0" placeholder="0" class="w-full rounded-xl bg-slate-900 border border-white/15 text-white font-mono-tech px-3.5 py-2.5 focus:outline-none focus:border-cyan-400">
                    </div>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModalPengeluaran()" class="px-4 py-2.5 rounded-xl bg-white/5 text-slate-300 font-bold hover:bg-white/10">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold shadow-lg shadow-cyan-500/25">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL RINCIAN PENGELUARAN ARMADA -->
    <div id="modalDetailArmada" onclick="if(event.target === this) closeDetailArmada()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 backdrop-blur-md p-4">
        <div class="hud-panel rounded-3xl max-w-2xl w-full p-6 border border-cyan-400/30 space-y-5">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-white/10">
                <div>
                    <span id="detailBadgeKode" class="px-2.5 py-1 rounded-lg bg-cyan-500/15 border border-cyan-400/30 text-cyan-300 font-mono-tech text-xs font-bold">PK-YJS</span>
                    <h3 id="detailJudulArmada" class="text-xl font-extrabold text-white mt-2">Rincian Biaya Operasional</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Daftar item transaksi yang membentuk total pengeluaran armada ini.</p>
                </div>
                <button type="button" onclick="closeDetailArmada()" class="w-9 h-9 rounded-xl bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 flex items-center justify-center transition-colors shrink-0">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="overflow-x-auto max-h-72 rounded-2xl border border-white/10 bg-slate-950/50">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-[11px] font-mono-tech uppercase text-slate-400 bg-white/[0.03]">
                            <th class="py-3 px-4">Tanggal & Nota</th>
                            <th class="py-3 px-4">Item / Keterangan</th>
                            <th class="py-3 px-4 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody id="detailTableBody" class="divide-y divide-white/5 text-slate-200"></tbody>
                </table>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-3 border-t border-white/10">
                <div>
                    <span class="text-[11px] font-mono-tech uppercase text-slate-400 block">Total Terakumulasi</span>
                    <span id="detailTotalNominal" class="text-lg sm:text-xl font-extrabold font-mono-tech text-cyan-300">Rp 0</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="<?= base_url('pengeluaran') ?>" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-bold text-slate-200 transition-colors">
                        Kelola di Menu Pengeluaran
                    </a>
                    <button type="button" onclick="closeDetailArmada()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 text-white text-xs font-bold shadow-lg shadow-cyan-500/25">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const dataRincianArmada = <?= json_encode($detailMap) ?>;

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        }

        // Mencegah teks dari database dibaca sebagai HTML
        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[c]));
        }

        function openModalPengeluaran() {
            const modal = document.getElementById('modalPengeluaran');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeModalPengeluaran() {
            const modal = document.getElementById('modalPengeluaran');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // ===== Mode filter: Unit Armada =====
        const inputArmada = document.getElementById('inputArmada');
        const inputArmadaId = document.getElementById('inputArmadaId');

        inputArmada.addEventListener('input', () => {
            const opt = [...document.querySelectorAll('#armadaSuggestions option')]
                .find(o => o.value === inputArmada.value);
            inputArmadaId.value = opt ? opt.dataset.id : '';
            inputArmada.setCustomValidity(opt ? '' : 'Pilih unit armada dari daftar');
        });

        // ===== Mode filter: Nama Item (kategori terisi otomatis bila item sudah ada) =====
        const inputItem = document.getElementById('inputItem');
        const inputKategori = document.getElementById('inputKategori');

        inputItem.addEventListener('input', () => {
            const val = inputItem.value.trim().toLowerCase();
            const opt = [...document.querySelectorAll('#itemSuggestions option')]
                .find(o => o.value.toLowerCase() === val);
            if (opt && opt.dataset.kategori) inputKategori.value = opt.dataset.kategori;
        });

        // Pastikan unit armada valid sebelum form dikirim
        document.getElementById('formPengeluaran').addEventListener('submit', e => {
            if (!inputArmadaId.value) {
                e.preventDefault();
                inputArmada.setCustomValidity('Pilih unit armada dari daftar');
                inputArmada.reportValidity();
            }
        });

        function openDetailArmada(kode, namaPesawat, totalFallback) {
            const modal = document.getElementById('modalDetailArmada');
            const tbody = document.getElementById('detailTableBody');
            const badge = document.getElementById('detailBadgeKode');
            const judul = document.getElementById('detailJudulArmada');
            const totalEl = document.getElementById('detailTotalNominal');

            badge.textContent = kode;
            judul.textContent = namaPesawat + ' — Rincian Biaya';

            const list = Array.isArray(dataRincianArmada[kode]) ? dataRincianArmada[kode] : [];
            tbody.innerHTML = '';

            let sumList = 0;

            if (list.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="3" class="py-8 px-4 text-center text-slate-400 text-xs">
                            Belum ada rincian transaksi pengeluaran tercatat untuk armada ${escapeHtml(kode)}.
                        </td>
                    </tr>
                `;
                sumList = totalFallback || 0;
            } else {
                list.forEach(row => {
                    const nominal = Number(row.nominal ?? 0);
                    sumList += nominal;
                    const tgl = escapeHtml(row.tanggal ?? '-');
                    const item = escapeHtml(row.item ?? '-');
                    const kat = row.kategori ? `<span class="ml-2 px-2 py-0.5 rounded bg-cyan-500/10 text-cyan-300 text-[10px] font-mono-tech">${escapeHtml(row.kategori)}</span>` : '';

                    tbody.innerHTML += `
                        <tr class="hover:bg-white/[0.03] transition-colors">
                            <td class="py-3 px-4 font-mono-tech text-xs text-slate-400 whitespace-nowrap">${tgl}</td>
                            <td class="py-3 px-4 font-medium text-white">${item}${kat}</td>
                            <td class="py-3 px-4 font-mono-tech font-bold text-right text-cyan-300 whitespace-nowrap">${formatRupiah(nominal)}</td>
                        </tr>
                    `;
                });
            }

            const totalTampil = sumList > 0 ? sumList : (totalFallback || 0);
            totalEl.textContent = formatRupiah(totalTampil);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDetailArmada() {
            const modal = document.getElementById('modalDetailArmada');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDetailArmada();
                closeModalPengeluaran();
            }
        });

        // Animated Count-Up Numbers
        document.querySelectorAll('.count-up').forEach(el => {
            const target = parseFloat(el.getAttribute('data-target')) || 0;
            const duration = 1200;
            const startTime = performance.now();

            function updateCount(now) {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easeOut = 1 - Math.pow(1 - progress, 3);
                const current = Math.floor(target * easeOut);
                el.textContent = current.toLocaleString('id-ID');
                if (progress < 1) requestAnimationFrame(updateCount);
                else el.textContent = target.toLocaleString('id-ID');
            }
            requestAnimationFrame(updateCount);
        });

        // Glowing Telemetry Line Chart
        const trenCtx = document.getElementById('trenChart').getContext('2d');
        const neonGradient = trenCtx.createLinearGradient(0, 0, 0, 320);
        neonGradient.addColorStop(0, 'rgba(56, 189, 248, 0.38)');
        neonGradient.addColorStop(0.6, 'rgba(59, 130, 246, 0.10)');
        neonGradient.addColorStop(1, 'rgba(3, 7, 18, 0)');

        new Chart(trenCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Pengeluaran',
                    data: <?= json_encode($chartBulanan ?? [0, 0, 0, 0, 0, 0, 0, 0, 0, 7500000, 4000000, 0]) ?>,
                    borderColor: '#38bdf8',
                    backgroundColor: neonGradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.42,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#0f172a',
                    pointBorderColor: '#38bdf8',
                    pointBorderWidth: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1600,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        borderColor: 'rgba(56, 189, 248, 0.4)',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 12,
                        titleColor: '#38bdf8',
                        bodyColor: '#f8fafc',
                        callbacks: {
                            label: (ctx) => ' Rp ' + Number(ctx.raw || 0).toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148, 163, 184, 0.08)' },
                        ticks: {
                            color: '#94a3b8',
                            font: { family: 'JetBrains Mono', size: 11 },
                            callback: (val) => 'Rp ' + (val / 1000000) + ' Jt'
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#94a3b8',
                            font: { family: 'JetBrains Mono', size: 11 }
                        }
                    }
                }
            }
        });

        // Glowing Doughnut Chart
        const proporsiCtx = document.getElementById('proporsiChart').getContext('2d');
        const chartArmadaValues = <?= json_encode(array_map(fn($a) => (float)$a['total'], $armadaCards)) ?>;
        const chartArmadaLabels = <?= json_encode(array_map(fn($a) => $a['kode'], $armadaCards)) ?>;
        const totalArmadaChart = chartArmadaValues.reduce((acc, v) => acc + v, 0);

        new Chart(proporsiCtx, {
            type: 'doughnut',
            data: {
                labels: chartArmadaLabels,
                datasets: [{
                    data: totalArmadaChart > 0 ? chartArmadaValues : [1, 0, 0],
                    backgroundColor: ['#38bdf8', '#3b82f6', '#818cf8'],
                    borderColor: '#0b1120',
                    borderWidth: 4,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '74%',
                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 1500
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        borderColor: 'rgba(56, 189, 248, 0.4)',
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: {
                            label: (ctx) => ' ' + ctx.label + ': Rp ' + Number(ctx.raw || 0).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
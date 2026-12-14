<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Armada Pesawat - YAJASI Aerospace Command</title>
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
            content: ""; position: absolute; top: 0; left: 0; width: 50%; height: 2px;
            background: linear-gradient(90deg, transparent, #38bdf8, #818cf8, transparent);
            animation: scanLine 3.5s ease-in-out infinite;
        }
        .hud-panel {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.8), rgba(9, 14, 28, 0.94));
            backdrop-filter: blur(18px);
            border: 1px solid rgba(56, 189, 248, 0.16);
            box-shadow: 0 20px 50px -20px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }
        .hud-panel:hover {
            border-color: rgba(56, 189, 248, 0.45);
            box-shadow: 0 24px 60px -18px rgba(14, 165, 233, 0.25);
        }
    </style>
</head>
<body class="aero-grid min-h-screen relative overflow-x-hidden selection:bg-cyan-500 selection:text-slate-950">

    <?php $armadaList = $rekapPesawat ?? $pesawatList ?? $pesawat ?? []; ?>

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
                        <a href="<?= base_url('pengeluaran') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-400 hover:text-white hover:bg-white/5 border border-transparent hover:border-white/10 transition-all">
                            <i class="fa-solid fa-file-invoice-dollar w-4 text-center text-cyan-400"></i>
                            <span>Pengeluaran</span>
                        </a>
                        <a href="<?= base_url('pesawat') ?>" class="flex items-center justify-between px-4 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600/90 to-cyan-600/90 text-white shadow-[0_0_25px_rgba(14,165,233,0.35)] border border-cyan-300/30">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-plane-up w-4 text-center"></i>
                                <span>Armada Pesawat</span>
                            </span>
                            <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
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
        <main class="flex-1 p-5 sm:p-8 lg:p-10 max-w-[1600px] mx-auto w-full space-y-8">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-400/25 text-cyan-300 text-[11px] font-mono-tech mb-2">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                        <span>FLEET REGISTRY &amp; TELEMETRY</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-100 to-cyan-200 bg-clip-text text-transparent">
                        Armada Pesawat YAJASI
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">Kelola data seluruh unit pesawat operasional penerbangan[cite: 22].</p>
                </div>

                <button type="button" onclick="openModalPesawat()" class="group inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-cyan-500 via-blue-600 to-indigo-600 text-white font-bold text-sm shadow-[0_0_30px_rgba(14,165,233,0.4)] hover:shadow-[0_0_40px_rgba(14,165,233,0.65)] hover:-translate-y-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-plus transition-transform duration-300 group-hover:rotate-90"></i>
                    <span>Tambah Pesawat</span>
                </button>
            </div>

            <!-- GRID ARMADA -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php if (!empty($armadaList)): ?>
                    <?php foreach ($armadaList as $unit): ?>
                        <?php
                            $idUnit = $unit['id_pesawat'] ?? $unit['id'] ?? '';
                            $kodeUnit = $unit['kode_registrasi'] ?? '-';
                            $tipeUnit = $unit['tipe_pesawat'] ?? '-';
                            $totalNota = (int)($unit['total_nota'] ?? $unit['total_transaksi'] ?? 0);
                            $totalBiaya = (float)($unit['total_pengeluaran'] ?? 0);
                        ?>
                        <div class="hud-panel scan-effect relative rounded-3xl p-6 overflow-hidden transition-all duration-300 hover:-translate-y-1.5 group flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="px-3 py-1 rounded-lg bg-cyan-500/15 border border-cyan-400/30 text-cyan-300 font-mono-tech text-xs font-bold">
                                        <?= esc($kodeUnit) ?>
                                    </span>
                                    <div class="w-11 h-11 rounded-2xl bg-cyan-500/10 border border-cyan-400/20 text-cyan-300 flex items-center justify-center group-hover:scale-110 group-hover:rotate-12 transition-transform duration-300">
                                        <i class="fa-solid fa-plane"></i>
                                    </div>
                                </div>

                                <h3 class="text-lg font-bold text-white mt-4"><?= esc($tipeUnit) ?></h3>

                                <div class="mt-5 space-y-2.5 text-xs border-t border-white/10 pt-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-400">Total Transaksi:</span>
                                        <span class="font-mono-tech font-bold text-white"><?= $totalNota ?> Nota</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-400">Total Pengeluaran:</span>
                                        <span class="font-mono-tech text-sm font-extrabold text-cyan-300">
                                            Rp <span class="count-up" data-target="<?= $totalBiaya ?>">0</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-4 border-t border-white/10 flex justify-end">
                                <?php if ($idUnit !== ''): ?>
                                    <a href="<?= base_url('pesawat/hapus/' . $idUnit) ?>"
                                       onclick="return confirm('Hapus armada <?= esc($kodeUnit, 'js') ?>?')"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs font-bold transition-colors">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Hapus Armada</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </main>
    </div>

    <!-- MODAL TAMBAH PESAWAT -->
    <div id="modalPesawat" onclick="if(event.target === this) closeModalPesawat()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 backdrop-blur-md p-4">
        <div class="hud-panel rounded-3xl max-w-md w-full p-6 border border-cyan-400/30">
            <div class="flex items-center justify-between pb-4 border-b border-white/10">
                <h3 class="text-lg font-extrabold text-white">Tambah Unit Armada</h3>
                <button type="button" onclick="closeModalPesawat()" class="w-8 h-8 rounded-xl bg-white/5 text-slate-400 hover:text-white flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?= base_url('pesawat/simpan') ?>" method="post" class="mt-4 space-y-4 text-sm">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Kode Registrasi</label>
                    <input type="text" name="kode_registrasi" required placeholder="Contoh: PK-YJV" class="w-full rounded-xl bg-slate-900 border border-white/15 text-white font-mono-tech px-3.5 py-2.5 focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Tipe Pesawat</label>
                    <input type="text" name="tipe_pesawat" required placeholder="Contoh: Pilatus PC-6 Porter" class="w-full rounded-xl bg-slate-900 border border-white/15 text-white px-3.5 py-2.5 focus:outline-none focus:border-cyan-400">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModalPesawat()" class="px-4 py-2.5 rounded-xl bg-white/5 text-slate-300 font-bold hover:bg-white/10">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold shadow-lg shadow-cyan-500/25">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModalPesawat() {
            const m = document.getElementById('modalPesawat');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function closeModalPesawat() {
            const m = document.getElementById('modalPesawat');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
        document.querySelectorAll('.count-up').forEach(el => {
            const target = parseFloat(el.getAttribute('data-target')) || 0;
            const duration = 1100;
            const start = performance.now();
            function tick(now) {
                const p = Math.min((now - start) / duration, 1);
                const ease = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.floor(target * ease).toLocaleString('id-ID');
                if (p < 1) requestAnimationFrame(tick);
                else el.textContent = target.toLocaleString('id-ID');
            }
            requestAnimationFrame(tick);
        });
    </script>
</body>
</html>
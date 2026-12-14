<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staf - YAJASI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #0b1f44; background: #eef5fc; }
        .display { font-family: 'Bricolage Grotesque', sans-serif; letter-spacing: -.035em; }
        :focus-visible { outline: 3px solid #ff6b1a; outline-offset: 3px; }
        @keyframes rise { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: none; } }
        .in { opacity: 0; animation: rise .8s cubic-bezier(.2,.8,.2,1) forwards; }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } .in { opacity: 1; } }
    </style>
</head>
<body class="min-h-screen grid lg:grid-cols-2 antialiased selection:bg-[#ff6b1a] selection:text-white">

    <!-- Panel kiri -->
    <aside class="relative hidden lg:flex flex-col justify-between bg-[#0b1f44] text-white p-12 overflow-hidden">
        <svg class="absolute -right-32 top-1/4 w-[720px] max-w-none" viewBox="0 0 800 800" aria-hidden="true">
            <defs><filter id="w" x="-20%" y="-20%" width="140%" height="140%"><feTurbulence type="fractalNoise" baseFrequency=".006" numOctaves="2" seed="7" result="n"/><feDisplacementMap in="SourceGraphic" in2="n" scale="90"/></filter></defs>
            <g filter="url(#w)" fill="none" stroke="#2c4a86" stroke-width="1.3">
                <ellipse cx="400" cy="400" rx="50" ry="36"/><ellipse cx="400" cy="400" rx="100" ry="72"/><ellipse cx="400" cy="400" rx="150" ry="108"/><ellipse cx="400" cy="400" rx="200" ry="144"/><ellipse cx="400" cy="400" rx="250" ry="180"/><ellipse cx="400" cy="400" rx="300" ry="216"/><ellipse cx="400" cy="400" rx="350" ry="252"/>
            </g>
        </svg>
        <a href="<?= base_url('/') ?>" class="relative inline-flex items-center gap-3 w-fit">
            <span class="bg-white rounded-xl p-2"><img src="<?= base_url('assets/logo-yajasi.png') ?>" alt="Logo YAJASI" class="h-9 w-auto object-contain"></span>
            <span class="display font-extrabold text-xl">YAJASI</span>
        </a>
        <div class="relative">
            <h1 class="display text-6xl font-extrabold leading-[.95]">Reaching<br>the Unreached.</h1>
            <p class="mt-5 text-sky-100/80 max-w-sm">Portal operasi dan logistik aviasi untuk staf YAJASI.</p>
        </div>
        <p class="relative text-sm text-sky-200/70">Sharing hope from the skies</p>
    </aside>

    <!-- Form -->
    <main class="flex items-center justify-center p-6 sm:p-10">
        <div class="in w-full max-w-sm">
            <div class="lg:hidden mb-8 flex items-center gap-3">
                <img src="<?= base_url('assets/logo-yajasi.png') ?>" alt="Logo YAJASI" class="h-10 w-auto object-contain">
                <span class="display font-extrabold text-xl">YAJASI</span>
            </div>

            <h2 class="display text-4xl font-extrabold leading-tight">Masuk sebagai staf</h2>
            <p class="mt-2 text-slate-600">Kelola catatan pengeluaran dan armada penerbangan.</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="mt-6 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/login_process') ?>" method="POST" class="mt-8 space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label for="username" class="block text-sm font-bold mb-1.5">Username atau email</label>
                    <input id="username" type="text" name="username" value="<?= old('username') ?>" placeholder="staf@yajasi.or.id" required autocomplete="username"
                           class="w-full px-4 py-3 rounded-xl bg-white border border-[#c3d9ef] focus:outline-none focus:border-[#1747e8] focus:ring-2 focus:ring-[#1747e8]/25 text-sm transition">
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold mb-1.5">Kata sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" placeholder="••••••••" required autocomplete="current-password"
                               class="w-full pl-4 pr-20 py-3 rounded-xl bg-white border border-[#c3d9ef] focus:outline-none focus:border-[#1747e8] focus:ring-2 focus:ring-[#1747e8]/25 text-sm transition">
                        <button type="button" id="togglePw" class="absolute inset-y-0 right-3 px-2 text-xs font-bold text-[#1747e8] hover:text-[#0b1f44]">Tampilkan</button>
                    </div>
                </div>

                <button type="submit" class="w-full h-12 rounded-full bg-[#1747e8] hover:bg-[#0b1f44] text-white font-bold transition cursor-pointer">
                    Masuk ke dashboard
                </button>
            </form>

            <a href="<?= base_url('/') ?>" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-[#1747e8] transition">
                <span aria-hidden="true">←</span> Kembali ke beranda
            </a>
        </div>
    </main>

    <script>
        const pw = document.getElementById('password'), tg = document.getElementById('togglePw');
        tg.addEventListener('click', () => {
            const show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            tg.textContent = show ? 'Sembunyikan' : 'Tampilkan';
        });
    </script>
</body>
</html>
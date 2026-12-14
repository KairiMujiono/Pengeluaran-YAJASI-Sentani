<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>YAJASI - Yayasan Jasa Aviasi Indonesia</title>
<meta name="description" content="Reaching the Unreached. Layanan penerbangan yang aman, andal, dan profesional ke pedalaman Papua.">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<style>
:root{--ink:#0b1f44;--blue:#1747e8;--paper:#eef5fc;--line:#c3d9ef;--signal:#ff6b1a}
body{font-family:'Plus Jakarta Sans',sans-serif;color:var(--ink);background:var(--paper)}
.display{font-family:'Bricolage Grotesque',sans-serif;letter-spacing:-.035em}
.mono{font-family:'JetBrains Mono',monospace}
section[id]{scroll-margin-top:72px}
:focus-visible{outline:3px solid var(--signal);outline-offset:3px}
@keyframes rise{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}
.in{opacity:0;animation:rise .85s cubic-bezier(.2,.8,.2,1) forwards}
.d1{animation-delay:.05s}.d2{animation-delay:.18s}.d3{animation-delay:.32s}.d4{animation-delay:.46s}
@keyframes draw{to{stroke-dashoffset:0}}
.route{stroke-dasharray:1600;stroke-dashoffset:1600;animation:draw 3s .5s ease-out forwards}
.reveal{opacity:0;transform:translateY(16px);transition:opacity .7s,transform .7s cubic-bezier(.2,.8,.2,1)}
.reveal.on{opacity:1;transform:none}
.svc-panel{display:grid;grid-template-rows:0fr;visibility:hidden;transition:grid-template-rows .45s cubic-bezier(.2,.8,.2,1),visibility 0s .45s}
.svc.open .svc-panel{grid-template-rows:1fr;visibility:visible;transition:grid-template-rows .45s cubic-bezier(.2,.8,.2,1),visibility 0s}
.svc-panel>div{min-height:0;overflow:hidden}
.svc-title{transition:color .25s}
.svc-btn:hover .svc-title,.svc.open .svc-title{color:var(--blue)}
.svc-ico{transition:transform .35s,background .25s,border-color .25s,color .25s}
.svc-btn:hover .svc-ico{border-color:var(--blue);color:var(--blue)}
.svc.open .svc-ico{transform:rotate(45deg);background:var(--signal);border-color:var(--signal);color:#fff}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.in,.reveal{opacity:1;transform:none}.route{stroke-dashoffset:0}}
</style>
</head>
<body class="antialiased overflow-x-hidden selection:bg-[#ff6b1a] selection:text-white">

<!-- NAVBAR -->
<header class="fixed top-0 inset-x-0 z-50 bg-[#eef5fc]/85 backdrop-blur-md border-b border-[#c3d9ef]">
  <div class="max-w-6xl mx-auto h-16 px-5 flex items-center justify-between">
    <a href="#beranda" class="flex items-center gap-3">
      <img src="<?= base_url('assets/logo-yajasi.png') ?>" alt="Logo YAJASI" class="h-9 w-auto object-contain">
      <span class="hidden sm:block leading-tight">
        <span class="display block font-extrabold text-lg">YAJASI</span>
        <span class="block text-[11px] text-slate-500">Yayasan Jasa Aviasi Indonesia</span>
      </span>
    </a>
    <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
      <a href="#tentang" class="hover:text-[#1747e8] transition">Tentang kami</a>
      <a href="#layanan" class="hover:text-[#1747e8] transition">Layanan</a>
      <a href="#armada" class="hover:text-[#1747e8] transition">Armada</a>
      <a href="#kontak" class="hover:text-[#1747e8] transition">Kontak</a>
    </nav>
    <a href="<?= base_url('auth/login') ?>" class="inline-flex items-center gap-2 h-10 px-5 rounded-full bg-[#0b1f44] hover:bg-[#1747e8] text-white text-sm font-bold transition">
      <i class="fa-solid fa-right-to-bracket text-xs"></i> Login staf
    </a>
  </div>
</header>

<!-- HERO -->
<section id="beranda" class="relative pt-32 pb-24 lg:pt-40 lg:pb-28 overflow-hidden">
  <!-- Garis kontur topografi -->
  <svg class="absolute -right-40 -top-24 w-[900px] max-w-none opacity-80 pointer-events-none" viewBox="0 0 800 800" aria-hidden="true">
    <defs><filter id="w" x="-20%" y="-20%" width="140%" height="140%"><feTurbulence type="fractalNoise" baseFrequency=".006" numOctaves="2" seed="7" result="n"/><feDisplacementMap in="SourceGraphic" in2="n" scale="90"/></filter></defs>
    <g filter="url(#w)" fill="none" stroke="#a9c9ea" stroke-width="1.3">
      <ellipse cx="460" cy="380" rx="50" ry="36"/><ellipse cx="460" cy="380" rx="100" ry="72"/><ellipse cx="460" cy="380" rx="150" ry="108"/><ellipse cx="460" cy="380" rx="200" ry="144"/><ellipse cx="460" cy="380" rx="250" ry="180"/><ellipse cx="460" cy="380" rx="300" ry="216"/><ellipse cx="460" cy="380" rx="350" ry="252"/><ellipse cx="460" cy="380" rx="400" ry="288"/>
    </g>
  </svg>
  <!-- Jalur terbang -->
  <svg class="absolute inset-0 w-full h-full pointer-events-none hidden lg:block" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <path class="route" d="M120 740 C 520 770, 900 720, 1010 480 S 1260 230, 1330 120" fill="none" stroke="#ff6b1a" stroke-width="2" stroke-dasharray="1600" stroke-linecap="round"/>
    <circle cx="120" cy="740" r="6" fill="#ff6b1a"/>
    <text x="138" y="722" class="mono" font-size="13" fill="#0b1f44">SENTANI · WAJJ</text>
  </svg>

  <div class="relative max-w-6xl mx-auto px-5 grid lg:grid-cols-12 gap-14 items-center">
    <div class="lg:col-span-7">
      <p class="in d1 inline-flex items-center gap-2 text-sm font-semibold text-slate-600">
        <i class="fa-solid fa-plane text-[#ff6b1a]"></i> Sharing hope from the skies
      </p>
      <h1 class="in d2 display mt-5 text-6xl sm:text-7xl lg:text-[6.4rem] font-extrabold leading-[.92]">
        Reaching<br>the Unreached.
      </h1>
      <p class="in d3 mt-8 text-lg text-slate-600 leading-relaxed max-w-lg">
        Layanan penerbangan yang aman, andal, dan profesional ke pedalaman Papua. Kami mendarat di landasan pendek dan terpencil, tempat transportasi lain tidak sampai.
      </p>
      <div class="in d4 mt-9 flex flex-wrap gap-3">
        <a href="#armada" class="inline-flex items-center gap-3 h-14 pl-7 pr-3 rounded-full bg-[#1747e8] hover:bg-[#0b1f44] text-white font-bold transition">
          Lihat armada
          <span class="w-9 h-9 rounded-full bg-white text-[#1747e8] flex items-center justify-center"><i class="fa-solid fa-arrow-right text-sm"></i></span>
        </a>
        <a href="#tentang" class="inline-flex items-center h-14 px-7 rounded-full border-2 border-[#0b1f44] font-bold hover:bg-[#0b1f44] hover:text-white transition">Tentang kami</a>
      </div>
    </div>

    <div class="in d3 lg:col-span-5">
      <div class="relative max-w-sm mx-auto lg:max-w-none">
        <div class="absolute inset-0 translate-x-3 translate-y-3 rounded-[28px] border-2 border-[#0b1f44]"></div>
        <div class="relative rounded-[28px] overflow-hidden bg-[#0b1f44] aspect-[4/5]">
          <video id="pesawatVideo" autoplay loop muted playsinline class="w-full h-full object-cover">
            <source src="<?= base_url('assets/pesawat.mp4') ?>" type="video/mp4">
          </video>
          <div class="absolute inset-0 bg-gradient-to-t from-[#0b1f44]/90 via-transparent to-transparent pointer-events-none"></div>
          <button type="button" onclick="toggleMuteVideo()" aria-label="Aktifkan atau matikan suara" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-[#0b1f44] flex items-center justify-center text-sm">
            <i id="iconMute" class="fa-solid fa-volume-xmark"></i>
          </button>
          <div class="absolute bottom-6 inset-x-6 text-white">
            <h2 class="display text-2xl font-bold">DHC-6 Twin Otter</h2>
            <p class="text-sm text-sky-100/90">Operasional penerbangan pedalaman Papua</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATUS OPERASI -->
<div class="bg-[#0b1f44] text-white">
  <div class="max-w-6xl mx-auto px-5 py-6 grid grid-cols-2 lg:grid-cols-4 gap-y-5 gap-x-8 text-sm">
    <div><div class="mono text-xs text-sky-300/80">Pangkalan</div><div class="mt-1 font-semibold">Hangar YAJASI, Bandara Sentani</div></div>
    <div><div class="mono text-xs text-sky-300/80">Senin – Jumat</div><div class="mt-1 font-semibold">06.00 – 16.00</div></div>
    <div><div class="mono text-xs text-sky-300/80">Sabtu</div><div class="mt-1 font-semibold">Hanya penerbangan darurat</div></div>
    <div><div class="mono text-xs text-sky-300/80">Minggu</div><div class="mt-1 font-semibold">Tidak beroperasi</div></div>
  </div>
</div>

<!-- TENTANG -->
<section id="tentang" class="py-24 lg:py-32">
  <div class="max-w-6xl mx-auto px-5 grid lg:grid-cols-12 gap-14">
    <div class="reveal lg:col-span-6">
      <h2 class="display text-4xl sm:text-5xl font-extrabold leading-[1.02]">Terbang aman agar setiap misi sampai.</h2>
      <p class="mt-6 text-lg text-slate-600 leading-relaxed">
        YAJASI (Yayasan Jasa Aviasi Indonesia) menyediakan layanan penerbangan untuk menjangkau wilayah terpencil Papua. Dengan armada STOL dan perencanaan penerbangan yang disiplin, logistik, tenaga medis, dan tim lapangan tiba tepat waktu.
      </p>
      <p class="mt-5 text-lg leading-relaxed">
        <strong>Misi kami:</strong> mendukung gerakan penerjemahan Alkitab dengan transportasi udara yang aman, efektif, dan efisien.
      </p>
      <blockquote class="mt-10 pl-5 border-l-4 border-[#ff6b1a]">
        <p class="display text-2xl font-bold leading-snug">“Orang bijak melihat bahaya dan menghindarinya.”</p>
        <footer class="mt-2 text-sm text-slate-500">Amsal 27:12 · landasan filosofi keselamatan YAJASI</footer>
      </blockquote>
    </div>

    <div class="reveal lg:col-span-6">
      <h3 class="display text-2xl font-extrabold">Empat nilai kerja kami: TAAT</h3>
      <ul class="mt-6 divide-y divide-[#c3d9ef] border-y border-[#c3d9ef]">
        <li class="flex gap-6 py-5 items-start"><span class="display text-6xl font-extrabold leading-none text-[#1747e8] w-12 shrink-0">T</span><p class="pt-1 text-slate-600"><strong class="text-[#0b1f44]">Tunduk</strong> pada perintah Allah, peraturan pemerintah, dan peraturan operasi YAJASI.</p></li>
        <li class="flex gap-6 py-5 items-start"><span class="display text-6xl font-extrabold leading-none text-[#1747e8] w-12 shrink-0">A</span><p class="pt-1 text-slate-600"><strong class="text-[#0b1f44]">Agar</strong> tercipta keselamatan operasi dan keharmonisan tim kerja.</p></li>
        <li class="flex gap-6 py-5 items-start"><span class="display text-6xl font-extrabold leading-none text-[#1747e8] w-12 shrink-0">A</span><p class="pt-1 text-slate-600"><strong class="text-[#0b1f44]">Antisipatif</strong> terhadap perubahan demi layanan yang bermutu.</p></li>
        <li class="flex gap-6 py-5 items-start"><span class="display text-6xl font-extrabold leading-none text-[#1747e8] w-12 shrink-0">T</span><p class="pt-1 text-slate-600"><strong class="text-[#0b1f44]">Transparan</strong>, jujur, dan terbuka.</p></li>
      </ul>
    </div>
  </div>
</section>

<!-- LAYANAN -->
<section id="layanan" class="py-24 lg:py-32 bg-white">
  <div class="max-w-6xl mx-auto px-5 grid lg:grid-cols-12 gap-14">
    <div class="reveal lg:col-span-4 lg:sticky lg:top-28 self-start">
      <h2 class="display text-4xl sm:text-5xl font-extrabold leading-[1.02]">Dukungan udara untuk setiap misi.</h2>
      <p class="mt-5 text-lg text-slate-600">Penerbangan untuk logistik, kemanusiaan, dan mobilitas lapangan di wilayah yang sulit dijangkau.</p>
    </div>
    <div class="reveal lg:col-span-8 border-t border-[#c3d9ef]">
      <?php
      $layanan = [
        ['fa-boxes-packing', 'Logistik & kargo', 'Distribusi kebutuhan pokok, perlengkapan teknis, dan kargo vital ke pos-pos pedalaman.',
          'Kami mengangkut kebutuhan yang sulit dijangkau lewat jalur darat ke pos-pos pedalaman, dengan perencanaan muatan dan rute yang disesuaikan dengan kemampuan pesawat dan panjang landasan tujuan.',
          ['Kebutuhan pokok untuk pos terpencil', 'Perlengkapan dan suku cadang teknis', 'Kargo vital dan barang mendesak', 'Perencanaan muatan sesuai landasan tujuan']],
        ['fa-heart-pulse', 'Misi kemanusiaan', 'Akses kesehatan, bantuan darurat, dan pelayanan sosial bagi masyarakat terpencil.',
          'Penerbangan untuk membuka akses kesehatan dan bantuan bagi masyarakat terpencil, termasuk situasi yang membutuhkan respons cepat.',
          ['Distribusi bantuan darurat', 'Pengangkutan tenaga dan perlengkapan kesehatan', 'Dukungan pelayanan sosial di kampung terpencil', 'Penerbangan darurat pada hari Sabtu']],
        ['fa-users-gear', 'Mobilitas tim lapangan', 'Transportasi kru, teknisi, dan relawan ke titik tugas secara efisien.',
          'Mengantar dan menjemput kru, teknisi, dan relawan ke titik tugas dengan jadwal yang terkoordinasi, sehingga perjalanan ke lokasi terpencil lebih singkat dan terencana.',
          ['Pengantaran dan penjemputan tim', 'Mobilisasi teknisi dan relawan', 'Jadwal terkoordinasi dengan tim operasi', 'Rute ke landasan pendek (STOL)']],
        ['fa-route', 'Charter & rute khusus', 'Penjadwalan penerbangan terkoordinasi sesuai kebutuhan misi dan kondisi rute.',
          'Penerbangan khusus di luar jadwal rutin, dirancang sesuai kebutuhan misi, kondisi cuaca, dan karakter landasan di rute tujuan.',
          ['Permintaan rute sesuai misi', 'Penjadwalan pada jam operasi', 'Penilaian kondisi rute dan cuaca', 'Pemilihan pesawat sesuai muatan']],
      ];
      foreach ($layanan as $i => $l): $buka = ($i === 0); ?>
      <div class="svc border-b border-[#c3d9ef]<?= $buka ? ' open' : '' ?>" data-svc>
        <button type="button" id="svc-btn-<?= $i ?>" aria-expanded="<?= $buka ? 'true' : 'false' ?>" aria-controls="svc-<?= $i ?>"
                class="svc-btn w-full flex items-center gap-5 py-7 pr-1 text-left cursor-pointer">
          <span class="shrink-0 w-14 h-14 rounded-2xl bg-[#eef5fc] text-[#1747e8] flex items-center justify-center text-xl"><i class="fa-solid <?= $l[0] ?>"></i></span>
          <span class="flex-1">
            <span class="svc-title display block text-2xl font-bold"><?= $l[1] ?></span>
            <span class="block mt-1 text-slate-600"><?= $l[2] ?></span>
          </span>
          <span class="svc-ico shrink-0 w-10 h-10 rounded-full border border-[#c3d9ef] text-slate-500 flex items-center justify-center"><i class="fa-solid fa-plus text-sm"></i></span>
        </button>
        <div id="svc-<?= $i ?>" role="region" aria-labelledby="svc-btn-<?= $i ?>" class="svc-panel">
          <div>
            <div class="pb-9 sm:pl-[76px] pr-1 grid sm:grid-cols-2 gap-8">
              <div>
                <p class="text-slate-600 leading-relaxed"><?= $l[3] ?></p>
                <a href="#kontak" class="mt-6 inline-flex items-center gap-2 h-11 px-5 rounded-full bg-[#0b1f44] hover:bg-[#1747e8] text-white text-sm font-bold transition">
                  Ajukan kebutuhan <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
                <p class="mono mt-4 text-xs text-slate-500">Jam operasi: Senin – Jumat, 06.00 – 16.00</p>
              </div>
              <div>
                <p class="text-sm font-bold">Cakupan layanan</p>
                <ul class="mt-3 space-y-3">
                  <?php foreach ($l[4] as $poin): ?>
                  <li class="flex gap-3 text-slate-700"><i class="fa-solid fa-circle-check mt-1 text-[#ff6b1a]"></i><span><?= $poin ?></span></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ARMADA -->
<section id="armada" class="py-24 lg:py-32">
  <div class="max-w-6xl mx-auto px-5">
    <div class="reveal flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div class="max-w-xl">
        <h2 class="display text-4xl sm:text-5xl font-extrabold leading-[1.02]">Armada yang siap mendarat di STOL.</h2>
        <p class="mt-4 text-lg text-slate-600">Tiga pesawat andal untuk landasan pacu pendek, sempit, dan berkontur menantang.</p>
      </div>
      <a href="<?= base_url('auth/login') ?>" class="inline-flex items-center gap-2 h-12 px-6 rounded-full border-2 border-[#0b1f44] font-bold text-sm hover:bg-[#0b1f44] hover:text-white transition shrink-0">
        Kelola data armada (staf) <i class="fa-solid fa-arrow-right text-xs"></i>
      </a>
    </div>

    <div class="reveal mt-14 grid md:grid-cols-3 gap-8">
      <?php
      $armada = [
        ['PK-YJT', 'DHC-6 Twin Otter', 'Pesawat bermesin ganda STOL serbaguna untuk kargo, penumpang, dan rute pegunungan.', 'dhc.jpg'],
        ['PK-YJS', 'Pilatus PC-6 Porter', 'Tangguh untuk landasan pacu pendek dan sempit di wilayah terpencil.', 'pilatus.jpg'],
        ['PK-YJU', 'Cessna 208 Caravan', 'Kapasitas muatan efisien untuk logistik dan mobilitas operasional harian.', 'cessna.jpg'],
      ];
      foreach ($armada as $a): ?>
      <figure class="group">
        <div class="relative aspect-[4/5] rounded-3xl overflow-hidden bg-[#0b1f44]">
          <img src="<?= base_url('assets/' . $a[3]) ?>" alt="<?= $a[1] ?>" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
          <span class="mono absolute top-4 left-4 px-3 py-1 rounded-full bg-[#ff6b1a] text-white text-xs"><?= $a[0] ?></span>
        </div>
        <figcaption class="mt-5">
          <h3 class="display text-2xl font-bold"><?= $a[1] ?></h3>
          <p class="mt-1 text-slate-600"><?= $a[2] ?></p>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- KONTAK / CTA -->
<section id="kontak" class="px-5 pb-20">
  <div class="reveal max-w-6xl mx-auto rounded-[36px] bg-[#0b1f44] text-white px-8 py-14 sm:px-14 grid lg:grid-cols-2 gap-12 relative overflow-hidden">
    <img src="<?= base_url('assets/dhc.jpg') ?>" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover opacity-15 mix-blend-luminosity">
    <div class="relative">
      <h2 class="display text-4xl sm:text-5xl font-extrabold leading-[1.02]">Siap mengoordinasikan misi berikutnya?</h2>
      <p class="mt-4 text-sky-100/80 text-lg">Masuk ke portal untuk mengelola data armada dan catatan pengeluaran operasional.</p>
      <a href="<?= base_url('auth/login') ?>" class="mt-8 inline-flex items-center gap-3 h-14 pl-7 pr-3 rounded-full bg-white text-[#0b1f44] font-bold hover:bg-[#ff6b1a] hover:text-white transition">
        Login staf
        <span class="w-9 h-9 rounded-full bg-[#0b1f44] text-white flex items-center justify-center"><i class="fa-solid fa-arrow-right text-sm"></i></span>
      </a>
    </div>
    <ul class="relative space-y-5 text-sky-100/90 self-center">
      <li class="flex gap-4"><i class="fa-solid fa-location-dot mt-1 text-[#ff6b1a] w-4"></i><span>YAJASI Hangar, Jl. Bandara Sentani,<br>Kabupaten Jayapura, Papua, Indonesia</span></li>
      <li class="flex gap-4"><i class="fa-solid fa-phone mt-1 text-[#ff6b1a] w-4"></i><a href="tel:+62967591094" class="hover:text-white">+62 967 591094</a></li>
      <li class="flex gap-4"><i class="fa-solid fa-envelope mt-1 text-[#ff6b1a] w-4"></i><a href="mailto:information@yajasi.org" class="hover:text-white">information@yajasi.org</a></li>
    </ul>
  </div>
</section>

<footer class="border-t border-[#c3d9ef] py-8">
  <div class="max-w-6xl mx-auto px-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-sm text-slate-500">
    <div><strong class="text-[#0b1f44]">Universitas Sepuluh Nopember</strong> – 202511063</div>
    <div>By Titus Trimulyo Mujiono</div>
  </div>
</footer>

<script>
function toggleMuteVideo(){
  const v=document.getElementById('pesawatVideo'),i=document.getElementById('iconMute');
  if(!v||!i)return;
  v.muted=!v.muted;
  i.className=v.muted?'fa-solid fa-volume-xmark':'fa-solid fa-volume-high';
  if(!v.muted)v.play().catch(()=>{});
}
document.querySelectorAll('[data-svc]').forEach(row=>{
  const btn=row.querySelector('.svc-btn');
  btn.addEventListener('click',()=>{
    const willOpen=!row.classList.contains('open');
    document.querySelectorAll('[data-svc].open').forEach(r=>{r.classList.remove('open');r.querySelector('.svc-btn').setAttribute('aria-expanded','false')});
    if(willOpen){row.classList.add('open');btn.setAttribute('aria-expanded','true')}
  });
});
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('on');io.unobserve(e.target)}}),{threshold:.12});
document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
</script>
</body>
</html>
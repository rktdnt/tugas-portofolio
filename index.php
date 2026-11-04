<?php
require_once __DIR__ . '/database.php';

// Tangani pengiriman formulir kontak jika ada
$feedback = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action_contact'])) {
    $feedback = simpanPesanKontak($_POST);
}

// Ambil seluruh data dari basis data Supabase
$pribadi = getDataPribadi();
$portofolio = getPortofolio();
$featured = getPortofolio(true);
$pendidikan = getPendidikan();
$spesialisasi = getSkill('spesialisasi');
$metodologi = getSkill('metodologi');
$pengalaman = getPengalaman();

// Helper badges & paragraf
$badges = is_array($pribadi['badges']) ? $pribadi['badges'] : array_filter(array_map('trim', explode(',', $pribadi['badges'] ?? '')));
$bio_paragraphs = is_array($pribadi['bio_lengkap']) ? $pribadi['bio_lengkap'] : array_filter(array_map('trim', explode("\n", $pribadi['bio_lengkap'] ?? '')));
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pribadi['nama']) ?> &mdash; Portofolio Software Engineer</title>
  <meta name="description" content="Portofolio resmi <?= htmlspecialchars($pribadi['nama']) ?> - <?= htmlspecialchars($pribadi['tagline']) ?>." />
  
  <!-- Apple System & Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />

  <!-- CSS Eksternal: Shared Apple Liquid Glass Stylesheet -->
  <link rel="stylesheet" href="style.css" />

  <!-- Framework Tailwind CSS via Official CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Display"', '"SF Pro Text"', 'Inter', 'sans-serif'],
            mono: ['"SF Mono"', '"JetBrains Mono"', 'monospace'],
          },
          colors: {
            /* Palet Warna Berdasarkan Gambar Android Monet Monochrome */
            palette: {
              light: '#fcfcfc',      /* Kuadran Atas: Putih Bersih */
              silver: '#ababab',     /* Kuadran Kanan Bawah: Perak Abu-Abu */
              charcoal: '#525252',   /* Kuadran Kiri Bawah: Arang Gelap */
              dark: '#191919',       /* Latar Belakang Ubin Palet */
            },
            apple: {
              canvas: '#121212',
              glassBase: 'rgba(255, 255, 255, 0.045)',
              glassHover: 'rgba(255, 255, 255, 0.08)',
              glassElevated: 'rgba(255, 255, 255, 0.12)',
              dock: 'rgba(25, 25, 25, 0.78)',
              borderSubtle: 'rgba(255, 255, 255, 0.08)',
              borderRim: 'rgba(255, 255, 255, 0.16)',
              borderBright: 'rgba(255, 255, 255, 0.32)',
              blue: '#fcfcfc',
              sky: '#ababab',
              purple: '#d4d4d4',
              indigo: '#e5e5e5',
              emerald: '#ababab',
              rose: '#525252',
              amber: '#ababab',
            }
          },
          boxShadow: {
            'glass-sm': '0 4px 16px rgba(0, 0, 0, 0.3), inset 0 1px 1px rgba(255, 255, 255, 0.18)',
            'glass-md': '0 16px 36px -8px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.22)',
            'glass-lg': '0 24px 48px -12px rgba(0, 0, 0, 0.6), inset 0 1px 2px rgba(255, 255, 255, 0.28)',
            'glass-hover': '0 28px 56px -12px rgba(0, 0, 0, 0.7), inset 0 1px 2px rgba(255, 255, 255, 0.4)',
            'palette-glow': '0 10px 25px -4px rgba(252, 252, 252, 0.35), inset 0 1px 1px rgba(255, 255, 255, 0.7)',
          }
        }
      }
    }
  </script>

  <!-- CSS Internal: Animasi Liquid Orb & Apple Refraction Rim -->
  <style>
    @keyframes float-orb-1 {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(50px, -35px) scale(1.08); }
      100% { transform: translate(0, 0) scale(1); }
    }
    @keyframes float-orb-2 {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(-45px, 40px) scale(0.94); }
      100% { transform: translate(0, 0) scale(1); }
    }
    @keyframes float-orb-3 {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(35px, 30px) scale(1.06); }
      100% { transform: translate(0, 0) scale(1); }
    }
    @keyframes float-orb-4 {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(-30px, -40px) scale(1.04); }
      100% { transform: translate(0, 0) scale(1); }
    }
    .animate-liquid-1 { animation: float-orb-1 22s ease-in-out infinite; }
    .animate-liquid-2 { animation: float-orb-2 26s ease-in-out infinite; }
    .animate-liquid-3 { animation: float-orb-3 24s ease-in-out infinite; }
    .animate-liquid-4 { animation: float-orb-4 30s ease-in-out infinite; }

    .apple-glass-rim {
      position: relative;
    }
    .apple-glass-rim::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent 0%, rgba(252, 252, 252, 0.35) 50%, transparent 100%);
      pointer-events: none;
      border-radius: inherit;
    }

    section {
      scroll-margin-top: 6rem;
    }
    ::selection {
      background-color: rgba(252, 252, 252, 0.25);
      color: #fcfcfc;
    }
  </style>
</head>
<body class="bg-apple-canvas text-palette-silver font-sans antialiased min-h-screen relative selection:bg-white/20 selection:text-white">

  <!-- ======================================================================
       AMBIENT LIQUID BACKGROUND LAYER (Apple Glass Refraction Canvas)
       ====================================================================== -->
  <div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden bg-[#121212]" aria-hidden="true">
    <div class="liquid-orb orb-1 animate-liquid-1 absolute -top-[10%] left-[10%] w-[540px] h-[540px] rounded-full bg-[radial-gradient(circle,rgba(252,252,252,0.12)_0%,rgba(252,252,252,0.02)_70%,transparent_100%)] blur-[95px] mix-blend-screen will-change-transform"></div>
    <div class="liquid-orb orb-2 animate-liquid-2 absolute top-[24%] right-[4%] w-[500px] h-[500px] rounded-full bg-[radial-gradient(circle,rgba(171,171,171,0.10)_0%,rgba(171,171,171,0.02)_70%,transparent_100%)] blur-[95px] mix-blend-screen will-change-transform"></div>
    <div class="liquid-orb orb-3 animate-liquid-3 absolute top-[58%] right-[18%] w-[460px] h-[460px] rounded-full bg-[radial-gradient(circle,rgba(82,82,82,0.16)_0%,rgba(82,82,82,0.02)_70%,transparent_100%)] blur-[95px] mix-blend-screen will-change-transform"></div>
    <div class="liquid-orb orb-4 animate-liquid-4 absolute bottom-[6%] left-[6%] w-[560px] h-[560px] rounded-full bg-[radial-gradient(circle,rgba(220,220,220,0.09)_0%,rgba(220,220,220,0.01)_70%,transparent_100%)] blur-[95px] mix-blend-screen will-change-transform"></div>
  </div>

  <!-- ======================================================================
       HEADER & NAVIGATION BAR (Apple Floating VisionOS Glass Dock)
       ====================================================================== -->
  <header class="sticky top-4 z-50 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
    <div class="backdrop-blur-2xl bg-apple-dock/80 border border-apple-borderRim rounded-full px-4 sm:px-6 py-2.5 shadow-glass-md flex items-center justify-between transition-all">
      <!-- Logo / Brand Identitas -->
      <a href="index.php#beranda" class="flex items-center gap-2 group">
        <span class="font-bold text-sm sm:text-base tracking-tight text-palette-light group-hover:text-white transition-colors">
          <?= htmlspecialchars($pribadi['nama']) ?>
        </span>
        <span class="text-xs text-palette-charcoal font-mono hidden sm:inline">/ portofolio</span>
      </a>

      <!-- Menu Navigasi Responsif -->
      <nav class="flex items-center gap-1 p-1 bg-white/[0.06] border border-white/[0.08] rounded-full text-xs sm:text-sm backdrop-blur-md">
        <a href="index.php#beranda" class="px-2.5 sm:px-4 py-1.5 rounded-full font-medium text-palette-light bg-white/[0.12] transition-all">
          Beranda
        </a>
        <a href="index.php#tentang" class="px-2.5 sm:px-4 py-1.5 rounded-full font-medium text-palette-silver hover:text-palette-light hover:bg-white/[0.12] transition-all">
          Tentang
        </a>
        <a href="proyek.php" class="px-2.5 sm:px-4 py-1.5 rounded-full font-medium text-palette-silver hover:text-palette-light hover:bg-white/[0.12] transition-all">
          Proyek
        </a>
        <a href="kontak.php" class="px-2.5 sm:px-4 py-1.5 rounded-full font-medium text-palette-silver hover:text-palette-light hover:bg-white/[0.12] transition-all">
          Kontak
        </a>
      </nav>
    </div>
  </header>

  <!-- ======================================================================
       MAIN CONTENT (HTML5 Semantic: <main>)
       ====================================================================== -->
  <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-20 sm:space-y-28">

    <!-- ====================================================================
         1. SECTION: BERANDA / HERO (Apple Liquid Glass Hero)
         ==================================================================== -->
    <section id="beranda" class="pt-6 sm:pt-10">
      <div class="space-y-6">
        <!-- Liquid Glass Pill Badge -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-medium text-palette-light bg-white/[0.05] backdrop-blur-xl border border-apple-borderRim shadow-glass-sm">
          <span class="w-2 h-2 rounded-full bg-palette-light animate-pulse shadow-[0_0_8px_#ffffff]"></span>
          <span class="text-palette-silver">// available for opportunities &bull; <?= htmlspecialchars($pribadi['domisili']) ?></span>
        </div>

        <!-- Headline & Peran -->
        <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold tracking-tight text-palette-light leading-tight">
          <?= htmlspecialchars($pribadi['nama']) ?>
        </h1>
        <p class="text-lg sm:text-xl md:text-2xl font-medium text-palette-silver font-mono">
          <?= htmlspecialchars($pribadi['tagline']) ?>
        </p>

        <!-- Ringkasan Diri dari Database -->
        <p class="text-sm sm:text-base md:text-lg text-palette-silver max-w-3xl leading-relaxed">
          <?= htmlspecialchars($pribadi['bio_ringkas']) ?>
        </p>

        <!-- Tech Stack Chips dari Database -->
        <div class="flex flex-wrap gap-2 pt-2">
          <?php foreach ($badges as $idx => $badge): ?>
            <span class="px-3.5 py-1.5 bg-white/[0.045] backdrop-blur-xl border border-white/[0.14] hover:border-white/40 hover:bg-white/[0.08] <?= $idx === 0 ? 'text-palette-light' : 'text-palette-silver' ?> text-xs font-mono rounded-full transition-all shadow-glass-sm">
              <?= htmlspecialchars($badge) ?>
            </span>
          <?php endforeach; ?>
        </div>

        <!-- Call to Action Buttons -->
        <div class="flex flex-wrap gap-3 sm:gap-4 pt-4">
          <!-- Primary: Monet Monochrome Light Button -->
          <a href="proyek.php" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-bold text-sm text-palette-dark bg-palette-light border border-white/60 hover:bg-[#e5e5e5] transition-all transform hover:-translate-y-0.5 shadow-palette-glow">
            <span>Eksplorasi Proyek</span>
            <span class="text-base font-bold">&rarr;</span>
          </a>
          
          <!-- Secondary: Frosted Glass Button -->
          <a href="kontak.php" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-semibold text-sm text-palette-light bg-white/[0.07] backdrop-blur-xl border border-apple-borderRim hover:bg-white/[0.12] hover:border-apple-borderBright transition-all transform hover:-translate-y-0.5 shadow-glass-sm">
            <span>Hubungi Saya</span>
          </a>

          <!-- GitHub Button -->
          <?php if (!empty($pribadi['github_url'])): ?>
          <a href="<?= htmlspecialchars($pribadi['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-semibold text-sm text-palette-light bg-white/[0.07] backdrop-blur-xl border border-apple-borderRim hover:bg-white/[0.12] hover:border-apple-borderBright transition-all transform hover:-translate-y-0.5 shadow-glass-sm">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
              <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
            </svg>
            <span>GitHub Profile</span>
          </a>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         2. SECTION: TENTANG SAYA (Apple Glass Article & Cards)
         ==================================================================== -->
    <section id="tentang" class="space-y-10">
      <div class="border-b border-apple-borderSubtle pb-4">
        <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// biodata &amp; profil</div>
        <h2 class="text-2xl sm:text-3xl font-bold text-palette-light tracking-tight">Tentang Saya</h2>
      </div>

      <!-- Kartu Profil dengan Gambar (<figure> & <img>) -->
      <article class="p-6 sm:p-8 bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim rounded-3xl shadow-glass-md flex flex-col md:flex-row items-center md:items-start gap-6 sm:gap-8 apple-glass-rim overflow-hidden">
        <!-- Figure Foto Profil -->
        <figure class="flex-shrink-0 text-center">
          <img 
            src="<?= htmlspecialchars($pribadi['avatar'] ?? 'avatar.png') ?>" 
            alt="Foto Profil <?= htmlspecialchars($pribadi['nama']) ?>" 
            class="w-32 h-32 sm:w-36 sm:h-36 rounded-full object-cover border-4 border-white/30 shadow-[0_0_28px_rgba(252,252,252,0.25),0_12px_24px_rgba(0,0,0,0.4)] mx-auto"
            width="144"
            height="144"
          />
          <figcaption class="mt-3 text-xs text-palette-silver font-mono">
            @rktdnt &bull; Active Developer
          </figcaption>
        </figure>

        <!-- Konten Biografi Dinamis dari Database -->
        <div class="space-y-4 text-palette-silver text-sm sm:text-base leading-relaxed">
          <h3 class="text-xl font-bold text-palette-light">Profil Profesional</h3>
          <?php foreach ($bio_paragraphs as $para): ?>
            <p><?= htmlspecialchars($para) ?></p>
          <?php endforeach; ?>
        </div>
      </article>

      <!-- Riwayat Pengalaman & Pendidikan (Grid 2 Kolom) -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Kolom 1: Pengalaman Kerja Dinamis -->
        <div class="p-6 bg-apple-glassBase backdrop-blur-xl border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-4 apple-glass-rim hover:border-apple-borderBright transition-all">
          <div class="text-xs font-mono text-palette-silver">// riwayat organisasi &amp; kerja</div>
          <h3 class="text-lg font-bold text-palette-light">Pengalaman</h3>
          
          <div class="space-y-6 border-l-2 border-white/10 pl-4 ml-1">
            <?php foreach ($pengalaman as $idx => $exp): ?>
              <div class="relative">
                <span class="absolute -left-[21px] top-1.5 w-2.5 h-2.5 rounded-full <?= $idx === 0 ? 'bg-palette-light shadow-[0_0_8px_#ffffff]' : 'bg-palette-silver shadow-[0_0_8px_#ababab]' ?>"></span>
                <h4 class="font-semibold text-palette-light text-sm sm:text-base"><?= htmlspecialchars($exp['posisi']) ?></h4>
                <div class="text-xs text-palette-silver font-mono"><?= htmlspecialchars($exp['instansi']) ?> &bull; <?= htmlspecialchars($exp['periode']) ?></div>
                <p class="text-xs sm:text-sm text-palette-silver mt-1">
                  <?= htmlspecialchars($exp['deskripsi']) ?>
                </p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Kolom 2: Pendidikan Dinamis -->
        <div class="p-6 bg-apple-glassBase backdrop-blur-xl border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-4 apple-glass-rim hover:border-apple-borderBright transition-all">
          <div class="text-xs font-mono text-palette-silver">// riwayat akademik</div>
          <h3 class="text-lg font-bold text-palette-light">Pendidikan</h3>
          
          <div class="space-y-6 border-l-2 border-white/10 pl-4 ml-1">
            <?php foreach ($pendidikan as $idx => $edu): ?>
              <div class="relative">
                <span class="absolute -left-[21px] top-1.5 w-2.5 h-2.5 rounded-full <?= $idx === 0 ? 'bg-palette-light shadow-[0_0_8px_#ffffff]' : 'bg-palette-silver shadow-[0_0_8px_#ababab]' ?>"></span>
                <h4 class="font-semibold text-palette-light text-sm sm:text-base"><?= htmlspecialchars($edu['jurusan']) ?></h4>
                <div class="text-xs text-palette-silver font-mono"><?= htmlspecialchars($edu['instansi']) ?> &bull; <?= htmlspecialchars($edu['periode']) ?></div>
                <p class="text-xs sm:text-sm text-palette-silver mt-1">
                  <?= htmlspecialchars($edu['deskripsi']) ?>
                </p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Keahlian Teknis (List <ul>) & Alur Kerja (List <ol>) -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Unordered List (<ul>): Spesialisasi Teknologi -->
        <div class="p-6 bg-apple-glassBase backdrop-blur-xl border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-3 apple-glass-rim">
          <h3 class="text-base font-bold text-palette-light flex items-center gap-2">
            <span class="text-palette-silver font-mono">//</span> Spesialisasi Teknologi
          </h3>
          <ul class="space-y-2.5 text-xs sm:text-sm text-palette-silver">
            <?php foreach ($spesialisasi as $skill): ?>
              <li class="flex items-start gap-2">
                <span class="text-palette-light font-bold">&check;</span>
                <span><strong class="text-palette-light"><?= htmlspecialchars($skill['judul']) ?>:</strong> <?= htmlspecialchars($skill['detail']) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Ordered List (<ol>): Metodologi Kerja -->
        <div class="p-6 bg-apple-glassBase backdrop-blur-xl border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-3 apple-glass-rim">
          <h3 class="text-base font-bold text-palette-light flex items-center gap-2">
            <span class="text-palette-silver font-mono">//</span> Metodologi Kerja
          </h3>
          <ol class="space-y-2 text-xs sm:text-sm text-palette-silver list-decimal list-inside leading-relaxed">
            <?php foreach ($metodologi as $m): ?>
              <li><strong class="text-palette-light"><?= htmlspecialchars($m['judul']) ?>:</strong> <?= htmlspecialchars($m['detail']) ?></li>
            <?php endforeach; ?>
          </ol>
        </div>
      </div>

    </section>

    <!-- ====================================================================
         3. SECTION: PROYEK (Apple Glass Showcase Cards & Matrix Table)
         ==================================================================== -->
    <section id="proyek" class="space-y-10">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-apple-borderSubtle pb-4 gap-2">
        <div>
          <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// portofolio karya</div>
          <h2 class="text-2xl sm:text-3xl font-bold text-palette-light tracking-tight">Proyek Unggulan</h2>
        </div>
        <a href="proyek.php" class="text-xs font-mono text-palette-silver hover:text-palette-light transition-colors inline-flex items-center gap-1">
          <span>Lihat Semua Proyek (<?= count($portofolio) ?>)</span>
          <span>&rarr;</span>
        </a>
      </div>

      <!-- Grid Kartu Proyek Unggulan Dinamis dari Database (<article>) -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($featured as $prj): ?>
          <article class="bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim hover:border-apple-borderBright hover:bg-apple-glassHover rounded-3xl p-6 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1.5 shadow-glass-md hover:shadow-glass-hover group apple-glass-rim overflow-hidden">
            <div class="space-y-4">
              <!-- Thumbnail Visual Badge -->
              <div class="h-36 rounded-2xl bg-gradient-to-br from-neutral-800/80 via-neutral-900/60 to-black/80 flex items-center justify-center border border-white/10 shadow-inner">
                <span class="text-4xl font-extrabold text-palette-light font-mono tracking-wider group-hover:scale-110 transition-transform drop-shadow-[0_0_12px_rgba(252,252,252,0.4)]">
                  <?= htmlspecialchars($prj['singkatan'] ?: substr($prj['nama'], 0, 3)) ?>
                </span>
              </div>

              <!-- Meta & Judul -->
              <div>
                <div class="text-xs font-mono text-palette-silver mb-1"><?= htmlspecialchars($prj['meta'] ?: $prj['kategori']) ?></div>
                <h3 class="text-lg font-bold text-palette-light group-hover:text-white transition-colors">
                  <?= htmlspecialchars($prj['nama']) ?>
                </h3>
              </div>

              <!-- Deskripsi Proyek -->
              <p class="text-xs sm:text-sm text-palette-silver leading-relaxed">
                <?= htmlspecialchars($prj['deskripsi']) ?>
              </p>

              <!-- Tags Teknologi -->
              <div class="flex flex-wrap gap-1.5 pt-1">
                <?php foreach ((array)$prj['teknologi'] as $tIndex => $tech): ?>
                  <span class="px-2.5 py-0.5 bg-white/[0.06] <?= $tIndex === 0 ? 'text-palette-light' : 'text-palette-silver' ?> text-[11px] rounded-full border border-white/10">
                    <?= htmlspecialchars($tech) ?>
                  </span>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Link Aksi -->
            <div class="pt-6 mt-4 border-t border-white/10">
              <?php if (!empty($prj['link_url'])): ?>
                <a href="<?= htmlspecialchars($prj['link_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-semibold text-palette-light hover:underline transition-colors">
                  <span><?= htmlspecialchars($prj['link_text'] ?: 'Buka Tautan') ?></span>
                  <span>&rarr;</span>
                </a>
              <?php else: ?>
                <span class="text-xs font-mono text-palette-silver"><?= htmlspecialchars($prj['link_text'] ?: 'Internal Archive') ?></span>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- Tabel Ringkasan Spesifikasi Proyek Dinamis dari Database (Apple Glass Table) -->
      <div class="space-y-4 pt-4">
        <h3 class="text-lg font-bold text-palette-light">Matriks Spesifikasi &amp; Status Proyek</h3>
        <p class="text-xs sm:text-sm text-palette-silver">
          Tabel perbandingan teknis seluruh proyek yang tersimpan di basis data Supabase:
        </p>

        <div class="overflow-x-auto rounded-2xl border border-apple-borderRim bg-apple-glassBase backdrop-blur-2xl shadow-glass-md apple-glass-rim">
          <table class="w-full text-left text-xs sm:text-sm min-w-[600px]">
            <thead class="bg-white/[0.06] border-b border-white/[0.12] text-palette-light font-mono">
              <tr>
                <th class="p-4 text-center w-12">No</th>
                <th class="p-4">Nama Proyek</th>
                <th class="p-4">Kategori</th>
                <th class="p-4">Teknologi Kunci</th>
                <th class="p-4">Peran</th>
                <th class="p-4">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.06] text-palette-silver">
              <?php foreach ($portofolio as $idx => $item): ?>
                <tr class="hover:bg-white/[0.04] transition-colors">
                  <td class="p-4 text-center font-bold text-palette-light"><?= $idx + 1 ?></td>
                  <td class="p-4 font-semibold text-palette-light"><?= htmlspecialchars($item['nama']) ?></td>
                  <td class="p-4"><?= htmlspecialchars($item['kategori']) ?></td>
                  <td class="p-4"><?= htmlspecialchars(is_array($item['teknologi']) ? implode(', ', $item['teknologi']) : $item['teknologi']) ?></td>
                  <td class="p-4"><?= htmlspecialchars($item['peran']) ?></td>
                  <td class="p-4">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/[0.08] text-palette-light border border-white/20">
                      <?= htmlspecialchars($item['status'] ?: 'Aktif') ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         4. SECTION: KONTAK (Apple Liquid Glass Form & Information)
         ==================================================================== -->
    <section id="kontak" class="space-y-10">
      <div class="border-b border-apple-borderSubtle pb-4">
        <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// komunikasi langsung</div>
        <h2 class="text-2xl sm:text-3xl font-bold text-palette-light tracking-tight">Hubungi Saya</h2>
      </div>

      <!-- Feedback Banner Form Jika Terkirim -->
      <?php if ($feedback !== null): ?>
        <div class="p-4 rounded-2xl border <?= $feedback['success'] ? 'bg-emerald-950/40 border-emerald-500/40 text-emerald-200' : 'bg-rose-950/40 border-rose-500/40 text-rose-200' ?> backdrop-blur-xl shadow-glass-sm flex items-center gap-3">
          <span class="text-lg"><?= $feedback['success'] ? '✓' : '⚠' ?></span>
          <p class="text-sm font-medium"><?= htmlspecialchars($feedback['message']) ?></p>
        </div>
      <?php endif; ?>

      <!-- Layout 2 Kolom: Detail Saluran & Formulir Kontak -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Kolom Kiri: Informasi Kontak Dinamis (5 Kolom) -->
        <aside class="lg:col-span-5 space-y-6 p-6 sm:p-8 bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim rounded-3xl shadow-glass-md apple-glass-rim">
          <div>
            <h3 class="text-lg font-bold text-palette-light">Saluran Komunikasi</h3>
            <p class="text-xs sm:text-sm text-palette-silver mt-1">
              Terbuka untuk diskusi proyek rekayasa backend, kontribusi open source, atau peluang kerja sama lainnya.
            </p>
          </div>

          <!-- List Detail Kontak (<ul>) -->
          <ul class="space-y-4 text-xs sm:text-sm">
            <li class="flex items-center gap-3 p-3.5 bg-white/[0.04] backdrop-blur-md border border-white/[0.1] rounded-2xl hover:bg-white/[0.07] transition-all">
              <span class="text-palette-light text-base font-mono">&commat;</span>
              <div>
                <span class="text-palette-charcoal text-xs block">Email Resmi:</span>
                <a href="mailto:<?= htmlspecialchars($pribadi['email']) ?>" class="text-palette-light hover:underline font-medium break-all transition-colors">
                  <?= htmlspecialchars($pribadi['email']) ?>
                </a>
              </div>
            </li>

            <?php if (!empty($pribadi['github_url'])): ?>
            <li class="flex items-center gap-3 p-3.5 bg-white/[0.04] backdrop-blur-md border border-white/[0.1] rounded-2xl hover:bg-white/[0.07] transition-all">
              <span class="text-palette-light text-base font-mono">&num;</span>
              <div>
                <span class="text-palette-charcoal text-xs block">Profil GitHub:</span>
                <a href="<?= htmlspecialchars($pribadi['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-palette-light hover:underline font-medium transition-colors">
                  <?= htmlspecialchars(str_replace('https://', '', $pribadi['github_url'])) ?>
                </a>
              </div>
            </li>
            <?php endif; ?>

            <?php if (!empty($pribadi['linkedin_url'])): ?>
            <li class="flex items-center gap-3 p-3.5 bg-white/[0.04] backdrop-blur-md border border-white/[0.1] rounded-2xl hover:bg-white/[0.07] transition-all">
              <span class="text-palette-light text-base font-mono">&infin;</span>
              <div>
                <span class="text-palette-charcoal text-xs block">LinkedIn:</span>
                <a href="<?= htmlspecialchars($pribadi['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-palette-light hover:underline font-medium transition-colors">
                  <?= htmlspecialchars(str_replace('https://linkedin.com/', '', $pribadi['linkedin_url'])) ?>
                </a>
              </div>
            </li>
            <?php endif; ?>

            <?php if (!empty($pribadi['website_url'])): ?>
            <li class="flex items-center gap-3 p-3.5 bg-white/[0.04] backdrop-blur-md border border-white/[0.1] rounded-2xl hover:bg-white/[0.07] transition-all">
              <span class="text-palette-light text-base font-mono">&bull;</span>
              <div>
                <span class="text-palette-charcoal text-xs block">Website Portofolio:</span>
                <a href="<?= htmlspecialchars($pribadi['website_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-palette-light hover:underline font-medium transition-colors">
                  <?= htmlspecialchars($pribadi['website_url']) ?>
                </a>
              </div>
            </li>
            <?php endif; ?>
          </ul>

          <div class="p-3.5 bg-white/[0.05] border border-white/15 rounded-2xl text-xs text-palette-silver">
            <strong class="text-palette-light">● Status:</strong> <?= htmlspecialchars($pribadi['status_kerja']) ?>
          </div>
        </aside>

        <!-- Kolom Kanan: Formulir HTML5 Lengkap (7 Kolom) -->
        <div class="lg:col-span-7 p-6 sm:p-8 bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim rounded-3xl shadow-glass-md apple-glass-rim">
          <form action="index.php#kontak" method="post" class="space-y-6">
            <input type="hidden" name="action_contact" value="1" />
            
            <!-- Fieldset 1: Identitas Pengirim -->
            <fieldset class="border border-white/[0.12] bg-white/[0.02] rounded-2xl p-4 sm:p-6 space-y-4">
              <legend class="text-xs font-mono font-semibold text-palette-light px-3 py-0.5 bg-white/10 border border-white/20 rounded-full uppercase tracking-wider">
                1. Identitas Pengirim
              </legend>

              <!-- Input Text: Nama -->
              <div>
                <label for="nama" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                  Nama Lengkap <span class="text-palette-silver">*</span>
                </label>
                <input 
                  type="text" 
                  id="nama" 
                  name="nama" 
                  required
                  placeholder="Contoh: Budi Pratama"
                  class="w-full px-4 py-3 bg-white/[0.04] backdrop-blur-md border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all placeholder:text-palette-charcoal"
                />
              </div>

              <!-- Input Email -->
              <div>
                <label for="email" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                  Alamat Email <span class="text-palette-silver">*</span>
                </label>
                <input 
                  type="email" 
                  id="email" 
                  name="email" 
                  required
                  placeholder="Contoh: nama@domain.com"
                  class="w-full px-4 py-3 bg-white/[0.04] backdrop-blur-md border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all placeholder:text-palette-charcoal"
                />
              </div>

              <!-- Input Telepon -->
              <div>
                <label for="telepon" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                  Nomor WhatsApp / Telepon (Opsional)
                </label>
                <input 
                  type="tel" 
                  id="telepon" 
                  name="telepon" 
                  placeholder="+62 812-xxxx-xxxx"
                  class="w-full px-4 py-3 bg-white/[0.04] backdrop-blur-md border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all placeholder:text-palette-charcoal"
                />
              </div>
            </fieldset>

            <!-- Fieldset 2: Detail Kebutuhan -->
            <fieldset class="border border-white/[0.12] bg-white/[0.02] rounded-2xl p-4 sm:p-6 space-y-4">
              <legend class="text-xs font-mono font-semibold text-palette-light px-3 py-0.5 bg-white/10 border border-white/20 rounded-full uppercase tracking-wider">
                2. Detail Pesan
              </legend>

              <!-- Radio Group -->
              <div>
                <span class="block text-xs sm:text-sm font-medium text-palette-light mb-2">
                  Kategori Keperluan <span class="text-palette-silver">*</span>
                </span>
                <div class="space-y-2 text-xs sm:text-sm text-palette-silver">
                  <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="radio" name="kategori" value="proyek" checked class="accent-white w-4 h-4 cursor-pointer" />
                    <span>Kolaborasi Proyek Baru</span>
                  </label>
                  <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="radio" name="kategori" value="karir" class="accent-white w-4 h-4 cursor-pointer" />
                    <span>Tawaran Pekerjaan / Internship</span>
                  </label>
                  <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="radio" name="kategori" value="diskusi" class="accent-white w-4 h-4 cursor-pointer" />
                    <span>Diskusi Teknis &amp; Pertanyaan Umum</span>
                  </label>
                </div>
              </div>

              <!-- Select Layanan -->
              <div>
                <label for="layanan" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                  Bidang Terkait
                </label>
                <select id="layanan" name="layanan" class="w-full px-4 py-3 bg-[#191919] border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all">
                  <option value="backend" class="bg-[#191919] text-palette-light">Backend &amp; REST API Development</option>
                  <option value="database" class="bg-[#191919] text-palette-light">Database Architecture &amp; Optimization</option>
                  <option value="aosp" class="bg-[#191919] text-palette-light">Android / AOSP Custom ROM</option>
                  <option value="web" class="bg-[#191919] text-palette-light">Fullstack Web App (Next.js / React)</option>
                  <option value="lainnya" class="bg-[#191919] text-palette-light">Lainnya</option>
                </select>
              </div>

              <!-- Textarea Pesan -->
              <div>
                <label for="pesan" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                  Isi Pesan <span class="text-palette-silver">*</span>
                </label>
                <textarea 
                  id="pesan" 
                  name="pesan" 
                  rows="4" 
                  required
                  placeholder="Ceritakan detail proyek atau pertanyaan Anda di sini..."
                  class="w-full px-4 py-3 bg-white/[0.04] backdrop-blur-md border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all placeholder:text-palette-charcoal"
                ></textarea>
              </div>

              <!-- Checkbox Persetujuan -->
              <div class="pt-1">
                <label class="flex items-start gap-2.5 cursor-pointer text-xs text-palette-silver">
                  <input type="checkbox" name="persetujuan" required checked class="accent-white w-4 h-4 mt-0.5 cursor-pointer" />
                  <span>Saya menyetujui data formulir ini digunakan untuk keperluan komunikasi balasan.</span>
                </label>
              </div>
            </fieldset>

            <!-- Tombol Submit & Reset -->
            <div class="flex flex-col sm:flex-row gap-3">
              <button 
                type="submit" 
                class="flex-1 py-3 px-6 rounded-full font-bold text-sm text-palette-dark bg-palette-light border border-white/60 hover:bg-[#e5e5e5] transition-all flex items-center justify-center gap-2 shadow-palette-glow transform hover:-translate-y-0.5 cursor-pointer"
              >
                <span>Kirim Pesan Sekarang</span>
                <span class="font-bold">&rarr;</span>
              </button>
              <button 
                type="reset" 
                class="py-3 px-6 rounded-full font-semibold text-sm text-palette-light bg-white/[0.07] backdrop-blur-md border border-apple-borderRim hover:bg-white/[0.12] transition-all transform hover:-translate-y-0.5 cursor-pointer"
              >
                Reset Isian
              </button>
            </div>
          </form>
        </div>

      </div>
    </section>

  </main>

  <!-- ======================================================================
       FOOTER (HTML5 Semantic: <footer>)
       ====================================================================== -->
  <footer class="border-t border-apple-borderSubtle mt-24 py-8 bg-apple-canvas/80 backdrop-blur-xl">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-palette-silver">
      <div class="text-center sm:text-left">
        &copy; <?= date('Y') ?> <strong class="text-palette-light"><?= htmlspecialchars($pribadi['nama']) ?></strong>. All rights reserved.
      </div>
      <div class="text-center sm:text-right font-mono text-[11px] text-palette-charcoal">
        Database: <span class="text-palette-light">Supabase PostgreSQL</span> &bull; Theme: <span class="text-palette-light">Apple Liquid Glass</span> &times; <span class="text-palette-silver">Android Monet Monochrome</span>
      </div>
    </div>
  </footer>

</body>
</html>

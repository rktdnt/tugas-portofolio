<?php
require_once __DIR__ . '/database.php';

$feedback = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $feedback = simpanPesanKontak($_POST);
}

$pribadi = getDataPribadi();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pribadi['nama']) ?> — Kontak &amp; Formulir</title>
  
  <!-- CSS Eksternal -->
  <link rel="stylesheet" href="style.css" />

  <!-- CSS Internal (Khusus Halaman Formulir Kontak: Apple Liquid Glass) -->
  <style>
    .contact-layout {
      display: grid;
      grid-template-columns: 1fr 1.2fr;
      gap: 36px;
      margin-top: 24px;
    }

    .form-container,
    .info-card {
      background: rgba(255, 255, 255, 0.045);
      backdrop-filter: blur(28px) saturate(190%);
      -webkit-backdrop-filter: blur(28px) saturate(190%);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 24px;
      box-shadow: 0 20px 48px -12px rgba(0, 0, 0, 0.5), inset 0 1px 1px rgba(255, 255, 255, 0.22);
      padding: 32px;
    }

    .info-card {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .contact-form fieldset {
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 18px;
      padding: 22px;
      margin-bottom: 24px;
      background: rgba(255, 255, 255, 0.02);
    }

    .contact-form legend {
      color: #fcfcfc;
      font-size: 0.825rem;
      font-weight: 600;
      padding: 2px 10px;
      font-family: monospace;
      letter-spacing: 0.05em;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 9999px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
      margin-bottom: 18px;
    }

    .form-label {
      font-size: 0.85rem;
      font-weight: 500;
      color: #fcfcfc;
    }

    .form-label .required {
      color: #ababab;
    }

    .form-input,
    .form-select,
    .form-textarea {
      width: 100%;
      padding: 12px 16px;
      background: rgba(255, 255, 255, 0.04);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 12px;
      color: #fcfcfc;
      font-family: inherit;
      font-size: 0.875rem;
      transition: all 0.2s ease;
      box-sizing: border-box;
      box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.3);
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.07);
      border-color: #fcfcfc;
      box-shadow: 0 0 0 3px rgba(252, 252, 252, 0.25), inset 0 1px 1px rgba(255, 255, 255, 0.2);
    }

    .form-textarea {
      resize: vertical;
      min-height: 120px;
    }

    .radio-group,
    .checkbox-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-top: 8px;
    }

    .choice-label {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.85rem;
      color: #ababab;
      cursor: pointer;
    }

    .choice-label input[type="radio"],
    .choice-label input[type="checkbox"] {
      accent-color: #fcfcfc;
      width: 16px;
      height: 16px;
      cursor: pointer;
    }

    .alert-banner {
      padding: 16px 20px;
      border-radius: 14px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 0.875rem;
      backdrop-filter: blur(16px);
    }

    .alert-success {
      background: rgba(16, 185, 129, 0.15);
      border: 1px solid rgba(16, 185, 129, 0.35);
      color: #a7f3d0;
    }

    .alert-danger {
      background: rgba(239, 68, 68, 0.15);
      border: 1px solid rgba(239, 68, 68, 0.35);
      color: #fecaca;
    }

    @media (max-width: 860px) {
      .contact-layout {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <!-- Ambient Liquid Background Layer -->
  <div class="liquid-ambient-bg" aria-hidden="true">
    <div class="liquid-orb orb-1"></div>
    <div class="liquid-orb orb-2"></div>
    <div class="liquid-orb orb-3"></div>
    <div class="liquid-orb orb-4"></div>
  </div>

  <div class="site-wrapper">
    <!-- Header & Navigasi Antar Halaman (HTML5 Semantic) -->
    <header class="navbar">
      <div class="nav-container">
        <a href="index.php" class="brand">
          <span class="brand-title"><?= htmlspecialchars($pribadi['nama']) ?></span>
          <span class="brand-subtitle">/ portofolio</span>
        </a>
        <nav class="nav-links">
          <a href="index.php" class="nav-item">Beranda</a>
          <a href="proyek.php" class="nav-item">Proyek &amp; Riwayat</a>
          <a href="kontak.php" class="nav-item active">Kontak</a>
        </nav>
      </div>
    </header>

    <!-- Konten Utama (HTML5 Semantic: <main>) -->
    <main class="main-content">
      <!-- Section Pengantar -->
      <section class="section">
        <div class="section-label">// komunikasi langsung</div>
        <h1 class="hero-title">Hubungi Saya</h1>
        <p class="hero-bio">
          Punya ide proyek, tawaran kerja sama backend/AOSP, atau sekadar ingin menyapa? Silakan lengkapi formulir di bawah ini. Pesan Anda akan langsung tersimpan ke basis data Supabase kami.
        </p>
      </section>

      <?php if ($feedback !== null): ?>
        <div class="alert-banner <?= $feedback['success'] ? 'alert-success' : 'alert-danger' ?>">
          <span style="font-size: 1.25rem; font-weight: bold;"><?= $feedback['success'] ? '✓' : '⚠' ?></span>
          <div><?= htmlspecialchars($feedback['message']) ?></div>
        </div>
      <?php endif; ?>

      <!-- Layout 2 Kolom: Info Kontak & Formulir Lengkap -->
      <section class="contact-layout">
        <!-- Kolom Kiri: Informasi Kontak & Image (HTML5 <aside>) -->
        <aside class="info-card">
          <div>
            <div class="section-label">// saluran resmi</div>
            <h2 style="color: #ffffff; font-size: 1.25rem; margin-bottom: 8px;">Informasi Kontak</h2>
            <p style="color: #a1a1aa; font-size: 0.875rem;">
              Respons aktif biasanya diberikan dalam waktu 1x24 jam kerja.
            </p>
          </div>

          <!-- Elemen Image Avatar Miniatura -->
          <div style="display: flex; align-items: center; gap: 16px; padding: 16px; background: rgba(255, 255, 255, 0.03); border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.1);">
            <img 
              src="<?= htmlspecialchars($pribadi['avatar'] ?? 'avatar.png') ?>" 
              alt="Avatar <?= htmlspecialchars($pribadi['nama']) ?>" 
              width="60" 
              height="60" 
              style="border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.2); object-cover: cover;"
            />
            <div>
              <strong style="color: #fcfcfc; font-size: 0.95rem; display: block;"><?= htmlspecialchars($pribadi['nama']) ?></strong>
              <span style="color: #ababab; font-size: 0.775rem;"><?= htmlspecialchars($pribadi['domisili']) ?></span>
            </div>
          </div>

          <!-- Elemen List: Kontak Cepat (<ul>) & Link (<a>) -->
          <div>
            <h3 style="color: #fcfcfc; font-size: 0.9rem; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">Detail Saluran:</h3>
            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 14px; font-size: 0.875rem;">
              <li style="display: flex; gap: 10px;">
                <span style="color: #ababab; width: 80px;">Email:</span>
                <a href="mailto:<?= htmlspecialchars($pribadi['email']) ?>" style="color: #fcfcfc; text-decoration: underline;">
                  <?= htmlspecialchars($pribadi['email']) ?>
                </a>
              </li>
              <?php if (!empty($pribadi['github_url'])): ?>
              <li style="display: flex; gap: 10px;">
                <span style="color: #ababab; width: 80px;">GitHub:</span>
                <a href="<?= htmlspecialchars($pribadi['github_url']) ?>" target="_blank" rel="noopener noreferrer" style="color: #fcfcfc; text-decoration: underline;">
                  <?= htmlspecialchars(str_replace('https://', '', $pribadi['github_url'])) ?>
                </a>
              </li>
              <?php endif; ?>
              <?php if (!empty($pribadi['linkedin_url'])): ?>
              <li style="display: flex; gap: 10px;">
                <span style="color: #ababab; width: 80px;">LinkedIn:</span>
                <a href="<?= htmlspecialchars($pribadi['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer" style="color: #fcfcfc; text-decoration: underline;">
                  <?= htmlspecialchars(str_replace('https://linkedin.com/', '', $pribadi['linkedin_url'])) ?>
                </a>
              </li>
              <?php endif; ?>
              <?php if (!empty($pribadi['website_url'])): ?>
              <li style="display: flex; gap: 10px;">
                <span style="color: #ababab; width: 80px;">Situs:</span>
                <a href="<?= htmlspecialchars($pribadi['website_url']) ?>" target="_blank" rel="noopener noreferrer" style="color: #fcfcfc; text-decoration: underline;">
                  <?= htmlspecialchars($pribadi['website_url']) ?>
                </a>
              </li>
              <?php endif; ?>
            </ul>
          </div>

          <!-- Box catatan ketersediaan -->
          <div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.15); padding: 14px; border-radius: 12px;">
            <span style="color: #fcfcfc; font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 4px;">
              ● Status Kerja:
            </span>
            <p style="color: #ababab; font-size: 0.8rem; margin: 0;">
              <?= htmlspecialchars($pribadi['status_kerja']) ?>
            </p>
          </div>
        </aside>

        <!-- Kolom Kanan: Elemen Form Lengkap dengan Input dan Button -->
        <article class="form-container">
          <div class="section-label">// kirim pesan langsung</div>
          <h2 style="color: #ffffff; font-size: 1.35rem; margin-bottom: 20px;">Formulir Pesan</h2>

          <!-- Elemen Form (HTML5 Semantic: <form>) tersambung ke Supabase -->
          <form class="contact-form" id="contact-form" method="POST" action="kontak.php">
            <!-- Fieldset 1: Data Pengirim -->
            <fieldset>
              <legend>1. IDENTITAS PENGIRIM</legend>

              <div class="form-group">
                <label for="nama" class="form-label">
                  Nama Lengkap <span class="required">*</span>
                </label>
                <input 
                  type="text" 
                  id="nama" 
                  name="nama" 
                  class="form-input" 
                  placeholder="Contoh: Budi Pratama" 
                  required 
                />
              </div>

              <div class="form-group">
                <label for="email" class="form-label">
                  Alamat Email <span class="required">*</span>
                </label>
                <input 
                  type="email" 
                  id="email" 
                  name="email" 
                  class="form-input" 
                  placeholder="Contoh: nama@domain.com" 
                  required 
                />
              </div>

              <div class="form-group">
                <label for="telepon" class="form-label">
                  Nomor WhatsApp / Telepon (Opsional)
                </label>
                <input 
                  type="tel" 
                  id="telepon" 
                  name="telepon" 
                  class="form-input" 
                  placeholder="+62 812-xxxx-xxxx" 
                />
              </div>
            </fieldset>

            <!-- Fieldset 2: Keperluan & Detail Pesan -->
            <fieldset>
              <legend>2. KEPERLUAN &amp; PESAN</legend>

              <!-- Elemen Input Radio Group (type="radio") -->
              <div class="form-group">
                <span class="form-label">Kategori Keperluan <span class="required">*</span></span>
                <div class="radio-group">
                  <label class="choice-label">
                    <input type="radio" name="kategori" value="proyek" checked />
                    <span>Kolaborasi Proyek Baru</span>
                  </label>
                  <label class="choice-label">
                    <input type="radio" name="kategori" value="karir" />
                    <span>Tawaran Pekerjaan / Internship</span>
                  </label>
                  <label class="choice-label">
                    <input type="radio" name="kategori" value="diskusi" />
                    <span>Diskusi Teknis &amp; Pertanyaan Umum</span>
                  </label>
                </div>
              </div>

              <!-- Elemen Select Dropdown -->
              <div class="form-group">
                <label for="layanan" class="form-label">Bidang Terkait</label>
                <select id="layanan" name="layanan" class="form-select">
                  <option value="backend">Backend &amp; API Development</option>
                  <option value="database">Database Architecture &amp; Optimization</option>
                  <option value="aosp">Android / AOSP Custom ROM</option>
                  <option value="web">Fullstack Web App (Next.js / React)</option>
                  <option value="lainnya">Lainnya</option>
                </select>
              </div>

              <!-- Elemen Textarea -->
              <div class="form-group">
                <label for="pesan" class="form-label">
                  Isi Pesan <span class="required">*</span>
                </label>
                <textarea 
                  id="pesan" 
                  name="pesan" 
                  class="form-textarea" 
                  placeholder="Tuliskan gambaran proyek atau pertanyaan Anda di sini..." 
                  required
                ></textarea>
              </div>

              <!-- Elemen Input Checkbox (type="checkbox") -->
              <div class="form-group" style="margin-top: 10px;">
                <label class="choice-label">
                  <input type="checkbox" name="persetujuan" required checked />
                  <span style="font-size: 0.8rem;">Saya menyetujui data formulir ini digunakan untuk keperluan komunikasi balasan.</span>
                </label>
              </div>
            </fieldset>

            <!-- Aksi Tombol (Elemen Button Submit/Reset) -->
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
              <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; cursor: pointer;">
                <span>Kirim Pesan Sekarang</span>
                <span style="font-weight: bold;">&rarr;</span>
              </button>

              <button type="reset" class="btn btn-secondary" style="cursor: pointer;">
                <span>Reset Isian</span>
              </button>
            </div>
          </form>
        </article>
      </section>
    </main>

    <!-- Footer Konsisten (HTML5 Semantic) -->
    <footer class="footer-section">
      <div class="divider"></div>
      <div class="copyright-row">
        <div class="copyright-text">
          &copy; <?= date('Y') ?> <?= htmlspecialchars($pribadi['nama']) ?>. All rights reserved.
        </div>
        <div class="tech-text">
          Database: <strong>Supabase</strong> &bull; Halaman: <strong>Kontak</strong> &bull; Navigasi: <a href="index.php" style="color: #fcfcfc;">Beranda</a> | <a href="proyek.php" style="color: #fcfcfc;">Proyek</a>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>

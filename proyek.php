<?php
require_once __DIR__ . '/database.php';

$pribadi = getDataPribadi();
$portofolio = getPortofolio();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pribadi['nama']) ?> — Proyek &amp; Riwayat</title>
  
  <!-- CSS Eksternal -->
  <link rel="stylesheet" href="style.css" />

  <!-- CSS Internal (Khusus Halaman Proyek & Tabel: Apple Liquid Glass) -->
  <style>
    .table-container {
      width: 100%;
      overflow-x: auto;
      margin-top: 20px;
      margin-bottom: 40px;
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 22px;
      background: rgba(255, 255, 255, 0.04);
      backdrop-filter: blur(28px) saturate(190%);
      -webkit-backdrop-filter: blur(28px) saturate(190%);
      box-shadow: 0 20px 48px -12px rgba(0, 0, 0, 0.5), inset 0 1px 1px rgba(255, 255, 255, 0.22);
    }

    .project-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 0.875rem;
    }

    .project-table th {
      background: rgba(255, 255, 255, 0.06);
      color: #fcfcfc;
      font-weight: 600;
      padding: 16px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
      font-family: monospace;
      letter-spacing: 0.02em;
    }

    .project-table td {
      padding: 16px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
      color: #ababab;
    }

    .project-table tbody tr:hover {
      background-color: rgba(255, 255, 255, 0.05);
    }

    .status-badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 9999px;
      font-size: 0.75rem;
      font-weight: 600;
    }

    .status-active {
      background-color: rgba(255, 255, 255, 0.08);
      color: #fcfcfc;
      border: 1px solid rgba(255, 255, 255, 0.22);
    }

    .status-completed {
      background-color: rgba(255, 255, 255, 0.08);
      color: #ababab;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .project-showcase {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 24px;
      margin-top: 24px;
    }

    .showcase-card {
      background: rgba(255, 255, 255, 0.045);
      backdrop-filter: blur(28px) saturate(190%);
      -webkit-backdrop-filter: blur(28px) saturate(190%);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 24px;
      box-shadow: 0 16px 36px -10px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.2);
      padding: 26px;
      display: flex;
      flex-direction: column;
      gap: 14px;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .showcase-card:hover {
      transform: translateY(-4px);
      background: rgba(255, 255, 255, 0.08);
      border-color: rgba(255, 255, 255, 0.28);
      box-shadow: 0 24px 50px -12px rgba(0, 0, 0, 0.65), inset 0 1px 2px rgba(255, 255, 255, 0.35);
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
          <a href="proyek.php" class="nav-item active">Proyek &amp; Riwayat</a>
          <a href="kontak.php" class="nav-item">Kontak</a>
        </nav>
      </div>
    </header>

    <!-- Konten Utama (HTML5 Semantic: <main>) -->
    <main class="main-content">
      <!-- Section 1: Pengantar Halaman Proyek -->
      <section class="section">
        <div class="section-label">// portofolio karya</div>
        <h1 class="hero-title">Proyek &amp; Pengalaman Kerja</h1>
        <p class="hero-bio">
          Dokumentasi komprehensif seluruh inisiatif perangkat lunak, kontribusi proyek sumber terbuka (open source), serta riwayat rekayasa sistem yang tersimpan pada basis data Supabase.
        </p>
      </section>

      <!-- Section 2: Elemen Table (Tabel Spesifikasi Proyek) -->
      <section class="section" id="table-section">
        <div class="section-label">// tabel data proyek</div>
        <h2 class="section-title">Matriks Spesifikasi Proyek (Supabase DB)</h2>
        <p style="color: #a1a1aa; font-size: 0.875rem; margin-bottom: 12px;">
          Tabel di bawah merangkum detail teknologi, peranan, dan status operasional dari setiap repositori:
        </p>

        <!-- Elemen Table dengan thead, tbody, th, td (HTML5 Semantic) -->
        <div class="table-container">
          <table class="project-table" style="min-width: 650px;">
            <thead>
              <tr>
                <th style="width: 50px; text-align: center;">No</th>
                <th>Nama Proyek</th>
                <th>Kategori</th>
                <th>Tech Stack</th>
                <th>Peran</th>
                <th>Status</th>
                <th>Aksi / Link</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($portofolio as $idx => $item): ?>
                <tr>
                  <td style="text-align: center; font-weight: bold; color: #ffffff;"><?= $idx + 1 ?></td>
                  <td><strong style="color: #ffffff;"><?= htmlspecialchars($item['nama']) ?></strong></td>
                  <td><?= htmlspecialchars($item['kategori']) ?></td>
                  <td><?= htmlspecialchars(is_array($item['teknologi']) ? implode(', ', $item['teknologi']) : $item['teknologi']) ?></td>
                  <td><?= htmlspecialchars($item['peran']) ?></td>
                  <td>
                    <?php 
                      $st = strtolower($item['status'] ?? '');
                      $badgeClass = ($st === 'aktif' || str_contains($st, 'prod')) ? 'status-active' : 'status-completed';
                    ?>
                    <span class="status-badge <?= $badgeClass ?>"><?= htmlspecialchars($item['status'] ?: 'Aktif') ?></span>
                  </td>
                  <td>
                    <?php if (!empty($item['link_url'])): ?>
                      <a href="<?= htmlspecialchars($item['link_url']) ?>" target="_blank" rel="noopener noreferrer" style="color: #fcfcfc; text-decoration: underline;">
                        <?= htmlspecialchars($item['link_text'] ?: 'Lihat Repo →') ?>
                      </a>
                    <?php else: ?>
                      <span style="color: #ababab;"><?= htmlspecialchars($item['link_text'] ?: '-') ?></span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Section 3: Detail Kartu Proyek dengan List Fitur (<ul>) -->
      <section class="section" id="detail-proyek">
        <div class="section-label">// rincian fitur</div>
        <h2 class="section-title">Highlight Fitur Unggulan</h2>

        <div class="project-showcase">
          <?php foreach ($portofolio as $p): ?>
            <?php 
              $fitur = (array)($p['fitur_kunci'] ?? []);
              if (empty($fitur)) continue;
              $st = strtolower($p['status'] ?? '');
              $badgeClass = ($st === 'aktif' || str_contains($st, 'prod')) ? 'status-active' : 'status-completed';
            ?>
            <article class="showcase-card">
              <div style="display: flex; align-items: center; justify-content: space-between;">
                <span class="status-badge <?= $badgeClass ?>"><?= htmlspecialchars($p['kategori']) ?></span>
                <span style="font-size: 0.75rem; color: #ababab; font-family: monospace;"><?= htmlspecialchars($p['tahun'] ?: '2026') ?></span>
              </div>
              
              <h3 style="color: #ffffff; font-size: 1.15rem; margin: 0;"><?= htmlspecialchars($p['nama']) ?></h3>
              <p style="color: #a1a1aa; font-size: 0.85rem; line-height: 1.6; margin: 0;">
                <?= htmlspecialchars($p['deskripsi']) ?>
              </p>

              <!-- Elemen List (<ul>): Fitur-fitur Dinamis dari Supabase -->
              <div style="margin-top: 4px;">
                <strong style="color: #fcfcfc; font-size: 0.8rem; text-transform: uppercase;">Fitur Kunci:</strong>
                <ul style="color: #a1a1aa; font-size: 0.825rem; padding-left: 18px; margin-top: 6px; line-height: 1.6;">
                  <?php foreach ($fitur as $f): ?>
                    <li><?= htmlspecialchars($f) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>

              <?php if (!empty($p['link_url'])): ?>
                <div style="margin-top: auto; padding-top: 12px;">
                  <a href="<?= htmlspecialchars($p['link_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="width: 100%; justify-content: center;">
                    <span><?= htmlspecialchars($p['link_text'] ?: 'Kunjungi Repositori') ?></span>
                  </a>
                </div>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Section Navigasi Lanjutan -->
      <section class="section" style="text-align: center; padding: 48px 24px; background: rgba(255, 255, 255, 0.045); backdrop-filter: blur(28px) saturate(190%); -webkit-backdrop-filter: blur(28px) saturate(190%); border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.14); box-shadow: 0 20px 48px -12px rgba(0, 0, 0, 0.5), inset 0 1px 1px rgba(255, 255, 255, 0.22);">
        <h2 style="color: #ffffff; font-size: 1.45rem; margin-bottom: 12px; font-weight: 700;">Ingin Mendiskusikan Proyek Baru?</h2>
        <p style="color: #d1d5db; font-size: 0.925rem; max-width: 550px; margin: 0 auto 24px auto; line-height: 1.6;">
          Silakan kirimkan pesan, pertanyaan, atau tawaran kerja sama melalui formulir kontak kami.
        </p>
        <a href="kontak.php" class="btn btn-primary">
          <span>Menuju Formulir Kontak &rarr;</span>
        </a>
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
          Database: <strong>Supabase</strong> &bull; Halaman: <strong>Proyek &amp; Riwayat</strong> &bull; Navigasi: <a href="index.php" style="color: #fcfcfc;">Beranda</a> | <a href="kontak.php" style="color: #fcfcfc;">Kontak</a>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>

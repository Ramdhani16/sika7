<?php
$title = 'Dashboard';
$active = 'dashboard';
require __DIR__ . '/../layout/header.php';

$kartu = [
    ['Mahasiswa', $totals['mahasiswa'], 'blue', 'M'],
    ['Program studi', $totals['prodi'], 'green', 'P'],
    ['Mata kuliah', $totals['matkul'], 'amber', 'K'],
    ['Data KRS', $totals['krs'], 'violet', 'R'],
];
$total = max(1, (int) $totals['mahasiswa']);
?>
<section class="hero">
  <div>
    <h1>Dashboard</h1>
    <p>Ringkasan data akademik saat ini.</p>
  </div>
  <div class="actions">
    <a class="btn light" href="index.php?action=index">Lihat Data Mahasiswa</a>
    <a class="btn outline" href="index.php?action=create">+ Tambah Mahasiswa</a>
  </div>
</section>

<section class="stats">
  <?php foreach ($kartu as [$label, $nilai, $warna, $huruf]): ?>
    <article class="card stat <?= e($warna) ?>">
      <span class="icon"><?= e($huruf) ?></span>
      <div><strong><?= e($nilai) ?></strong><span><?= e($label) ?></span></div>
    </article>
  <?php endforeach; ?>
</section>

<section class="grid">
  <article class="card">
    <h2>Mahasiswa per program studi</h2>
    <?php foreach ($perProdi as $p): ?>
      <div class="bar-row">
        <div class="bar-label">
          <span><span class="badge <?= e(strtolower($p['kode_prodi'])) ?>"><?= e($p['kode_prodi']) ?></span> <?= e($p['nama_prodi']) ?></span>
          <b><?= e($p['jumlah']) ?></b>
        </div>
        <progress max="<?= e($total) ?>" value="<?= e($p['jumlah']) ?>"></progress>
      </div>
    <?php endforeach; ?>
  </article>

  <article class="card">
    <h2>Mahasiswa terbaru</h2>
    <ul class="people">
      <?php foreach ($terbaru as $m): ?>
        <li>
          <span class="avatar"><?= e(inisial($m['nama'])) ?></span>
          <div><b><?= e($m['nama']) ?></b><small><?= e($m['nim']) ?></small></div>
          <span class="badge <?= e(strtolower($m['kode_prodi'])) ?>"><?= e($m['kode_prodi']) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </article>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>

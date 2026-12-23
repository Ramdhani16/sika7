<?php
$title = 'Data Mahasiswa';
$active = 'mahasiswa';
require __DIR__ . '/../layout/header.php';
$pesanStatus = ['tambah' => 'Data berhasil ditambahkan.', 'ubah' => 'Data berhasil diperbarui.', 'hapus' => 'Data berhasil dihapus.'];
?>
<div class="page-head">
  <div><h1>Data Mahasiswa</h1><p><?= e(count($mahasiswa)) ?> mahasiswa terdaftar</p></div>
  <a class="btn primary" href="index.php?action=create">+ Tambah Mahasiswa</a>
</div>

<?php if (isset($pesanStatus[$status])): ?>
  <div class="alert success" role="status"><?= e($pesanStatus[$status]) ?></div>
<?php endif; ?>

<div class="card">
  <div class="filters">
    <input type="search" id="cari" placeholder="Cari NIM, nama, atau email..." aria-label="Cari mahasiswa">
    <select id="filterProdi" aria-label="Filter program studi">
      <option value="">Semua program studi</option>
      <?php foreach ($prodiList as $p): ?>
        <option value="<?= e($p['kode_prodi']) ?>"><?= e($p['nama_prodi']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>NIM</th><th>Mahasiswa</th><th>Angkatan</th><th>Program Studi</th><th>Aksi</th></tr></thead>
      <tbody id="daftar">
      <?php foreach ($mahasiswa as $m): ?>
        <tr data-prodi="<?= e($m['kode_prodi']) ?>" data-cari="<?= e(mb_strtolower($m['nim'] . ' ' . $m['nama'] . ' ' . $m['email'])) ?>">
          <td><?= e($m['nim']) ?></td>
          <td>
            <div class="person"><span class="avatar"><?= e(inisial($m['nama'])) ?></span>
              <div><b><?= e($m['nama']) ?></b><small><?= e($m['email']) ?></small></div></div>
          </td>
          <td><?= e($m['angkatan']) ?></td>
          <td><span class="badge <?= e(strtolower($m['kode_prodi'])) ?>"><?= e($m['nama_prodi']) ?></span></td>
          <td class="aksi">
            <a class="btn small" href="index.php?action=edit&amp;nim=<?= e(urlencode($m['nim'])) ?>">Edit</a>
            <form method="post" action="index.php?action=delete" data-confirm="Hapus data <?= e($m['nama']) ?>?">
              <input type="hidden" name="nim" value="<?= e($m['nim']) ?>">
              <button class="btn small danger" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p id="kosong" class="empty" <?= $mahasiswa ? 'hidden' : '' ?>>Tidak ada data yang cocok.</p>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

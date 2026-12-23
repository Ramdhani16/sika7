<?php if ($errors): ?>
  <div class="alert error" role="alert">
    <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
  </div>
<?php endif; ?>
<form method="post" class="card form">
  <label>NIM
    <input name="nim" value="<?= e($data['nim']) ?>" maxlength="8" inputmode="numeric" pattern="\d{8}" required <?= $kunciNim ? 'readonly' : '' ?>>
  </label>
  <label>Angkatan
    <input name="angkatan" type="number" min="2000" max="<?= e((int) date('Y') + 1) ?>" value="<?= e($data['angkatan']) ?>" required>
  </label>
  <label class="full">Nama lengkap
    <input name="nama" value="<?= e($data['nama']) ?>" minlength="3" maxlength="100" required>
  </label>
  <label>Email
    <input name="email" type="email" value="<?= e($data['email']) ?>" maxlength="100" required>
  </label>
  <label>Program studi
    <select name="id_prodi" required>
      <option value="">Pilih program studi</option>
      <?php foreach ($prodiList as $p): ?>
        <option value="<?= e($p['id_prodi']) ?>" <?= (string) $data['id_prodi'] === (string) $p['id_prodi'] ? 'selected' : '' ?>><?= e($p['nama_prodi']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <div class="full actions">
    <button class="btn primary" type="submit">Simpan</button>
    <a class="btn" href="index.php?action=index">Batal</a>
  </div>
</form>

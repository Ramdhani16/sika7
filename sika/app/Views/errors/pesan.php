<?php $title = 'Terjadi kendala'; $active = ''; require __DIR__ . '/../layout/header.php'; ?>
<div class="card empty">
  <h1><?= e((string) http_response_code()) ?></h1>
  <p><?= e($pesan) ?></p>
  <a class="btn primary" href="index.php">Kembali ke Dashboard</a>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>

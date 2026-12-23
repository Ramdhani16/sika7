<?php
require_once __DIR__ . '/../app/Core/helpers.php';
require_once __DIR__ . '/../app/Entities/Mahasiswa.php';
require_once __DIR__ . '/../app/Entities/Dosen.php';

$daftar = [
    new Mahasiswa('24010001', 'Ayu Lestari', 'ayu@example.ac.id', 2024),
    new Mahasiswa('24020001', 'Budi Santoso', 'budi@example.ac.id', 2024),
    new Dosen('0801019001', 'Dewi Anggraini', 'dewi@example.ac.id'),
    new Dosen('0802028802', 'Hendra Wijaya', 'hendra@example.ac.id'),
];
$title = 'Uji OOP';
$active = '';
require __DIR__ . '/../app/Views/layout/header.php';
?>
<div class="page-head"><div><h1>Uji OOP</h1><p>Object, inheritance, dan method override</p></div></div>
<div class="card table-wrap">
  <table>
    <thead><tr><th>Class</th><th>getPeran()</th><th>labelIdentitas() (override)</th><th>getNama() dari parent</th><th>getEmail() dari parent</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $o): ?>
      <tr>
        <td><code><?= e(get_class($o)) ?></code></td>
        <td><span class="badge"><?= e($o->getPeran()) ?></span></td>
        <td><?= e($o->labelIdentitas()) ?></td>
        <td><?= e($o->getNama()) ?></td>
        <td><?= e($o->getEmail()) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../app/Views/layout/footer.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> - SIKA</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="navbar">
  <div class="container">
    <a class="brand" href="index.php"><span class="logo">S</span><span><b>SIKA</b><small>Sistem Informasi Akademik</small></span></a>
    <nav>
      <a href="index.php?action=dashboard" class="<?= $active === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
      <a href="index.php?action=index" class="<?= $active === 'mahasiswa' ? 'active' : '' ?>">Data Mahasiswa</a>
    </nav>
  </div>
</header>
<main class="container">

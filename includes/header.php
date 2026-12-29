<?php
// Kerangka halaman dashboard. Set $title dan $active sebelum meng-include.
$u = user();
$menu = [
    'dashboard'    => ['Dashboard', 'dashboard/'],
    'products'     => ['Produk', 'products/'],
    'transactions' => ['Transaksi', 'transactions/'],
    'reports'      => ['Laporan', 'reports/'],
    'settings'     => ['Pengaturan', 'settings/'],
];
$flash = flash();
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Dashboard') ?> – <?= APP_NAME ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
<script>try{var t=localStorage.getItem('jm-theme');if(!t)t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';document.documentElement.dataset.theme=t}catch(e){}</script>
</head>
<body>
<nav><div class="nv">
  <a class="logo" href="<?= BASE_URL ?>/dashboard/"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2.2l2.2 11h10.2L19.8 7.5H6"/><circle cx="9.5" cy="19.5" r="1.2" fill="#fff"/><circle cx="16.5" cy="19.5" r="1.2" fill="#fff"/></svg></span><?= APP_NAME ?></a>
  <?php foreach ($menu as $key => [$label, $href]): ?>
    <a class="l <?= ($active ?? '') === $key ? 'on' : '' ?>" href="<?= BASE_URL . '/' . $href ?>"><?= $label ?></a>
  <?php endforeach; ?>
  <a class="l" href="<?= BASE_URL ?>/">Lihat Toko</a>
  <span class="tag"><?= e($u['name']) ?> · <?= e($u['role']) ?></span>
  <a class="btn o s" href="<?= BASE_URL ?>/logout.php">Keluar</a>
</div></nav>
<main class="wrap">
<?php if ($flash): ?><div class="flash <?= $flash[1] ?>"><?= e($flash[0]) ?></div><?php endif; ?>

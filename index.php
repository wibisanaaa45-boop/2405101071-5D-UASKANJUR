<?php require __DIR__ . '/config/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= APP_NAME ?> – Kantin Kampus</title>
<meta name="claude:search" content="Website toko kantin kampus JUJUR MART. Pengunjung melihat katalog makanan dan minuman, memasukkan ke keranjang, checkout dengan QRIS, melihat riwayat, serta masuk ke dashboard admin dan manager. Tema biru, putih, abu-abu dengan font Poppins.">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%232563EB'/%3E%3Ctext x='50' y='68' font-size='56' text-anchor='middle'%3E%F0%9F%9B%92%3C/text%3E%3C/svg%3E">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav><div class="nv">
<a class="logo" href="#home"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2.2l2.2 11h10.2L19.800 7.500H6"/><circle cx="9.500" cy="19.500" r="1.200" fill="#fff"/><circle cx="16.500" cy="19.500" r="1.200" fill="#fff"/></svg></span>JUJUR MART</a>
<a class="l" href="#home">Beranda</a><a class="l" href="#katalog">Katalog</a>
<a class="l" href="#keranjang" id="nc">Keranjang (0)</a><a class="l" href="#riwayat">Riwayat</a>
<a class="btn s" href="login.php">Login Admin</a><button class="tg" id="tg" onclick="toggleTheme()" aria-label="Ganti mode terang atau gelap"></button>
</div></nav>
<main class="wrap" id="app"></main>
<footer><span class="ic big"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2.2l2.2 11h10.2L19.800 7.500H6"/><circle cx="9.500" cy="19.500" r="1.200" fill="#fff"/><circle cx="16.500" cy="19.500" r="1.200" fill="#fff"/></svg></span><b>JUJUR MART</b>Kantin kampus yang jujur, murah, dan praktis.<br>Buka Senin–Jumat · 07.00–16.00</footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>

<?php
require __DIR__ . '/../includes/functions.php';
require_login();
$pdo = db();

$s = $pdo->query("SELECT
    COALESCE(SUM(CASE WHEN status='Lunas' THEN total END),0) revenue,
    COALESCE(SUM(CASE WHEN status='Lunas' AND DATE(created_at)=CURDATE() THEN total END),0) today,
    COUNT(*) orders, SUM(status='Menunggu') pending FROM orders")->fetch();
$prod = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$low = $pdo->prepare('SELECT name, stock FROM products WHERE stock < ? ORDER BY stock, name');
$low->execute([LOW_STOCK]);
$low = $low->fetchAll();
$recent = $pdo->query('SELECT * FROM orders ORDER BY id DESC LIMIT 8')->fetchAll();

$title = 'Dashboard'; $active = 'dashboard';
require __DIR__ . '/../includes/header.php';
?>
<h2>Dashboard</h2>
<div class="stats">
  <div class="card"><small>Pendapatan total</small><b><?= rupiah((int) $s['revenue']) ?></b></div>
  <div class="card"><small>Pendapatan hari ini</small><b><?= rupiah((int) $s['today']) ?></b></div>
  <div class="card"><small>Transaksi</small><b><?= (int) $s['orders'] ?></b></div>
  <div class="card"><small>Menunggu bayar</small><b><?= (int) $s['pending'] ?></b></div>
  <div class="card"><small>Produk</small><b><?= (int) $prod ?></b></div>
</div>
<div class="two">
  <div class="card tw">
    <b>Transaksi terbaru</b>
    <table><tr><th>Kode</th><th>Waktu</th><th>Pemesan</th><th class="num">Total</th><th>Status</th></tr>
    <?php foreach ($recent as $o): ?>
      <tr><td><?= e($o['code']) ?></td><td><?= tgl($o['created_at']) ?></td><td><?= e($o['customer']) ?></td>
          <td class="num"><?= rupiah((int) $o['total']) ?></td><td><span class="tag"><?= e($o['status']) ?></span></td></tr>
    <?php endforeach; if (!$recent): ?><tr><td colspan="5" class="muted">Belum ada transaksi.</td></tr><?php endif; ?>
    </table>
  </div>
  <div class="card">
    <b>Stok menipis (&lt; <?= LOW_STOCK ?>)</b>
    <?php foreach ($low as $p): ?>
      <div class="row"><span><?= e($p['name']) ?></span><span class="tag warn">sisa <?= (int) $p['stock'] ?></span></div>
    <?php endforeach; if (!$low): ?><p class="muted">Semua stok aman.</p><?php endif; ?>
    <?php if (user()['role'] === 'admin'): ?><p><a class="btn s" href="<?= BASE_URL ?>/products/">Kelola stok</a></p><?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php';

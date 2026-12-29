<?php
require __DIR__ . '/../includes/functions.php';
require_login();
$pdo = db();

$valid = fn($d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $d) ? $d : null;
$to   = $valid($_GET['to'] ?? null)   ?: date('Y-m-d');
$from = $valid($_GET['from'] ?? null) ?: date('Y-m-d', strtotime('-29 days'));

$daily = $pdo->prepare("SELECT DATE(created_at) d, COUNT(*) n, SUM(total) t FROM orders WHERE status='Lunas' AND DATE(created_at) BETWEEN ? AND ? GROUP BY d ORDER BY d DESC");
$daily->execute([$from, $to]);
$daily = $daily->fetchAll();

if (($_GET['export'] ?? '') === 'csv') {       // unduh CSV harian
    header('Content-Type: text/csv; charset=utf-8');
    header("Content-Disposition: attachment; filename=laporan-$from-sd-$to.csv");
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Tanggal', 'Jumlah Transaksi', 'Pendapatan']);
    foreach ($daily as $r) fputcsv($out, [$r['d'], $r['n'], $r['t']]);
    exit;
}

$top = $pdo->prepare("SELECT i.name, SUM(i.qty) q, SUM(i.qty*i.price) t FROM order_items i JOIN orders o ON o.id=i.order_id
    WHERE o.status='Lunas' AND DATE(o.created_at) BETWEEN ? AND ? GROUP BY i.product_id, i.name ORDER BY q DESC, t DESC LIMIT 10");
$top->execute([$from, $to]);
$top = $top->fetchAll();

$cat = $pdo->prepare("SELECT p.category c, SUM(i.qty) q, SUM(i.qty*i.price) t FROM order_items i JOIN orders o ON o.id=i.order_id JOIN products p ON p.id=i.product_id
    WHERE o.status='Lunas' AND DATE(o.created_at) BETWEEN ? AND ? GROUP BY p.category");
$cat->execute([$from, $to]);
$cat = $cat->fetchAll();

$rev = array_sum(array_column($daily, 't')); $cnt = array_sum(array_column($daily, 'n'));
$max = max(array_merge([1], array_map('intval', array_column($daily, 't'))));
$title = 'Laporan'; $active = 'reports';
require __DIR__ . '/../includes/header.php';
?>
<h2>Laporan Penjualan</h2>
<form class="card inl" method="get" style="margin-bottom:16px">
  <label>Dari</label><input type="date" name="from" value="<?= e($from) ?>" style="max-width:170px">
  <label>Sampai</label><input type="date" name="to" value="<?= e($to) ?>" style="max-width:170px">
  <button class="btn s">Tampilkan</button>
  <a class="btn o s" href="?from=<?= e($from) ?>&to=<?= e($to) ?>&export=csv">Unduh CSV</a>
</form>
<div class="stats">
  <div class="card"><small>Pendapatan</small><b><?= rupiah((int) $rev) ?></b></div>
  <div class="card"><small>Transaksi lunas</small><b><?= (int) $cnt ?></b></div>
  <div class="card"><small>Rata-rata / transaksi</small><b><?= rupiah($cnt ? (int) round($rev / $cnt) : 0) ?></b></div>
</div>
<div class="two">
  <div class="card tw"><b>Per hari</b>
    <table><tr><th>Tanggal</th><th class="num">Transaksi</th><th class="num">Pendapatan</th><th style="width:30%"></th></tr>
    <?php foreach ($daily as $r): ?>
      <tr><td><?= date('d/m/Y', strtotime($r['d'])) ?></td><td class="num"><?= $r['n'] ?></td><td class="num"><?= rupiah((int) $r['t']) ?></td>
          <td><div class="bar"><i style="width:<?= round($r['t'] / $max * 100) ?>%"></i></div></td></tr>
    <?php endforeach; if (!$daily): ?><tr><td colspan="4" class="muted">Belum ada penjualan pada rentang ini.</td></tr><?php endif; ?>
    </table>
  </div>
  <div>
    <div class="card tw"><b>Produk terlaris</b>
      <table><tr><th>Produk</th><th class="num">Terjual</th><th class="num">Omzet</th></tr>
      <?php foreach ($top as $r): ?><tr><td><?= e($r['name']) ?></td><td class="num"><?= $r['q'] ?></td><td class="num"><?= rupiah((int) $r['t']) ?></td></tr>
      <?php endforeach; if (!$top): ?><tr><td colspan="3" class="muted">Belum ada data.</td></tr><?php endif; ?></table>
    </div><br>
    <div class="card tw"><b>Per kategori</b>
      <table><tr><th>Kategori</th><th class="num">Terjual</th><th class="num">Omzet</th></tr>
      <?php foreach ($cat as $r): ?><tr><td><?= e($r['c']) ?></td><td class="num"><?= $r['q'] ?></td><td class="num"><?= rupiah((int) $r['t']) ?></td></tr>
      <?php endforeach; if (!$cat): ?><tr><td colspan="3" class="muted">Belum ada data.</td></tr><?php endif; ?></table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php';

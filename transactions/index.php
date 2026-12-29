<?php
require __DIR__ . '/../includes/functions.php';
require_login();
$pdo = db();

$status = in_array($_GET['status'] ?? '', ['Lunas', 'Menunggu'], true) ? $_GET['status'] : '';
$q = trim($_GET['q'] ?? '');
$sql = "SELECT o.*, (SELECT GROUP_CONCAT(CONCAT(i.name, ' ×', i.qty) SEPARATOR ', ') FROM order_items i WHERE i.order_id = o.id) items FROM orders o WHERE 1";
$args = [];
if ($status) { $sql .= ' AND o.status = ?'; $args[] = $status; }
if ($q !== '') { $sql .= ' AND (o.code LIKE ? OR o.customer LIKE ?)'; $args[] = "%$q%"; $args[] = "%$q%"; }
$st = $pdo->prepare($sql . ' ORDER BY o.id DESC LIMIT 200');
$st->execute($args);
$rows = $st->fetchAll();

$title = 'Transaksi'; $active = 'transactions';
require __DIR__ . '/../includes/header.php';
?>
<h2>Transaksi</h2>
<form class="card inl" method="get" style="margin-bottom:16px">
  <input name="q" placeholder="Cari kode atau nama pemesan" value="<?= e($q) ?>" style="max-width:280px">
  <select name="status" style="max-width:160px">
    <option value="">Semua status</option>
    <?php foreach (['Lunas', 'Menunggu'] as $s): ?><option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
  </select>
  <button class="btn s">Filter</button>
</form>
<div class="card tw">
<table>
  <tr><th>Kode</th><th>Waktu</th><th>Pemesan</th><th>Item</th><th class="num">Total</th><th>Status</th></tr>
  <?php foreach ($rows as $o): ?>
  <tr><td><?= e($o['code']) ?></td><td><?= tgl($o['created_at']) ?></td><td><?= e($o['customer']) ?></td><td><?= e($o['items']) ?></td>
      <td class="num"><?= rupiah((int) $o['total']) ?></td><td><span class="tag"><?= e($o['status']) ?></span></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="6" class="muted">Tidak ada transaksi.</td></tr><?php endif; ?>
</table>
</div>
<p class="muted"><small>Menampilkan maksimal 200 transaksi terbaru.</small></p>
<?php require __DIR__ . '/../includes/footer.php';

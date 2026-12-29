<?php
require __DIR__ . '/../includes/functions.php';
require_login();
$pdo = db();
$isAdmin = user()['role'] === 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (!$isAdmin) { http_response_code(403); exit('Hanya admin yang boleh mengubah produk.'); }
    $act = $_POST['action'] ?? '';
    $id  = (int) ($_POST['id'] ?? 0);
    try {
        if ($act === 'delta') {                       // tombol − / + / +10
            $d = max(-1000, min(1000, (int) ($_POST['delta'] ?? 0)));
            $pdo->prepare('UPDATE products SET stock = GREATEST(0, CAST(stock AS SIGNED) + ?) WHERE id = ?')->execute([$d, $id]);
            flash('Stok diperbarui.');
        } elseif ($act === 'add_stock') {             // form Tambah Stok
            $q = (int) ($_POST['qty'] ?? 0);
            if ($q < 1 || $q > 100000) throw new RuntimeException('Jumlah harus lebih dari 0.');
            $pdo->prepare('UPDATE products SET stock = stock + ? WHERE id = ?')->execute([$q, $id]);
            flash("Stok bertambah $q.");
        } elseif ($act === 'price') {
            $p = (int) ($_POST['price'] ?? -1);
            if ($p < 0 || $p > 10000000) throw new RuntimeException('Harga tidak valid.');
            $pdo->prepare('UPDATE products SET price = ? WHERE id = ?')->execute([$p, $id]);
            flash('Harga disimpan.');
        } elseif ($act === 'add') {
            $name = cut(trim($_POST['name'] ?? ''), 60);
            $cat = $_POST['category'] ?? '';
            $p = (int) ($_POST['price'] ?? -1); $st = (int) ($_POST['stock'] ?? -1);
            if ($name === '' || !in_array($cat, ['Makanan', 'Minuman'], true) || $p < 0 || $st < 0) throw new RuntimeException('Data produk belum lengkap.');
            $pdo->prepare('INSERT INTO products (name, category, price, stock) VALUES (?,?,?,?)')->execute([$name, $cat, $p, $st]);
            flash('Produk ditambahkan.');
        }
    } catch (RuntimeException $e) { flash($e->getMessage(), 'err'); }
    redirect(BASE_URL . '/products/' . ($id ? '#p' . $id : ''));
}

$list = $pdo->query('SELECT * FROM products ORDER BY id')->fetchAll();
$title = 'Produk'; $active = 'products';
require __DIR__ . '/../includes/header.php';
?>
<h2>Produk &amp; Stok</h2>
<?php if ($isAdmin): ?>
<div class="two">
  <form class="card" method="post">
    <b>Tambah Stok</b><?= csrf_field() ?><input type="hidden" name="action" value="add_stock">
    <div class="inl">
      <select name="id"><?php foreach ($list as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['name']) ?> (stok <?= $p['stock'] ?>)</option><?php endforeach; ?></select>
      <input type="number" name="qty" min="1" value="10" style="max-width:90px">
      <button class="btn">Tambah</button>
    </div>
  </form>
  <details class="card"><summary><b>Tambah produk baru</b></summary>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="add">
      <label>Nama</label><input name="name" required maxlength="60">
      <div class="inl"><div><label>Kategori</label><select name="category"><option>Makanan</option><option>Minuman</option></select></div>
        <div><label>Harga (Rp)</label><input type="number" name="price" min="0" required></div>
        <div><label>Stok</label><input type="number" name="stock" min="0" value="0" required></div></div>
      <br><button class="btn s">Simpan produk</button>
    </form>
  </details>
</div><br>
<?php endif; ?>
<div class="card tw">
<table>
  <tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr>
  <?php foreach ($list as $p): ?>
  <tr id="p<?= $p['id'] ?>">
    <td><?= e($p['name']) ?></td><td><?= e($p['category']) ?></td>
    <?php if ($isAdmin): ?>
    <td><form method="post" class="inl"><?= csrf_field() ?><input type="hidden" name="action" value="price"><input type="hidden" name="id" value="<?= $p['id'] ?>">
        <input type="number" name="price" min="0" value="<?= $p['price'] ?>" style="width:110px"><button class="btn o s">Simpan</button></form></td>
    <td><form method="post" class="inl q"><?= csrf_field() ?><input type="hidden" name="action" value="delta"><input type="hidden" name="id" value="<?= $p['id'] ?>">
        <button name="delta" value="-1">−</button><b class="<?= $p['stock'] < LOW_STOCK ? 'low' : '' ?>"><?= $p['stock'] ?></b>
        <button name="delta" value="1">+</button><button name="delta" value="10" style="width:auto;padding:0 8px">+10</button></form></td>
    <?php else: ?>
    <td><?= rupiah((int) $p['price']) ?></td><td><b class="<?= $p['stock'] < LOW_STOCK ? 'low' : '' ?>"><?= $p['stock'] ?></b></td>
    <?php endif; ?>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php if (!$isAdmin): ?><p class="muted">Manager hanya dapat melihat. Perubahan harga dan stok dilakukan oleh admin.</p><?php endif;
require __DIR__ . '/../includes/footer.php';

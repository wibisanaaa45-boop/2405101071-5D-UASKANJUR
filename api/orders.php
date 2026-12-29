<?php
// POST /api/orders.php          – buat pesanan {name, items:[{id,qty}]} (total dihitung server)
// GET  /api/orders.php?ids=JM-001,JM-002 – riwayat/struk milik pelanggan
require __DIR__ . '/../includes/functions.php';
api_boot();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $b = body();
    $name = cut(trim((string) ($b['name'] ?? '')), 60) ?: 'Mahasiswa';
    $items = $b['items'] ?? null;
    if (!is_array($items) || !$items || count($items) > 30) throw new ApiError('Keranjang kosong.');

    $want = []; // gabungkan produk yang sama
    foreach ($items as $it) {
        $id = int_in($it['id'] ?? null, 1, 1000000000);
        $want[$id] = ($want[$id] ?? 0) + int_in($it['qty'] ?? null, 1, 99);
    }

    $pdo->beginTransaction();
    try {
        $total = 0; $rows = [];
        $q = $pdo->prepare('SELECT * FROM products WHERE id = ? FOR UPDATE');
        foreach ($want as $id => $qty) {
            $q->execute([$id]);
            $p = $q->fetch();
            if (!$p) throw new ApiError('Produk tidak ditemukan.', 404);
            if ($qty > $p['stock']) throw new ApiError("Stok {$p['name']} tidak cukup.", 409);
            $total += $p['price'] * $qty;
            $rows[] = [$p, $qty];
        }
        $pdo->prepare('INSERT INTO orders (code, customer, total, created_at) VALUES (?, ?, ?, ?)')
            ->execute([bin2hex(random_bytes(8)), $name, $total, date('Y-m-d H:i:s')]);
        $oid = (int) $pdo->lastInsertId();
        $pdo->prepare('UPDATE orders SET code = ? WHERE id = ?')->execute(['JM-' . str_pad((string) $oid, 3, '0', STR_PAD_LEFT), $oid]);
        $ins = $pdo->prepare('INSERT INTO order_items (order_id, product_id, name, qty, price) VALUES (?, ?, ?, ?, ?)');
        foreach ($rows as [$p, $qty]) $ins->execute([$oid, $p['id'], $p['name'], $qty, $p['price']]);
        $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }

    $o = $pdo->prepare('SELECT * FROM orders WHERE id = ?'); $o->execute([$oid]);
    json_out(fmt_order($o->fetch()), 201);
}

$codes = array_slice(array_filter(explode(',', (string) ($_GET['ids'] ?? '')), fn($c) => preg_match('/^JM-\d+$/', $c)), 0, 50);
$out = [];
$q = $pdo->prepare('SELECT * FROM orders WHERE code = ?');
foreach ($codes as $c) { $q->execute([$c]); if ($o = $q->fetch()) $out[] = fmt_order($o); }
json_out($out);

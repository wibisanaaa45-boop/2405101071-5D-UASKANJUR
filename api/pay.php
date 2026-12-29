<?php
// POST /api/pay.php?id=JM-001 – tandai lunas + kurangi stok (atomik).
// Ini SIMULASI QRIS. Untuk produksi, panggil logika ini dari webhook payment gateway
// (Midtrans/Xendit, dsb.) setelah memverifikasi tanda tangannya, bukan dari browser.
require __DIR__ . '/../includes/functions.php';
api_boot();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new ApiError('Metode tidak diizinkan.', 405);

$pdo = db();
$pdo->beginTransaction();
try {
    $q = $pdo->prepare('SELECT * FROM orders WHERE code = ? FOR UPDATE');
    $q->execute([(string) ($_GET['id'] ?? '')]);
    $o = $q->fetch();
    if (!$o) throw new ApiError('Pesanan tidak ditemukan.', 404);
    if ($o['status'] !== 'Lunas') {
        $items = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ?');
        $items->execute([$o['id']]);
        $upd = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
        foreach ($items->fetchAll() as $i) {
            $upd->execute([$i['qty'], $i['product_id'], $i['qty']]);
            if ($upd->rowCount() === 0) throw new ApiError("Stok {$i['name']} tidak cukup.", 409);
        }
        $pdo->prepare("UPDATE orders SET status = 'Lunas', paid_at = ? WHERE id = ?")->execute([date('Y-m-d H:i:s'), $o['id']]);
    }
    $pdo->commit();
} catch (Throwable $e) { $pdo->rollBack(); throw $e; }

$q = $pdo->prepare('SELECT * FROM orders WHERE id = ?'); $q->execute([$o['id']]);
json_out(fmt_order($q->fetch()));

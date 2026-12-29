<?php
// GET /api/products.php – daftar produk untuk toko
require __DIR__ . '/../includes/functions.php';
api_boot();
json_out(db()->query('SELECT id, name, category, price, stock FROM products ORDER BY id')->fetchAll());

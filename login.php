<?php
require __DIR__ . '/includes/functions.php';
if (user()) redirect(BASE_URL . '/dashboard/');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $pdo = db();
    $pdo->prepare('DELETE FROM login_attempts WHERE attempted_at < ?')->execute([date('Y-m-d H:i:s', time() - 900)]);
    $n = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > ?');
    $n->execute([$ip, date('Y-m-d H:i:s', time() - 300)]);
    if ((int) $n->fetchColumn() >= 5) {
        $error = 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.';
    } else {
        $q = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $q->execute([trim($_POST['username'] ?? '')]);
        $u = $q->fetch();
        if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int) $u['id'], 'username' => $u['username'], 'name' => $u['name'], 'role' => $u['role']];
            $pdo->prepare('DELETE FROM login_attempts WHERE ip = ?')->execute([$ip]);
            redirect(BASE_URL . '/dashboard/');
        }
        $pdo->prepare('INSERT INTO login_attempts (ip, attempted_at) VALUES (?, ?)')->execute([$ip, date('Y-m-d H:i:s')]);
        $error = 'Username atau kata sandi salah.';
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login – <?= APP_NAME ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
<script>try{var t=localStorage.getItem('jm-theme');if(!t)t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';document.documentElement.dataset.theme=t}catch(e){}</script>
</head>
<body class="login-page">
<form class="card login-card" method="post" autocomplete="on">
  <div style="text-align:center">
    <span class="ic big"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2.2l2.2 11h10.2L19.8 7.5H6"/><circle cx="9.5" cy="19.5" r="1.2" fill="#fff"/><circle cx="16.5" cy="19.5" r="1.2" fill="#fff"/></svg></span>
    <h2 style="margin:0">Login Admin</h2>
    <small class="muted">Khusus admin dan manager</small>
  </div>
  <?php if ($error): ?><div class="flash err" style="margin-top:14px"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <label for="u">Username</label>
  <input id="u" name="username" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
  <label for="p">Kata sandi</label>
  <input id="p" name="password" type="password" required>
  <br><br>
  <button class="btn" style="width:100%">Masuk</button>
  <p class="muted" style="text-align:center;margin-top:12px"><small>Demo: admin / admin123 · manager / manager123</small></p>
  <p style="text-align:center"><a href="<?= BASE_URL ?>/">← Kembali ke toko</a></p>
</form>
</body>
</html>

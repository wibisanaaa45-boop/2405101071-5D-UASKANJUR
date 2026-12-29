<?php
require __DIR__ . '/../includes/functions.php';
require_login();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $q = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
    $q->execute([user()['id']]);
    $hash = $q->fetchColumn();
    $new = $_POST['new'] ?? '';
    if (!password_verify($_POST['current'] ?? '', $hash)) flash('Kata sandi saat ini salah.', 'err');
    elseif (strlen($new) < 8) flash('Kata sandi baru minimal 8 karakter.', 'err');
    elseif ($new !== ($_POST['confirm'] ?? '')) flash('Konfirmasi kata sandi tidak sama.', 'err');
    else {
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), user()['id']]);
        session_regenerate_id(true);
        flash('Kata sandi berhasil diganti.');
    }
    redirect(BASE_URL . '/settings/');
}

$title = 'Pengaturan'; $active = 'settings';
require __DIR__ . '/../includes/header.php';
?>
<h2>Pengaturan Akun</h2>
<div class="two">
  <div class="card">
    <b>Profil</b>
    <div class="row"><span>Nama</span><span><?= e(user()['name']) ?></span></div>
    <div class="row"><span>Username</span><span><?= e(user()['username']) ?></span></div>
    <div class="row"><span>Peran</span><span class="tag"><?= e(user()['role']) ?></span></div>
  </div>
  <form class="card" method="post" autocomplete="off">
    <b>Ganti kata sandi</b><?= csrf_field() ?>
    <label>Kata sandi saat ini</label><input type="password" name="current" required>
    <label>Kata sandi baru (min. 8 karakter)</label><input type="password" name="new" required minlength="8">
    <label>Ulangi kata sandi baru</label><input type="password" name="confirm" required minlength="8">
    <br><br><button class="btn">Simpan</button>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php';

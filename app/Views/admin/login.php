<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;

require_once HPT_ROOT . '/app/Views/admin/partials/fields.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />
  <title>Đăng nhập · HPT Admin</title>
  <link rel="icon" href="<?= e(asset(brand_image('favicon')['path'])) ?>" type="<?= e(brand_image('favicon')['type']) ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <script>try { document.documentElement.dataset.theme = localStorage.getItem('hpt_admin_theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'); } catch (e) {}</script>
  <link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>" />
</head>
<body>
  <main class="adm-login">
    <form class="adm-card" method="post" action="<?= e(url('/admin/login')) ?>">
      <img class="adm-brand-mark" src="<?= e(asset(brand_image('favicon')['path'])) ?>" width="32" height="32" alt="">
      <h1>Đăng nhập quản trị</h1>
      <p class="adm-muted" style="margin-bottom:18px;">Hải Phòng Tech Media</p>
<?php if ($error !== ''): ?>
      <div class="adm-alert" role="alert"><?= e($error) ?></div>
<?php endif; ?>
      <?= Csrf::field() ?>
      <?= adm_input('email', 'Email', $email, ['type' => 'email', 'required' => true, 'autocomplete' => 'username', 'autofocus' => true]) ?>
      <?= adm_input('password', 'Mật khẩu', '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
      <button type="submit" class="adm-btn adm-btn-primary">Đăng nhập</button>
    </form>
  </main>
</body>
</html>

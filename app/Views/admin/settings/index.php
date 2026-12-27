<?php

declare(strict_types=1);

use App\Controllers\Admin\SettingController;
use App\Services\MailSettings;
use Core\Auth;
use Core\Csrf;

defined('HPT_APP') or exit;

$groups = ['general' => 'Thông tin chung', 'contact' => 'Liên hệ', 'seo' => 'SEO', 'social' => 'Mạng xã hội', 'tracking' => 'Đo lường (Google Tag Manager)'];
$isAdmin = Auth::isAdmin();
?>
<div class="adm-head"><h1>Cài đặt hệ thống</h1>
  <nav class="adm-chips" aria-label="Đi tới"><?php if ($isAdmin): ?><a class="adm-chip" href="#set-mail">Email báo giá</a><?php endif; ?><a class="adm-chip" href="#set-general">Chung</a><a class="adm-chip" href="#set-contact">Liên hệ</a><a class="adm-chip" href="#set-seo">SEO</a><a class="adm-chip" href="#set-social">Mạng xã hội</a><a class="adm-chip" href="#set-tracking">GTM</a><a class="adm-chip" href="#account">Mật khẩu</a></nav>
</div>

<div class="adm-grid adm-grid-main">
  <div>
<?php if ($mail !== null): ?>
  <form class="adm-card adm-mail" id="set-mail" method="post" action="<?= e(url('/admin/settings/mail')) ?>" data-ajax>
    <?= Csrf::field() ?>
    <h2 class="adm-card-title">Email nhận yêu cầu báo giá</h2>
    <?= adm_switch('mail_enabled', 'Gửi email mỗi khi khách gửi yêu cầu báo giá', $mail['enabled']) ?>
    <p class="adm-mail-status<?= $mail['problem'] !== null ? ' is-bad' : ($mail['last'] === null ? '' : ($mail['last']['ok'] ? ' is-ok' : ' is-bad')) ?>" data-mail-status role="status">
<?php if ($mail['problem'] !== null): ?>
      Chưa gửi được: <?= e($mail['problem']) ?>
<?php elseif ($mail['last'] !== null): ?>
      Lần gửi gần nhất <?= format_date($mail['last']['at'], 'H:i d/m/Y') ?>: <?= $mail['last']['ok'] ? 'thành công' : 'thất bại' ?> — <?= e($mail['last']['detail']) ?>
<?php else: ?>
      Chưa gửi thư nào. Bấm “Lưu &amp; gửi thử” để kiểm tra.
<?php endif; ?>
    </p>
    <div class="adm-grid adm-grid-2">
      <?= adm_input('mail_to', 'Email nhận báo giá', implode(', ', $mail['to']), ['required' => true, 'maxlength' => 500, 'inputmode' => 'email'], null, 'Nhiều email cách nhau bằng dấu phẩy') ?>
      <?= adm_input('mail_from', 'Email gửi', $mail['from'], ['type' => 'email', 'required' => true, 'maxlength' => 190]) ?>
    </div>
    <div class="adm-mail-presets" role="group" aria-label="Điền nhanh máy chủ">
      <span class="adm-label">Điền nhanh:</span>
      <button type="button" class="adm-btn adm-btn-sm" data-mail-preset="mail.haiphongtech.vn|465|ssl">Mail công ty · 465 SSL</button>
      <button type="button" class="adm-btn adm-btn-sm" data-mail-preset="mail.haiphongtech.vn|587|tls">Mail công ty · 587 TLS</button>
      <button type="button" class="adm-btn adm-btn-sm" data-mail-preset="smtp.gmail.com|587|tls">Gmail · 587 TLS</button>
    </div>
    <div class="adm-grid adm-mail-server">
      <?= adm_input('mail_host', 'Máy chủ SMTP', $mail['host'], ['required' => true, 'maxlength' => 190, 'autocapitalize' => 'off', 'spellcheck' => 'false']) ?>
      <?= adm_input('mail_port', 'Cổng', $mail['port'], ['type' => 'number', 'required' => true, 'min' => 1, 'max' => 65535]) ?>
      <?= adm_select('mail_encryption', 'Mã hóa', MailSettings::ENCRYPTIONS, $mail['encryption']) ?>
    </div>
    <div class="adm-grid adm-grid-2">
      <?= adm_input('mail_username', 'Tên đăng nhập SMTP', $mail['username'], ['maxlength' => 190, 'autocomplete' => 'off', 'autocapitalize' => 'off', 'spellcheck' => 'false'], null, 'Thường là chính email gửi') ?>
      <?= adm_input('mail_password', 'Mật khẩu email', '', ['type' => 'password', 'maxlength' => 255, 'autocomplete' => 'new-password', 'placeholder' => $mail['has_password'] ? '••••••••  (đã lưu)' : 'Chưa có mật khẩu'], null, $mail['has_password'] ? 'Để trống nếu không đổi' : 'Mật khẩu của hộp thư gửi') ?>
    </div>
    <?= adm_input('mail_from_name', 'Tên người gửi', $mail['from_name'], ['maxlength' => 100]) ?>
    <div class="adm-mail-actions">
      <button type="submit" class="adm-btn adm-btn-primary">Lưu cấu hình email</button>
      <button type="submit" class="adm-btn" formaction="<?= e(url('/admin/settings/mail/test')) ?>" data-busy="Đang gửi thử…">Lưu &amp; gửi thử mail</button>
    </div>
  </form>
<?php endif; ?>
  <form class="adm-card<?= $mail !== null ? ' adm-mt' : '' ?>" method="post" action="<?= e(url('/admin/settings')) ?>" enctype="multipart/form-data" data-save>
    <?= Csrf::field() ?>
<?php foreach (SettingController::FIELDS as $group => $fields): ?>
    <fieldset class="adm-group" id="set-<?= e($group) ?>"<?= $isAdmin ? '' : ' disabled' ?>><legend><?= e($groups[$group]) ?></legend>
      <div class="adm-grid adm-grid-2">
<?php foreach ($fields as $name => $field): ?>
<?php [$label, $type] = $field; ?>
<?php if (!empty($field[2])): ?>
        <div class="adm-multi">
          <span class="adm-label"><?= e($label) ?></span>
<?php foreach (adm_langs() as $lang => [$langName, $short]): ?>
          <label class="adm-multi-row"><span class="adm-lang <?= trim((string) ($values["{$name}_{$lang}"] ?? '')) === '' ? 'is-miss' : 'is-ok' ?>"><?= e($short) ?></span>
<?php if ($type === 'textarea'): ?>
            <textarea class="adm-control" rows="2" maxlength="1000" name="<?= e("{$name}_{$lang}") ?>" lang="<?= $lang ?>" aria-label="<?= e("{$label} ({$short})") ?>"><?= "\n" . e($values["{$name}_{$lang}"] ?? '') ?></textarea>
<?php else: ?>
            <input class="adm-control" type="text" maxlength="1000" name="<?= e("{$name}_{$lang}") ?>" value="<?= e($values["{$name}_{$lang}"] ?? '') ?>" lang="<?= $lang ?>" aria-label="<?= e("{$label} ({$short})") ?>">
<?php endif; ?>
          </label>
<?php endforeach; ?>
        </div>
<?php elseif ($type === 'image'): ?>
        <?= adm_image($name, $label, ($values[$name] ?? '') !== '' ? $values[$name] : null) ?>
<?php elseif ($type === 'gtm'): ?>
        <?= adm_input($name, $label, $values[$name] ?? '', ['maxlength' => 1000, 'placeholder' => 'GTM-XXXXXXX', 'autocomplete' => 'off', 'spellcheck' => 'false'], null, 'Dán mã rồi bấm Lưu là chạy ngay trên mọi trang. Để trống để tắt.') ?>
<?php else: ?>
        <?= $type === 'textarea' ? adm_textarea($name, $label, $values[$name] ?? '', ['rows' => 2]) : adm_input($name, $label, $values[$name] ?? '', ['type' => $type, 'maxlength' => 1000]) ?>
<?php endif; ?>
<?php endforeach; ?>
      </div>
    </fieldset>
<?php endforeach; ?>
<?php if ($isAdmin): ?>
    <input type="hidden" name="cache_enabled_present" value="1">
    <?= adm_switch('cache_enabled', 'Bật Full-Page Cache', $cacheEnabled) ?>
    <?= adm_switch('seo_blog_canonical', 'Bài đăng lại: khai báo canonical về bài gốc (tránh trùng nội dung với website chính)', ($values['seo_blog_canonical'] ?? '1') === '1') ?>
    <div class="adm-savebar"><span class="adm-savebar-hint adm-hide-sm">Ctrl + S để lưu</span><button type="submit" class="adm-btn adm-btn-primary">Lưu cài đặt</button></div>
<?php else: ?>
    <p class="adm-muted">Chỉ quản trị viên (admin) được sửa cài đặt.</p>
<?php endif; ?>
  </form>
  </div>

  <aside>
    <div class="adm-card">
      <h2 class="adm-card-title">Cache</h2>
      <p class="adm-muted" style="margin-bottom:10px;"><?= $cacheEnabled ? 'Đang bật' : 'Đang tắt' ?> · <?= (int) $cacheStats['files'] ?> tệp · <?= format_bytes((int) $cacheStats['bytes']) ?></p>
      <form method="post" action="<?= e(url('/admin/cache/clear')) ?>" data-ajax data-ajax-reload><?= Csrf::field() ?><button type="submit" class="adm-btn"><?= adm_icon('refresh') ?>Xóa toàn bộ cache</button></form>
    </div>

    <form class="adm-card" id="account" method="post" action="<?= e(url('/admin/settings/password')) ?>">
      <?= Csrf::field() ?>
      <h2 class="adm-card-title">Đổi mật khẩu</h2>
      <?= adm_input('current_password', 'Mật khẩu hiện tại', '', ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
      <?= adm_input('new_password', 'Mật khẩu mới', '', ['type' => 'password', 'required' => true, 'minlength' => 10, 'autocomplete' => 'new-password'], null, 'Tối thiểu 10 ký tự') ?>
      <?= adm_input('confirm_password', 'Nhập lại mật khẩu mới', '', ['type' => 'password', 'required' => true, 'minlength' => 10, 'autocomplete' => 'new-password']) ?>
      <button type="submit" class="adm-btn adm-btn-primary">Đổi mật khẩu</button>
    </form>
  </aside>
</div>

<?php if ($isAdmin): ?>
<section class="adm-card adm-mt">
  <h2 class="adm-card-title">Tài khoản quản trị</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Đăng nhập cuối</th><th>Hoạt động</th></tr></thead>
      <tbody>
<?php foreach ($users as $account): ?>
        <tr>
          <td><?= e($account['full_name']) ?></td>
          <td><?= e($account['email']) ?></td>
          <td><span class="adm-badge"><?= e($account['role']) ?></span></td>
          <td class="adm-muted"><?= format_date($account['last_login_at'], 'd/m/Y H:i') ?: '—' ?></td>
          <td><?= (int) $account['id'] === (int) $user['id'] ? '<span class="adm-muted">Bạn</span>' : adm_status_toggle('/admin/settings/users/' . (int) $account['id'] . '/toggle', (int) $account['is_active'] === 1) ?></td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <form class="adm-mt" method="post" action="<?= e(url('/admin/settings/users')) ?>">
    <?= Csrf::field() ?>
    <div class="adm-grid adm-grid-4">
      <?= adm_input('full_name', 'Họ tên', '', ['required' => true, 'maxlength' => 120]) ?>
      <?= adm_input('email', 'Email', '', ['type' => 'email', 'required' => true]) ?>
      <?= adm_select('role', 'Vai trò', ['editor' => 'editor — quản lý nội dung', 'admin' => 'admin — toàn quyền'], 'editor') ?>
      <?= adm_input('password', 'Mật khẩu tạm', '', ['type' => 'password', 'required' => true, 'minlength' => 10, 'autocomplete' => 'new-password']) ?>
    </div>
    <button type="submit" class="adm-btn">Thêm tài khoản</button>
  </form>
</section>
<?php endif; ?>

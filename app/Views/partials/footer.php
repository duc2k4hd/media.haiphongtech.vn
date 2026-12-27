<?php

declare(strict_types=1);

use App\Models\Setting;
use Core\View;

defined('HPT_APP') or exit;

$meta ??= [];

/** Footer công nghiệp chuẩn thông tin pháp lý Hải Phòng Tech. */
$suffix = $page === 'intro' ? '_intro' : '';
$hotlines = array_filter([Setting::get('hotline_primary'), Setting::get('hotline_secondary')]);
$zalo = Setting::get('zalo_support');
$emails = array_filter([Setting::get('email_primary'), Setting::get('email_sales')]);
?>
  <footer class="haiphongtech_media_layout_footer" id="haiphongtech_media_layout_contact">
    <div class="haiphongtech_media_layout_container">
      <div class="haiphongtech_media_layout_footer_grid">
        <div>
          <h4 class="haiphongtech_media_layout_footer_h4"><?= e(Setting::localized('company_name')) ?></h4>
          <ul class="haiphongtech_media_layout_footer_list">
            <li><?= e(lang('footer.tax')) ?>: <?= e(Setting::get('tax_code')) ?> · <?= e(lang('footer.founded')) ?> <?= e(Setting::get('founded_year')) ?> · <?= e(Setting::get('certification')) ?></li>
            <li><?= e(lang('footer.showroom')) ?>: <?= e(Setting::localized('address_showroom')) ?></li>
            <li><?= e(lang('footer.registered')) ?>: <?= e(Setting::localized('address_registered')) ?></li>
          </ul>
        </div>
        <div>
          <h4 class="haiphongtech_media_layout_footer_h4"><?= e(lang('footer.contact_heading' . $suffix)) ?></h4>
          <ul class="haiphongtech_media_layout_footer_list">
            <li><?= e(lang('footer.hotline')) ?>:
<?php foreach (array_values($hotlines) as $index => $number): ?>
              <?= $index > 0 ? '/ ' : '' ?><a href="tel:<?= e(phone_digits($number)) ?>"><?= e($number) ?></a>
<?php endforeach; ?>
            </li>
            <li><?= e(lang('footer.zalo')) ?>: <a href="https://zalo.me/<?= e(phone_digits($zalo)) ?>" target="_blank" rel="noopener"><?= e($zalo) ?></a></li>
            <li><?= e(lang('footer.email')) ?>:
<?php foreach (array_values($emails) as $index => $email): ?>
              <?= $index > 0 ? '· ' : '' ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
<?php endforeach; ?>
            </li>
          </ul>
        </div>
        <div>
          <h4 class="haiphongtech_media_layout_footer_h4"><?= e(lang('footer.commit_heading' . $suffix)) ?></h4>
          <ul class="haiphongtech_media_layout_footer_list">
            <li><?= e(lang('footer.commit_1' . $suffix)) ?></li>
            <li><?= e(lang('footer.commit_2' . $suffix)) ?></li>
            <li><?= e(lang('footer.commit_3' . $suffix)) ?></li>
          </ul>
        </div>
      </div>
      <nav class="haiphongtech_media_layout_footer_links" aria-label="<?= e(lang('footer.links')) ?>">
        <a href="<?= e(page_url('intro')) ?>"><?= e(lang('nav.intro')) ?></a>
        <a href="<?= e(page_url('videos')) ?>"><?= e(lang('nav.videos')) ?></a>
        <a href="<?= e(page_url('solutions')) ?>"><?= e(lang('nav.solutions')) ?></a>
        <a href="<?= e(page_url('brands')) ?>"><?= e(lang('nav.brands')) ?></a>
        <a href="<?= e(page_url('life')) ?>"><?= e(lang('nav.life')) ?></a>
        <a href="<?= e(page_url('blogs')) ?>"><?= e(lang('nav.blog')) ?></a>
        <a href="<?= e(Setting::get('website', 'https://haiphongtech.vn')) ?>" target="_blank" rel="noopener"><?= e(lang('footer.main_site')) ?></a>
      </nav>
      <nav class="haiphongtech_media_layout_footer_langs" aria-label="<?= e(lang('lang.label')) ?>">
<?php foreach (locales() as $code): ?>
<?php $item = locale_info($code); ?>
        <a href="<?= e(url($meta['alternates'][$code] ?? page_path('home', null, $code))) ?>" lang="<?= e($item['html']) ?>" hreflang="<?= e($item['hreflang']) ?>"<?= locale() === $code ? ' aria-current="true"' : '' ?>><?= e($item['label']) ?></a>
<?php endforeach; ?>
      </nav>
      <div class="haiphongtech_media_layout_footer_bottom">
        <span>© <?= date('Y') ?> <?= e(site_name()) ?> (media.haiphongtech.vn)</span>
        <span><?= e(Setting::localized('slogan')) ?></span>
      </div>
    </div>
  </footer>
<?= View::yield('drawer') ?>

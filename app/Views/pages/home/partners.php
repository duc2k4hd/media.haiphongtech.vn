<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$chips = (array) ($section['data']['chips'] ?? []);
?>
  <section class="haiphongtech_media_home_marquee_section" id="haiphongtech_media_home_partners" aria-label="<?= e($section['title']) ?>">
    <div class="haiphongtech_media_home_marquee_row haiphongtech_media_home_marquee_left">
<?php foreach ([false, true] as $duplicate): ?>
<?php foreach ($brands as $brand): ?>
      <a class="haiphongtech_media_home_brand_chip" href="<?= e(page_url('brand', $brand['slug'])) ?>"<?= $duplicate ? ' aria-hidden="true" tabindex="-1"' : '' ?>><span class="haiphongtech_media_home_brand_dot"></span><?= e(mb_strtoupper($brand['name'])) ?><?= tr($brand, 'tagline') !== '' ? ' · ' . e(tr($brand, 'tagline')) : '' ?></a>
<?php endforeach; ?>
<?php endforeach; ?>
    </div>
    <div class="haiphongtech_media_home_marquee_row haiphongtech_media_home_marquee_right">
<?php foreach ([false, true] as $duplicate): ?>
<?php foreach ($chips as $chip): ?>
      <span class="haiphongtech_media_home_brand_chip"<?= $duplicate ? ' aria-hidden="true"' : '' ?>><?= e($chip) ?></span>
<?php endforeach; ?>
<?php endforeach; ?>
    </div>
  </section>

<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Tường logo toàn bộ hãng phân phối, liên kết nội bộ tới từng trang hãng. */
$data = $section['data'];
?>
  <section class="haiphongtech_media_home_section haiphongtech_media_home_section_tint" id="haiphongtech_media_home_brandwall">
    <div class="haiphongtech_media_home_container">
      <div class="haiphongtech_media_home_sec_head haiphongtech_media_home_reveal">
        <h2 class="haiphongtech_media_home_sec_h2"><?= rich($section['title']) ?></h2>
        <p class="haiphongtech_media_home_sec_sub"><?= rich($section['subtitle']) ?></p>
      </div>
      <div class="haiphongtech_media_home_brands">
<?php foreach ($allBrands as $brand): ?>
        <a class="haiphongtech_media_home_brand" href="<?= e(page_url('brand', $brand['slug'])) ?>" title="<?= e($brand['name']) ?>">
<?php if ($brand['logo_path']): ?>
          <img src="<?= e(media_url($brand['logo_path'])) ?>" width="<?= max(1, (int) $brand['logo_w']) ?>" height="<?= max(1, (int) $brand['logo_h']) ?>" alt="<?= e($brand['name']) ?>" loading="lazy" decoding="async" />
<?php else: ?>
          <span><?= e($brand['name']) ?></span>
<?php endif; ?>
        </a>
<?php endforeach; ?>
      </div>
      <p class="haiphongtech_media_home_more"><a class="haiphongtech_media_home_btn_outline" href="<?= e(page_url('brands')) ?>"><?= e($data['button_all'] ?? '') ?></a></p>
    </div>
  </section>

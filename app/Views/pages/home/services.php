<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
?>
  <section class="haiphongtech_media_home_section" id="haiphongtech_media_home_services">
    <div class="haiphongtech_media_home_container">
      <div class="haiphongtech_media_home_sec_head haiphongtech_media_home_reveal">
        <h2 class="haiphongtech_media_home_sec_h2"><?= rich($section['title']) ?></h2>
        <p class="haiphongtech_media_home_sec_sub"><?= rich($section['subtitle']) ?></p>
      </div>

      <div class="haiphongtech_media_home_tabs haiphongtech_media_home_reveal">
<?php foreach (['all', 'device', 'system', 'machine'] as $filter): ?>
        <button type="button" class="haiphongtech_media_home_tab_btn<?= $filter === 'all' ? ' haiphongtech_media_home_tab_active' : '' ?>" data-filter="<?= $filter ?>" aria-pressed="<?= $filter === 'all' ? 'true' : 'false' ?>"><?= e($data['tab_' . $filter] ?? $filter) ?></button>
<?php endforeach; ?>
      </div>

      <div class="haiphongtech_media_home_cards_3">
<?php foreach ($solutions as $index => $solution): ?>
<?php $specs = json_array($solution['specs_json']); $tags = tr_value($specs, 'tags'); ?>
        <article class="haiphongtech_media_home_service_card haiphongtech_media_home_reveal" style="--hpt-delay:<?= ($index % 6) * 80 ?>ms;" data-cat="<?= e($solution['category_tag']) ?>">
          <div class="haiphongtech_media_home_service_icon"><?= sprintf('%02d', $index + 1) ?></div>
          <h3 class="haiphongtech_media_home_service_h3"><a href="<?= e(page_url('solution', item_slug($solution))) ?>"><?= e(tr($solution, 'title')) ?></a></h3>
          <p class="haiphongtech_media_home_service_p"><?= e(tr($solution, 'excerpt')) ?></p>
          <div class="haiphongtech_media_home_service_tags">
<?php foreach ((array) $tags as $tag): ?>
            <span class="haiphongtech_media_home_tag"><?= e($tag) ?></span>
<?php endforeach; ?>
          </div>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>

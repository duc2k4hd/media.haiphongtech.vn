<?php

declare(strict_types=1);

defined('HPT_APP') or exit;
?>
  <section class="haiphongtech_media_home_section" id="haiphongtech_media_home_testimonials">
    <div class="haiphongtech_media_home_container">
      <div class="haiphongtech_media_home_sec_head haiphongtech_media_home_reveal">
        <h2 class="haiphongtech_media_home_sec_h2"><?= rich($section['title']) ?></h2>
      </div>
      <div class="haiphongtech_media_home_cards_3">
<?php foreach ($testimonials as $index => $item): ?>
<?php
    $name = tr_base($item, 'author_name');
    $company = tr_base($item, 'company_name');
    $role = implode(' · ', array_filter([tr($item, 'author_role'), $company]));
    $rating = max(1, min(5, (int) $item['rating']));
?>
        <div class="haiphongtech_media_home_testi_card haiphongtech_media_home_reveal" style="--hpt-delay:<?= ($index % 3) * 100 ?>ms;">
          <div class="haiphongtech_media_home_testi_stars" role="img" aria-label="<?= e(lang('testimonial.stars', ['n' => $rating])) ?>"><?= str_repeat('★', $rating) ?></div>
          <p class="haiphongtech_media_home_testi_quote">“<?= e(tr($item, 'quote')) ?>”</p>
          <div>
            <div class="haiphongtech_media_home_testi_author"><?= e($name) ?></div>
            <div class="haiphongtech_media_home_testi_role"><?= e($role) ?></div>
          </div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>

<?php

declare(strict_types=1);

defined('HPT_APP') or exit;
?>
  <section class="haiphongtech_media_home_cta_band" id="haiphongtech_media_home_cta">
    <div class="haiphongtech_media_home_container haiphongtech_media_home_reveal">
      <h2 class="haiphongtech_media_home_cta_h2"><?= rich($section['title']) ?></h2>
      <p class="haiphongtech_media_home_cta_p"><?= rich($section['subtitle']) ?></p>
      <button type="button" class="haiphongtech_media_home_btn_primary haiphongtech_media_home_magnetic" id="haiphongtech_media_home_open_quote_cta" data-hpt-quote><?= e($section['data']['button'] ?? '') ?></button>
    </div>
  </section>

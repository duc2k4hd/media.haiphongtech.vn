<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$images = $section['images'];
$texts = array_map(
    static fn (array $card): string => '<b>' . e($card['big'] ?? '') . '</b><span>' . e($card['text'] ?? '') . '</span>',
    array_values((array) ($section['data']['cards'] ?? []))
);
?>
  <section class="haiphongtech_media_intro_wall_section haiphongtech_media_intro_wall_dark">
    <div class="haiphongtech_media_intro_wall_wrap">
<?php require __DIR__ . '/_wall.php'; ?>
    </div>
  </section>

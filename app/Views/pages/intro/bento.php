<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$images = $section['images'];
$texts = array_map(static fn (string $s): string => '<span>' . rich($s, 'intro') . '</span>', array_values((array) ($section['data']['statements'] ?? [])));
?>
  <section class="haiphongtech_media_intro_wall_section">
    <div class="haiphongtech_media_intro_wall_wrap">
<?php require __DIR__ . '/_wall.php'; ?>
    </div>
  </section>

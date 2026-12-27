<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/**
 * Tường ảnh nhiều cột trôi lệch nhau khi cuộn, xen các ô chữ màu.
 *
 * @var array<string, array{path: string, w: int, h: int}> $images
 * @var list<string> $texts HTML đã an toàn của các ô chữ
 */
$columns = array_fill(0, 5, []);
$photos = array_values($images);
foreach ($photos as $index => $image) {
    $columns[$index % 5][] = ['photo' => $image];
}
// Ô chữ chen vào cột 3, 1, 5, 2 để tường cân đối.
foreach (array_values($texts) as $index => $text) {
    $column = [2, 0, 4, 1][$index % 4];
    array_splice($columns[$column], $column === 2 ? 0 : 1, 0, [['text' => $text, 'tone' => $index % 4]]);
}
$shapes = ['tall', 'wide', 'square', 'tall', 'square', 'wide'];
?>
      <div class="haiphongtech_media_intro_wall">
<?php $n = 0; ?>
<?php foreach ($columns as $c => $tiles): ?>
        <div class="haiphongtech_media_intro_wall_col" data-drift="<?= [0.05, -0.04, 0.02, -0.06, 0.04][$c] ?>">
<?php foreach ($tiles as $tile): ?>
<?php if (isset($tile['text'])): ?>
          <div class="haiphongtech_media_intro_wall_text haiphongtech_media_intro_wall_tone_<?= $tile['tone'] ?>" data-fx="zoom"><?= $tile['text'] ?></div>
<?php else: ?>
          <button type="button" class="haiphongtech_media_intro_wall_photo haiphongtech_media_intro_wall_<?= $shapes[$n++ % 6] ?> haiphongtech_media_layout_photo" data-fx="<?= ['up', 'left', 'zoom', 'right'][$n % 4] ?>" data-zoom="<?= e(media_url($tile['photo']['path'])) ?>" data-caption=""><?= photo($tile['photo']) ?></button>
<?php endif; ?>
<?php endforeach; ?>
        </div>
<?php endforeach; ?>
      </div>

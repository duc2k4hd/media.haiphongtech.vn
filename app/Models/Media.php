<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

final class Media extends Model
{
    protected const TABLE = 'media_library';
    protected const ORDER = 'created_at DESC, id DESC';
    protected const FILLABLE = ['file_name', 'file_path', 'mime_type', 'file_size', 'width', 'height', 'alt_vi', 'alt_en', 'uploaded_by'];

    /**
     * Tra kích thước ảnh theo đường dẫn (một câu IN cho nhiều ảnh).
     *
     * @param list<string> $paths
     * @return array<string, array<string, mixed>>
     */
    public static function byPaths(array $paths): array
    {
        $paths = array_values(array_unique(array_filter($paths)));
        if ($paths === []) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($paths), '?'));
        $rows = self::db()->fetchAll("SELECT file_path, width, height FROM media_library WHERE file_path IN ({$placeholders})", $paths);
        return array_column($rows, null, 'file_path');
    }
}

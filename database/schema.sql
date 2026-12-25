-- =====================================================================
-- Hải Phòng Tech Media — Cấu trúc CSDL (MySQL 8.0+ / MariaDB 10.6+)
-- Import:  mysql -u root -p haiphongtech_media < database/schema.sql
-- =====================================================================
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id`                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name`            VARCHAR(120) NOT NULL,
  `email`                VARCHAR(190) NOT NULL,
  `password_hash`        VARCHAR(255) NOT NULL,
  `role`                 ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  `avatar`               VARCHAR(255) NULL,
  `is_active`            TINYINT(1) NOT NULL DEFAULT 1,
  `must_change_password` TINYINT(1) NOT NULL DEFAULT 0,
  `last_login_at`        DATETIME NULL,
  `created_at`           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email`        VARCHAR(190) NOT NULL,
  `ip_address`   VARCHAR(45) NOT NULL,
  `attempted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_attempts_ip` (`ip_address`, `attempted_at`),
  KEY `idx_attempts_email` (`email`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `setting_key`   VARCHAR(80) NOT NULL,
  `setting_value` LONGTEXT NULL,
  `setting_group` ENUM('general','contact','seo','social') NOT NULL DEFAULT 'general',
  `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`),
  KEY `idx_settings_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `page_sections` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_key`    ENUM('home','intro') NOT NULL,
  `section_key` VARCHAR(40) NOT NULL,
  `admin_label` VARCHAR(120) NOT NULL,
  `title_vi`    TEXT NULL,
  `title_en`    TEXT NULL,
  `title_zh` TEXT NULL,
  `title_ko` TEXT NULL,
  `subtitle_vi` TEXT NULL,
  `subtitle_en` TEXT NULL,
  `subtitle_zh` TEXT NULL,
  `subtitle_ko` TEXT NULL,
  `payload_vi`  JSON NULL,
  `payload_en`  JSON NULL,
  `payload_zh` JSON NULL,
  `payload_ko` JSON NULL,
  `images_json` JSON NULL,
  `sort_order`  INT NOT NULL DEFAULT 0,
  `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sections_page_key` (`page_key`, `section_key`),
  KEY `idx_sections_order` (`page_key`, `is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `brands` (
  `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`             VARCHAR(120) NOT NULL,
  `short_name`       VARCHAR(60) NOT NULL,
  `slug`             VARCHAR(160) NOT NULL,
  `logo_path`        VARCHAR(255) NULL,
  `logo_w`           INT UNSIGNED NULL,
  `logo_h`           INT UNSIGNED NULL,
  `tagline_vi`       VARCHAR(160) NULL,
  `tagline_en`       VARCHAR(160) NULL,
  `wall_note_vi`     VARCHAR(160) NULL,
  `wall_note_en`     VARCHAR(160) NULL,
  `summary_vi`       TEXT NULL,
  `summary_en`       TEXT NULL,
  `product_lines_vi` JSON NULL,
  `product_lines_en` JSON NULL,
  `is_featured`      TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order`       INT NOT NULL DEFAULT 0,
  `status`           ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tagline_zh` VARCHAR(160) NULL,
  `tagline_ko` VARCHAR(160) NULL,
  `wall_note_zh` VARCHAR(160) NULL,
  `wall_note_ko` VARCHAR(160) NULL,
  `summary_zh` TEXT NULL,
  `summary_ko` TEXT NULL,
  `product_lines_zh` JSON NULL,
  `product_lines_ko` JSON NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_brands_slug` (`slug`),
  KEY `idx_brands_list` (`status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `solutions` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title_vi`     VARCHAR(200) NOT NULL,
  `title_en`     VARCHAR(200) NULL,
  `title_zh` VARCHAR(200) NULL,
  `title_ko` VARCHAR(200) NULL,
  `slug`         VARCHAR(160) NOT NULL,
  `slug_en` VARCHAR(160) NULL,
  `category_tag` ENUM('device','system','machine') NOT NULL DEFAULT 'device',
  `excerpt_vi`   TEXT NULL,
  `excerpt_en`   TEXT NULL,
  `excerpt_zh` TEXT NULL,
  `excerpt_ko` TEXT NULL,
  `content_vi`   MEDIUMTEXT NULL,
  `content_en`   MEDIUMTEXT NULL,
  `content_zh` MEDIUMTEXT NULL,
  `content_ko` MEDIUMTEXT NULL,
  `cover_path`   VARCHAR(255) NULL,
  `cover_w`      INT UNSIGNED NULL,
  `cover_h`      INT UNSIGNED NULL,
  `specs_json`   JSON NULL,
  `views`        INT UNSIGNED NOT NULL DEFAULT 0,
  `is_featured`  TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order`   INT NOT NULL DEFAULT 0,
  `status`       ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_solutions_slug_en` (`slug_en`),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_solutions_slug` (`slug`),
  KEY `idx_solutions_list` (`status`, `sort_order`),
  KEY `idx_solutions_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `videos` (
  `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title_vi`       VARCHAR(220) NOT NULL,
  `title_en`       VARCHAR(220) NULL,
  `title_zh` VARCHAR(220) NULL,
  `title_ko` VARCHAR(220) NULL,
  `slug`           VARCHAR(160) NOT NULL,
  `slug_en` VARCHAR(160) NULL,
  `video_type`     ENUM('long','short') NOT NULL DEFAULT 'long',
  `provider`       ENUM('youtube','tiktok','mp4') NOT NULL DEFAULT 'youtube',
  `video_url`      VARCHAR(500) NULL,
  `poster_path`    VARCHAR(255) NULL,
  `poster_w`       INT UNSIGNED NULL,
  `poster_h`       INT UNSIGNED NULL,
  `duration_text`  VARCHAR(20) NULL,
  `brand_id`       INT UNSIGNED NULL,
  `tag_vi`         VARCHAR(40) NULL,
  `tag_en`         VARCHAR(40) NULL,
  `tag_zh` VARCHAR(40) NULL,
  `tag_ko` VARCHAR(40) NULL,
  `meta_vi`        VARCHAR(120) NULL,
  `meta_en`        VARCHAR(120) NULL,
  `meta_zh` VARCHAR(120) NULL,
  `meta_ko` VARCHAR(120) NULL,
  `product_codes`  VARCHAR(500) NULL,
  `description_vi` TEXT NULL,
  `description_en` TEXT NULL,
  `description_zh` TEXT NULL,
  `description_ko` TEXT NULL,
  `views`          INT UNSIGNED NOT NULL DEFAULT 0,
  `is_featured`    TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order`     INT NOT NULL DEFAULT 0,
  `status`         ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_videos_slug_en` (`slug_en`),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_videos_slug` (`slug`),
  KEY `idx_videos_list` (`status`, `video_type`, `sort_order`),
  KEY `idx_videos_brand` (`brand_id`, `status`),
  KEY `idx_videos_codes` (`product_codes`),
  KEY `idx_videos_created` (`created_at`),
  CONSTRAINT `fk_videos_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `testimonials` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `author_name`     VARCHAR(120) NOT NULL,
  `author_name_en`  VARCHAR(120) NULL,
  `author_role_vi`  VARCHAR(160) NULL,
  `author_role_en`  VARCHAR(160) NULL,
  `company_name`    VARCHAR(160) NULL,
  `company_name_en` VARCHAR(160) NULL,
  `quote_vi`        TEXT NOT NULL,
  `quote_en`        TEXT NULL,
  `rating`          TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `avatar_path`     VARCHAR(255) NULL,
  `sort_order`      INT NOT NULL DEFAULT 0,
  `status`          ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `author_name_zh` VARCHAR(120) NULL,
  `author_name_ko` VARCHAR(120) NULL,
  `author_role_zh` VARCHAR(160) NULL,
  `author_role_ko` VARCHAR(160) NULL,
  `company_name_zh` VARCHAR(160) NULL,
  `company_name_ko` VARCHAR(160) NULL,
  `quote_zh` TEXT NULL,
  `quote_ko` TEXT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_testimonials_list` (`status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `leads` (
  `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name`        VARCHAR(160) NOT NULL,
  `phone`            VARCHAR(30) NOT NULL,
  `email`            VARCHAR(190) NULL,
  `company`          VARCHAR(190) NULL,
  `service_interest` VARCHAR(190) NULL,
  `product_code`     VARCHAR(190) NULL,
  `message`          TEXT NULL,
  `source_page`      VARCHAR(255) NULL,
  `source_channel`   ENUM('form','assistant','video_cta') NOT NULL DEFAULT 'form',
  `locale` VARCHAR(5) NULL,
  `status`           ENUM('new','contacted','quoted','won','archived') NOT NULL DEFAULT 'new',
  `internal_note`    TEXT NULL,
  `ip_address`       VARCHAR(45) NULL,
  `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_leads_status` (`status`, `created_at`),
  KEY `idx_leads_channel` (`source_channel`, `created_at`),
  KEY `idx_leads_created` (`created_at`),
  KEY `idx_leads_ip` (`ip_address`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `media_library` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `file_name`   VARCHAR(190) NOT NULL,
  `file_path`   VARCHAR(255) NOT NULL,
  `mime_type`   VARCHAR(80) NOT NULL,
  `file_size`   INT UNSIGNED NOT NULL DEFAULT 0,
  `width`       INT UNSIGNED NOT NULL DEFAULT 0,
  `height`      INT UNSIGNED NOT NULL DEFAULT 0,
  `alt_vi`      VARCHAR(255) NULL,
  `alt_en`      VARCHAR(255) NULL,
  `uploaded_by` INT UNSIGNED NULL,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_media_path` (`file_path`),
  KEY `idx_media_created` (`created_at`),
  CONSTRAINT `fk_media_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `daily_stats` (
  `stat_date` DATE NOT NULL,
  `metric`    ENUM('video_view','solution_view') NOT NULL,
  `total`     INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`stat_date`, `metric`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`      INT UNSIGNED NULL,
  `action`       VARCHAR(60) NOT NULL,
  `target_table` VARCHAR(60) NULL,
  `target_id`    INT UNSIGNED NULL,
  `detail`       VARCHAR(500) NULL,
  `ip_address`   VARCHAR(45) NULL,
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_logs_created` (`created_at`),
  KEY `idx_logs_user` (`user_id`, `created_at`),
  CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

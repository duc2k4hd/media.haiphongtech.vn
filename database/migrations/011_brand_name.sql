-- 011: tên thương hiệu theo 4 ngôn ngữ (đuôi tiêu đề trang), sửa tại Cài đặt → Thông tin chung.
SET NAMES utf8mb4;

INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES ('site_name_vi', 'Hải Phòng Tech Media', 'general');
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES ('site_name_en', 'Hai Phong Tech Media', 'general');
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES ('site_name_zh', 'Hai Phong Tech Media', 'general');
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES ('site_name_ko', 'Hai Phong Tech Media', 'general');

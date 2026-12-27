-- 005: mốc theo năm ở trang Giới thiệu (kèm dữ liệu demo 2025, 2026). Chạy lại không nhân đôi.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `milestones` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `year` SMALLINT UNSIGNED NOT NULL,
  `month` TINYINT UNSIGNED NULL,
  `title_vi` VARCHAR(200) NOT NULL,
  `title_en` VARCHAR(200) NULL,
  `title_zh` VARCHAR(200) NULL,
  `title_ko` VARCHAR(200) NULL,
  `text_vi` TEXT NULL,
  `text_en` TEXT NULL,
  `text_zh` TEXT NULL,
  `text_ko` TEXT NULL,
  `images_json` TEXT NULL,
  `video_urls` TEXT NULL,
  `link_url` VARCHAR(500) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_milestones_list` (`status`, `year`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `milestones` (`id`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `link_url`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (1, 2025, 4, 10, '[{"path":"assets/images/catalog/videos/prhlng_mtog.webp","w":405,"h":720},{"path":"assets/images/catalog/videos/wyyu75bjjgo.webp","w":405,"h":720},{"path":"assets/images/catalog/videos/v3jv_ohke_g.webp","w":405,"h":720}]', 'https://www.youtube.com/shorts/pRhlnG_Mtog\nhttps://www.youtube.com/shorts/WyYu75Bjjgo\nhttps://www.youtube.com/shorts/V3JV_OhkE_g', '', 'Video hàng có sẵn tại kho', 'In-stock hardware on video', '现货设备视频', '재고 장비 영상', 'Kênh video của Hải Phòng Tech giới thiệu bộ nguồn Omron, cầu nối dây Kacon, cầu đấu Samwon và nhiều thiết bị có sẵn tại kho.', 'The Hai Phong Tech video channel showed Omron power supplies, Kacon and Samwon terminal blocks and other items in stock.', 'Hai Phong Tech 视频频道展示了欧姆龙开关电源、Kacon 与 Samwon 接线端子及多款现货设备。', 'Hai Phong Tech 영상 채널에서 Omron 전원 공급기, Kacon·Samwon 단자대 등 재고 장비를 소개했습니다.');
INSERT IGNORE INTO `milestones` (`id`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `link_url`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (2, 2025, 5, 20, '[{"path":"assets/images/catalog/videos/_zs8emotdmk.webp","w":405,"h":720},{"path":"assets/images/catalog/videos/qusrpk5zvng.webp","w":405,"h":720},{"path":"assets/images/catalog/videos/vfaatt0vnny.webp","w":405,"h":720}]', 'https://www.youtube.com/shorts/_Zs8emotdmk\nhttps://www.youtube.com/shorts/qUSrPK5zVng\nhttps://www.youtube.com/shorts/vfAAtT0vNNY', '', 'Biến tần, driver động cơ bước và cảm biến', 'Inverters, stepper drivers and sensors', '变频器、步进驱动器与传感器', '인버터, 스테핑 드라이버, 센서', 'Loạt video cận cảnh mã thiết bị: biến tần Mitsubishi FR-E720, driver Autonics MD5-ND14, cảm biến tiệm cận Autonics PR08-2DN2.', 'Close-up videos of model codes: Mitsubishi FR-E720 inverter, Autonics MD5-ND14 driver and PR08-2DN2 proximity sensor.', '型号特写视频：三菱 FR-E720 变频器、Autonics MD5-ND14 驱动器、PR08-2DN2 接近传感器。', '모델 코드 근접 영상: Mitsubishi FR-E720 인버터, Autonics MD5-ND14 드라이버, PR08-2DN2 근접 센서.');
INSERT IGNORE INTO `milestones` (`id`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `link_url`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (3, 2026, NULL, 10, '[{"path":"assets/images/catalog/products/omron/ly2n.webp","w":480,"h":480},{"path":"assets/images/catalog/products/mitsubishi-electric/fx5uc-32mt-d.webp","w":480,"h":480},{"path":"assets/images/catalog/products/schneider-electric/m9h212.webp","w":480,"h":480},{"path":"assets/images/catalog/products/autonics/brqp3m-pdta-p.webp","w":480,"h":480}]', '', 'https://haiphongtech.vn', 'Danh mục hơn 50 hãng tự động hóa', 'A catalogue of more than 50 automation brands', '50 多个自动化品牌目录', '50개 이상의 자동화 브랜드 카탈로그', 'Hải Phòng Tech giới thiệu danh mục thiết bị của Omron, Mitsubishi Electric, Schneider Electric, Autonics và nhiều hãng khác kèm hình ảnh và mã sản phẩm.', 'Hai Phong Tech presents equipment from Omron, Mitsubishi Electric, Schneider Electric, Autonics and many more with photos and model codes.', 'Hai Phong Tech 展示欧姆龙、三菱电机、施耐德电气、Autonics 等品牌设备，附图片与型号。', 'Hai Phong Tech가 Omron, Mitsubishi Electric, Schneider Electric, Autonics 등의 장비를 사진과 모델 코드와 함께 소개합니다.');
INSERT IGNORE INTO `milestones` (`id`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `link_url`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (4, 2026, 12, 20, '[{"path":"assets/images/catalog/products/keyence/lk-h087.webp","w":480,"h":480},{"path":"assets/images/catalog/products/siemens/3rt1926-2gj51.webp","w":480,"h":480},{"path":"assets/images/catalog/products/pro-face/pfxgp4107w1d.webp","w":480,"h":480}]', '', '', 'Kênh HPT Media bốn ngôn ngữ', 'HPT Media in four languages', 'HPT Media 四语种上线', '4개 언어 HPT Media', 'Trang media.haiphongtech.vn giới thiệu công ty, thiết bị và video bằng tiếng Việt, Anh, Trung và Hàn.', 'media.haiphongtech.vn presents the company, its equipment and videos in Vietnamese, English, Chinese and Korean.', 'media.haiphongtech.vn 以越南语、英语、中文和韩语介绍公司、设备与视频。', 'media.haiphongtech.vn에서 베트남어, 영어, 중국어, 한국어로 회사와 장비, 영상을 소개합니다.');
INSERT IGNORE INTO `page_sections` (`page_key`, `section_key`, `admin_label`, `title_vi`, `subtitle_vi`, `payload_vi`, `title_en`, `subtitle_en`, `payload_en`, `title_zh`, `subtitle_zh`, `payload_zh`, `title_ko`, `subtitle_ko`, `payload_ko`, `images_json`, `sort_order`, `is_active`) VALUES
  ('intro', 'journal', 'Mốc theo năm (ảnh, video)', 'Nhật ký {blue:theo từng năm}', 'Hình ảnh, video và hoạt động của Hải Phòng Tech.', '{"link_label":"Xem thêm"}', 'Year {blue:by year}', 'Photos, videos and activities of Hai Phong Tech.', '{"link_label":"Learn more"}', '{blue:逐年}记录', 'Hai Phong Tech 的图片、视频与动态。', '{"link_label":"了解更多"}', '{blue:연도별} 기록', 'Hai Phong Tech의 사진, 영상, 활동.', '{"link_label":"더 보기"}', '{}', 165, 1);

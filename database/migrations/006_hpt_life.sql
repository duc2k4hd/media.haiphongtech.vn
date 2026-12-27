-- 006: trang Nhịp sống HPT (bảng moments + dữ liệu mẫu). Chạy lại không nhân đôi.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `moments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` VARCHAR(20) NOT NULL DEFAULT 'food',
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
  KEY `idx_moments_list` (`status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `moments` (`id`, `category`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (1, 'food', 2026, NULL, 10, '[{"path":"assets/images/life/grill-smoke.webp","w":1024,"h":681},{"path":"assets/images/life/shared-meal.webp","w":1024,"h":683},{"path":"assets/images/life/grill-plate.webp","w":1024,"h":576},{"path":"assets/images/life/crab.webp","w":1024,"h":768},{"path":"assets/images/life/banh-mi.webp","w":1024,"h":768}]', '', 'Nướng khói um sau giờ làm', 'Smoky grill after work', '下班后的烟火烧烤', '퇴근 후 연기 가득 바비큐', 'Than hồng, thịt cháy cạnh và đủ chuyện để kể đến khuya.', 'Glowing coals, charred edges and stories until late.', '炭火正旺，肉香四溢，故事聊到深夜。', '달아오른 숯불, 노릇한 고기, 밤늦게까지 이어지는 이야기.');
INSERT IGNORE INTO `moments` (`id`, `category`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (2, 'food', 2026, NULL, 20, '[{"path":"assets/images/life/table-outdoor.webp","w":1200,"h":800},{"path":"assets/images/life/beef-stew.webp","w":1024,"h":768},{"path":"assets/images/life/snack-table.webp","w":1024,"h":683}]', '', 'Cơm trưa chung mâm', 'Lunch at one table', '同桌午餐', '한 상에서 점심', 'Bữa trưa giản dị là lúc cả đội bàn việc nhanh nhất.', 'A simple lunch is where the team sorts things out fastest.', '一顿简单的午饭，往往是团队沟通最快的时候。', '소박한 점심이 팀이 가장 빨리 의논하는 시간.');
INSERT IGNORE INTO `moments` (`id`, `category`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (3, 'trip', 2026, NULL, 30, '[{"path":"assets/images/life/bay-green.webp","w":1024,"h":769},{"path":"assets/images/life/bay-boat.webp","w":1200,"h":900},{"path":"assets/images/life/beach-hill.webp","w":1024,"h":683},{"path":"assets/images/life/bay-village.webp","w":1200,"h":900},{"path":"assets/images/life/beach-waves.webp","w":1200,"h":900},{"path":"assets/images/life/terraces.webp","w":1023,"h":549}]', '', 'Đi biển, ngắm vịnh', 'Sea and bay days', '看海湾、赶海滩', '바다와 만을 찾아', 'Rời bàn kỹ thuật vài hôm để nạp lại năng lượng bên biển.', 'A few days away from the test bench to recharge by the sea.', '离开实验台几天，到海边充充电。', '며칠 작업대를 떠나 바다에서 재충전.');
INSERT IGNORE INTO `moments` (`id`, `category`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (4, 'party', 2026, NULL, 40, '[{"path":"assets/images/life/cake-letters.webp","w":1024,"h":616},{"path":"assets/images/life/cake-blow.webp","w":1024,"h":683},{"path":"assets/images/life/cake-candles.webp","w":1024,"h":683},{"path":"assets/images/life/glass-raised.webp","w":1024,"h":683}]', '', 'Sinh nhật không bỏ sót ai', 'No birthday left behind', '每个生日都不落下', '누구의 생일도 빠짐없이', 'Bánh, nến và một tràng hò reo cho người có ngày vui.', 'Cake, candles and a loud cheer for the birthday person.', '蛋糕、蜡烛和一阵欢呼，送给寿星。', '케이크와 촛불, 그리고 주인공을 위한 큰 환호.');
INSERT IGNORE INTO `moments` (`id`, `category`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (5, 'team', 2026, NULL, 50, '[{"path":"assets/images/life/campfire.webp","w":1024,"h":683},{"path":"assets/images/life/charcoal-fire.webp","w":1024,"h":681},{"path":"assets/images/life/beach-waves.webp","w":1200,"h":900}]', '', 'Lửa trại và những câu chuyện', 'Campfire and stories', '篝火与故事', '캠프파이어와 이야기', 'Ngồi quanh lửa, ai cũng có chuyện của mình để góp vui.', 'Around the fire everyone has a story to share.', '围坐火边，人人都有故事可讲。', '불가에 둘러앉으면 누구에게나 이야기가 있다.');
INSERT IGNORE INTO `moments` (`id`, `category`, `year`, `month`, `sort_order`, `images_json`, `video_urls`, `title_vi`, `title_en`, `title_zh`, `title_ko`, `text_vi`, `text_en`, `text_zh`, `text_ko`) VALUES
  (6, 'work', 2026, NULL, 60, '[{"path":"assets/images/catalog/videos/qusrpk5zvng.webp","w":405,"h":720},{"path":"assets/images/catalog/videos/_zs8emotdmk.webp","w":405,"h":720},{"path":"assets/images/catalog/videos/prhlng_mtog.webp","w":405,"h":720},{"path":"assets/images/catalog/videos/v3jv_ohke_g.webp","w":405,"h":720}]', 'https://www.youtube.com/shorts/qUSrPK5zVng\nhttps://www.youtube.com/shorts/_Zs8emotdmk\nhttps://www.youtube.com/shorts/pRhlnG_Mtog\nhttps://www.youtube.com/shorts/V3JV_OhkE_g', 'Một ngày ở kho Hải Phòng Tech', 'A day at the Hai Phong Tech warehouse', 'Hai Phong Tech 仓库的一天', 'Hai Phong Tech 창고의 하루', 'Mở thùng, soi tem, test thiết bị rồi quay video gửi khách.', 'Unboxing, checking labels, testing parts and filming for customers.', '开箱、核对铭牌、测试设备，再拍视频发给客户。', '개봉하고, 라벨을 확인하고, 테스트한 뒤 고객용 영상을 촬영.');

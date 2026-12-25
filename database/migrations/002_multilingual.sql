-- Nâng cấp đa ngôn ngữ VI / EN / ZH / KO cho website đã cài trước đó.
-- Chạy MỘT lần: mysql -u root -p --default-character-set=utf8mb4 haiphongtech_media < database/migrations/002_multilingual.sql
-- Cài mới không cần file này (schema.sql + seed.sql đã gồm sẵn).
SET NAMES utf8mb4;

ALTER TABLE `page_sections`
  ADD COLUMN title_zh TEXT NULL AFTER title_en,
  ADD COLUMN title_ko TEXT NULL AFTER title_zh,
  ADD COLUMN subtitle_zh TEXT NULL AFTER subtitle_en,
  ADD COLUMN subtitle_ko TEXT NULL AFTER subtitle_zh,
  ADD COLUMN payload_zh JSON NULL AFTER payload_en,
  ADD COLUMN payload_ko JSON NULL AFTER payload_zh;
ALTER TABLE `brands`
  ADD COLUMN tagline_zh VARCHAR(160) NULL,
  ADD COLUMN tagline_ko VARCHAR(160) NULL,
  ADD COLUMN wall_note_zh VARCHAR(160) NULL,
  ADD COLUMN wall_note_ko VARCHAR(160) NULL,
  ADD COLUMN summary_zh TEXT NULL,
  ADD COLUMN summary_ko TEXT NULL,
  ADD COLUMN product_lines_zh JSON NULL,
  ADD COLUMN product_lines_ko JSON NULL,
  ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
ALTER TABLE `solutions`
  ADD COLUMN title_zh VARCHAR(200) NULL AFTER title_en,
  ADD COLUMN title_ko VARCHAR(200) NULL AFTER title_zh,
  ADD COLUMN slug_en VARCHAR(160) NULL AFTER slug,
  ADD COLUMN excerpt_zh TEXT NULL AFTER excerpt_en,
  ADD COLUMN excerpt_ko TEXT NULL AFTER excerpt_zh,
  ADD COLUMN content_zh MEDIUMTEXT NULL AFTER content_en,
  ADD COLUMN content_ko MEDIUMTEXT NULL AFTER content_zh,
  ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  ADD UNIQUE KEY uq_solutions_slug_en (slug_en);
ALTER TABLE `videos`
  ADD COLUMN title_zh VARCHAR(220) NULL AFTER title_en,
  ADD COLUMN title_ko VARCHAR(220) NULL AFTER title_zh,
  ADD COLUMN slug_en VARCHAR(160) NULL AFTER slug,
  ADD COLUMN tag_zh VARCHAR(40) NULL AFTER tag_en,
  ADD COLUMN tag_ko VARCHAR(40) NULL AFTER tag_zh,
  ADD COLUMN meta_zh VARCHAR(120) NULL AFTER meta_en,
  ADD COLUMN meta_ko VARCHAR(120) NULL AFTER meta_zh,
  ADD COLUMN description_zh TEXT NULL AFTER description_en,
  ADD COLUMN description_ko TEXT NULL AFTER description_zh,
  ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  ADD UNIQUE KEY uq_videos_slug_en (slug_en);
ALTER TABLE `testimonials`
  ADD COLUMN author_name_zh VARCHAR(120) NULL,
  ADD COLUMN author_name_ko VARCHAR(120) NULL,
  ADD COLUMN author_role_zh VARCHAR(160) NULL,
  ADD COLUMN author_role_ko VARCHAR(160) NULL,
  ADD COLUMN company_name_zh VARCHAR(160) NULL,
  ADD COLUMN company_name_ko VARCHAR(160) NULL,
  ADD COLUMN quote_zh TEXT NULL,
  ADD COLUMN quote_ko TEXT NULL;
ALTER TABLE `leads`
  ADD COLUMN locale VARCHAR(5) NULL AFTER source_channel;

-- ---------------------------------------------------------------------
-- Bản dịch tiếng Trung (zh), tiếng Hàn (ko) và slug tiếng Anh
-- (chỉ điền vào ô còn trống, an toàn khi chạy lại)
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
  ('company_name_zh', 'Hai Phong Tech 有限责任公司', 'general'),
  ('company_name_ko', 'Hai Phong Tech 유한책임회사', 'general'),
  ('slogan_zh', '正品货源 · 价格优惠 · 技术贴心', 'general'),
  ('slogan_ko', '정품 · 합리적인 가격 · 책임 있는 기술', 'general'),
  ('address_showroom_zh', '越南海防市黎真郡永念坊27组安置区263号地块', 'contact'),
  ('address_showroom_ko', '베트남 하이퐁시 레짠군 빈니엠동 27조 재정착지 263번지', 'contact'),
  ('address_registered_zh', '越南海防市阳京坊（和义）大胜路250号', 'contact'),
  ('address_registered_ko', '베트남 하이퐁시 즈엉낀(호아응이아)동 다이탕로 250번지', 'contact'),
  ('seo_home_title_zh', 'Hai Phong Tech Media — 越南工业自动化设备、工厂解决方案与实测视频', 'seo'),
  ('seo_home_title_ko', 'Hai Phong Tech Media — 베트남 산업 자동화 장비, 공장 솔루션, 실증 영상', 'seo'),
  ('seo_home_description_zh', '海防 Hai Phong Tech 官方媒体频道：正品 PLC、HMI、传感器、变频器，工厂自动化解决方案与设备实测视频，24 小时 EPC 报价。', 'seo'),
  ('seo_home_description_ko', '하이퐁 Hai Phong Tech 공식 미디어: 정품 PLC·HMI·센서·인버터, 공장 자동화 솔루션, 장비 실증 영상, 24시간 EPC 견적.', 'seo'),
  ('seo_intro_title_zh', '关于 Hai Phong Tech — 与越南工厂同行的自动化之路', 'seo'),
  ('seo_intro_title_ko', 'Hai Phong Tech 소개 — 베트남 공장과 함께한 자동화 여정', 'seo'),
  ('seo_intro_description_zh', 'Hai Phong Tech 有限责任公司自 2018 年以来的发展历程：正品自动化设备、工厂解决方案与 Hai Phong Tech Media 生态系统。', 'seo'),
  ('seo_intro_description_ko', '2018년부터 이어온 Hai Phong Tech의 성장: 정품 자동화 장비, 공장 솔루션, Hai Phong Tech Media 생태계.', 'seo');

UPDATE `page_sections` SET `title_zh` = '通过每一台设备、每一条产线和实拍视频，深入了解 **Hai Phong Tech**' WHERE `page_key` = 'home' AND `section_key` = 'hero' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"kicker":"官方媒体频道 · Hai Phong Tech 有限责任公司","button_primary":"24小时获取EPC报价 →","button_secondary":"▶ 观看技术短视频","trust":["100% CO/CQ 及增值税发票","质保12个月","终身技术支持","海防市黎真郡仓库"],"float_top":"● 10+ 正品品牌","float_bottom":"⚡ ISO 17799 标准 · 始于2018","card_caption":"Hai Phong Tech 展厅与验证实验室","card_action":"立即观看","video_modal_title":"观看展厅与 HPT Media Lab 演示视频","video_modal_text":"留下电话/Zalo，24小时内获取设备实测视频链接与项目报价。"}' WHERE `page_key` = 'home' AND `section_key` = 'hero' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `subtitle_zh` = '正品货源、价格优惠、技术服务贴心。直接观看接线视频、PLC/HMI/传感器实测，以及面向越南工厂的整套自动化解决方案。' WHERE `page_key` = 'home' AND `section_key` = 'hero' AND (`subtitle_zh` IS NULL OR `subtitle_zh` = '');
UPDATE `page_sections` SET `title_ko` = '장비, 생산 라인, 실제 테스트 영상으로 **Hai Phong Tech**를 확인하세요' WHERE `page_key` = 'home' AND `section_key` = 'hero' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"kicker":"공식 미디어 채널 · Hai Phong Tech 유한책임회사","button_primary":"24시간 내 EPC 견적 받기 →","button_secondary":"▶ 기술 쇼츠 보기","trust":["100% CO/CQ 및 세금계산서","12개월 보증","평생 기술 지원","하이퐁 레짠 창고"],"float_top":"● 10개 이상 정품 브랜드","float_bottom":"⚡ ISO 17799 · 2018년부터","card_caption":"Hai Phong Tech 쇼룸 및 검증 랩","card_action":"데모 보기","video_modal_title":"쇼룸 및 HPT Media Lab 데모 영상 보기","video_modal_text":"전화번호/Zalo를 남겨 주시면 24시간 내에 장비 검증 영상 링크와 프로젝트 견적을 보내 드립니다."}' WHERE `page_key` = 'home' AND `section_key` = 'hero' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `subtitle_ko` = '정품, 합리적인 가격, 책임 있는 기술 지원. 배선 영상과 PLC/HMI/센서 실증, 베트남 공장을 위한 턴키 자동화 솔루션을 직접 확인하세요.' WHERE `page_key` = 'home' AND `section_key` = 'hero' AND (`subtitle_ko` IS NULL OR `subtitle_ko` = '');
UPDATE `page_sections` SET `title_zh` = '合作品牌' WHERE `page_key` = 'home' AND `section_key` = 'partners' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"chips":["PLC CP1E / CP2E / CJ2M / NX1P","安全开关 D4N-112H（1000万次寿命）","SMT 检测相机 STC-MBS231U3V","控制器 E5C / H3CR / S8VK","电控柜与 SCADA 监控","自动化设备制造与机器人编程"]}' WHERE `page_key` = 'home' AND `section_key` = 'partners' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '파트너 브랜드' WHERE `page_key` = 'home' AND `section_key` = 'partners' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"chips":["PLC CP1E / CP2E / CJ2M / NX1P","안전 스위치 D4N-112H (수명 1,000만 회)","SMT 검사 카메라 STC-MBS231U3V","컨트롤러 E5C / H3CR / S8VK","제어반 및 SCADA 모니터링","자동화 장비 제작 및 로봇 프로그래밍"]}' WHERE `page_key` = 'home' AND `section_key` = 'partners' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = 'Hai Phong Tech 服务的 6 大{blue:自动化与工业}领域' WHERE `page_key` = 'home' AND `section_key` = 'services' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"tab_all":"全部 6 个领域","tab_device":"物料与设备","tab_system":"电控柜与集成","tab_machine":"编程与设备制造"}' WHERE `page_key` = 'home' AND `section_key` = 'services' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `subtitle_zh` = '选择需求类别，查看实施能力与正品设备清单。' WHERE `page_key` = 'home' AND `section_key` = 'services' AND (`subtitle_zh` IS NULL OR `subtitle_zh` = '');
UPDATE `page_sections` SET `title_ko` = 'Hai Phong Tech가 지원하는 6대 {blue:자동화 및 산업} 분야' WHERE `page_key` = 'home' AND `section_key` = 'services' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"tab_all":"전체 6개 분야","tab_device":"자재 및 장비","tab_system":"제어반 및 통합","tab_machine":"프로그래밍 및 장비 제작"}' WHERE `page_key` = 'home' AND `section_key` = 'services' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `subtitle_ko` = '필요한 분야를 선택해 수행 역량과 정품 장비 목록을 확인하세요.' WHERE `page_key` = 'home' AND `section_key` = 'services' AND (`subtitle_ko` IS NULL OR `subtitle_ko` = '');
UPDATE `page_sections` SET `title_zh` = '从一只小小的传感器到{orange:完整的自动化系统}' WHERE `page_key` = 'home' AND `section_key` = 'results' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"stats":[{"value":"8","suffix":"+","label":"年行业经验（始于2018）"},{"value":"10","suffix":"+","label":"一线自动化品牌"},{"value":"12","suffix":" 个月","label":"透明的正品质保"},{"value":"24","suffix":" 小时","label":"EPC 项目整包报价"}],"ribbon":["欧姆龙 CP1E / CJ2M PLC 与 Pro-face 触摸屏","机器人产线与 SMT 输送线集成","HPT Media Lab 传感器实测拍摄","工程师一对一选型咨询","海防仓库现场看货","全国快速发货，CO/CQ 齐全"]}' WHERE `page_key` = 'home' AND `section_key` = 'results' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `subtitle_zh` = '向下滚动，查看现场运行实景与 Hai Phong Tech 清晰可量化的承诺。' WHERE `page_key` = 'home' AND `section_key` = 'results' AND (`subtitle_zh` IS NULL OR `subtitle_zh` = '');
UPDATE `page_sections` SET `title_ko` = '작은 센서 하나부터 {orange:완성된 자동화 시스템}까지' WHERE `page_key` = 'home' AND `section_key` = 'results' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"stats":[{"value":"8","suffix":"+","label":"년 경력 (2018년부터)"},{"value":"10","suffix":"+","label":"주요 자동화 브랜드"},{"value":"12","suffix":"개월","label":"투명한 정품 보증"},{"value":"24","suffix":"시간","label":"EPC 프로젝트 일괄 견적"}],"ribbon":["오므론 CP1E / CJ2M PLC와 Pro-face HMI","로봇 라인 및 SMT 컨베이어 통합","HPT Media Lab 센서 검증 촬영","엔지니어 1:1 모델 선정 상담","하이퐁 창고에서 직접 확인","CO/CQ 완비, 전국 신속 배송"]}' WHERE `page_key` = 'home' AND `section_key` = 'results' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `subtitle_ko` = '스크롤하여 실제 운영 현장과 Hai Phong Tech의 명확한 정량적 약속을 확인하세요.' WHERE `page_key` = 'home' AND `section_key` = 'results' AND (`subtitle_ko` IS NULL OR `subtitle_ko` = '');
UPDATE `page_sections` SET `title_zh` = '每一款主力设备都配有{grad:直观的接线与试运行视频}' WHERE `page_key` = 'home' AND `section_key` = 'lab' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"badge":"HPT MEDIA LAB · 实物验证","pill":"每个型号公开透明","checks":["出库前在实验台上直接测试 NPN/PNP 信号、Modbus 通信和 24VDC 电源。","为维修工程师提供 ATV320 变频器、E5C 温控器和 GP-Pro EX 触摸屏的快速设置指南。","通过 Zalo **0979 316 108** 提供终身技术支持，遵循 ISO 17799 信息安全管理标准。"],"button":"申请测试指定型号 →"}' WHERE `page_key` = 'home' AND `section_key` = 'lab' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '모든 주요 장비에 {grad:직관적인 배선 및 시운전 영상}을 제공합니다' WHERE `page_key` = 'home' AND `section_key` = 'lab' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"badge":"HPT MEDIA LAB · 실물 검증","pill":"모델별 투명 공개","checks":["출고 전 시험대에서 NPN/PNP 신호, Modbus, 24VDC 전원을 직접 테스트합니다.","유지보수 엔지니어를 위한 ATV320 인버터, E5C 온도조절기, GP-Pro EX 화면 빠른 설정 가이드를 제공합니다.","Zalo **0979 316 108**로 평생 기술 지원, ISO 17799 정보보안 관리 기준을 준수합니다."],"button":"모델 테스트 요청 →"}' WHERE `page_key` = 'home' AND `section_key` = 'lab' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = 'HPT 设备评测与快速指南' WHERE `page_key` = 'home' AND `section_key` = 'shorts' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"pill":"技术短视频","video_modal_text":"留下电话/Zalo，HPT 工程师将发送高清原视频与接线图资料。"}' WHERE `page_key` = 'home' AND `section_key` = 'shorts' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = 'HPT 장비 리뷰 및 빠른 가이드' WHERE `page_key` = 'home' AND `section_key` = 'shorts' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"pill":"기술 쇼츠","video_modal_text":"전화번호/Zalo를 남겨 주시면 HPT 엔지니어가 원본 HD 영상과 배선도 자료를 보내 드립니다."}' WHERE `page_key` = 'home' AND `section_key` = 'shorts' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '合作的{blue:维修工程师与承包商}怎么说' WHERE `page_key` = 'home' AND `section_key` = 'testimonials' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{}' WHERE `page_key` = 'home' AND `section_key` = 'testimonials' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '함께한 {blue:유지보수 엔지니어와 시공업체}의 평가' WHERE `page_key` = 'home' AND `section_key` = 'testimonials' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{}' WHERE `page_key` = 'home' AND `section_key` = 'testimonials' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '工厂客户常见问题' WHERE `page_key` = 'home' AND `section_key` = 'faq' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"items":[{"question":"Hai Phong Tech 的设备是否提供 CO/CQ 和增值税发票？","answer":"Hai Phong Tech 有限责任公司提供的设备 100% 为全新正品，CO/CQ 文件齐全，开具合法增值税发票，并享受 12 个月原厂质保。"},{"question":"下单前可以到现场看货或要求测试视频吗？","answer":"可以。您可以直接到访黎真郡展厅与仓库（海防市黎真郡永念坊27组安置区263号地块），或请工程师录制型号验证视频并通过 Zalo 0979 316 108 发送。"},{"question":"物料清单或 EPC 项目的报价需要多长时间？","answer":"现货设备工程师在工作时间内即时回复；BOM 物料清单或 EPC 整包项目，Hai Phong Tech 承诺 24 小时内提交详细报价。"}]}' WHERE `page_key` = 'home' AND `section_key` = 'faq' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '공장 고객이 자주 묻는 질문' WHERE `page_key` = 'home' AND `section_key` = 'faq' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"items":[{"question":"Hai Phong Tech 장비는 CO/CQ와 세금계산서가 제공되나요?","answer":"Hai Phong Tech가 공급하는 장비는 100% 신품 정품이며 CO/CQ 서류를 완비하고, 정식 세금계산서를 발행하며 12개월 제조사 보증이 적용됩니다."},{"question":"주문 전에 직접 확인하거나 테스트 영상을 요청할 수 있나요?","answer":"가능합니다. 레짠 쇼룸 및 창고(하이퐁시 레짠군 빈니엠동 27조 재정착지 263번지)를 방문하시거나, 엔지니어에게 모델 검증 영상 촬영을 요청해 Zalo 0979 316 108로 받으실 수 있습니다."},{"question":"자재 목록이나 EPC 프로젝트 견적은 얼마나 걸리나요?","answer":"재고 장비는 근무 시간 내에 바로 답변드리며, BOM 자재 목록이나 EPC 일괄 프로젝트는 24시간 내 상세 견적을 약속드립니다."}]}' WHERE `page_key` = 'home' AND `section_key` = 'faq' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '需要在 24 小时内获得技术咨询或项目报价？' WHERE `page_key` = 'home' AND `section_key` = 'cta' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"button":"立即发送报价请求 →"}' WHERE `page_key` = 'home' AND `section_key` = 'cta' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `subtitle_zh` = '直接联系 Hai Phong Tech 工程师团队 —— 正品货源、价格优惠、终身技术支持。' WHERE `page_key` = 'home' AND `section_key` = 'cta' AND (`subtitle_zh` IS NULL OR `subtitle_zh` = '');
UPDATE `page_sections` SET `title_ko` = '24시간 내에 기술 상담이나 프로젝트 견적이 필요하신가요?' WHERE `page_key` = 'home' AND `section_key` = 'cta' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"button":"지금 견적 요청 보내기 →"}' WHERE `page_key` = 'home' AND `section_key` = 'cta' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `subtitle_ko` = 'Hai Phong Tech 엔지니어 팀에 바로 문의하세요 — 정품, 합리적인 가격, 평생 기술 지원.' WHERE `page_key` = 'home' AND `section_key` = 'cta' AND (`subtitle_ko` IS NULL OR `subtitle_ko` = '');
UPDATE `page_sections` SET `title_zh` = 'ABOUT HPT TECH' WHERE `page_key` = 'intro' AND `section_key` = 'hero' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"kicker":"Hai Phong Tech 有限责任公司 · 始于2018","title_small":"ABOUT","title_large":"HPT TECH","chips":["税号：0201871705","ISO 17799 标准","100% CO/CQ 及发票"],"card_tag":"黎真郡展厅与仓库 · 海防","card_left":"PLC · HMI · 传感器 · 变频器","card_right":"质保12个月"}' WHERE `page_key` = 'intro' AND `section_key` = 'hero' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `subtitle_zh` = '正品货源、价格优惠、技术服务贴心 —— 8 年多来，与海防及全国数百家工厂、车间和承包商携手推进自动化。' WHERE `page_key` = 'intro' AND `section_key` = 'hero' AND (`subtitle_zh` IS NULL OR `subtitle_zh` = '');
UPDATE `page_sections` SET `title_ko` = 'ABOUT HPT TECH' WHERE `page_key` = 'intro' AND `section_key` = 'hero' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"kicker":"Hai Phong Tech 유한책임회사 · 2018년 설립","title_small":"ABOUT","title_large":"HPT TECH","chips":["사업자번호: 0201871705","ISO 17799","100% CO/CQ 및 계산서"],"card_tag":"레짠 쇼룸 및 창고 · 하이퐁","card_left":"PLC · HMI · 센서 · 인버터","card_right":"12개월 보증"}' WHERE `page_key` = 'intro' AND `section_key` = 'hero' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `subtitle_ko` = '정품, 합리적인 가격, 책임 있는 기술 — 8년 넘게 하이퐁과 전국의 수백 개 공장, 작업장, 시공업체와 자동화를 함께해 왔습니다.' WHERE `page_key` = 'intro' AND `section_key` = 'hero' AND (`subtitle_ko` IS NULL OR `subtitle_ko` = '');
UPDATE `page_sections` SET `title_zh` = '2018 – 2026 发展历程' WHERE `page_key` = 'intro' AND `section_key` = 'stage' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"side_left":"应用技术部","side_right":"现货设备仓库","year_from":"2018","year_to":"2026","video_caption":"观看 Hai Phong Tech 与 HPT Media Lab 发展短片","video_modal_title":"观看 Hai Phong Tech 2018 – 2026 发展历程视频","video_modal_text":"留下电话/Zalo，获取全套设备验证视频与公司能力简介。","quote":"别的企业讲述光鲜亮丽的故事……\\n**而 Hai Phong Tech 讲述真实经历**，以及与越南工厂一路走来的重要里程碑。","eras":[{"year":"2018","text":"在海防成立"},{"year":"2021","text":"扩建仓库与工程师团队"},{"year":"现在","text":"HPT Media 2.0 生态系统"}]}' WHERE `page_key` = 'intro' AND `section_key` = 'stage' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '2018 – 2026 성장 여정' WHERE `page_key` = 'intro' AND `section_key` = 'stage' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"side_left":"응용 기술 부문","side_right":"즉시 출고 가능한 재고","year_from":"2018","year_to":"2026","video_caption":"Hai Phong Tech와 HPT Media Lab의 여정 영상 보기","video_modal_title":"Hai Phong Tech 2018 – 2026 여정 영상 보기","video_modal_text":"전화번호/Zalo를 남겨 주시면 장비 검증 영상 전체와 회사 역량 소개서를 보내 드립니다.","quote":"다른 기업들은 화려하게 포장한 이야기를 합니다…\\n**하지만 Hai Phong Tech는 실제 이야기를 전합니다.** 베트남 공장과 함께 걸어온 의미 있는 이정표를.","eras":[{"year":"2018","text":"하이퐁에서 설립"},{"year":"2021","text":"창고 및 엔지니어 팀 확장"},{"year":"현재","text":"HPT Media 2.0 생태계"}]}' WHERE `page_key` = 'intro' AND `section_key` = 'stage' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '我们从{blue:“纯技术人员”}起步\n不善于花言巧语' WHERE `page_key` = 'intro' AND `section_key` = 'origin' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"note":"起步于港口城市的车间与工业区","text":"2018 年创立之初，我们只有一个朴素的信念：工业电气设备必须型号准确、CO/CQ 齐全、首次接线即稳定运行，并在产线急需处理时有工程师直接支持。","years":["2018","2019","2020"]}' WHERE `page_key` = 'intro' AND `section_key` = 'origin' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '우리는 {blue:“순수 기술자”}로 시작했습니다\n화려한 말에는 서툽니다' WHERE `page_key` = 'intro' AND `section_key` = 'origin' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"note":"항구 도시의 작업장과 산업단지에서 시작","text":"2018년 창립 당시 우리의 믿음은 단순했습니다. 산업용 전기 장비는 정확한 모델이어야 하고, CO/CQ를 갖춰야 하며, 첫 배선부터 안정적으로 동작하고, 공장 라인이 긴급할 때 엔지니어가 직접 뒷받침해야 한다는 것입니다.","years":["2018","2019","2020"]}' WHERE `page_key` = 'intro' AND `section_key` = 'origin' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '{blue:从一群工程师开始}\n热爱本行、胸怀抱负' WHERE `page_key` = 'intro' AND `section_key` = 'timeline' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"items":[{"year":"2018","badge":"企业创立","title":"在海防市打下第一块基石","text":"Hai Phong Tech 有限责任公司正式成立，专注为越南北部的生产车间提供正品工业电气物料、传感器和 PLC。"},{"year":"2019","badge":"扩展品牌目录","title":"对接经销 10 多个一线品牌","text":"规范欧姆龙、基恩士、Autonics、三菱电机、施耐德电气、松下、Pro-face、西门子、FOTEK 和 LS Electric 的货源，CO/CQ 与发票齐全。"},{"year":"2020","badge":"深耕系统集成","title":"PLC 编程、电控柜与自动化设备制造","text":"不止于销售单品，工程师团队开始直接设计监控控制系统、安装产线并到厂提供技术支持。"},{"year":"2021","badge":"黎真郡仓储标准化","title":"展厅投入运营，承诺 24 小时报价","text":"扩建黎真郡永念坊经营仓库，让工程师和承包商可以现场看货、核对型号，并快速发往全国。"}]}' WHERE `page_key` = 'intro' AND `section_key` = 'timeline' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '{blue:엔지니어들로부터}\n일을 사랑하고 꿈을 품다' WHERE `page_key` = 'intro' AND `section_key` = 'timeline' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"items":[{"year":"2018","badge":"회사 설립","title":"하이퐁시에서 첫 벽돌을 놓다","text":"Hai Phong Tech 유한책임회사가 정식 출범하여 베트남 북부 생산 현장에 정품 산업용 전기 자재, 센서, PLC를 공급하기 시작했습니다."},{"year":"2019","badge":"브랜드 확대","title":"10개 이상 주요 브랜드 유통망 구축","text":"오므론, 키엔스, Autonics, 미쓰비시 전기, 슈나이더 일렉트릭, 파나소닉, Pro-face, 지멘스, FOTEK, LS ELECTRIC의 공급망을 CO/CQ 및 계산서와 함께 표준화했습니다."},{"year":"2020","badge":"시스템 통합 심화","title":"PLC 프로그래밍, 제어반, 자동화 장비 제작","text":"단품 판매를 넘어 엔지니어 팀이 감시 제어 시스템 설계, 라인 설치, 현장 기술 지원을 직접 수행하기 시작했습니다."},{"year":"2021","badge":"레짠 물류 표준화","title":"쇼룸 운영 및 24시간 견적 약속","text":"레짠 빈니엠 영업 창고를 확장해 엔지니어와 시공업체가 직접 장비를 보고 모델을 확인하며 전국 어디서나 빠르게 받을 수 있게 했습니다."}]}' WHERE `page_key` = 'intro' AND `section_key` = 'timeline' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '我们的宗旨' WHERE `page_key` = 'intro' AND `section_key` = 'bento' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"statements":["将**正品自动化设备**连同齐全的 CO/CQ 送到工厂手中","为工厂和工业区打造**卓越的技术**基础","**建设专业、敬业的工程师团队**","构建设备、解决方案与实测视频的**“生态系统”**"]}' WHERE `page_key` = 'intro' AND `section_key` = 'bento' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '우리의 지향점' WHERE `page_key` = 'intro' AND `section_key` = 'bento' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"statements":["**정품 자동화 장비**를 CO/CQ와 함께 공장까지 공급합니다","공장과 산업단지를 위한 **탁월한 기술** 기반을 만듭니다","**전문적이고 헌신적인 엔지니어 팀을 키웁니다**","장비, 솔루션, 실증 영상이 연결된 **“생태계”**를 구축합니다"]}' WHERE `page_key` = 'intro' AND `section_key` = 'bento' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '我们迎来了转折点' WHERE `page_key` = 'intro' AND `section_key` = 'turning' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"year":"2021","text":"从一家工业电气物料经销商起步，Hai Phong Tech 规范了 4 个核心专业部门，按照 ISO 17799 标准实施信息安全管理，并提升了面向工厂项目的一站式服务。"}' WHERE `page_key` = 'intro' AND `section_key` = 'turning' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '우리에게 찾아온 전환점' WHERE `page_key` = 'intro' AND `section_key` = 'turning' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"year":"2021","text":"산업용 전기 자재 유통사에서 출발한 Hai Phong Tech는 4개 핵심 전문 부문을 체계화하고, ISO 17799 정보보안 관리 기준을 적용하며, 공장 프로젝트를 위한 일괄 서비스 수준을 높였습니다."}' WHERE `page_key` = 'intro' AND `section_key` = 'turning' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = 'Hai Phong Tech 有限责任公司' WHERE `page_key` = 'intro' AND `section_key` = 'structure' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"year":"2026","pill":"专业化运营架构","subpill":"4 大核心职能部门","blocks":[{"tag":"战略","name":"管理层","role":"规划品牌合作、质量标准与最优价格政策。"},{"tag":"技术","name":"应用技术部","role":"PLC/HMI/机器人编程、选型咨询与终身维护支持。"},{"tag":"仓储与EPC","name":"仓储与项目部","role":"管理黎真郡仓库、24小时 EPC 整包报价与全国发货。"},{"tag":"传媒","name":"HPT Media Lab","role":"制作实物设备测试视频、接线指南与技术资料库。"}]}' WHERE `page_key` = 'intro' AND `section_key` = 'structure' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = 'Hai Phong Tech 유한책임회사' WHERE `page_key` = 'intro' AND `section_key` = 'structure' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"year":"2026","pill":"전문화된 운영 체계","subpill":"4대 핵심 기능 부문","blocks":[{"tag":"전략","name":"경영진","role":"브랜드 파트너십, 품질 기준, 최적의 가격 정책을 수립합니다."},{"tag":"기술","name":"응용 기술 부문","role":"PLC/HMI/로봇 프로그래밍, 모델 선정 상담, 평생 유지보수 지원."},{"tag":"물류·EPC","name":"물류 및 프로젝트 부문","role":"레짠 창고 관리, 24시간 EPC 일괄 견적, 전국 배송."},{"tag":"미디어","name":"HPT Media Lab","role":"실제 장비 테스트 영상, 배선 가이드, 기술 자료실 제작."}]}' WHERE `page_key` = 'intro' AND `section_key` = 'structure' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '选择{em:透明且节省成本}的技术供应方式' WHERE `page_key` = 'intro' AND `section_key` = 'method' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"text":"不做含糊报价，也不“卖完就不管”。Hai Phong Tech 为每个产品型号建立清晰来源、按正确功率选型，帮助工厂减少停机时间、长期节省运行成本。","button":"24小时获取EPC报价 →","stats":[{"value":"10+","label":"经销品牌"},{"value":"12个月","label":"正品质保"},{"value":"24小时","label":"EPC 整包报价"}],"badges":["100% CO/CQ 及发票","黎真郡仓库现场看货","终身技术支持"],"screen_brands":"Omron · Keyence · Pro-face · Mitsubishi","screen_status":"● 现货已验证"}' WHERE `page_key` = 'intro' AND `section_key` = 'method' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '{em:투명하고 비용 효율적인} 기술 공급 방식을 선택하세요' WHERE `page_key` = 'intro' AND `section_key` = 'method' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"text":"모호한 견적도, “팔고 끝”도 없습니다. Hai Phong Tech는 모든 모델의 출처를 명확히 하고 올바른 용량으로 선정해 공장의 가동 중단 시간을 줄이고 장기 운영비를 절감합니다.","button":"24시간 내 EPC 견적 받기 →","stats":[{"value":"10+","label":"유통 브랜드"},{"value":"12개월","label":"정품 보증"},{"value":"24시간","label":"EPC 일괄 견적"}],"badges":["100% CO/CQ 및 계산서","레짠 창고 직접 확인","평생 기술 지원"],"screen_brands":"Omron · Keyence · Pro-face · Mitsubishi","screen_status":"● 검증된 재고"}' WHERE `page_key` = 'intro' AND `section_key` = 'method' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '持续发展和完善\n{blue:专业工程师团队}' WHERE `page_key` = 'intro' AND `section_key` = 'team' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{}' WHERE `page_key` = 'intro' AND `section_key` = 'team' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '지속적으로 성장시키는\n{blue:전문 엔지니어 팀}' WHERE `page_key` = 'intro' AND `section_key` = 'team' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{}' WHERE `page_key` = 'intro' AND `section_key` = 'team' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '从单个设备到{accent:完整的自动化系统与电控柜}' WHERE `page_key` = 'intro' AND `section_key` = 'market' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"pill":"实战能力有目共睹","cards":[{"title":"正品 PLC、HMI、传感器与变频器经销","text":"齐全的欧姆龙系列（CP1E、CP2E、CJ2M、NX1P、E5C、S8VK、D4N-112H）、施耐德 ATV320、松下 SW-211、Pro-face GP-Pro EX、FOTEK CPS-05N……"},{"title":"厂房电气施工、PLC/机器人编程与设备制造","text":"全流程陪伴：产线勘查、SCADA 监控电控柜设计，直到工厂现场调试验收。"}]}' WHERE `page_key` = 'intro' AND `section_key` = 'market' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '단품 장비에서 {accent:완성된 자동화 시스템과 제어반}까지' WHERE `page_key` = 'intro' AND `section_key` = 'market' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"pill":"현장에서 검증된 역량","cards":[{"title":"정품 PLC, HMI, 센서, 인버터 유통","text":"오므론 전 라인업(CP1E, CP2E, CJ2M, NX1P, E5C, S8VK, D4N-112H), 슈나이더 ATV320, 파나소닉 SW-211, Pro-face GP-Pro EX, FOTEK CPS-05N…"},{"title":"공장 전기 시공, PLC/로봇 프로그래밍, 장비 제작","text":"라인 조사, SCADA 감시 제어반 설계부터 공장 시운전 및 검수까지 전 과정을 함께합니다."}]}' WHERE `page_key` = 'intro' AND `section_key` = 'market' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '历经供应链波动，Hai Phong Tech 依然保障工厂进度' WHERE `page_key` = 'intro' AND `section_key` = 'resilience' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"period":"2020 - 2022","text":"在全球自动化元器件紧缺时期，Hai Phong Tech 主动扩大黎真郡战略库存，优化符合技术标准的等效替代方案，确保客户产线不中断。"}' WHERE `page_key` = 'intro' AND `section_key` = 'resilience' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '공급망 위기 속에서도 Hai Phong Tech는 공장의 일정을 지켰습니다' WHERE `page_key` = 'intro' AND `section_key` = 'resilience' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"period":"2020 - 2022","text":"전 세계적으로 자동화 부품이 부족하던 시기, Hai Phong Tech는 레짠 전략 재고를 선제적으로 확대하고 기술 기준에 맞는 대체 솔루션을 설계해 고객 라인이 멈추지 않도록 했습니다."}' WHERE `page_key` = 'intro' AND `section_key` = 'resilience' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '2022 ↗ NOW' WHERE `page_key` = 'intro' AND `section_key` = 'now' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"year":"2022","word":"NOW"}' WHERE `page_key` = 'intro' AND `section_key` = 'now' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '2022 ↗ NOW' WHERE `page_key` = 'intro' AND `section_key` = 'now' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"year":"2022","word":"NOW"}' WHERE `page_key` = 'intro' AND `section_key` = 'now' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '打造标准化的 {cyan:HPT Media & Tech Lab}' WHERE `page_key` = 'intro' AND `section_key` = 'subbrand' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"pills":["黎真郡现货","CO/CQ 及发票齐全","质保12个月","全国发货"]}' WHERE `page_key` = 'intro' AND `section_key` = 'subbrand' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `subtitle_zh` = '每一款主力设备在交付前都由 Hai Phong Tech 工程师亲自拍摄验证视频、讲解接线并直观试运行。' WHERE `page_key` = 'intro' AND `section_key` = 'subbrand' AND (`subtitle_zh` IS NULL OR `subtitle_zh` = '');
UPDATE `page_sections` SET `title_ko` = '{cyan:HPT Media & Tech Lab} 표준화' WHERE `page_key` = 'intro' AND `section_key` = 'subbrand' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"pills":["레짠 재고 보유","CO/CQ 및 계산서 완비","12개월 보증","전국 배송"]}' WHERE `page_key` = 'intro' AND `section_key` = 'subbrand' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `subtitle_ko` = '모든 주요 장비는 인도 전에 Hai Phong Tech 엔지니어가 직접 검증 영상을 촬영하고, 배선을 안내하며, 시운전을 보여 드립니다.' WHERE `page_key` = 'intro' AND `section_key` = 'subbrand' AND (`subtitle_ko` IS NULL OR `subtitle_ko` = '');
UPDATE `page_sections` SET `title_zh` = '面向工厂工程师的{orange:实物验证视频}库持续扩充' WHERE `page_key` = 'intro' AND `section_key` = 'lab' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"pill":"HPT MEDIA LAB","kpis":[{"value":"100%","label":"实验室实物拍摄"},{"value":"6 大支柱","label":"电气与自动化解决方案"},{"value":"ISO 17799","label":"信息安全管理流程"},{"value":"24/7","label":"技术 Zalo 0979 316 108"}],"button":"申请拍摄指定型号测试视频 →","video_modal_text":"留下电话/Zalo，HPT 工程师将发送原视频、接线资料与该型号报价。"}' WHERE `page_key` = 'intro' AND `section_key` = 'lab' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '공장 엔지니어를 위한 {orange:실증 검증 영상} 라이브러리' WHERE `page_key` = 'intro' AND `section_key` = 'lab' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"pill":"HPT MEDIA LAB","kpis":[{"value":"100%","label":"랩에서 실물 촬영"},{"value":"6대 분야","label":"전기 및 자동화 솔루션"},{"value":"ISO 17799","label":"정보보안 관리 절차"},{"value":"24/7","label":"기술 Zalo 0979 316 108"}],"button":"모델 테스트 영상 촬영 요청 →","video_modal_text":"전화번호/Zalo를 남겨 주시면 HPT 엔지니어가 원본 영상, 배선 자료, 해당 모델 견적을 보내 드립니다."}' WHERE `page_key` = 'intro' AND `section_key` = 'lab' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '我们以\n{blue:全新的规模与面貌}亮相市场' WHERE `page_key` = 'intro' AND `section_key` = 'ecosystem' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"matrix_title":"HAI PHONG TECH 生态系统","matrix_domains":"haiphongtech.vn · media.haiphongtech.vn","rows":[{"group":"设备","col_left":["PLC 与控制器：欧姆龙、三菱、西门子","光电、接近、光纤传感器：基恩士、松下、FOTEK","HMI 与监控：Pro-face 3.5\\"–12\\"、GP-Pro EX"],"col_right":["变频与传动：施耐德 ATV320、LS Electric","温控、定时器、电源：E5C、H3CR、S8VK、Autonics","安全开关 D4N-112H（1000万次）、SMT 相机"]},{"group":"解决方案","col_left":["工业机械设备安装","厂房建设 – 工业电气系统","自动化 – 控制 – SCADA 监控"],"col_right":["按工厂需求定制自动化设备","PLC、机器人编程与产线集成","EPC 项目 24 小时整包报价"]},{"group":"MEDIA LAB","col_left":["正品设备验证评测视频","接线与快速排障短视频"],"col_right":["技术资料库与一对一选型","12 个月正品质保与终身技术支持"]}],"upgrade_pills":["实物验证视频","24小时EPC报价","黎真郡仓库看货","ISO 17799 标准","终身技术支持"],"upgrade_title":"{cyan:HAI PHONG TECH 2.0} 全面升级","upgrade_text":"通过 **media.haiphongtech.vn** 将设备查询体验全面数字化 —— 把正品库存与应用工程师直接连接，最大限度缩短客户选型与实施时间。"}' WHERE `page_key` = 'intro' AND `section_key` = 'ecosystem' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '우리는\n{blue:완전히 새로운 규모와 모습}으로 시장에 섭니다' WHERE `page_key` = 'intro' AND `section_key` = 'ecosystem' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"matrix_title":"HAI PHONG TECH 생태계","matrix_domains":"haiphongtech.vn · media.haiphongtech.vn","rows":[{"group":"장비","col_left":["PLC 및 컨트롤러: 오므론, 미쓰비시, 지멘스","광전·근접·광섬유 센서: 키엔스, 파나소닉, FOTEK","HMI 및 모니터링: Pro-face 3.5\\"–12\\", GP-Pro EX"],"col_right":["인버터 및 구동: 슈나이더 ATV320, LS ELECTRIC","온도조절기·타이머·전원: E5C, H3CR, S8VK, Autonics","안전 스위치 D4N-112H (1,000만 회), SMT 카메라"]},{"group":"솔루션","col_left":["산업 기계 및 장비 설치","공장 건설 – 산업용 전기 시스템","자동화 – 제어 – SCADA 모니터링"],"col_right":["공장 맞춤형 자동화 장비 제작","PLC·로봇 프로그래밍 및 라인 통합","EPC 프로젝트 24시간 일괄 견적"]},{"group":"MEDIA LAB","col_left":["정품 장비 검증 리뷰 영상","배선 및 빠른 문제 해결 쇼츠"],"col_right":["기술 자료실 및 1:1 모델 선정","12개월 정품 보증 및 평생 기술 지원"]}],"upgrade_pills":["실증 검증 영상","24시간 EPC 견적","레짠 창고 방문","ISO 17799","평생 기술 지원"],"upgrade_title":"{cyan:HAI PHONG TECH 2.0} 업그레이드","upgrade_text":"**media.haiphongtech.vn**을 통해 장비 조회 경험 전체를 디지털화합니다. 정품 재고와 응용 엔지니어를 직접 연결해 고객의 선정과 구축 시간을 최대한 단축합니다."}' WHERE `page_key` = 'intro' AND `section_key` = 'ecosystem' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '文化与里程碑' WHERE `page_key` = 'intro' AND `section_key` = 'culture' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"cards":[{"big":"始于2018","text":"8 年多与越南工厂及机电承包商并肩同行"},{"big":"100%","text":"全新正品，CO/CQ 与增值税发票齐全透明"},{"big":"10+ 品牌","text":"Omron、Keyence、Autonics、Mitsubishi、Schneider、Panasonic、Pro-face……"}]}' WHERE `page_key` = 'intro' AND `section_key` = 'culture' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '문화와 이정표' WHERE `page_key` = 'intro' AND `section_key` = 'culture' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"cards":[{"big":"2018년부터","text":"8년 넘게 베트남 공장 및 기계·전기 시공업체와 동행"},{"big":"100%","text":"신품 정품, CO/CQ 및 세금계산서 투명 제공"},{"big":"10+ 브랜드","text":"Omron, Keyence, Autonics, Mitsubishi, Schneider, Panasonic, Pro-face…"}]}' WHERE `page_key` = 'intro' AND `section_key` = 'culture' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '为每一家工厂选择最高效的方案' WHERE `page_key` = 'intro' AND `section_key` = 'solutions' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"pill":"持续提供全方位解决方案","cards":[{"title":"HPT 工业设备","items":["正品欧姆龙、三菱、西门子 PLC","光电、接近、区域、光纤传感器","Pro-face 3.5\\"–12\\" 触摸屏","施耐德 ATV320、LS Electric 变频器","E5C 温控器、S8VK 电源","安全开关、编码器与电柜物料"]},{"title":"HPT 解决方案与 EPC 项目","items":["工业机械设备安装","厂房建设 – 动力电气系统","控制与监控系统设计","按需定制自动化设备","PLC 编程、产线机器人集成","EPC 项目 24 小时整包报价"]},{"title":"HPT Media Lab 与售后","items":["出库前实物设备测试视频","直观的接线与参数设置指南","海防黎真郡仓库现场看货","透明的 12 个月正品质保","通过 Zalo 0979 316 108 终身技术支持","全国快速配送到厂"]}]}' WHERE `page_key` = 'intro' AND `section_key` = 'solutions' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '공장마다 가장 효과적인 방안을 선택하세요' WHERE `page_key` = 'intro' AND `section_key` = 'solutions' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"pill":"모든 솔루션을 지속 제공합니다","cards":[{"title":"HPT 산업 장비","items":["정품 오므론, 미쓰비시, 지멘스 PLC","광전·근접·에어리어·광섬유 센서","Pro-face 3.5\\"–12\\" HMI","슈나이더 ATV320, LS ELECTRIC 인버터","E5C 온도조절기, S8VK 전원","안전 스위치, 엔코더, 제어반 자재"]},{"title":"HPT 솔루션 및 EPC 프로젝트","items":["산업 기계 및 장비 설치","공장 건설 – 동력 전기 시스템","제어 및 감시 시스템 설계","맞춤형 자동화 장비 제작","PLC 프로그래밍, 라인 로봇 통합","EPC 프로젝트 24시간 일괄 견적"]},{"title":"HPT Media Lab 및 사후 지원","items":["출고 전 실물 장비 테스트 영상","직관적인 배선·파라미터 설정 가이드","하이퐁 레짠 창고에서 직접 확인","투명한 12개월 정품 보증","Zalo 0979 316 108 평생 기술 지원","공장까지 전국 신속 배송"]}]}' WHERE `page_key` = 'intro' AND `section_key` = 'solutions' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '现场图片' WHERE `page_key` = 'intro' AND `section_key` = 'gallery' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{}' WHERE `page_key` = 'intro' AND `section_key` = 'gallery' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '현장 사진' WHERE `page_key` = 'intro' AND `section_key` = 'gallery' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{}' WHERE `page_key` = 'intro' AND `section_key` = 'gallery' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '帮助更多越南工厂优化自动化' WHERE `page_key` = 'intro' AND `section_key` = 'partners' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"pill":"合作 · 同行","more_heading":"以及更多工厂与承包商……"}' WHERE `page_key` = 'intro' AND `section_key` = 'partners' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `title_ko` = '더 많은 베트남 공장의 자동화 최적화를 돕습니다' WHERE `page_key` = 'intro' AND `section_key` = 'partners' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"pill":"협력 · 동행","more_heading":"그리고 더 많은 공장과 시공업체…"}' WHERE `page_key` = 'intro' AND `section_key` = 'partners' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `title_zh` = '我们仍在持续扩充库存与最优的自动化解决方案' WHERE `page_key` = 'intro' AND `section_key` = 'cta' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `page_sections` SET `payload_zh` = '{"note":"点击查看更多 Hai Phong Tech 正品设备与工厂解决方案！","button_explore":"探索 Hai Phong Tech 解决方案 →","button_contact":"立即联系 Hai Phong Tech"}' WHERE `page_key` = 'intro' AND `section_key` = 'cta' AND `payload_zh` IS NULL;
UPDATE `page_sections` SET `subtitle_zh` = '我们成长于实战型自动化工程师团队。\n因此希望与越南的工厂、车间和承包商携手同行、共同成长。' WHERE `page_key` = 'intro' AND `section_key` = 'cta' AND (`subtitle_zh` IS NULL OR `subtitle_zh` = '');
UPDATE `page_sections` SET `title_ko` = '우리는 재고와 최적의 자동화 솔루션을 계속 확장하고 있습니다' WHERE `page_key` = 'intro' AND `section_key` = 'cta' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `page_sections` SET `payload_ko` = '{"note":"Hai Phong Tech의 정품 장비와 공장 솔루션을 더 살펴보세요!","button_explore":"Hai Phong Tech 솔루션 살펴보기 →","button_contact":"지금 Hai Phong Tech에 문의하기"}' WHERE `page_key` = 'intro' AND `section_key` = 'cta' AND `payload_ko` IS NULL;
UPDATE `page_sections` SET `subtitle_ko` = '우리는 현장형 자동화 엔지니어 팀에서 성장했습니다.\n그래서 베트남의 공장, 작업장, 시공업체와 함께 도약하고자 합니다.' WHERE `page_key` = 'intro' AND `section_key` = 'cta' AND (`subtitle_ko` IS NULL OR `subtitle_ko` = '');
UPDATE `brands` SET `tagline_zh` = 'PLC 与传感器' WHERE `slug` = 'omron' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = 'PLC · 传感器 · 电源' WHERE `slug` = 'omron' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = '正品欧姆龙自动化产品：PLC、温控器、定时器、开关电源、传感器与安全开关。' WHERE `slug` = 'omron' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["CP1E / CP2E / CJ2M / NX1P PLC","E5C 温控器","H3CR 定时器","S8VK 开关电源","D4N-112H 安全开关"]' WHERE `slug` = 'omron' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = 'PLC 및 센서' WHERE `slug` = 'omron' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = 'PLC · 센서 · 전원' WHERE `slug` = 'omron' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = '정품 오므론 자동화 제품: PLC, 온도조절기, 타이머, 전원 공급기, 센서, 안전 스위치.' WHERE `slug` = 'omron' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["CP1E / CP2E / CJ2M / NX1P PLC","E5C 온도조절기","H3CR 타이머","S8VK 전원 공급기","D4N-112H 안전 스위치"]' WHERE `slug` = 'omron' AND `product_lines_ko` IS NULL;
UPDATE `brands` SET `tagline_zh` = '视觉与激光' WHERE `slug` = 'keyence' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = '传感器与视觉系统' WHERE `slug` = 'keyence' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = '基恩士传感器与视觉系统，用于产线外观检测与精密测量。' WHERE `slug` = 'keyence' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["光电与激光传感器","光纤传感器","机器视觉外观检测","精密测量传感器"]' WHERE `slug` = 'keyence' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = '비전 및 레이저' WHERE `slug` = 'keyence' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = '센서 및 비전' WHERE `slug` = 'keyence' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = '생산 라인의 외관 검사와 정밀 측정을 위한 키엔스 센서 및 비전 시스템.' WHERE `slug` = 'keyence' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["광전·레이저 센서","광섬유 센서","머신 비전 외관 검사","정밀 측정 센서"]' WHERE `slug` = 'keyence' AND `product_lines_ko` IS NULL;
UPDATE `brands` SET `tagline_zh` = '控制器' WHERE `slug` = 'autonics' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = '控制与传感' WHERE `slug` = 'autonics' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = 'Autonics 控制器、传感器与计数器，工业设备的高性价比之选。' WHERE `slug` = 'autonics' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["温度控制器","计数器与定时器","接近/光电传感器","编码器"]' WHERE `slug` = 'autonics' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = '컨트롤러' WHERE `slug` = 'autonics' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = '제어 및 센서' WHERE `slug` = 'autonics' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = '산업 장비에 경제적인 Autonics 컨트롤러, 센서, 카운터.' WHERE `slug` = 'autonics' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["온도 컨트롤러","카운터·타이머","근접/광전 센서","엔코더"]' WHERE `slug` = 'autonics' AND `product_lines_ko` IS NULL;
UPDATE `brands` SET `tagline_zh` = '伺服与 PLC' WHERE `slug` = 'mitsubishi-electric' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = 'PLC · 伺服 · 变频器' WHERE `slug` = 'mitsubishi-electric' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = '三菱电机 PLC、伺服、变频器与触摸屏，适用于高精度产线。' WHERE `slug` = 'mitsubishi-electric' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["FX / Q / iQ 系列 PLC","MR-J 交流伺服","FR 变频器","GOT 触摸屏"]' WHERE `slug` = 'mitsubishi-electric' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = '서보 및 PLC' WHERE `slug` = 'mitsubishi-electric' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = 'PLC · 서보 · 인버터' WHERE `slug` = 'mitsubishi-electric' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = '고정밀 라인을 위한 미쓰비시 전기 PLC, 서보, 인버터, HMI.' WHERE `slug` = 'mitsubishi-electric' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["FX / Q / iQ 시리즈 PLC","MR-J AC 서보","FR 인버터","GOT HMI"]' WHERE `slug` = 'mitsubishi-electric' AND `product_lines_ko` IS NULL;
UPDATE `brands` SET `tagline_zh` = 'ATV320' WHERE `slug` = 'schneider-electric' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = 'ATV320 变频器 · 开关电器' WHERE `slug` = 'schneider-electric' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = '施耐德电气变频器与开关电器，用于动力柜和控制柜。' WHERE `slug` = 'schneider-electric' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["Altivar ATV320 变频器","TeSys 接触器与热继电器","MCB / MCCB 断路器","按钮与指示灯"]' WHERE `slug` = 'schneider-electric' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = 'ATV320' WHERE `slug` = 'schneider-electric' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = 'ATV320 인버터 · 개폐기' WHERE `slug` = 'schneider-electric' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = '동력반과 제어반을 위한 슈나이더 일렉트릭 인버터 및 개폐기.' WHERE `slug` = 'schneider-electric' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["Altivar ATV320 인버터","TeSys 접촉기·열동 계전기","MCB / MCCB 차단기","푸시버튼·표시등"]' WHERE `slug` = 'schneider-electric' AND `product_lines_ko` IS NULL;
UPDATE `brands` SET `tagline_zh` = 'SW-211' WHERE `slug` = 'panasonic' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = 'SW-211 光电传感器' WHERE `slug` = 'panasonic' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = '松下传感器与自动化器件，物体检测性能稳定。' WHERE `slug` = 'panasonic' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["SW-211 光电传感器","区域传感器","光纤传感器","工业继电器"]' WHERE `slug` = 'panasonic' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = 'SW-211' WHERE `slug` = 'panasonic' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = 'SW-211 광전 센서' WHERE `slug` = 'panasonic' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = '물체 감지에 안정적인 파나소닉 센서 및 자동화 기기.' WHERE `slug` = 'panasonic' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["SW-211 광전 센서","에어리어 센서","광섬유 센서","산업용 릴레이"]' WHERE `slug` = 'panasonic' AND `product_lines_ko` IS NULL;
UPDATE `brands` SET `tagline_zh` = 'HMI GP-Pro EX' WHERE `slug` = 'pro-face' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = 'HMI 3.5"–12" · GP-Pro EX' WHERE `slug` = 'pro-face' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = 'Pro-face 3.5"–12" 触摸屏，使用 GP-Pro EX 编程，兼容多品牌 PLC。' WHERE `slug` = 'pro-face' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["Pro-face 3.5\\"–7\\" 触摸屏","Pro-face 10\\"–12\\" 触摸屏","GP-Pro EX 软件","HMI–PLC 通信电缆"]' WHERE `slug` = 'pro-face' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = 'HMI GP-Pro EX' WHERE `slug` = 'pro-face' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = 'HMI 3.5"–12" · GP-Pro EX' WHERE `slug` = 'pro-face' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = 'GP-Pro EX로 프로그래밍하며 다양한 PLC와 연결되는 Pro-face 3.5"–12" HMI.' WHERE `slug` = 'pro-face' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["Pro-face 3.5\\"–7\\" HMI","Pro-face 10\\"–12\\" HMI","GP-Pro EX 소프트웨어","HMI–PLC 통신 케이블"]' WHERE `slug` = 'pro-face' AND `product_lines_ko` IS NULL;
UPDATE `brands` SET `tagline_zh` = '自动化' WHERE `slug` = 'siemens' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = '自动化与电控柜' WHERE `slug` = 'siemens' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = '面向工厂的西门子自动化与电控柜元器件。' WHERE `slug` = 'siemens' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["SIMATIC S7 PLC","SIMATIC HMI","SINAMICS 变频器","电柜开关电器"]' WHERE `slug` = 'siemens' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = '자동화' WHERE `slug` = 'siemens' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = '자동화 및 제어반' WHERE `slug` = 'siemens' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = '공장용 지멘스 자동화 및 제어반 부품.' WHERE `slug` = 'siemens' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["SIMATIC S7 PLC","SIMATIC HMI","SINAMICS 드라이브","제어반 개폐기"]' WHERE `slug` = 'siemens' AND `product_lines_ko` IS NULL;
UPDATE `brands` SET `tagline_zh` = 'CPS-05N 与编码器' WHERE `slug` = 'fotek' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = 'CPS-05N · G2J 编码器' WHERE `slug` = 'fotek' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = 'FOTEK 传感器、控制器与编码器，常用于包装机和输送线。' WHERE `slug` = 'fotek' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["CPS-05N","G2J 编码器","光电与接近传感器","固态继电器 SSR"]' WHERE `slug` = 'fotek' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = 'CPS-05N 및 엔코더' WHERE `slug` = 'fotek' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = 'CPS-05N · G2J 엔코더' WHERE `slug` = 'fotek' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = '포장기와 컨베이어에 널리 쓰이는 FOTEK 센서, 컨트롤러, 엔코더.' WHERE `slug` = 'fotek' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["CPS-05N","G2J 엔코더","광전·근접 센서","무접점 릴레이(SSR)"]' WHERE `slug` = 'fotek' AND `product_lines_ko` IS NULL;
UPDATE `brands` SET `tagline_zh` = '变频器与开关电器' WHERE `slug` = 'ls-electric' AND (`tagline_zh` IS NULL OR `tagline_zh` = '');
UPDATE `brands` SET `wall_note_zh` = '开关电器与变频器' WHERE `slug` = 'ls-electric' AND (`wall_note_zh` IS NULL OR `wall_note_zh` = '');
UPDATE `brands` SET `summary_zh` = 'LS Electric 开关电器、变频器与 PLC，用于工业电气系统。' WHERE `slug` = 'ls-electric' AND (`summary_zh` IS NULL OR `summary_zh` = '');
UPDATE `brands` SET `product_lines_zh` = '["MCCB / MCB / ACB","接触器与热继电器","LS 变频器","XGB PLC"]' WHERE `slug` = 'ls-electric' AND `product_lines_zh` IS NULL;
UPDATE `brands` SET `tagline_ko` = '인버터 및 개폐기' WHERE `slug` = 'ls-electric' AND (`tagline_ko` IS NULL OR `tagline_ko` = '');
UPDATE `brands` SET `wall_note_ko` = '개폐기 및 인버터' WHERE `slug` = 'ls-electric' AND (`wall_note_ko` IS NULL OR `wall_note_ko` = '');
UPDATE `brands` SET `summary_ko` = '산업용 전력 시스템을 위한 LS ELECTRIC 개폐기, 인버터, PLC.' WHERE `slug` = 'ls-electric' AND (`summary_ko` IS NULL OR `summary_ko` = '');
UPDATE `brands` SET `product_lines_ko` = '["MCCB / MCB / ACB","접촉기·열동 계전기","LS 인버터","XGB PLC"]' WHERE `slug` = 'ls-electric' AND `product_lines_ko` IS NULL;
UPDATE `solutions` SET `slug_en` = 'industrial-electrical-automation-supply' WHERE `slug` = 'cung-cap-vat-tu-dien-tu-dong-hoa' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `solutions` SET `title_zh` = '工业电气与自动化物料供应' WHERE `slug` = 'cung-cap-vat-tu-dien-tu-dong-hoa' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `solutions` SET `excerpt_zh` = '正品 PLC、HMI、传感器、变频器、开关电源与开关电器，CO/CQ 与发票齐全。' WHERE `slug` = 'cung-cap-vat-tu-dien-tu-dong-hoa' AND (`excerpt_zh` IS NULL OR `excerpt_zh` = '');
UPDATE `solutions` SET `content_zh` = '<p>Hai Phong Tech 向工厂、车间和机电承包商供应 10 多个品牌的工业电气与自动化设备。</p><p>当旧型号停产时，应用工程师会推荐参数匹配的替代型号。</p><h2>实施流程</h2><ol><li>发送设备型号或铭牌照片</li><li>工程师确认参数与库存</li><li>24 小时内报价</li><li>全国配送或仓库自提</li></ol>' WHERE `slug` = 'cung-cap-vat-tu-dien-tu-dong-hoa' AND (`content_zh` IS NULL OR `content_zh` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_zh', JSON_EXTRACT('["Omron","Keyence","Pro-face"]', '$'), '$.problem_zh', '一个传感器或 PLC 损坏导致产线停机，采购部门需要型号准确、文件齐全且立即有货。', '$.equipment_zh', JSON_EXTRACT('["欧姆龙 CP1E / CJ2M / NX1P PLC","Pro-face GP-Pro EX 触摸屏","光电、接近传感器","施耐德 ATV320 变频器","S8VK 开关电源与开关电器"]', '$'), '$.results_zh', JSON_EXTRACT('["型号准确，CO/CQ 与增值税发票齐全","可到黎真郡仓库现场看货验货","12 个月正品质保，终身技术支持"]', '$')) WHERE `slug` = 'cung-cap-vat-tu-dien-tu-dong-hoa' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_zh') IS NULL;
UPDATE `solutions` SET `title_ko` = '산업용 전기 및 자동화 자재 공급' WHERE `slug` = 'cung-cap-vat-tu-dien-tu-dong-hoa' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `solutions` SET `excerpt_ko` = '정품 PLC, HMI, 센서, 인버터, 전원 공급기, 개폐기를 CO/CQ 및 계산서와 함께 공급합니다.' WHERE `slug` = 'cung-cap-vat-tu-dien-tu-dong-hoa' AND (`excerpt_ko` IS NULL OR `excerpt_ko` = '');
UPDATE `solutions` SET `content_ko` = '<p>Hai Phong Tech는 10개 이상 브랜드의 산업용 전기·자동화 장비를 공장, 작업장, 시공업체에 공급합니다.</p><p>기존 모델이 단종되면 응용 엔지니어가 사양에 맞는 대체 모델을 제안합니다.</p><h2>진행 절차</h2><ol><li>모델명 또는 명판 사진 전송</li><li>엔지니어가 사양과 재고 확인</li><li>24시간 내 견적</li><li>전국 배송 또는 창고 수령</li></ol>' WHERE `slug` = 'cung-cap-vat-tu-dien-tu-dong-hoa' AND (`content_ko` IS NULL OR `content_ko` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_ko', JSON_EXTRACT('["Omron","Keyence","Pro-face"]', '$'), '$.problem_ko', '센서나 PLC 하나가 고장 나 라인이 멈추면, 구매 부서에는 정확한 모델과 서류, 즉시 재고가 필요합니다.', '$.equipment_ko', JSON_EXTRACT('["오므론 CP1E / CJ2M / NX1P PLC","Pro-face GP-Pro EX HMI","광전·근접 센서","슈나이더 ATV320 인버터","S8VK 전원 공급기, 개폐기"]', '$'), '$.results_ko', JSON_EXTRACT('["정확한 모델, CO/CQ 및 세금계산서 완비","레짠 창고에서 직접 확인·검사","12개월 정품 보증, 평생 기술 지원"]', '$')) WHERE `slug` = 'cung-cap-vat-tu-dien-tu-dong-hoa' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_ko') IS NULL;
UPDATE `solutions` SET `slug_en` = 'automation-control-monitoring-systems' WHERE `slug` = 'he-thong-tu-dong-dieu-khien-giam-sat' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `solutions` SET `title_zh` = '自动化 – 控制 – 监控系统' WHERE `slug` = 'he-thong-tu-dong-dieu-khien-giam-sat' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `solutions` SET `excerpt_zh` = '电控柜设计、Modbus/EtherCAT 工业通信与直观的 SCADA 监控。' WHERE `slug` = 'he-thong-tu-dong-dieu-khien-giam-sat' AND (`excerpt_zh` IS NULL OR `excerpt_zh` = '');
UPDATE `solutions` SET `content_zh` = '<p>我们按照工厂的实际工艺流程设计监控控制系统，选用便于日后更换的正品设备。</p><h2>实施流程</h2><ol><li>勘查产线与信号</li><li>设计电控柜与通信架构</li><li>组装、编程与试运行</li><li>验收与操作培训</li></ol>' WHERE `slug` = 'he-thong-tu-dong-dieu-khien-giam-sat' AND (`content_zh` IS NULL OR `content_zh` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_zh', JSON_EXTRACT('["SCADA","Modbus","HMI"]', '$'), '$.problem_zh', '工厂有多台独立运行的设备，无法实时掌握状态，故障难以追溯。', '$.equipment_zh', JSON_EXTRACT('["PLC + HMI 控制柜","Modbus / EtherCAT 通信","SCADA 监控电脑","现场传感器与变频器"]', '$'), '$.results_zh', JSON_EXTRACT('["在一个画面上集中查看设备状态","提前报警，缩短故障处理时间","交付电气图纸与操作文件"]', '$')) WHERE `slug` = 'he-thong-tu-dong-dieu-khien-giam-sat' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_zh') IS NULL;
UPDATE `solutions` SET `title_ko` = '자동화 – 제어 – 모니터링 시스템' WHERE `slug` = 'he-thong-tu-dong-dieu-khien-giam-sat' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `solutions` SET `excerpt_ko` = '제어반 설계, Modbus/EtherCAT 산업 통신, 직관적인 SCADA 모니터링.' WHERE `slug` = 'he-thong-tu-dong-dieu-khien-giam-sat' AND (`excerpt_ko` IS NULL OR `excerpt_ko` = '');
UPDATE `solutions` SET `content_ko` = '<p>공장의 실제 공정에 맞춰 감시 제어 시스템을 설계하고, 추후 교체가 쉬운 정품 장비를 선정합니다.</p><h2>진행 절차</h2><ol><li>라인 및 신호 조사</li><li>제어반·통신 구조 설계</li><li>조립, 프로그래밍, 시운전</li><li>검수 및 운전 교육</li></ol>' WHERE `slug` = 'he-thong-tu-dong-dieu-khien-giam-sat' AND (`content_ko` IS NULL OR `content_ko` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_ko', JSON_EXTRACT('["SCADA","Modbus","HMI"]', '$'), '$.problem_ko', '여러 설비가 따로 운영되어 상태를 실시간으로 파악하기 어렵고 고장 원인 추적이 힘듭니다.', '$.equipment_ko', JSON_EXTRACT('["PLC + HMI 제어반","Modbus / EtherCAT 통신","SCADA 모니터링 PC","현장 센서 및 인버터"]', '$'), '$.results_ko', JSON_EXTRACT('["한 화면에서 설비 상태 통합 확인","조기 경보로 장애 처리 시간 단축","전기 도면 및 운전 문서 인도"]', '$')) WHERE `slug` = 'he-thong-tu-dong-dieu-khien-giam-sat' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_ko') IS NULL;
UPDATE `solutions` SET `slug_en` = 'plc-industrial-robot-programming' WHERE `slug` = 'lap-trinh-plc-robot-cong-nghiep' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `solutions` SET `title_zh` = 'PLC 与工业机器人编程' WHERE `slug` = 'lap-trinh-plc-robot-cong-nghiep' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `solutions` SET `excerpt_zh` = '升级控制程序、优化节拍，并将机器人集成到生产线。' WHERE `slug` = 'lap-trinh-plc-robot-cong-nghiep' AND (`excerpt_zh` IS NULL OR `excerpt_zh` = '');
UPDATE `solutions` SET `content_zh` = '<p>应用工程师团队可新编、修改或迁移 PLC 程序，并将机器人集成到现有产线。</p><h2>实施流程</h2><ol><li>读取并备份现有程序</li><li>确认工艺要求</li><li>编程、仿真与试运行</li><li>交付源程序并培训</li></ol>' WHERE `slug` = 'lap-trinh-plc-robot-cong-nghiep' AND (`content_zh` IS NULL OR `content_zh` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_zh', JSON_EXTRACT('["Sysmac NX","Mitsubishi","Siemens"]', '$'), '$.problem_zh', '设备仍在运行旧程序，节拍长、源码丢失或无人维护。', '$.equipment_zh', JSON_EXTRACT('["欧姆龙 Sysmac NX / CP / CJ PLC","三菱 FX / Q PLC","西门子 S7 PLC","工业机器人与安全传感器"]', '$'), '$.results_zh', JSON_EXTRACT('["程序清晰、带注释并有备份","优化动作顺序，缩短节拍","机器人区域安全联锁"]', '$')) WHERE `slug` = 'lap-trinh-plc-robot-cong-nghiep' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_zh') IS NULL;
UPDATE `solutions` SET `title_ko` = 'PLC 및 산업용 로봇 프로그래밍' WHERE `slug` = 'lap-trinh-plc-robot-cong-nghiep' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `solutions` SET `excerpt_ko` = '제어 프로그램 업그레이드, 사이클 타임 최적화, 생산 라인 로봇 통합.' WHERE `slug` = 'lap-trinh-plc-robot-cong-nghiep' AND (`excerpt_ko` IS NULL OR `excerpt_ko` = '');
UPDATE `solutions` SET `content_ko` = '<p>응용 엔지니어 팀이 PLC 프로그램을 신규 작성·수정·이식하고, 기존 라인에 로봇을 통합합니다.</p><h2>진행 절차</h2><ol><li>기존 프로그램 업로드 및 백업</li><li>공정 요구사항 협의</li><li>프로그래밍, 시뮬레이션, 시운전</li><li>소스 인도 및 교육</li></ol>' WHERE `slug` = 'lap-trinh-plc-robot-cong-nghiep' AND (`content_ko` IS NULL OR `content_ko` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_ko', JSON_EXTRACT('["Sysmac NX","Mitsubishi","Siemens"]', '$'), '$.problem_ko', '설비가 오래된 프로그램으로 돌아가 사이클이 길고, 소스가 없거나 유지보수 담당자가 없습니다.', '$.equipment_ko', JSON_EXTRACT('["오므론 Sysmac NX / CP / CJ PLC","미쓰비시 FX / Q PLC","지멘스 S7 PLC","산업용 로봇 및 안전 센서"]', '$'), '$.results_ko', JSON_EXTRACT('["주석과 백업을 갖춘 명확한 프로그램","동작 순서 최적화로 사이클 단축","로봇 셀 안전 인터록 적용"]', '$')) WHERE `slug` = 'lap-trinh-plc-robot-cong-nghiep' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_ko') IS NULL;
UPDATE `solutions` SET `slug_en` = 'industrial-automation-machine-building' WHERE `slug` = 'che-tao-may-tu-dong-hoa-cong-nghiep' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `solutions` SET `title_zh` = '工业自动化设备制造' WHERE `slug` = 'che-tao-may-tu-dong-hoa-cong-nghiep' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `solutions` SET `excerpt_zh` = '设计、加工并组装 SMT 外观检测设备、分拣输送机和自动装配单元。' WHERE `slug` = 'che-tao-may-tu-dong-hoa-cong-nghiep' AND (`excerpt_zh` IS NULL OR `excerpt_zh` = '');
UPDATE `solutions` SET `content_zh` = '<p>按需定制设备：从方案、机械图纸、电控柜到控制程序与验收试运行。</p><h2>实施流程</h2><ol><li>分析产品与工序目标</li><li>三维设计与电气原理图</li><li>加工、组装与编程</li><li>工厂现场试运行与调整</li></ol>' WHERE `slug` = 'che-tao-may-tu-dong-hoa-cong-nghiep' AND (`content_zh` IS NULL OR `content_zh` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_zh', JSON_EXTRACT('["SMT 视觉","机电一体化"]', '$'), '$.problem_zh', '人工检测与分拣耗费人力，容易漏检。', '$.equipment_zh', JSON_EXTRACT('["SMT 检测相机 STC-MBS231U3V","输送机与分拣机构","PLC、HMI、传感器","气动与伺服单元"]', '$'), '$.results_zh', JSON_EXTRACT('["检测一致性高，减少人工操作","按产品与车间布局设计","提供机械与电气维护文件"]', '$')) WHERE `slug` = 'che-tao-may-tu-dong-hoa-cong-nghiep' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_zh') IS NULL;
UPDATE `solutions` SET `title_ko` = '산업 자동화 장비 제작' WHERE `slug` = 'che-tao-may-tu-dong-hoa-cong-nghiep' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `solutions` SET `excerpt_ko` = 'SMT 외관 검사기, 분류 컨베이어, 자동 조립 유닛의 설계·가공·조립.' WHERE `slug` = 'che-tao-may-tu-dong-hoa-cong-nghiep' AND (`excerpt_ko` IS NULL OR `excerpt_ko` = '');
UPDATE `solutions` SET `content_ko` = '<p>개념, 기계 도면, 제어반, 제어 프로그램, 검수 시운전까지 요구에 맞춰 제작합니다.</p><h2>진행 절차</h2><ol><li>제품 및 공정 목표 분석</li><li>3D 설계 및 전기 회로도</li><li>가공, 조립, 프로그래밍</li><li>현장 시운전 및 조정</li></ol>' WHERE `slug` = 'che-tao-may-tu-dong-hoa-cong-nghiep' AND (`content_ko` IS NULL OR `content_ko` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_ko', JSON_EXTRACT('["SMT 비전","메카트로닉스"]', '$'), '$.problem_ko', '수작업 검사·분류는 인력이 많이 들고 불량을 놓치기 쉽습니다.', '$.equipment_ko', JSON_EXTRACT('["SMT 검사 카메라 STC-MBS231U3V","컨베이어 및 분류 기구","PLC, HMI, 센서","공압 및 서보 유닛"]', '$'), '$.results_ko', JSON_EXTRACT('["수작업을 줄인 일관된 검사","제품과 공장 공간에 맞춘 설계","유지보수용 기계·전기 문서 제공"]', '$')) WHERE `slug` = 'che-tao-may-tu-dong-hoa-cong-nghiep' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_ko') IS NULL;
UPDATE `solutions` SET `slug_en` = 'factory-construction-electrical-systems' WHERE `slug` = 'xay-lap-nha-xuong-he-thong-dien' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `solutions` SET `title_zh` = '厂房建设 – 电气系统' WHERE `slug` = 'xay-lap-nha-xuong-he-thong-dien' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `solutions` SET `excerpt_zh` = '动力配电柜、电缆桥架、照明与工业级安全配电系统施工。' WHERE `slug` = 'xay-lap-nha-xuong-he-thong-dien' AND (`excerpt_zh` IS NULL OR `excerpt_zh` = '');
UPDATE `solutions` SET `content_zh` = '<p>Hai Phong Tech 承接厂房电气系统整包工程，从负荷勘查到通电验收。</p><h2>实施流程</h2><ol><li>勘查负荷与场地</li><li>制定方案与报价</li><li>施工与安全检查</li><li>验收与交付</li></ol>' WHERE `slug` = 'xay-lap-nha-xuong-he-thong-dien' AND (`content_zh` IS NULL OR `content_zh` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_zh', JSON_EXTRACT('["24小时EPC","Schneider","LS Electric"]', '$'), '$.problem_zh', '新建或扩建厂房需要安全、容量匹配且按期投产的电气系统。', '$.equipment_zh', JSON_EXTRACT('["总配电柜与动力柜","施耐德、LS Electric 开关电器","电缆桥架与梯架","工业照明系统"]', '$'), '$.results_zh', JSON_EXTRACT('["EPC 项目 24 小时整包报价","布线整齐、线号清晰","交付竣工资料"]', '$')) WHERE `slug` = 'xay-lap-nha-xuong-he-thong-dien' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_zh') IS NULL;
UPDATE `solutions` SET `title_ko` = '공장 건설 – 전기 시스템' WHERE `slug` = 'xay-lap-nha-xuong-he-thong-dien' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `solutions` SET `excerpt_ko` = '동력 배전반, 케이블 트레이, 조명, 산업 기준의 안전한 배전 시스템 시공.' WHERE `slug` = 'xay-lap-nha-xuong-he-thong-dien' AND (`excerpt_ko` IS NULL OR `excerpt_ko` = '');
UPDATE `solutions` SET `content_ko` = '<p>Hai Phong Tech는 부하 조사부터 통전 검수까지 공장 전기 공사를 일괄 수행합니다.</p><h2>진행 절차</h2><ol><li>부하 및 현장 조사</li><li>설계안 및 견적</li><li>시공 및 안전 점검</li><li>검수 및 인도</li></ol>' WHERE `slug` = 'xay-lap-nha-xuong-he-thong-dien' AND (`content_ko` IS NULL OR `content_ko` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_ko', JSON_EXTRACT('["24시간 EPC","Schneider","LS Electric"]', '$'), '$.problem_ko', '신축·증설 공장에는 안전하고 용량에 맞으며 생산 일정에 맞춘 전력 시스템이 필요합니다.', '$.equipment_ko', JSON_EXTRACT('["주 배전반 및 동력반","슈나이더·LS ELECTRIC 개폐기","케이블 트레이 및 래더","산업용 조명"]', '$'), '$.results_ko', JSON_EXTRACT('["EPC 프로젝트 24시간 일괄 견적","깔끔한 시공과 명확한 배선 표기","준공 도서 인도"]', '$')) WHERE `slug` = 'xay-lap-nha-xuong-he-thong-dien' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_ko') IS NULL;
UPDATE `solutions` SET `slug_en` = 'industrial-machinery-installation' WHERE `slug` = 'lap-dat-may-moc-thiet-bi-cong-nghiep' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `solutions` SET `title_zh` = '工业机械设备安装' WHERE `slug` = 'lap-dat-may-moc-thiet-bi-cong-nghiep' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `solutions` SET `excerpt_zh` = '校正、接线、验收试运行，并在全国现场交付操作文件。' WHERE `slug` = 'lap-dat-may-moc-thiet-bi-cong-nghiep' AND (`excerpt_zh` IS NULL OR `excerpt_zh` = '');
UPDATE `solutions` SET `content_zh` = '<p>技术团队在全国客户工厂进行工业机械的安装、校正与接线。</p><h2>实施流程</h2><ol><li>勘查位置与电源</li><li>机械安装与校正</li><li>动力与信号接线</li><li>试运行、验收与操作指导</li></ol>' WHERE `slug` = 'lap-dat-may-moc-thiet-bi-cong-nghiep' AND (`content_zh` IS NULL OR `content_zh` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_zh', JSON_EXTRACT('["质保12个月","终身支持"]', '$'), '$.problem_zh', '新设备或搬迁设备需要在最短停产时间内完成安装并稳定运行。', '$.equipment_zh', JSON_EXTRACT('["电气测试仪器","接线端子、线鼻子与信号电缆","传感器与安全装置","变频器与软启动器"]', '$'), '$.results_zh', JSON_EXTRACT('["现场验收试运行","交付操作文件","质保 12 个月，终身技术支持"]', '$')) WHERE `slug` = 'lap-dat-may-moc-thiet-bi-cong-nghiep' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_zh') IS NULL;
UPDATE `solutions` SET `title_ko` = '산업 기계·장비 설치' WHERE `slug` = 'lap-dat-may-moc-thiet-bi-cong-nghiep' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `solutions` SET `excerpt_ko` = '정렬, 배선, 검수 시운전, 전국 현장에서 운전 문서 인도.' WHERE `slug` = 'lap-dat-may-moc-thiet-bi-cong-nghiep' AND (`excerpt_ko` IS NULL OR `excerpt_ko` = '');
UPDATE `solutions` SET `content_ko` = '<p>기술팀이 전국 고객 공장에서 산업 기계를 설치·정렬·배선합니다.</p><h2>진행 절차</h2><ol><li>설치 위치 및 전원 조사</li><li>기계 설치 및 정렬</li><li>전력·신호 배선</li><li>시운전, 검수, 운전 안내</li></ol>' WHERE `slug` = 'lap-dat-may-moc-thiet-bi-cong-nghiep' AND (`content_ko` IS NULL OR `content_ko` = '');
UPDATE `solutions` SET `specs_json` = JSON_SET(COALESCE(`specs_json`, '{}'), '$.tags_ko', JSON_EXTRACT('["12개월 보증","평생 지원"]', '$'), '$.problem_ko', '신규 또는 이전 설비는 최소한의 생산 중단으로 설치되어 안정적으로 가동해야 합니다.', '$.equipment_ko', JSON_EXTRACT('["전기 측정 장비","단자, 러그, 신호 케이블","센서 및 안전 장치","인버터 및 소프트 스타터"]', '$'), '$.results_ko', JSON_EXTRACT('["현장 검수 시운전","운전 문서 인도","12개월 보증, 평생 기술 지원"]', '$')) WHERE `slug` = 'lap-dat-may-moc-thiet-bi-cong-nghiep' AND JSON_EXTRACT(COALESCE(`specs_json`, '{}'), '$.tags_ko') IS NULL;
UPDATE `videos` SET `slug_en` = 'wiring-omron-cp1e-plc-s8vk-supply' WHERE `slug` = 'dau-noi-plc-omron-cp1e-nguon-s8vk-60-giay' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `videos` SET `title_zh` = '60 秒完成欧姆龙 CP1E PLC 与 S8VK 电源接线' WHERE `slug` = 'dau-noi-plc-omron-cp1e-nguon-s8vk-60-giay' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `videos` SET `tag_zh` = 'OMRON' WHERE `slug` = 'dau-noi-plc-omron-cp1e-nguon-s8vk-60-giay' AND (`tag_zh` IS NULL OR `tag_zh` = '');
UPDATE `videos` SET `meta_zh` = 'HPT Media Lab · 附 CO/CQ' WHERE `slug` = 'dau-noi-plc-omron-cp1e-nguon-s8vk-60-giay' AND (`meta_zh` IS NULL OR `meta_zh` = '');
UPDATE `videos` SET `description_zh` = 'Hai Phong Tech 工程师实物验证：60 秒完成欧姆龙 CP1E PLC 与 S8VK 电源接线。发送设备型号，24 小时内获取视频、接线图与报价。' WHERE `slug` = 'dau-noi-plc-omron-cp1e-nguon-s8vk-60-giay' AND (`description_zh` IS NULL OR `description_zh` = '');
UPDATE `videos` SET `title_ko` = '60초 만에 끝내는 오므론 CP1E PLC와 S8VK 전원 배선' WHERE `slug` = 'dau-noi-plc-omron-cp1e-nguon-s8vk-60-giay' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `videos` SET `tag_ko` = 'OMRON' WHERE `slug` = 'dau-noi-plc-omron-cp1e-nguon-s8vk-60-giay' AND (`tag_ko` IS NULL OR `tag_ko` = '');
UPDATE `videos` SET `meta_ko` = 'HPT Media Lab · CO/CQ 제공' WHERE `slug` = 'dau-noi-plc-omron-cp1e-nguon-s8vk-60-giay' AND (`meta_ko` IS NULL OR `meta_ko` = '');
UPDATE `videos` SET `description_ko` = 'Hai Phong Tech 엔지니어의 실물 검증: 60초 만에 끝내는 오므론 CP1E PLC와 S8VK 전원 배선. 모델명을 보내 주시면 24시간 내에 영상, 배선도, 견적을 받으실 수 있습니다.' WHERE `slug` = 'dau-noi-plc-omron-cp1e-nguon-s8vk-60-giay' AND (`description_ko` IS NULL OR `description_ko` = '');
UPDATE `videos` SET `slug_en` = 'schneider-atv320-smooth-conveyor-setup' WHERE `slug` = 'cau-hinh-bien-tan-atv320-bang-tai-em' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `videos` SET `title_zh` = '设置施耐德 ATV320 变频器让输送带平稳运行' WHERE `slug` = 'cau-hinh-bien-tan-atv320-bang-tai-em' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `videos` SET `tag_zh` = 'SCHNEIDER' WHERE `slug` = 'cau-hinh-bien-tan-atv320-bang-tai-em' AND (`tag_zh` IS NULL OR `tag_zh` = '');
UPDATE `videos` SET `meta_zh` = 'HPT Media Lab · 快速指南' WHERE `slug` = 'cau-hinh-bien-tan-atv320-bang-tai-em' AND (`meta_zh` IS NULL OR `meta_zh` = '');
UPDATE `videos` SET `description_zh` = 'Hai Phong Tech 工程师实物验证：设置施耐德 ATV320 变频器让输送带平稳运行。发送设备型号，24 小时内获取视频、接线图与报价。' WHERE `slug` = 'cau-hinh-bien-tan-atv320-bang-tai-em' AND (`description_zh` IS NULL OR `description_zh` = '');
UPDATE `videos` SET `title_ko` = '컨베이어를 부드럽게 구동하는 슈나이더 ATV320 설정' WHERE `slug` = 'cau-hinh-bien-tan-atv320-bang-tai-em' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `videos` SET `tag_ko` = 'SCHNEIDER' WHERE `slug` = 'cau-hinh-bien-tan-atv320-bang-tai-em' AND (`tag_ko` IS NULL OR `tag_ko` = '');
UPDATE `videos` SET `meta_ko` = 'HPT Media Lab · 빠른 가이드' WHERE `slug` = 'cau-hinh-bien-tan-atv320-bang-tai-em' AND (`meta_ko` IS NULL OR `meta_ko` = '');
UPDATE `videos` SET `description_ko` = 'Hai Phong Tech 엔지니어의 실물 검증: 컨베이어를 부드럽게 구동하는 슈나이더 ATV320 설정. 모델명을 보내 주시면 24시간 내에 영상, 배선도, 견적을 받으실 수 있습니다.' WHERE `slug` = 'cau-hinh-bien-tan-atv320-bang-tai-em' AND (`description_ko` IS NULL OR `description_ko` = '');
UPDATE `videos` SET `slug_en` = 'npn-pnp-outputs-sw-211-sensor' WHERE `slug` = 'phan-biet-ngo-ra-npn-pnp-cam-bien-sw-211' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `videos` SET `title_zh` = '如何区分 SW-211 传感器的 NPN/PNP 输出' WHERE `slug` = 'phan-biet-ngo-ra-npn-pnp-cam-bien-sw-211' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `videos` SET `tag_zh` = 'PANASONIC' WHERE `slug` = 'phan-biet-ngo-ra-npn-pnp-cam-bien-sw-211' AND (`tag_zh` IS NULL OR `tag_zh` = '');
UPDATE `videos` SET `meta_zh` = 'HPT Media Lab · 传感器' WHERE `slug` = 'phan-biet-ngo-ra-npn-pnp-cam-bien-sw-211' AND (`meta_zh` IS NULL OR `meta_zh` = '');
UPDATE `videos` SET `description_zh` = 'Hai Phong Tech 工程师实物验证：如何区分 SW-211 传感器的 NPN/PNP 输出。发送设备型号，24 小时内获取视频、接线图与报价。' WHERE `slug` = 'phan-biet-ngo-ra-npn-pnp-cam-bien-sw-211' AND (`description_zh` IS NULL OR `description_zh` = '');
UPDATE `videos` SET `title_ko` = 'SW-211 센서의 NPN/PNP 출력 구분하기' WHERE `slug` = 'phan-biet-ngo-ra-npn-pnp-cam-bien-sw-211' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `videos` SET `tag_ko` = 'PANASONIC' WHERE `slug` = 'phan-biet-ngo-ra-npn-pnp-cam-bien-sw-211' AND (`tag_ko` IS NULL OR `tag_ko` = '');
UPDATE `videos` SET `meta_ko` = 'HPT Media Lab · 센서' WHERE `slug` = 'phan-biet-ngo-ra-npn-pnp-cam-bien-sw-211' AND (`meta_ko` IS NULL OR `meta_ko` = '');
UPDATE `videos` SET `description_ko` = 'Hai Phong Tech 엔지니어의 실물 검증: SW-211 센서의 NPN/PNP 출력 구분하기. 모델명을 보내 주시면 24시간 내에 영상, 배선도, 견적을 받으실 수 있습니다.' WHERE `slug` = 'phan-biet-ngo-ra-npn-pnp-cam-bien-sw-211' AND (`description_ko` IS NULL OR `description_ko` = '');
UPDATE `videos` SET `slug_en` = 'download-pro-face-hmi-gp-pro-ex' WHERE `slug` = 'do-chuong-trinh-hmi-pro-face-gp-pro-ex' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `videos` SET `title_zh` = '使用 GP-Pro EX 下载 Pro-face 触摸屏程序' WHERE `slug` = 'do-chuong-trinh-hmi-pro-face-gp-pro-ex' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `videos` SET `tag_zh` = 'PRO-FACE' WHERE `slug` = 'do-chuong-trinh-hmi-pro-face-gp-pro-ex' AND (`tag_zh` IS NULL OR `tag_zh` = '');
UPDATE `videos` SET `meta_zh` = 'HPT Media Lab · HMI 3.5"–12"' WHERE `slug` = 'do-chuong-trinh-hmi-pro-face-gp-pro-ex' AND (`meta_zh` IS NULL OR `meta_zh` = '');
UPDATE `videos` SET `description_zh` = 'Hai Phong Tech 工程师实物验证：使用 GP-Pro EX 下载 Pro-face 触摸屏程序。发送设备型号，24 小时内获取视频、接线图与报价。' WHERE `slug` = 'do-chuong-trinh-hmi-pro-face-gp-pro-ex' AND (`description_zh` IS NULL OR `description_zh` = '');
UPDATE `videos` SET `title_ko` = 'GP-Pro EX로 Pro-face HMI 프로그램 다운로드' WHERE `slug` = 'do-chuong-trinh-hmi-pro-face-gp-pro-ex' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `videos` SET `tag_ko` = 'PRO-FACE' WHERE `slug` = 'do-chuong-trinh-hmi-pro-face-gp-pro-ex' AND (`tag_ko` IS NULL OR `tag_ko` = '');
UPDATE `videos` SET `meta_ko` = 'HPT Media Lab · HMI 3.5"–12"' WHERE `slug` = 'do-chuong-trinh-hmi-pro-face-gp-pro-ex' AND (`meta_ko` IS NULL OR `meta_ko` = '');
UPDATE `videos` SET `description_ko` = 'Hai Phong Tech 엔지니어의 실물 검증: GP-Pro EX로 Pro-face HMI 프로그램 다운로드. 모델명을 보내 주시면 24시간 내에 영상, 배선도, 견적을 받으실 수 있습니다.' WHERE `slug` = 'do-chuong-trinh-hmi-pro-face-gp-pro-ex' AND (`description_ko` IS NULL OR `description_ko` = '');
UPDATE `videos` SET `slug_en` = 'd4n-112h-safety-switch' WHERE `slug` = 'cong-tac-an-toan-d4n-112h' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `videos` SET `title_zh` = 'D4N-112H 安全开关：1000 万次使用寿命' WHERE `slug` = 'cong-tac-an-toan-d4n-112h' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `videos` SET `tag_zh` = '安全' WHERE `slug` = 'cong-tac-an-toan-d4n-112h' AND (`tag_zh` IS NULL OR `tag_zh` = '');
UPDATE `videos` SET `meta_zh` = 'HPT Media Lab · 设备安全' WHERE `slug` = 'cong-tac-an-toan-d4n-112h' AND (`meta_zh` IS NULL OR `meta_zh` = '');
UPDATE `videos` SET `description_zh` = 'Hai Phong Tech 工程师实物验证：D4N-112H 安全开关：1000 万次使用寿命。发送设备型号，24 小时内获取视频、接线图与报价。' WHERE `slug` = 'cong-tac-an-toan-d4n-112h' AND (`description_zh` IS NULL OR `description_zh` = '');
UPDATE `videos` SET `title_ko` = '수명 1,000만 회의 D4N-112H 안전 스위치' WHERE `slug` = 'cong-tac-an-toan-d4n-112h' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `videos` SET `tag_ko` = '안전' WHERE `slug` = 'cong-tac-an-toan-d4n-112h' AND (`tag_ko` IS NULL OR `tag_ko` = '');
UPDATE `videos` SET `meta_ko` = 'HPT Media Lab · 기계 안전' WHERE `slug` = 'cong-tac-an-toan-d4n-112h' AND (`meta_ko` IS NULL OR `meta_ko` = '');
UPDATE `videos` SET `description_ko` = 'Hai Phong Tech 엔지니어의 실물 검증: 수명 1,000만 회의 D4N-112H 안전 스위치. 모델명을 보내 주시면 24시간 내에 영상, 배선도, 견적을 받으실 수 있습니다.' WHERE `slug` = 'cong-tac-an-toan-d4n-112h' AND (`description_ko` IS NULL OR `description_ko` = '');
UPDATE `videos` SET `slug_en` = 'wiring-test-omron-cp1e-cj2m' WHERE `slug` = 'test-dau-noi-plc-omron-cp1e-cj2m' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `videos` SET `title_zh` = '欧姆龙 CP1E 与 CJ2M PLC 接线测试' WHERE `slug` = 'test-dau-noi-plc-omron-cp1e-cj2m' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `videos` SET `tag_zh` = 'OMRON' WHERE `slug` = 'test-dau-noi-plc-omron-cp1e-cj2m' AND (`tag_zh` IS NULL OR `tag_zh` = '');
UPDATE `videos` SET `meta_zh` = 'HPT Media Lab · PLC' WHERE `slug` = 'test-dau-noi-plc-omron-cp1e-cj2m' AND (`meta_zh` IS NULL OR `meta_zh` = '');
UPDATE `videos` SET `description_zh` = 'Hai Phong Tech 工程师实物验证：欧姆龙 CP1E 与 CJ2M PLC 接线测试。发送设备型号，24 小时内获取视频、接线图与报价。' WHERE `slug` = 'test-dau-noi-plc-omron-cp1e-cj2m' AND (`description_zh` IS NULL OR `description_zh` = '');
UPDATE `videos` SET `title_ko` = '오므론 CP1E·CJ2M PLC 배선 테스트' WHERE `slug` = 'test-dau-noi-plc-omron-cp1e-cj2m' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `videos` SET `tag_ko` = 'OMRON' WHERE `slug` = 'test-dau-noi-plc-omron-cp1e-cj2m' AND (`tag_ko` IS NULL OR `tag_ko` = '');
UPDATE `videos` SET `meta_ko` = 'HPT Media Lab · PLC' WHERE `slug` = 'test-dau-noi-plc-omron-cp1e-cj2m' AND (`meta_ko` IS NULL OR `meta_ko` = '');
UPDATE `videos` SET `description_ko` = 'Hai Phong Tech 엔지니어의 실물 검증: 오므론 CP1E·CJ2M PLC 배선 테스트. 모델명을 보내 주시면 24시간 내에 영상, 배선도, 견적을 받으실 수 있습니다.' WHERE `slug` = 'test-dau-noi-plc-omron-cp1e-cj2m' AND (`description_ko` IS NULL OR `description_ko` = '');
UPDATE `videos` SET `slug_en` = 'schneider-atv320-inverter-configuration' WHERE `slug` = 'cau-hinh-bien-tan-schneider-atv320' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `videos` SET `title_zh` = '施耐德 ATV320 变频器参数配置' WHERE `slug` = 'cau-hinh-bien-tan-schneider-atv320' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `videos` SET `tag_zh` = 'SCHNEIDER' WHERE `slug` = 'cau-hinh-bien-tan-schneider-atv320' AND (`tag_zh` IS NULL OR `tag_zh` = '');
UPDATE `videos` SET `meta_zh` = 'HPT Media Lab · 变频器' WHERE `slug` = 'cau-hinh-bien-tan-schneider-atv320' AND (`meta_zh` IS NULL OR `meta_zh` = '');
UPDATE `videos` SET `description_zh` = 'Hai Phong Tech 工程师实物验证：施耐德 ATV320 变频器参数配置。发送设备型号，24 小时内获取视频、接线图与报价。' WHERE `slug` = 'cau-hinh-bien-tan-schneider-atv320' AND (`description_zh` IS NULL OR `description_zh` = '');
UPDATE `videos` SET `title_ko` = '슈나이더 ATV320 인버터 설정' WHERE `slug` = 'cau-hinh-bien-tan-schneider-atv320' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `videos` SET `tag_ko` = 'SCHNEIDER' WHERE `slug` = 'cau-hinh-bien-tan-schneider-atv320' AND (`tag_ko` IS NULL OR `tag_ko` = '');
UPDATE `videos` SET `meta_ko` = 'HPT Media Lab · 인버터' WHERE `slug` = 'cau-hinh-bien-tan-schneider-atv320' AND (`meta_ko` IS NULL OR `meta_ko` = '');
UPDATE `videos` SET `description_ko` = 'Hai Phong Tech 엔지니어의 실물 검증: 슈나이더 ATV320 인버터 설정. 모델명을 보내 주시면 24시간 내에 영상, 배선도, 견적을 받으실 수 있습니다.' WHERE `slug` = 'cau-hinh-bien-tan-schneider-atv320' AND (`description_ko` IS NULL OR `description_ko` = '');
UPDATE `videos` SET `slug_en` = 'panasonic-sw-211-photoelectric-sensor-test' WHERE `slug` = 'test-cam-bien-quang-panasonic-sw-211' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `videos` SET `title_zh` = '松下 SW-211 光电传感器测试' WHERE `slug` = 'test-cam-bien-quang-panasonic-sw-211' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `videos` SET `tag_zh` = 'PANASONIC' WHERE `slug` = 'test-cam-bien-quang-panasonic-sw-211' AND (`tag_zh` IS NULL OR `tag_zh` = '');
UPDATE `videos` SET `meta_zh` = 'HPT Media Lab · 传感器' WHERE `slug` = 'test-cam-bien-quang-panasonic-sw-211' AND (`meta_zh` IS NULL OR `meta_zh` = '');
UPDATE `videos` SET `description_zh` = 'Hai Phong Tech 工程师实物验证：松下 SW-211 光电传感器测试。发送设备型号，24 小时内获取视频、接线图与报价。' WHERE `slug` = 'test-cam-bien-quang-panasonic-sw-211' AND (`description_zh` IS NULL OR `description_zh` = '');
UPDATE `videos` SET `title_ko` = '파나소닉 SW-211 광전 센서 테스트' WHERE `slug` = 'test-cam-bien-quang-panasonic-sw-211' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `videos` SET `tag_ko` = 'PANASONIC' WHERE `slug` = 'test-cam-bien-quang-panasonic-sw-211' AND (`tag_ko` IS NULL OR `tag_ko` = '');
UPDATE `videos` SET `meta_ko` = 'HPT Media Lab · 센서' WHERE `slug` = 'test-cam-bien-quang-panasonic-sw-211' AND (`meta_ko` IS NULL OR `meta_ko` = '');
UPDATE `videos` SET `description_ko` = 'Hai Phong Tech 엔지니어의 실물 검증: 파나소닉 SW-211 광전 센서 테스트. 모델명을 보내 주시면 24시간 내에 영상, 배선도, 견적을 받으실 수 있습니다.' WHERE `slug` = 'test-cam-bien-quang-panasonic-sw-211' AND (`description_ko` IS NULL OR `description_ko` = '');
UPDATE `videos` SET `slug_en` = 'connect-pro-face-hmi-gp-pro-ex' WHERE `slug` = 'ket-noi-hmi-pro-face-gp-pro-ex' AND (`slug_en` IS NULL OR `slug_en` = '');
UPDATE `videos` SET `title_zh` = '在 GP-Pro EX 中连接 Pro-face 触摸屏' WHERE `slug` = 'ket-noi-hmi-pro-face-gp-pro-ex' AND (`title_zh` IS NULL OR `title_zh` = '');
UPDATE `videos` SET `tag_zh` = 'PRO-FACE' WHERE `slug` = 'ket-noi-hmi-pro-face-gp-pro-ex' AND (`tag_zh` IS NULL OR `tag_zh` = '');
UPDATE `videos` SET `meta_zh` = 'HPT Media Lab · HMI' WHERE `slug` = 'ket-noi-hmi-pro-face-gp-pro-ex' AND (`meta_zh` IS NULL OR `meta_zh` = '');
UPDATE `videos` SET `description_zh` = 'Hai Phong Tech 工程师实物验证：在 GP-Pro EX 中连接 Pro-face 触摸屏。发送设备型号，24 小时内获取视频、接线图与报价。' WHERE `slug` = 'ket-noi-hmi-pro-face-gp-pro-ex' AND (`description_zh` IS NULL OR `description_zh` = '');
UPDATE `videos` SET `title_ko` = 'GP-Pro EX에서 Pro-face HMI 연결' WHERE `slug` = 'ket-noi-hmi-pro-face-gp-pro-ex' AND (`title_ko` IS NULL OR `title_ko` = '');
UPDATE `videos` SET `tag_ko` = 'PRO-FACE' WHERE `slug` = 'ket-noi-hmi-pro-face-gp-pro-ex' AND (`tag_ko` IS NULL OR `tag_ko` = '');
UPDATE `videos` SET `meta_ko` = 'HPT Media Lab · HMI' WHERE `slug` = 'ket-noi-hmi-pro-face-gp-pro-ex' AND (`meta_ko` IS NULL OR `meta_ko` = '');
UPDATE `videos` SET `description_ko` = 'Hai Phong Tech 엔지니어의 실물 검증: GP-Pro EX에서 Pro-face HMI 연결. 모델명을 보내 주시면 24시간 내에 영상, 배선도, 견적을 받으실 수 있습니다.' WHERE `slug` = 'ket-noi-hmi-pro-face-gp-pro-ex' AND (`description_ko` IS NULL OR `description_ko` = '');
UPDATE `testimonials` SET `author_name_zh` = '维修部经理' WHERE `id` = 1 AND (`author_name_zh` IS NULL OR `author_name_zh` = '');
UPDATE `testimonials` SET `author_role_zh` = '电子元件工厂 · 海防' WHERE `id` = 1 AND (`author_role_zh` IS NULL OR `author_role_zh` = '');
UPDATE `testimonials` SET `quote_zh` = '产线停机急需欧姆龙传感器和 PLC，Hai Phong Tech 很快查到黎真郡仓库有货，CO/CQ 齐全送达，并耐心协助接线。' WHERE `id` = 1 AND (`quote_zh` IS NULL OR `quote_zh` = '');
UPDATE `testimonials` SET `author_name_ko` = '유지보수 팀장' WHERE `id` = 1 AND (`author_name_ko` IS NULL OR `author_name_ko` = '');
UPDATE `testimonials` SET `author_role_ko` = '부품 생산 공장 · 하이퐁' WHERE `id` = 1 AND (`author_role_ko` IS NULL OR `author_role_ko` = '');
UPDATE `testimonials` SET `quote_ko` = '라인이 멈춰 오므론 센서와 PLC가 급히 필요했는데, Hai Phong Tech가 레짠 재고를 빠르게 확인해 CO/CQ와 함께 납품하고 배선까지 친절히 도와주었습니다.' WHERE `id` = 1 AND (`quote_ko` IS NULL OR `quote_ko` = '');
UPDATE `testimonials` SET `author_name_zh` = '自动化工程师' WHERE `id` = 2 AND (`author_name_zh` IS NULL OR `author_name_zh` = '');
UPDATE `testimonials` SET `author_role_zh` = '机电电控柜承包商 · 越南北部' WHERE `id` = 2 AND (`author_role_zh` IS NULL OR `author_role_zh` = '');
UPDATE `testimonials` SET `quote_zh` = '最大的不同是下单前提供该型号的实测视频，工程师一看就知道信号针脚是否匹配。' WHERE `id` = 2 AND (`quote_zh` IS NULL OR `quote_zh` = '');
UPDATE `testimonials` SET `author_name_ko` = '자동화 엔지니어' WHERE `id` = 2 AND (`author_name_ko` IS NULL OR `author_name_ko` = '');
UPDATE `testimonials` SET `author_role_ko` = '기계·전기 제어반 시공사 · 베트남 북부' WHERE `id` = 2 AND (`author_role_ko` IS NULL OR `author_role_ko` = '');
UPDATE `testimonials` SET `quote_ko` = '가장 큰 차이는 주문 전에 해당 모델의 실제 테스트 영상을 보여 준다는 점입니다. 엔지니어가 보면 바로 신호 핀이 맞는지 알 수 있습니다.' WHERE `id` = 2 AND (`quote_ko` IS NULL OR `quote_ko` = '');
UPDATE `testimonials` SET `author_name_zh` = '技术采购主管' WHERE `id` = 3 AND (`author_name_zh` IS NULL OR `author_name_zh` = '');
UPDATE `testimonials` SET `author_role_zh` = '设备制造企业 · 北部工业区' WHERE `id` = 3 AND (`author_role_zh` IS NULL OR `author_role_zh` = '');
UPDATE `testimonials` SET `quote_zh` = 'EPC 项目 24 小时内报价清晰、价格有竞争力，12 个月正品质保让采购部门完全放心。' WHERE `id` = 3 AND (`quote_zh` IS NULL OR `quote_zh` = '');
UPDATE `testimonials` SET `author_name_ko` = '기술 구매 담당' WHERE `id` = 3 AND (`author_name_ko` IS NULL OR `author_name_ko` = '');
UPDATE `testimonials` SET `author_role_ko` = '장비 제조 기업 · 북부 산업단지' WHERE `id` = 3 AND (`author_role_ko` IS NULL OR `author_role_ko` = '');
UPDATE `testimonials` SET `quote_ko` = 'EPC 견적을 24시간 내에 명확하게 받았고 가격 경쟁력이 있으며, 12개월 정품 보증 덕분에 구매 부서가 안심할 수 있었습니다.' WHERE `id` = 3 AND (`quote_ko` IS NULL OR `quote_ko` = '');

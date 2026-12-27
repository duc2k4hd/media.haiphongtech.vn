# Hải Phòng Tech Media — media.haiphongtech.vn

PHP MVC thuần (không framework, không Composer) + MySQL, `index.php` ở thư mục gốc, khu vực quản trị `/admin`.

## Yêu cầu

- PHP **8.4+** với extension: `pdo_mysql`, `mbstring`, `gd` (có WebP), `fileinfo`, `openssl`; nên có `exif` (xoay ảnh), `intl`, `curl` (cảnh báo Telegram, nhập sản phẩm từ link)
- MySQL **8.0+** hoặc MariaDB **10.6+**
- Apache (`mod_rewrite`, `mod_headers`, `mod_deflate`) hoặc Nginx + PHP-FPM

## Cài đặt

**1. Tạo database và import** (đúng thứ tự: cấu trúc trước, dữ liệu sau)

```bash
mysql -u root -p -e "CREATE DATABASE haiphongtech_media CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p --default-character-set=utf8mb4 haiphongtech_media < database/schema.sql
mysql -u root -p --default-character-set=utf8mb4 haiphongtech_media < database/seed.sql
```

Dùng phpMyAdmin: tạo database `utf8mb4_unicode_ci`, rồi Import lần lượt `schema.sql`, `seed.sql`.

**Đã cài bản trước (chỉ VI/EN)?** Không import lại `schema.sql`/`seed.sql`. Sao lưu database rồi chạy **một lần**:

```bash
mysql -u root -p --default-character-set=utf8mb4 haiphongtech_media < database/migrations/002_multilingual.sql
```

File này chỉ thêm cột và điền bản dịch vào ô còn trống.

**Thêm danh mục hãng từ haiphongtech.vn** (52 hãng, sản phẩm, video) cho bản đã cài: chạy tiếp **một lần**, và chép kèm thư mục `assets/images/catalog/`:

```bash
mysql -u root -p --default-character-set=utf8mb4 haiphongtech_media < database/migrations/003_brand_catalog.sql
```

Sau đó vào `/admin` bấm **Xóa Cache**.

**2. Cấu hình**: sao chép `.env.example` thành `.env`, sửa `DB_*`.

| Biến | Ghi chú |
|---|---|
| `APP_URL` | Tên miền dùng cho canonical, hreflang, sitemap. Để trống = `https://media.haiphongtech.vn` |
| `APP_DEBUG` | Production để `false` |
| `CACHE_ENABLED`, `CACHE_TTL` | Full-Page Cache, mặc định bật, 3600 giây |
| `TELEGRAM_*` | Không bắt buộc: báo yêu cầu mới qua Telegram |
| `SMTP_*`, `MAIL_*` | Không bắt buộc: email báo giá nên cấu hình trong admin (xem bên dưới) |
| `TRUST_PROXY` | Chỉ `true` khi chạy sau Cloudflare / reverse proxy |

**3. Quyền ghi** cho `storage/` và `uploads/`:

```bash
chown -R www-data:www-data storage uploads && chmod -R 775 storage uploads
```

## Chạy

**Thử nhanh:** `php -S 127.0.0.1:8000 index.php` rồi mở <http://127.0.0.1:8000>

**Laragon / XAMPP / WAMP:** đặt thư mục vào `www` / `htdocs` (chạy được cả trong thư mục con), hoặc tạo VirtualHost trỏ `DocumentRoot` vào thư mục dự án với `AllowOverride All`. Bật `rewrite_module`, `headers_module`, `deflate_module`.

**VPS Apache:** DocumentRoot = thư mục dự án, `AllowOverride All`. File `.htaccess` đã lo rewrite, chặn thư mục nội bộ, nén và cache tài sản tĩnh.

**VPS Nginx:** dùng `nginx.conf.example` (sửa đường dẫn, chứng chỉ, socket PHP-FPM).

Sau khi cài, hãy thử `https://ten-mien/.env` và `https://ten-mien/database/seed.sql` — phải trả về **403**.

## Nâng cấp database đã cài

Cài mới chỉ cần `schema.sql` + `seed.sql`. Database cài trước đó: import `database/migrations/004_home_content.sql`, `005_milestones.sql`, `006_hpt_life.sql`, `007_about_interactive.sql`, `008_blog.sql`, `009_blog_import.sql` (kèm thư mục `uploads/blog`), `010_seo.sql`, `011_brand_name.sql`
(khối danh mục thiết bị, thư viện video, tường hãng, giới thiệu, thêm FAQ) rồi bấm **Xóa Cache** trong admin.

## Email báo giá

Mỗi yêu cầu từ form báo giá, Trợ lý HPT hoặc nút trên video được lưu vào **Lead** và gửi email.
Cấu hình tại **/admin/settings → Email nhận yêu cầu báo giá** (chỉ tài khoản `admin`):

| Mục | Mặc định |
|---|---|
| Email nhận | `haiphongtech.invoice@gmail.com` (nhiều địa chỉ cách nhau bằng dấu phẩy) |
| Email gửi, tên đăng nhập | `no-reply@haiphongtech.vn` |
| Máy chủ, cổng, mã hóa | `mail.haiphongtech.vn`, `465`, SSL/TLS |
| Mật khẩu | nhập mật khẩu của hộp thư gửi |

Bấm **Lưu & gửi thử mail** để kiểm tra; lỗi của máy chủ mail hiện ngay trên trang, cùng kết quả lần gửi gần nhất.
Mật khẩu được mã hóa trong database bằng khóa `storage/keys/app.key`: khi chuyển máy chủ hãy chép cả tệp này,
nếu không chỉ cần nhập lại mật khẩu. Hosting phải cho phép kết nối ra cổng 465 hoặc 587 và bật extension `openssl`.

## Đa ngôn ngữ & SEO

| Trang | Tiếng Việt | English / 中文 / 한국어 |
|---|---|---|
| Trang chủ | `/vi` | `/en` · `/zh` · `/ko` |
| Giới thiệu | `/vi/gioi-thieu` | `/en/about` |
| Video | `/vi/thu-vien-video`, `/vi/video/{slug}` | `/en/videos`, `/en/video/{slug-tieng-anh}` |
| Giải pháp | `/vi/giai-phap/{slug}` | `/en/solutions/{slug-tieng-anh}` |
| Hãng | `/vi/thuong-hieu/{slug}` | `/en/brands/{slug}` |

- Mỗi ngôn ngữ có URL riêng, nội dung render từ server; `/` và địa chỉ cũ không có tiền tố được chuyển 301 về `/vi/...`.
- Mỗi trang có `canonical`, `hreflang` (`vi`, `en`, `zh-Hans`, `ko`, `x-default` = tiếng Anh), Open Graph và JSON-LD.
- `/sitemap.xml` và `/robots.txt` sinh tự động. Sau khi lên thật, khai báo sitemap trong Google Search Console.
- Ô bản dịch để trống sẽ hiển thị bản tiếng Anh, rồi tiếng Việt. Tổng quan và các danh sách có bộ lọc **Thiếu bản dịch**.
- Chuỗi giao diện nằm ở `app/Lang/{vi,en,zh,ko}.php`; đường dẫn theo ngôn ngữ ở `config/app.php`.

## Hãng & sản phẩm

- Trang `/vi/thuong-hieu` liệt kê mọi hãng; trang từng hãng có sản phẩm tiêu biểu, video và dòng sản phẩm.
- Admin → **Hãng phân phối** và **Sản phẩm**: thêm, sửa, xóa, nhập nội dung theo 4 ngôn ngữ. Xóa hãng sẽ xóa luôn sản phẩm của hãng.
- Thêm nhanh: ở trang **Sản phẩm**, dán link `https://haiphongtech.vn/product/…` rồi bấm **Nhập** (tạo bản nháp kèm ảnh, mã và tên 4 ngôn ngữ).
- Công tắc **Đối tác tiêu biểu** quyết định hãng nào chạy trên dải logo ở Trang chủ và Giới thiệu.
- Sản phẩm và số mã hàng là ảnh chụp tại thời điểm nhập (26/12/2026), không tự đồng bộ với haiphongtech.vn.

## Quản trị

- Địa chỉ: `/admin`
- Tài khoản mặc định: **`admin@haiphongtech.vn`** / **`HPTmedia@2026`**
- Hệ thống bắt buộc đổi mật khẩu ngay lần đăng nhập đầu. Sai 5 lần sẽ khóa 15 phút.
- Vai trò `editor` quản lý nội dung và lead; chỉ `admin` sửa cài đặt, tài khoản, xóa lead, tải SVG.
- Phím tắt `Ctrl/Cmd + K`: tìm nhanh · `Ctrl/Cmd + S`: lưu form đang mở.
- Trên điện thoại: thanh điều hướng đáy và nút **+** để thêm nhanh.

### Cú pháp định dạng trong tiêu đề section

`{blue:chữ}` `{orange:chữ}` `{cyan:chữ}` `{coral:chữ}` `{grad:chữ}` tạo nhãn màu · `**đậm**` · xuống dòng là ngắt dòng.

### Video

Dán URL YouTube, TikTok (dạng `/video/ID`) hoặc MP4. Trang chỉ tải trình phát khi người xem bấm Play. Video chưa có URL sẽ hiện form xin video (lead kênh *Video CTA*).

## Việc cần làm trước khi đưa lên thật

1. Đổi mật khẩu quản trị, đặt `APP_DEBUG=false` (và `APP_URL` nếu chạy tên miền khác).
2. Gắn URL cho 9 video mẫu, hoặc ẩn chúng (31 video thật từ kênh YouTube đã có sẵn).
3. Thay 4 ảnh minh họa lấy từ bản thiết kế bằng ảnh chụp thật (Thư viện Media → Nội dung trang).
4. Thay 3 đánh giá mẫu bằng đánh giá thật đã được khách đồng ý, hoặc tắt section Đánh giá.
5. Nhờ người bản ngữ đọc lại bản tiếng Trung và tiếng Hàn.
6. Đối chiếu tên chứng nhận "ISO 17799" với giấy chứng nhận thực tế (chuẩn này đã đổi số thành ISO/IEC 27002).

## Cache

Mọi thay đổi trong `/admin` tự xóa cache. Sau khi **sửa code hoặc sửa trực tiếp database**, bấm **Xóa Cache** ở thanh trên của admin (hoặc xóa file trong `storage/cache/`).

## Cấu trúc

```
index.php        Front Controller
config/          app, database, routes
core/            Router, Database, Model, View, Cache, Auth, Csrf, ImageOptimizer...
app/             Controllers, Models, Services, Middleware, Lang (vi/en/zh/ko), Views
assets/          css, js, images
database/        schema.sql, seed.sql, migrations/
storage/         cache, logs/app.log
uploads/         ảnh tải lên (cấm thực thi PHP)
```

Sự cố: xem `storage/logs/app.log`.

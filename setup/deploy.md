# Hướng dẫn triển khai LabSchedule

Tài liệu này hướng dẫn cài đặt và chạy hệ thống **LabSchedule — Quản lý Lịch trực Phòng máy** (PHP MVC + MySQL) trên máy cục bộ bằng Laragon.

## 1. Yêu cầu hệ thống

| Thành phần | Phiên bản khuyến nghị |
|---|---|
| PHP | 8.0 trở lên (mã nguồn dùng kiểu trả về `: void`, `?array`, `string` typed property) |
| Extension PHP | `pdo_mysql`, `zip` (ZipArchive, dùng cho sao lưu trọn gói), `mbstring` |
| MySQL / MariaDB | MySQL 8.x (`InnoDB`, `utf8mb4_unicode_ci`) |
| Web server | Apache 2.4 có bật `mod_rewrite` và cho phép `.htaccess` (`AllowOverride All`) |
| Trình duyệt | Bản mới của Chrome, Edge hoặc Firefox (giao diện dùng Bootstrap 5.3.3 và Flatpickr qua CDN, cần Internet) |

## 2. Cấu trúc thư mục liên quan

```text
labschedule/
├── index.php              # Tệp ở thư mục gốc (không phải điểm vào của ứng dụng)
├── setup/
│   ├── labschedule.sql    # Cấu trúc bảng và dữ liệu mẫu
│   └── deploy.md          # Tài liệu này
└── src/
    ├── config/
    │   ├── config.example.php
    │   └── config.php     # Cấu hình thực tế (không đưa lên Git)
    ├── core/              # App, Controller, Database
    ├── app/               # Controllers, Models, Views
    ├── storage/backups/   # Nơi lưu tệp sao lưu (cần quyền ghi)
    └── public/            # Thư mục web: index.php và .htaccess
```

Điểm vào của ứng dụng là `src/public/index.php`. Mọi yêu cầu phải đi qua thư mục `src/public/`.

## 3. Triển khai trên máy cục bộ (Laragon)

### Bước 1. Lấy mã nguồn

Đặt mã nguồn vào thư mục có tên **`labschedule`** trong `C:\laragon\www\`:

```bash
cd C:\laragon\www
git clone https://github.com/gakon2610/cn-dx23tt13-nguyentrunghieu-labschedule.git labschedule
```

Nếu tải file ZIP từ GitHub, hãy giải nén rồi **đổi tên thư mục** từ `cn-dx23tt13-nguyentrunghieu-labschedule-main` thành `labschedule`. Nếu giữ tên khác, bạn phải sửa `RewriteBase` và `BASE_URL` (xem Bước 2 và Bước 3).

### Bước 2. Cấu hình kết nối

Sao chép tệp mẫu rồi chỉnh sửa:

```bash
copy src\config\config.example.php src\config\config.php
```

Nội dung `src/config/config.php`:

```php
<?php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'labschedule');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', '/labschedule/src/public');
```

- `DB_USER` và `DB_PASS` phải khớp với tài khoản MySQL trên máy bạn (Laragon mặc định là `root` và mật khẩu rỗng).
- `BASE_URL` là đường dẫn URL tới thư mục `public`, **không có dấu `/` ở cuối**.

### Bước 3. Kiểm tra `.htaccess`

Tệp `src/public/.htaccess` phải có nội dung sau. Lưu ý dòng `RewriteRule` phải truyền tham số `url`, vì `App.php` đọc route từ `$_GET['url']`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /labschedule/src/public/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
</IfModule>
```

Nếu thư mục dự án không tên `labschedule`, hãy đổi `RewriteBase` (và `BASE_URL` ở Bước 2) cho khớp với đường dẫn URL thực tế.

### Bước 4. Khởi động dịch vụ

Mở Laragon và bấm **Start All** để chạy Apache và MySQL.

### Bước 5. Tạo và nhập cơ sở dữ liệu

1. Mở HeidiSQL hoặc phpMyAdmin.
2. Tạo database `labschedule` với bảng mã `utf8mb4_unicode_ci`.
3. Chọn database vừa tạo rồi import tệp `setup/labschedule.sql`.

Hoặc dùng dòng lệnh:

```bash
mysql -u root -e "CREATE DATABASE labschedule CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root --default-character-set=utf8mb4 labschedule < setup/labschedule.sql
```

Sau khi import sẽ có 5 bảng: `users`, `rooms`, `shifts`, `schedules`, `backup_logs`.

### Bước 6. Truy cập hệ thống

Mở trình duyệt và vào:

```
http://localhost/labschedule/src/public/
```

Hệ thống sẽ chuyển tới trang đăng nhập.

## 4. Tài khoản demo

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Admin | admin.lab@gmail.com | 123456 |
| Staff | nguyenvana.sv001@gmail.com | 123456 |
| Staff | hovanc.nv01@gmail.com | 123456 |
| Staff (bị khóa, để thử chặn đăng nhập) | tranthib.sv002@gmail.com | 123456 |

> Hãy đổi mật khẩu các tài khoản này nếu triển khai lên môi trường thật.

## 5. (Tùy chọn) Dùng virtual host của Laragon

Cách này cho phép truy cập bằng địa chỉ ngắn `http://labschedule.test` thay cho `http://localhost/labschedule/src/public/`. Bạn không bắt buộc phải làm, các bước ở mục 3 là đủ để chạy hệ thống.

1. Đặt mã nguồn trong thư mục `C:\laragon\www\labschedule` và bật **Auto virtual hosts** trong Laragon (Menu → Preferences → General). Laragon sẽ tự tạo tên miền `labschedule.test`.
2. Trỏ document root về thư mục `public`. Mở tệp `C:\laragon\etc\apache2\sites-enabled\auto.labschedule.test.conf` rồi đổi hai đường dẫn thành:

   ```apache
   DocumentRoot "C:/laragon/www/labschedule/src/public"
   <Directory "C:/laragon/www/labschedule/src/public">
   ```

   Nếu Laragon ghi đè tệp này khi khởi động lại, hãy đổi tên tệp bỏ tiền tố `auto.` (ví dụ `labschedule.test.conf`) rồi tắt virtual host tự động cho thư mục này.
3. Sửa `src/config/config.php`:

   ```php
   define('BASE_URL', '');
   ```

4. Sửa `src/public/.htaccess`:

   ```apache
   RewriteBase /
   ```

5. Chọn **Reload** (hoặc Stop rồi Start All) trong Laragon, sau đó vào `http://labschedule.test`.

**Lưu ý khi dùng virtual host:**

- Nếu quay lại cách truy cập `http://localhost/labschedule/src/public/`, bạn phải đặt lại `BASE_URL` và `RewriteBase` như ở mục 3.
- Không đưa `src/config/config.php` lên Git (đường dẫn đúng trong `.gitignore` là `/src/config/config.php`).
- Thư mục `src/storage/backups/` đã có `.htaccess` chặn truy cập trực tiếp, hãy giữ nguyên tệp này.
- Tệp `index.php` ở thư mục gốc chỉ chứa `phpinfo()`. Hãy xóa hoặc vô hiệu hóa nó để tránh lộ thông tin cấu hình máy chủ.

## 6. Sao lưu và phục hồi

Chức năng nằm ở menu **Sao lưu** (chỉ admin):

- Sao lưu CSDL ra tệp `.sql`.
- Sao lưu trọn gói website và CSDL ra tệp `.zip` (tự loại trừ `config/config.php`).
- Phục hồi CSDL từ tệp `.sql`.

Các tệp sao lưu được lưu tại `src/storage/backups/`, nên thư mục này cần quyền ghi.

## 7. Xử lý sự cố thường gặp

| Hiện tượng | Nguyên nhân thường gặp | Cách xử lý |
|---|---|---|
| Trình duyệt báo **ERR_TOO_MANY_REDIRECTS** | `.htaccess` không truyền `url=$1`, nên mọi đường dẫn đều chạy trang chủ rồi chuyển về đăng nhập liên tục | Sửa `RewriteRule` như Bước 3 |
| **404 Not Found** | Tên thư mục hoặc URL không khớp `RewriteBase` và `BASE_URL` | Đổi tên thư mục thành `labschedule` hoặc sửa hai giá trị này cho khớp |
| Hiện trang **phpinfo** | Đang vào `http://localhost/labschedule/` (thư mục gốc) | Vào `http://localhost/labschedule/src/public/` |
| Trang trống hoặc lỗi 500 | Thiếu `config.php`, hoặc sai cú pháp PHP | Tạo `config.php` từ tệp mẫu, xem log lỗi của Apache và PHP |
| `SQLSTATE[HY000] [1049] Unknown database` | Chưa tạo database `labschedule` | Thực hiện Bước 5 |
| `SQLSTATE[HY000] [1045] Access denied` | Sai `DB_USER` hoặc `DB_PASS` | Sửa lại trong `config.php` |
| Chuyển trang vẫn về trang chủ dù URL đúng | `mod_rewrite` chưa bật hoặc `AllowOverride` chưa là `All` | Bật `mod_rewrite` và cho phép `.htaccess` |
| Chữ tiếng Việt bị lỗi font | Database hoặc bảng không dùng `utf8mb4` | Tạo lại database với `utf8mb4_unicode_ci` rồi import lại |
| Không sao lưu được | Thiếu quyền ghi thư mục `storage/backups/` hoặc chưa bật extension `zip` | Cấp quyền ghi và bật `extension=zip` trong `php.ini` |
| Giao diện mất định dạng | Không tải được Bootstrap và Flatpickr từ CDN | Kiểm tra kết nối Internet |
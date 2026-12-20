# Hướng dẫn triển khai & Tổng quan dự án LabSchedule

Tài liệu cài đặt và vận hành hệ thống **LabSchedule — Quản lý Lịch trực Phòng máy** (PHP MVC + MySQL) trên môi trường cục bộ bằng **Laragon**.

* **Đồ án thực tập chuyên ngành:** Xây dựng Website quản lý lịch trực phòng máy tính
* **Sinh viên thực hiện:** Nguyễn Trung Hiếu — MSSV: `170123865` — Lớp: `DX23TT13` (Khóa `2023 - 2027`)
* **Giảng viên hướng dẫn:** ThS. Nguyễn Hoàng Duy Thiện — Khoa Kỹ thuật và Công nghệ, ĐH Trà Vinh
* **Repository:** https://github.com/gakon2610/cn-dx23tt13-nguyentrunghieu-labschedule.git
* **Liên hệ:** `hieunt261088@tvu-onschool.edu.vn` — `0906110012`

## 1. Yêu cầu hệ thống & Công nghệ

* **Backend:** PHP 8.0+ (MVC thuần, bật extension `pdo_mysql`, `zip`, `mbstring`).
* **Cơ sở dữ liệu:** MySQL 8.x (`InnoDB`, `utf8mb4_unicode_ci`) — 5 bảng: `users`, `rooms`, `shifts`, `schedules`, `backup_logs`.
* **Web server:** Apache 2.4 trên Laragon (bật `mod_rewrite` và `AllowOverride All`).
* **Frontend:** HTML5, CSS3, Bootstrap 5.3.3, Flatpickr (qua CDN, cần Internet).

## 2. Cấu trúc thư mục

Điểm vào duy nhất của ứng dụng là `src/public/index.php`.

```text
cn-dx23tt13-nguyentrunghieu-labschedule/
├── setup/
│   ├── deploy.md                                      # Tài liệu triển khai này
│   └── labschedule.sql                                # Cấu trúc CSDL & dữ liệu mẫu
├── src/
│   ├── app/                                           # Controllers, Models, Views
│   ├── config/                                        # config.example.php & config.php (loại trừ khỏi Git)
│   ├── core/                                          # Lõi MVC (App, Controller, Database)
│   ├── public/                                        # Thư mục web: index.php & .htaccess
│   └── storage/backups/                               # Lưu tệp sao lưu .sql / .zip (cần quyền ghi)
├── progress-report/                                   # Báo cáo tiến độ (tuan-01.md -> tuan-05.md)
├── thesis/                                            # Báo cáo (.docx), slide (.pptx), video demo (.mp4)
├── .gitignore
└── README.md
```

## 3. Triển khai nhanh trên Laragon

### Bước 1. Lấy mã nguồn

Clone dự án vào thư mục `C:\laragon\www\labschedule` (nếu tải ZIP, giải nén và đổi tên thư mục thành `labschedule`):

```bash
cd C:\laragon\www
git clone https://github.com/gakon2610/cn-dx23tt13-nguyentrunghieu-labschedule.git labschedule
```

### Bước 2. Cấu hình kết nối

Sao chép `src\config\config.example.php` thành `src\config\config.php` và thiết lập:

```php
<?php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'labschedule');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
define('BASE_URL', '/labschedule/src/public'); // Không có dấu / ở cuối
```

### Bước 3. Kiểm tra `src/public/.htaccess`

Đảm bảo `.htaccess` truyền tham số `url` về `index.php` (nếu đổi tên thư mục dự án, cập nhật lại `RewriteBase` và `BASE_URL` cho khớp):

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /labschedule/src/public/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
</IfModule>
```

### Bước 4. Khởi động dịch vụ & Nhập CSDL

1. Mở Laragon, bấm **Start All** (bấm **Reload** Apache nếu vừa sửa `.htaccess` hoặc `httpd.conf`).
2. Tạo CSDL `labschedule` (`utf8mb4_unicode_ci`) qua HeidiSQL/phpMyAdmin và import `setup/labschedule.sql`, hoặc chạy lệnh:

   ```bash
   mysql -u root -e "CREATE DATABASE labschedule CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root --default-character-set=utf8mb4 labschedule < setup/labschedule.sql
   ```

### Bước 5. Truy cập hệ thống

Mở trình duyệt tại địa chỉ: `http://localhost/labschedule/src/public/`

### (Tùy chọn) Cấu hình Virtual Host (`http://labschedule.test`)

1. Bật **Auto virtual hosts** trong Laragon (Menu → Preferences → General).
2. Sửa `C:\laragon\etc\apache2\sites-enabled\auto.labschedule.test.conf` (nên bỏ tiền tố `auto.` thành `labschedule.test.conf` để tránh bị ghi đè), trỏ `DocumentRoot` và `<Directory>` về `"C:/laragon/www/labschedule/src/public"`.
3. Đổi `BASE_URL` trong `src/config/config.php` thành `''` và `RewriteBase` trong `src/public/.htaccess` thành `/`.
4. Bấm **Reload** Apache và truy cập `http://labschedule.test`.

## 4. Tài khoản demo & Phân quyền

| Vai trò | Email | Mật khẩu | Trạng thái / Ghi chú |
| --- | --- | --- | --- |
| **Admin** | `admin.lab@gmail.com` | `123456` | Toàn quyền: quản lý danh mục, phân công, nhân sự, sao lưu/phục hồi |
| **Staff** | `nguyenvana.sv001@gmail.com` | `123456` | Hoạt động: xem lịch/thống kê, cập nhật trạng thái ca trực của mình |
| **Staff** | `hovanc.nv01@gmail.com` | `123456` | Hoạt động |
| **Staff** | `tranthib.sv002@gmail.com` | `123456` | Đang khóa (dùng để kiểm thử chặn đăng nhập) |

## 5. Sao lưu & Phục hồi

Chức năng tại menu **Sao lưu** (chỉ Admin): xuất CSDL `.sql` (`utf8mb4`), nén trọn gói mã nguồn + CSDL `.zip` (tự loại trừ `src/config/config.php`), và phục hồi `.sql` bằng bộ tách lệnh duyệt từng byte (tránh lỗi tiếng Việt `1366`). Tệp lưu tại `src/storage/backups/` (có `.htaccess` chặn truy cập trực tiếp).

## 6. Xử lý sự cố thường gặp

| Hiện tượng | Nguyên nhân | Cách xử lý |
| --- | --- | --- |
| **ERR_TOO_MANY_REDIRECTS** | `.htaccess` thiếu truyền `url=$1` | Sửa `RewriteRule` như Bước 3 |
| **404 Not Found** | URL không khớp `RewriteBase` & `BASE_URL`, hoặc chưa bật rewrite | Khớp lại đường dẫn, bật `mod_rewrite` + `AllowOverride All`, **Reload** Apache |
| Trang trống / Lỗi 500 | Thiếu `src/config/config.php` hoặc lỗi cú pháp PHP | Tạo `src/config/config.php` từ tệp mẫu, kiểm tra log Apache/PHP |
| `Unknown database` (1049) | Chưa tạo CSDL `labschedule` | Thực hiện Bước 4 |
| `Access denied` (1045) | Sai `DB_USER` hoặc `DB_PASS` | Cập nhật lại trong `src/config/config.php` |
| Lỗi font tiếng Việt | CSDL không dùng `utf8mb4` | Tạo lại CSDL với `utf8mb4_unicode_ci` và import lại |
| Không sao lưu được | Thiếu quyền ghi `src/storage/backups/` hoặc thiếu ext `zip` | Cấp quyền ghi thư mục và bật `extension=zip` trong `php.ini` |
| Mất giao diện | Không tải được Bootstrap/Flatpickr từ CDN | Kiểm tra kết nối Internet |
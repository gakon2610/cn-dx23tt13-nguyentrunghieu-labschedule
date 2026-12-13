# LabSchedule — Hệ thống Quản lý Lịch trực Phòng máy

Ứng dụng web quản lý lịch trực phòng thực hành máy tính, xây dựng theo kiến trúc **PHP MVC**, kết nối **MySQL (PDO)** và giao diện **Bootstrap 5.3.3**.

- **Đồ án thực tập chuyên ngành:** Xây dựng Website quản lý lịch trực phòng máy tính
- **Sinh viên thực hiện:** Nguyễn Trung Hiếu — MSSV: `170123865` — Lớp: `DX23TT13`
- **Giảng viên hướng dẫn:** ThS. Nguyễn Hoàng Duy Thiện
- **Repository:** https://github.com/gakon2610/cn-dx23tt13-nguyentrunghieu-labschedule

## Tính năng chính

- **Xác thực & Phân quyền (RBAC)**
  - Đăng nhập/đăng xuất với `session_regenerate_id()` chống Session Fixation; từ chối tài khoản đang bị khóa (`trang_thai`).
  - Mật khẩu băm bằng `password_hash()` và xác thực bằng `password_verify()`.
  - Hai vai trò `admin` và `staff`, kiểm tra ở hai lớp: ẩn thành phần giao diện và chặn tại Controller (`requireLogin()`, `requireAdmin()`), kể cả khi gõ trực tiếp URL.
- **Quản lý Lịch trực (`schedules`)**
  - Admin phân công, sửa, xóa lịch trực; quản lý đầy đủ 3 trạng thái ca trực (`chua_truc`, `hoan_thanh`, `vang`).
  - Staff xác nhận hoàn thành ca trực của chính mình (admin xác nhận được mọi ca).
  - Chống trùng ở cả tầng CSDL (`UNIQUE KEY uq_room_shift_date (room_id, shift_id, ngay_truc)`) và tầng ứng dụng (trùng phòng/ca/ngày, trùng nhân sự cùng ca cùng ngày hoặc giao khung giờ).
  - Không phân công nhân sự đang bị khóa hoặc phòng không ở trạng thái hoạt động.
  - Xem lịch linh hoạt theo **Ngày**, **Tuần** (Thứ Hai – Chủ Nhật) hoặc **Tất cả**; tìm kiếm và lọc theo **phòng máy**, **ngày trực** và **người phụ trách**.
  - Thống kê số ca trực (tổng ca, hoàn thành, chưa trực, vắng) của từng thành viên theo phạm vi ngày/tuần đang xem.
  - Chọn ngày bằng Flatpickr, hiển thị thống nhất theo định dạng `dd/mm/yyyy`.
- **Quản lý Ca trực (`shifts`)**
  - Kiểm tra giờ kết thúc lớn hơn giờ bắt đầu, chặn trùng tên ca và chặn giao nhau khung giờ (cho phép các ca nối tiếp sát nhau).
- **Quản lý Phòng máy (`rooms`) & Nhân sự (`users`)**
  - Phòng máy có trạng thái `hoat_dong`, `bao_tri`, `ngung_hoat_dong`.
  - Chỉ admin quản lý nhân sự; admin không thể tự xóa, tự đổi vai trò hoặc tự khóa tài khoản đang đăng nhập.
  - Không xóa được phòng, ca hoặc nhân sự đang có lịch trực.
- **Sao lưu & Phục hồi dữ liệu (`backup_logs`)**
  - Sao lưu CSDL ra tệp `.sql` (bảng mã `utf8mb4`) và sao lưu trọn gói website + CSDL ra tệp `.zip` (tự động loại trừ `config/config.php` để bảo mật thông tin kết nối).
  - Phục hồi CSDL trực tiếp từ tệp `.sql` với bộ tách câu lệnh duyệt từng byte nhằm giữ nguyên ký tự tiếng Việt có dấu (tránh lỗi mã hóa `1366`).
  - Tải về bản sao lưu và theo dõi nhật ký thao tác trên bảng `backup_logs`.
- **Kiểm tra dữ liệu đầu vào & Bảo mật**: giới hạn độ dài theo cột CSDL, kiểm tra định dạng ngày và giờ; mọi truy vấn dùng prepared statements; dữ liệu xuất ra giao diện được mã hóa bằng `htmlspecialchars()`.

## Phân quyền

| Chức năng | Admin | Staff |
|---|:---:|:---:|
| Xem dashboard, lịch trực, phòng máy, ca trực, thống kê | Có | Có |
| Thêm / sửa / xóa lịch trực, phòng máy, ca trực | Có | Không |
| Cập nhật trạng thái ca trực | Mọi ca (`Chưa trực`, `Hoàn thành`, `Vắng`) | Chỉ ca của mình (`Hoàn thành` / `Chưa trực`) |
| Quản lý nhân sự | Có | Không |
| Sao lưu & phục hồi CSDL / Website | Có | Không |

## Công nghệ sử dụng

- **Backend**: PHP (kiến trúc MVC), PDO, ZipArchive
- **Database**: MySQL 8.x (`InnoDB`, `utf8mb4_unicode_ci`)
- **Frontend**: HTML5, Bootstrap 5.3.3, Flatpickr
- **Môi trường phát triển cục bộ**: Laragon (Apache / MySQL)

## Cấu trúc thư mục

```text
labschedule/
├── app/
│   ├── Controllers/       # Auth, Backup, Home, Room, Schedule, Shift, User
│   ├── Models/            # BackupLog, Room, Schedule, Shift, User
│   └── Views/             # layouts, auth, backup, home, room, schedule, shift, user
├── config/
│   └── config.example.php # Tệp cấu hình mẫu (config.php được loại khỏi Git)
├── core/                  # Lõi MVC (App, Controller, Database)
├── progress-report/       # Báo cáo tiến độ theo từng tuần
├── public/
│   └── index.php          # Điểm vào và định tuyến
├── storage/
│   └── backups/           # Thư mục lưu tệp sao lưu .sql / .zip (loại khỏi Git)
├── thesis/                # Báo cáo đồ án, slide và tài liệu tham khảo
└── labschedule.sql        # CSDL kèm dữ liệu mẫu
```

## Cài đặt & Chạy trên môi trường local (Laragon)

1. Lấy mã nguồn vào thư mục `C:\laragon\www\labschedule` (giữ tên thư mục `labschedule` để khớp cấu hình `BASE_URL`):
   ```bash
   cd C:\laragon\www
   git clone https://github.com/gakon2610/cn-dx23tt13-nguyentrunghieu-labschedule.git labschedule
   ```
2. Sao chép tệp cấu hình mẫu `config/config.example.php` thành `config/config.php` và chỉnh sửa thông tin kết nối MySQL (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `BASE_URL`) cho phù hợp với máy cục bộ.
3. Bật **Apache** và **MySQL** trong Laragon.
4. Tạo database `labschedule` (bảng mã `utf8mb4_unicode_ci`) rồi import file `labschedule.sql` bằng HeidiSQL hoặc phpMyAdmin.
5. Truy cập: `http://localhost/labschedule/public/`

## Tài khoản demo

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Admin | admin.lab@gmail.com | 123456 |
| Staff | nguyenvana.sv001@gmail.com | 123456 |
| Staff | hovanc.nv01@gmail.com | 123456 |
| Staff (bị khóa, để thử chặn đăng nhập) | tranthib.sv002@gmail.com | 123456 |

## Cơ sở dữ liệu

Gồm 5 bảng: `users`, `rooms`, `shifts`, `schedules`, `backup_logs`. Bảng `schedules` liên kết khóa ngoại tới `rooms`, `shifts`, `users`.

## Tác giả

Nguyễn Trung Hiếu - hieunt261088@tvu-onschool.edu.vn - 0906110012
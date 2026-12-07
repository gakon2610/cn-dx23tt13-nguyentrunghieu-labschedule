# LabSchedule — Hệ thống Quản lý Lịch trực Phòng máy

Ứng dụng web quản lý lịch trực phòng thực hành máy tính, xây dựng theo kiến trúc **PHP MVC**, kết nối **MySQL (PDO)** và giao diện **Bootstrap 5.3.3**.

## Tính năng chính

- **Xác thực & Phân quyền (RBAC)**
  - Đăng nhập/đăng xuất với `session_regenerate_id()` chống Session Fixation; từ chối tài khoản đang bị khóa (`trang_thai`).
  - Mật khẩu băm bằng `password_hash()` và xác thực bằng `password_verify()`.
  - Hai vai trò `admin` và `staff`, kiểm tra ở hai lớp: ẩn thành phần giao diện và chặn tại Controller (`requireLogin()`, `requireAdmin()`), kể cả khi gõ trực tiếp URL.
- **Quản lý Lịch trực (`schedules`)**
  - Admin phân công, sửa, xóa lịch trực.
  - Staff xác nhận hoàn thành ca trực của chính mình (admin xác nhận được mọi ca).
  - Chống trùng ở cả tầng CSDL (`UNIQUE KEY uq_room_shift_date (room_id, shift_id, ngay_truc)`) và tầng ứng dụng (trùng phòng/ca/ngày, trùng nhân sự cùng ca cùng ngày).
  - Không phân công nhân sự đang bị khóa hoặc phòng không ở trạng thái hoạt động.
  - Chọn ngày bằng Flatpickr, hiển thị theo ngày/tháng/năm.
- **Quản lý Ca trực (`shifts`)**
  - Kiểm tra giờ kết thúc lớn hơn giờ bắt đầu, chặn trùng tên ca và chặn giao nhau khung giờ (cho phép các ca nối tiếp sát nhau).
- **Quản lý Phòng máy (`rooms`) & Nhân sự (`users`)**
  - Phòng máy có trạng thái `hoat_dong`, `bao_tri`, `ngung_hoat_dong`.
  - Chỉ admin quản lý nhân sự; admin không thể tự xóa, tự đổi vai trò hoặc tự khóa tài khoản đang đăng nhập.
  - Không xóa được phòng, ca hoặc nhân sự đang có lịch trực.
- **Kiểm tra dữ liệu đầu vào**: giới hạn độ dài theo cột CSDL, kiểm tra định dạng ngày và giờ; mọi truy vấn dùng prepared statements; dữ liệu xuất ra giao diện được mã hóa bằng `htmlspecialchars()`.

## Phân quyền

| Chức năng | Admin | Staff |
|---|:---:|:---:|
| Xem dashboard, lịch trực, phòng máy, ca trực | Có | Có |
| Thêm / sửa / xóa lịch trực, phòng máy, ca trực | Có | Không |
| Xác nhận hoàn thành ca trực | Mọi ca | Chỉ ca của mình |
| Quản lý nhân sự | Có | Không |

## Công nghệ sử dụng

- **Backend**: PHP (kiến trúc MVC), PDO
- **Database**: MySQL 8.x (`InnoDB`, `utf8mb4_unicode_ci`)
- **Frontend**: HTML5, Bootstrap 5.3.3, Flatpickr
- **Môi trường phát triển cục bộ**: Laragon (Apache / MySQL)

## Cấu trúc thư mục

```text
labschedule/
├── app/
│   ├── Controllers/   # Auth, Home, Room, Schedule, Shift, User
│   ├── Models/        # User, Room, Shift, Schedule
│   └── Views/         # layouts, auth, home, room, schedule, shift, user
├── core/              # Lõi MVC
├── public/
│   └── index.php      # Điểm vào và định tuyến
└── labschedule.sql    # CSDL kèm dữ liệu mẫu
```

## Cài đặt & Chạy trên môi trường local (Laragon)

1. Lấy mã nguồn và đặt vào thư mục web của Laragon:
   ```bash
   cd C:\laragon\www
   git clone https://github.com/gakon2610/labschedule.git
   ```
2. Bật **Apache** và **MySQL** trong Laragon.
3. Tạo database `labschedule` (bảng mã `utf8mb4_unicode_ci`) rồi import file `labschedule.sql` bằng HeidiSQL hoặc phpMyAdmin.
4. Kiểm tra thông tin kết nối database (user, mật khẩu) trong file cấu hình cho khớp với máy của bạn.
5. Truy cập: `http://localhost/labschedule/public/`

## Tài khoản demo

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Admin | admin.lab@gmail.com | 123456 |
| Staff | nguyenvana.sv001@gmail.com | 123456 |
| Staff | hovanc.nv01@gmail.com | 123456 |
| Staff (bị khóa, để thử chặn đăng nhập) | tranthib.sv002@gmail.com | 123456 |

## Cơ sở dữ liệu

Gồm 5 bảng: `users`, `rooms`, `shifts`, `schedules`, `backup_logs`. Bảng `schedules` có khóa ngoại tới `rooms`, `shifts`, `users`.

## Tác giả

cn-dx23tt13--170123865-nguyentrunghieu-labschedule
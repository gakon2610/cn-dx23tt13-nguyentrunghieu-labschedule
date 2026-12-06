# LabSchedule — Hệ thống Quản lý Lịch trực Phòng máy

Ứng dụng web quản lý lịch trực phòng thực hành máy tính xây dựng theo kiến trúc **PHP MVC**, kết nối **MySQL (PDO)** và giao diện **Bootstrap 5.3.3**.

## Tính năng chính

- **Xác thực & Phân quyền (RBAC)**:
  - Đăng nhập/đăng xuất với `session_regenerate_id()` chống Session Fixation và kiểm tra trạng thái tài khoản (`trang_thai`).
  - Băm mật khẩu an toàn bằng `password_hash()` và xác thực bằng `password_verify()`.
  - Phân quyền `admin` và `staff` ở tầng Controller (`Auth::requireLogin()`, `Auth::requireAdmin()`).
- **Quản lý Lịch trực (`schedules`)**:
  - Phân công, cập nhật, xóa và đổi trạng thái trực (`chua_truc` / `hoan_thanh` / `vang`).
  - Chống trùng lịch ở cả tầng CSDL (`UNIQUE KEY uq_room_shift_date (room_id, shift_id, ngay_truc)`) và tầng ứng dụng (kiểm tra trùng phòng/ca/ngày và trùng nhân sự cùng ca cùng ngày).
  - Hiển thị ngày theo định dạng `d-m-Y`.
- **Quản lý Ca trực (`shifts`)**:
  - Thêm/sửa/xóa ca trực, kiểm tra giờ kết thúc lớn hơn giờ bắt đầu và chặn giao/trùng khung giờ với các ca trực khác.
- **Quản lý Phòng máy (`rooms`) & Nhân sự (`users`)**:
  - Quản lý danh sách phòng máy, số lượng máy, vị trí và trạng thái (`hoat_dong`, `bao_tri`, `ngung`).
  - Quản lý tài khoản nhân sự và vai trò trong hệ thống.

## Công nghệ sử dụng

- **Backend**: PHP (kiến trúc MVC), PDO
- **Database**: MySQL 8.x (`InnoDB`, `utf8mb4_unicode_ci`)
- **Frontend**: HTML5, Bootstrap 5.3.3
- **Môi trường phát triển cục bộ**: Laragon (Apache / MySQL)

## Cài đặt & Chạy trên môi trường local (Laragon)

1. Clone hoặc đặt mã nguồn vào thư mục web của Laragon:
   ```bash
   git clone [https://github.com/](https://github.com/)<ten-tai-khoan>/<ten-repo>.git


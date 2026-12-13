# Báo cáo tiến độ - Tuần 4 (07/12/2026 - 13/12/2026)

**Đề tài:** Xây dựng website quản lý lịch trực phòng máy tính (LabSchedule)
**Sinh viên:** Nguyễn Trung Hiếu - hieunt261088@tvu-onschool.edu.vn - 0906110012

## Công việc đã thực hiện 

- 07/12 `d6d4ce0` - Hoàn thiện RBAC, chống trùng lịch/ca, kiểm tra dữ liệu đầu vào, định dạng ngày, cập nhật README và CSDL.
- 07/12 `74a08c4`, `1b9b5d2` - Chỉnh sửa README.
- 13/12 `bd16d8d` - Thêm chức năng sao lưu/phục hồi CSDL, cập nhật trang lịch trực (lọc, xem theo ngày/tuần, thống kê theo thành viên), sửa lỗi 1366 khi phục hồi.
- 13/12 `a2d9872` - Không đưa `config.php` vào bản sao lưu website.

## Kết quả đạt được

- Sao lưu CSDL (.sql), sao lưu website kèm CSDL (.zip), phục hồi CSDL, tải bản sao lưu, có nhật ký sao lưu.
- Lọc lịch theo phòng, ngày, người phụ trách; xem lịch theo ngày hoặc tuần.
- Thống kê số ca trực của từng thành viên.

## Khó khăn và cách giải quyết

- **Lỗi 1366 khi phục hồi dữ liệu có dấu (ví dụ "Nguyễn"):** nguyên nhân là hàm tách câu lệnh dùng `preg_split('/\R/')` không có cờ `u`, nên byte `0x85` trong ký tự "ễ" bị coi là xuống dòng và làm hỏng chuỗi. Đã thay bằng hàm tách câu lệnh duyệt từng byte.
- **Bản sao lưu website chứa mật khẩu CSDL:** đã loại `config/config.php` khỏi file zip.

## Kế hoạch tuần sau

- Viết báo cáo đồ án và thiết kế slide thuyết trình.

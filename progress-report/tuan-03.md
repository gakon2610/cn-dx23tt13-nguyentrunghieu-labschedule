# Báo cáo tiến độ - Tuần 3 (30/11/2026 - 06/12/2026)

**Đề tài:** Xây dựng website quản lý lịch trực phòng máy tính (LabSchedule)
**Sinh viên:** Nguyễn Trung Hiếu - hieunt261088@tvu-onschool.edu.vn - 0906110012


## Công việc đã thực hiện 

- 06/12 `0140e6f` - Sửa kiểm tra vai trò (RBAC), áp dụng giao diện chủ đề xanh, thêm báo cáo tiến độ.
- 06/12 `18ab6dd` - Sửa định dạng ngày, chặn trùng giờ giữa các ca, xuất file SQL của CSDL.
- 06/12 `a22c3de`, `539e21b`, `f442cbd` - Viết và chỉnh sửa README (mô tả ứng dụng, hướng dẫn cài đặt).
- 06/12 `f571f21` - Gộp nhánh `main` giữa máy cục bộ và GitHub.

## Kết quả đạt được

- Phân quyền hai vai trò admin và staff hoạt động đúng.
- Ca trực không được giao nhau về khung giờ; ngày hiển thị theo dạng ngày/tháng/năm.
- Có file `labschedule.sql` để dựng lại CSDL.
- Có README hướng dẫn cài đặt.

## Khó khăn và cách giải quyết

- Kiểm tra vai trò ban đầu chưa đúng, được sửa ở commit `0140e6f`.

## Kế hoạch tuần sau

- Hoàn thiện kiểm tra dữ liệu đầu vào, chống trùng lịch.
- Làm chức năng sao lưu và phục hồi.
- Lọc lịch theo phòng, ngày, người; xem lịch theo ngày/tuần; thống kê ca theo thành viên.

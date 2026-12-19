-- LabSchedule SQL Backup
-- Generated at: 19/12/2026 17:13:54
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ma_nguoi_dung` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ho_ten` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mat_khau` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `vai_tro` enum('admin','staff') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `trang_thai` tinyint(1) NOT NULL DEFAULT '1',
  `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ma_nguoi_dung` (`ma_nguoi_dung`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `ma_nguoi_dung`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES ('4', 'ADMIN01', 'Quản Trị Viên', 'admin.lab@gmail.com', '$2y$10$picCrXJgVMyY4w50WI3NsOWNwyEMXg1gw2N6EhVHxzuu1Zfm6kufS', 'admin', '1', '2026-11-22 00:54:03');
INSERT INTO `users` (`id`, `ma_nguoi_dung`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES ('5', 'SV001', 'Nguyễn Văn A', 'nguyenvana.sv001@gmail.com', '$2y$10$DJIJPEMw0SWGsoqHsRzXP.XcaYYiCJIvxOPuiZhK3GA/l180VOnUu', 'staff', '1', '2026-11-22 00:54:03');
INSERT INTO `users` (`id`, `ma_nguoi_dung`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES ('6', 'SV002', 'Trần Thị B', 'tranthib.sv002@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', '0', '2026-11-22 00:54:03');
INSERT INTO `users` (`id`, `ma_nguoi_dung`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES ('8', 'NV01', 'Ho Van C', 'hovanc.nv01@gmail.com', '$2y$10$Bdv/7Atm5uwhlj2XVq.Q1.F3y1R6S8e/yp7F19R859sgBXQ6bGZsS', 'staff', '1', '2026-11-28 15:07:09');
INSERT INTO `users` (`id`, `ma_nguoi_dung`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES ('9', 'NV03', 'Cao Thi H', 'caothih.nv03@gmail.com', '$2y$10$5.wOHNhcPpe3kxGDfs4su.jdPT7jQn1gyFZbk/c/Zd4eB2pHJkBbO', 'staff', '1', '2026-12-06 00:56:02');
INSERT INTO `users` (`id`, `ma_nguoi_dung`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES ('10', 'NV06', 'La Van T', 'lavant.nv06@gmail.com', '$2y$10$/hkelLoBQlDWC7xbHhln/eV68RSLuhuj6AIrDMcazLSNavuV/LuK2', 'staff', '1', '2026-12-06 16:42:08');
INSERT INTO `users` (`id`, `ma_nguoi_dung`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES ('11', 'SV003', 'Ngô Thị K', 'ngothik.sv003@gmail.com', '$2y$10$rUpzS8xN/udXb4c4WUFAvuUVZLfgT9uVGrnnrLm7urhSvDNncrpC6', 'staff', '1', '2026-12-13 12:34:04');

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE `rooms` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ma_phong` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ten_phong` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `vi_tri` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `so_may` int NOT NULL DEFAULT '0',
  `trang_thai` enum('hoat_dong','bao_tri','ngung_hoat_dong') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hoat_dong',
  `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ma_phong` (`ma_phong`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rooms` (`id`, `ma_phong`, `ten_phong`, `vi_tri`, `so_may`, `trang_thai`, `ngay_tao`) VALUES ('1', 'PM01', 'Phòng Máy 01', 'Tầng 2 - Dãy A', '40', 'hoat_dong', '2026-11-22 00:59:51');
INSERT INTO `rooms` (`id`, `ma_phong`, `ten_phong`, `vi_tri`, `so_may`, `trang_thai`, `ngay_tao`) VALUES ('2', 'PM02', 'Phòng Máy 02', 'Tầng 2 - Dãy A', '40', 'hoat_dong', '2026-11-22 00:59:51');
INSERT INTO `rooms` (`id`, `ma_phong`, `ten_phong`, `vi_tri`, `so_may`, `trang_thai`, `ngay_tao`) VALUES ('3', 'PM03', 'Phòng Thực Hành Mạng', 'Tầng 3 - Dãy B', '30', 'bao_tri', '2026-11-22 00:59:51');
INSERT INTO `rooms` (`id`, `ma_phong`, `ten_phong`, `vi_tri`, `so_may`, `trang_thai`, `ngay_tao`) VALUES ('5', 'PM07', 'Phòng thực hành tin học 2', 'Tầng 5- Dãy 5', '35', 'hoat_dong', '2026-12-06 16:06:57');

DROP TABLE IF EXISTS `shifts`;
CREATE TABLE `shifts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_ca` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gio_bat_dau` time NOT NULL,
  `gio_ket_thuc` time NOT NULL,
  `trang_thai` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `shifts` (`id`, `ten_ca`, `gio_bat_dau`, `gio_ket_thuc`, `trang_thai`) VALUES ('1', 'Ca Sáng', '07:00:00', '11:00:00', '1');
INSERT INTO `shifts` (`id`, `ten_ca`, `gio_bat_dau`, `gio_ket_thuc`, `trang_thai`) VALUES ('2', 'Ca Chiều', '11:00:00', '15:00:00', '1');
INSERT INTO `shifts` (`id`, `ten_ca`, `gio_bat_dau`, `gio_ket_thuc`, `trang_thai`) VALUES ('3', 'Ca Tối', '15:00:00', '19:00:00', '1');
INSERT INTO `shifts` (`id`, `ten_ca`, `gio_bat_dau`, `gio_ket_thuc`, `trang_thai`) VALUES ('5', 'Ca Đêm', '19:00:00', '23:00:00', '1');

DROP TABLE IF EXISTS `schedules`;
CREATE TABLE `schedules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `room_id` int NOT NULL,
  `shift_id` int NOT NULL,
  `user_id` int NOT NULL,
  `ngay_truc` date NOT NULL,
  `trang_thai` enum('chua_truc','hoan_thanh','vang') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'chua_truc',
  `ghi_chu` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_room_shift_date` (`room_id`,`shift_id`,`ngay_truc`),
  KEY `fk_sched_shift` (`shift_id`),
  KEY `fk_sched_user` (`user_id`),
  CONSTRAINT `fk_sched_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sched_shift` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sched_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('9', '1', '1', '5', '2026-11-23', 'hoan_thanh', 'Kiểm tra máy trạm trước giờ học', '2026-11-22 01:13:57');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('10', '1', '2', '6', '2026-11-23', 'hoan_thanh', NULL, '2026-11-22 01:13:57');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('11', '2', '1', '5', '2026-11-24', 'hoan_thanh', 'Đã kiểm tra đủ thiết bị', '2026-11-22 01:13:57');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('12', '2', '2', '6', '2026-11-25', 'hoan_thanh', 'Trực ca chiều', '2026-11-22 01:13:57');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('16', '5', '5', '5', '2026-12-22', 'hoan_thanh', '', '2026-12-06 16:10:36');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('17', '5', '3', '9', '2026-12-22', 'chua_truc', '', '2026-12-06 16:11:46');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('18', '1', '1', '10', '2026-12-23', 'chua_truc', 'nhớ bàn giao đúng giờ', '2026-12-06 22:28:17');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('19', '1', '2', '4', '2026-12-21', 'chua_truc', '', '2026-12-06 22:37:33');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('20', '5', '3', '8', '2026-12-20', 'chua_truc', '', '2026-12-06 23:36:27');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('21', '2', '2', '10', '2026-12-17', 'chua_truc', '', '2026-12-06 23:36:45');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('22', '2', '5', '10', '2026-12-16', 'chua_truc', '', '2026-12-06 23:37:03');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('23', '1', '3', '4', '2026-12-13', 'chua_truc', '', '2026-12-13 00:13:28');
INSERT INTO `schedules` (`id`, `room_id`, `shift_id`, `user_id`, `ngay_truc`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES ('24', '5', '1', '10', '2026-12-13', 'vang', 'hoàn thành đúng giờ', '2026-12-13 12:19:40');

DROP TABLE IF EXISTS `backup_logs`;
CREATE TABLE `backup_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `loai_ban_sao` enum('db_sql','code_zip','full') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'full',
  `kich_thuoc` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nguoi_thuc_hien` int DEFAULT NULL,
  `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_backup_user` (`nguoi_thuc_hien`),
  CONSTRAINT `fk_backup_user` FOREIGN KEY (`nguoi_thuc_hien`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `backup_logs` (`id`, `ten_file`, `loai_ban_sao`, `kich_thuoc`, `nguoi_thuc_hien`, `ngay_tao`) VALUES ('1', 'labschedule_db_20261212_195540.sql', 'db_sql', '9.20 KB', '4', '2026-12-13 02:55:40');
INSERT INTO `backup_logs` (`id`, `ten_file`, `loai_ban_sao`, `kich_thuoc`, `nguoi_thuc_hien`, `ngay_tao`) VALUES ('2', 'labschedule_db_20261213_051956.sql', 'db_sql', '9.64 KB', '4', '2026-12-13 12:19:56');
INSERT INTO `backup_logs` (`id`, `ten_file`, `loai_ban_sao`, `kich_thuoc`, `nguoi_thuc_hien`, `ngay_tao`) VALUES ('3', 'labschedule_full_20261213_052257.zip', 'full', '42.94 KB', '4', '2026-12-13 12:22:57');
INSERT INTO `backup_logs` (`id`, `ten_file`, `loai_ban_sao`, `kich_thuoc`, `nguoi_thuc_hien`, `ngay_tao`) VALUES ('4', 'labschedule_full_20261213_054311.zip', 'full', '42.53 KB', '4', '2026-12-13 12:43:11');

SET FOREIGN_KEY_CHECKS = 1;

-- Single canonical fresh-install database; fictional demo data only.
-- Import only into a new/empty database. No additional SQL files required.
CREATE DATABASE IF NOT EXISTS ql_tuyensinh10 CHARACTER SET utf8 COLLATE utf8_general_ci;
USE ql_tuyensinh10;
SET NAMES utf8;
SET FOREIGN_KEY_CHECKS=1;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `cham_thi_to_diem` (
  `dot_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `ten_to` varchar(100) NOT NULL,
  `dia_diem_id` int(11) NOT NULL,
  PRIMARY KEY  (`dot_id`,`mon_id`,`ten_to`),
  KEY `idx_marking_team_place` (`dot_id`,`dia_diem_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `dia_diem_thi_sinh` (
  `dot_id` int(11) NOT NULL,
  `ho_so_id` int(11) NOT NULL,
  `dia_diem_id` int(11) default NULL,
  `updated_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY  (`dot_id`,`ho_so_id`),
  KEY `idx_lr_site` (`dot_id`,`dia_diem_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `khu_vuc` (
  `id` int(11) NOT NULL auto_increment,
  `ten_khu_vuc` varchar(100) NOT NULL,
  `diem_uu_tien` decimal(4,2) NOT NULL default '0.00',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ten_khu_vuc` (`ten_khu_vuc`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `khu_vuc` (`id`, `ten_khu_vuc`, `diem_uu_tien`) VALUES (1,'Phường Bến Nghé','0.00'),(2,'Phường Đa Kao','0.00'),(3,'Phường Tân Sơn Hòa','0.00'),(4,'Phường Bình Thạnh','0.00'),(5,'Phường Bến Thành','0.00'),(6,'Phường Võ Thị Sáu','0.00'),(7,'Phường Xuân Hòa','0.00');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `ky_thi` (
  `id` int(11) NOT NULL,
  `ma_ky_thi` varchar(30) NOT NULL,
  `ten_ky_thi` varchar(200) NOT NULL,
  `nam_hoc` varchar(9) NOT NULL,
  `ngay_thi` date NOT NULL,
  `trang_thai` enum('nhan_ho_so','khoa_ho_so','dang_thi','cham_thi','hoan_tat') NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_ky_thi` (`ma_ky_thi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `ky_thi` (`id`, `ma_ky_thi`, `ten_ky_thi`, `nam_hoc`, `ngay_thi`, `trang_thai`) VALUES (1,'TS10-2026','Kỳ thi tuyển sinh lớp 10 THPT năm học 2026-2027','2026-2027','2026-06-05','cham_thi'),(2,'CHUYEN-2026','Kỳ thi tuyển sinh hệ chuyên năm học 2026-2027','2026-2027','2026-06-06','nhan_ho_so');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `mon_thi` (
  `id` int(11) NOT NULL,
  `ma_mon` varchar(15) NOT NULL,
  `ten_mon` varchar(100) NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_mon` (`ma_mon`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `mon_thi` (`id`, `ma_mon`, `ten_mon`) VALUES (1,'TOAN','Toán'),(2,'VAN','Ngữ Văn'),(3,'ANH','Ngoại Ngữ');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `phong_thi_nhat_ky` (
  `id` int(11) NOT NULL auto_increment,
  `phong_id` int(11) NOT NULL,
  `dia_diem_id` int(11) NOT NULL,
  `ma_phong` varchar(30) NOT NULL,
  `ten_phong` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ly_do` varchar(500) NOT NULL,
  `thoi_gian` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `users` (
  `id` int(11) NOT NULL auto_increment,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `hoten` varchar(100) NOT NULL,
  `role` enum('thisinh','canbo','thuky','admin','coithi','chamthi') NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `users` (`id`, `username`, `password`, `hoten`, `role`, `created_at`) VALUES (1,'myloan','123456','Trịnh Mỹ Loan','canbo','2026-12-04 18:13:44'),(2,'hieunghia','123456','Lê Hiếu Nghĩa','thuky','2026-12-04 18:13:44'),(3,'thuytrang','123456','Nguyễn Thùy Trang','thisinh','2026-12-04 18:13:44'),(4,'ngocluong','123456','Nguyễn Ngọc Lương','admin','2026-12-04 18:13:44'),(5,'dakao','123456','Nguyễn Phương Anh','thisinh','2026-12-04 18:13:45'),(6,'lehoangchi','123456','Lê Hoàng Chi','thisinh','2026-12-04 18:13:45'),(7,'nguyenminhanh','123456','Nguyễn Minh Anh','thisinh','2026-12-04 18:13:45'),(8,'dangminhduc','123456','Đặng Minh Đức','thisinh','2026-12-04 18:13:45'),(9,'buithanhgiang','123456','Bùi Thanh Giang','thisinh','2026-12-04 18:13:45'),(10,'coithi_demo','CoiThi@2026','Cán bộ coi thi mẫu','coithi','2026-12-06 08:15:44'),(11,'chamthi_demo','ChamThi@2026','Cán bộ chấm thi mẫu','chamthi','2026-12-06 08:15:44');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `dia_diem_thi` (
  `id` int(11) NOT NULL,
  `ky_thi_id` int(11) NOT NULL,
  `ma_dia_diem` varchar(20) NOT NULL,
  `ten_dia_diem` varchar(150) NOT NULL,
  `dia_chi` varchar(200) NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_dia_diem` (`ma_dia_diem`),
  KEY `ky_thi_id` (`ky_thi_id`),
  CONSTRAINT `dia_diem_thi_ibfk_1` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `dia_diem_thi` (`id`, `ky_thi_id`, `ma_dia_diem`, `ten_dia_diem`, `dia_chi`) VALUES (1,1,'DD01','Điểm thi THPT Bùi Thị Xuân','Địa chỉ demo 01'),(2,1,'DD02','Điểm thi THPT Marie Curie','Địa chỉ demo 02');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `dot_tuyen_sinh` (
  `id` int(11) NOT NULL,
  `ky_thi_id` int(11) NOT NULL,
  `ten_dot` varchar(200) NOT NULL,
  `ngay_mo` date NOT NULL,
  `ngay_dong` date NOT NULL,
  `delta` decimal(4,2) NOT NULL default '1.00',
  `trang_thai` enum('mo','khoa','da_xet','cong_bo') NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `ky_thi_id` (`ky_thi_id`),
  CONSTRAINT `dot_tuyen_sinh_ibfk_1` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `dot_tuyen_sinh` (`id`, `ky_thi_id`, `ten_dot`, `ngay_mo`, `ngay_dong`, `delta`, `trang_thai`) VALUES (1,1,'Tuyển sinh lớp 10 THPT Đợt 1 - 2026','2026-10-01','2026-12-31','1.00','mo'),(2,2,'Tuyển sinh hệ chuyên - 2026','2026-04-01','2026-05-15','1.00','mo');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `hoi_dong` (
  `id` int(11) NOT NULL,
  `ky_thi_id` int(11) NOT NULL,
  `ten_hoi_dong` varchar(150) NOT NULL,
  `loai` enum('tuyen_sinh','coi_thi','cham_thi') NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `ky_thi_id` (`ky_thi_id`),
  CONSTRAINT `hoi_dong_ibfk_1` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `hoi_dong` (`id`, `ky_thi_id`, `ten_hoi_dong`, `loai`) VALUES (1,1,'Hội đồng tuyển sinh lớp 10 - Demo','tuyen_sinh'),(2,1,'Hội đồng chấm thi lớp 10 - Demo','cham_thi');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `ky_thi_mon` (
  `ky_thi_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `he_so` decimal(3,1) NOT NULL default '1.0',
  PRIMARY KEY  (`ky_thi_id`,`mon_id`),
  KEY `mon_id` (`mon_id`),
  CONSTRAINT `ky_thi_mon_ibfk_1` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`),
  CONSTRAINT `ky_thi_mon_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `ky_thi_mon` (`ky_thi_id`, `mon_id`, `he_so`) VALUES (1,1,'1.0'),(1,2,'1.0'),(1,3,'1.0'),(2,1,'1.0'),(2,2,'1.0'),(2,3,'1.0');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `thong_bao` (
  `id` int(11) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `loai` enum('tin_tuc','van_ban','huong_dan') NOT NULL,
  `ngay_dang` date NOT NULL,
  `nguoi_dang` int(11) NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `nguoi_dang` (`nguoi_dang`),
  CONSTRAINT `thong_bao_ibfk_1` FOREIGN KEY (`nguoi_dang`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `thong_bao` (`id`, `tieu_de`, `noi_dung`, `loai`, `ngay_dang`, `nguoi_dang`) VALUES (1,'Thông báo tuyển sinh lớp 10 năm học 2026-2027','Nội dung demo phục vụ kiểm thử cổng thông tin.','tin_tuc','2026-04-01',1),(2,'Hướng dẫn đăng ký nguyện vọng','Chọn tối đa 3 trường khác nhau, sắp xếp ưu tiên từ 1 đến 3.','huong_dan','2026-04-02',1),(3,'Kế hoạch phân bổ chỉ tiêu tuyển sinh','Dữ liệu chỉ tiêu trong database chỉ dùng thử nghiệm.','van_ban','2026-04-03',1),(4,'Quy chế phúc khảo bài thi','Thông báo demo, không phải văn bản chính thức.','van_ban','2026-06-11',1);
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `truong` (
  `id` int(11) NOT NULL,
  `ma_truong` varchar(20) NOT NULL,
  `ten_truong` varchar(150) NOT NULL,
  `cap_hoc` enum('THCS','THPT') NOT NULL,
  `phuong_xa` varchar(100) NOT NULL,
  `tinh_thanh` varchar(100) NOT NULL default 'TP. Hồ Chí Minh',
  `khu_vuc_id` int(11) default NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_truong` (`ma_truong`),
  KEY `fk_truong_khu_vuc` (`khu_vuc_id`),
  CONSTRAINT `fk_truong_khu_vuc` FOREIGN KEY (`khu_vuc_id`) REFERENCES `khu_vuc` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `truong` (`id`, `ma_truong`, `ten_truong`, `cap_hoc`, `phuong_xa`, `tinh_thanh`, `khu_vuc_id`) VALUES (1,'THCS001','THCS Nguyễn Du','THCS','Phường Bến Nghé','TP. Hồ Chí Minh',1),(2,'THCS002','THCS Trần Văn Ơn','THCS','Phường Đa Kao','TP. Hồ Chí Minh',2),(3,'TH01','THPT Nguyễn Thượng Hiền','THPT','Phường Tân Sơn Hòa','TP. Hồ Chí Minh',3),(4,'TH02','THPT Gia Định','THPT','Phường Bình Thạnh','TP. Hồ Chí Minh',4),(5,'TH03','THPT Bùi Thị Xuân','THPT','Phường Bến Thành','TP. Hồ Chí Minh',5),(6,'TH04','THPT Nguyễn Thị Minh Khai','THPT','Phường Võ Thị Sáu','TP. Hồ Chí Minh',6),(7,'TH05','THPT Marie Curie','THPT','Phường Xuân Hòa','TP. Hồ Chí Minh',7),(8,'TH06','THPT Lê Quý Đôn','THPT','Phường Xuân Hòa','TP. Hồ Chí Minh',7);
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `admission_publication` (
  `dot_id` int(11) NOT NULL,
  `opens_at` datetime default NULL,
  `closes_at` datetime default NULL,
  `auto_open` tinyint(4) NOT NULL default '0',
  `mode` varchar(20) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY  (`dot_id`),
  KEY `fk_full_publication_user` (`updated_by`),
  CONSTRAINT `fk_full_publication_period` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `fk_full_publication_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `can_bo_ho_so` (
  `user_id` int(11) NOT NULL,
  `ma_can_bo` varchar(40) NOT NULL,
  `truong_id` int(11) default NULL,
  `mon_id` int(11) default NULL,
  `dia_chi` varchar(250) NOT NULL default '',
  `dien_thoai` varchar(20) NOT NULL default '',
  `vai_tro` varchar(150) NOT NULL default 'coi_thi,cham_thi',
  `trang_thai` varchar(25) NOT NULL default 'hoat_dong',
  `gioi_han_ca` int(11) NOT NULL default '10',
  PRIMARY KEY  (`user_id`),
  UNIQUE KEY `ma_can_bo` (`ma_can_bo`),
  KEY `truong_id` (`truong_id`),
  KEY `mon_id` (`mon_id`),
  CONSTRAINT `can_bo_ho_so_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `can_bo_ho_so_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`),
  CONSTRAINT `can_bo_ho_so_ibfk_3` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `can_bo_ho_so` (`user_id`, `ma_can_bo`, `truong_id`, `mon_id`, `dia_chi`, `dien_thoai`, `vai_tro`, `trang_thai`, `gioi_han_ca`) VALUES (10,'ACTOR-10',NULL,NULL,'','','coi_thi','hoat_dong',10),(11,'ACTOR-11',NULL,NULL,'','','cham_thi','hoat_dong',10);
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `cham_thi_phan_cong` (
  `dot_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nhiem_vu` varchar(150) NOT NULL default 'Cham thi',
  PRIMARY KEY  (`dot_id`,`mon_id`,`user_id`),
  KEY `mon_id` (`mon_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `cham_thi_phan_cong_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `cham_thi_phan_cong_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`),
  CONSTRAINT `cham_thi_phan_cong_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `chi_tieu` (
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `diem_chuan_nv1` decimal(5,2) default NULL,
  `diem_chuan_nv2` decimal(5,2) default NULL,
  `diem_chuan_nv3` decimal(5,2) default NULL,
  PRIMARY KEY  (`dot_id`,`truong_id`),
  KEY `truong_id` (`truong_id`),
  CONSTRAINT `chi_tieu_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `chi_tieu_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `chi_tieu` (`dot_id`, `truong_id`, `so_luong`, `diem_chuan_nv1`, `diem_chuan_nv2`, `diem_chuan_nv3`) VALUES (1,3,675,'24.00','25.00','26.00'),(1,4,750,'23.00','24.00','25.00'),(1,5,800,'23.00','24.00','25.00'),(1,6,600,'24.00','25.00','26.00'),(1,7,500,'21.00','22.00','23.00'),(1,8,450,'20.00','21.00','22.00');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `chi_tieu_lich_su` (
  `id` int(11) NOT NULL auto_increment,
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hanh_dong` varchar(30) NOT NULL,
  `truoc` text,
  `sau` text NOT NULL,
  `thoi_gian` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  KEY `dot_id` (`dot_id`),
  KEY `truong_id` (`truong_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `chi_tieu_lich_su_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `chi_tieu_lich_su_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`),
  CONSTRAINT `chi_tieu_lich_su_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `dia_diem_dot` (
  `dia_diem_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `truong_thpt_id` int(11) NOT NULL,
  `da_su_dung` tinyint(4) NOT NULL default '0',
  PRIMARY KEY  (`dia_diem_id`),
  UNIQUE KEY `uq_dot_thpt` (`dot_id`,`truong_thpt_id`),
  UNIQUE KEY `uq_dot_dia_diem` (`dot_id`,`dia_diem_id`),
  KEY `truong_thpt_id` (`truong_thpt_id`),
  CONSTRAINT `dia_diem_dot_ibfk_1` FOREIGN KEY (`dia_diem_id`) REFERENCES `dia_diem_thi` (`id`),
  CONSTRAINT `dia_diem_dot_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `dia_diem_dot_ibfk_3` FOREIGN KEY (`truong_thpt_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `dia_diem_thong_tin` (
  `dia_diem_id` int(11) NOT NULL,
  `quan_huyen` varchar(100) NOT NULL default '',
  `truong_diem_id` int(11) default NULL,
  `dien_thoai` varchar(15) NOT NULL default '',
  `trang_thai` varchar(20) NOT NULL default 'active',
  PRIMARY KEY  (`dia_diem_id`),
  KEY `truong_diem_id` (`truong_diem_id`),
  CONSTRAINT `dia_diem_thong_tin_ibfk_1` FOREIGN KEY (`dia_diem_id`) REFERENCES `dia_diem_thi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dia_diem_thong_tin_ibfk_2` FOREIGN KEY (`truong_diem_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `dot_cau_hinh` (
  `dot_id` int(11) NOT NULL,
  `cau_hinh` mediumtext NOT NULL,
  PRIMARY KEY  (`dot_id`),
  CONSTRAINT `dot_cau_hinh_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `hoi_dong_dot` (
  `hoi_dong_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `quyet_dinh` varchar(250) NOT NULL,
  `ngay_bat_dau` date NOT NULL,
  `ngay_ket_thuc` date NOT NULL,
  PRIMARY KEY  (`hoi_dong_id`),
  UNIQUE KEY `dot_id` (`dot_id`),
  CONSTRAINT `hoi_dong_dot_ibfk_1` FOREIGN KEY (`hoi_dong_id`) REFERENCES `hoi_dong` (`id`),
  CONSTRAINT `hoi_dong_dot_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `phan_cong` (
  `hoi_dong_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nhiem_vu` varchar(150) NOT NULL,
  PRIMARY KEY  (`hoi_dong_id`,`user_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `phan_cong_ibfk_1` FOREIGN KEY (`hoi_dong_id`) REFERENCES `hoi_dong` (`id`),
  CONSTRAINT `phan_cong_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `phan_cong` (`hoi_dong_id`, `user_id`, `nhiem_vu`) VALUES (1,1,'Quản lý hồ sơ, nhập điểm và xét tuyển'),(2,2,'Thư ký hội đồng chấm thi'),(2,4,'Quản lý cấp và hủy phách');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `phong_thi` (
  `id` int(11) NOT NULL,
  `dia_diem_id` int(11) NOT NULL,
  `ten_phong` varchar(30) NOT NULL,
  `suc_chua` int(11) NOT NULL default '30',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_phong` (`dia_diem_id`,`ten_phong`),
  CONSTRAINT `phong_thi_ibfk_1` FOREIGN KEY (`dia_diem_id`) REFERENCES `dia_diem_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `phong_thi` (`id`, `dia_diem_id`, `ten_phong`, `suc_chua`) VALUES (1,1,'P001',30),(2,1,'P002',30),(3,2,'P001',30),(1001,2,'DEMO-P01',30),(1002,2,'DEMO-P02',30);
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `thi_sinh` (
  `id` int(11) NOT NULL,
  `user_id` int(11) default NULL,
  `ma_hoc_sinh` varchar(30) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `ngay_sinh` date NOT NULL,
  `so_dinh_danh` varchar(12) NOT NULL,
  `lop` varchar(15) NOT NULL,
  `truong_thcs_id` int(11) NOT NULL,
  `dien_thoai_1` varchar(15) default NULL,
  `dien_thoai_2` varchar(15) default NULL,
  `dien_thoai_3` varchar(15) default NULL,
  `email` varchar(150) default NULL,
  `tinh_thanh` varchar(100) default NULL,
  `phuong_xa` varchar(100) default NULL,
  `dia_chi` varchar(200) default NULL,
  `gioi_tinh` varchar(3) default NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_hoc_sinh` (`ma_hoc_sinh`),
  UNIQUE KEY `so_dinh_danh` (`so_dinh_danh`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `truong_thcs_id` (`truong_thcs_id`),
  CONSTRAINT `thi_sinh_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `thi_sinh_ibfk_2` FOREIGN KEY (`truong_thcs_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `thi_sinh` (`id`, `user_id`, `ma_hoc_sinh`, `ho_ten`, `ngay_sinh`, `so_dinh_danh`, `lop`, `truong_thcs_id`, `dien_thoai_1`, `dien_thoai_2`, `dien_thoai_3`, `email`, `tinh_thanh`, `phuong_xa`, `dia_chi`, `gioi_tinh`) VALUES (1,3,'HS000123','Nguyễn Thùy Trang','2011-01-01','000000000001','9A1',1,'0900000001',NULL,NULL,'thuytrang@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','01 Đường Demo',NULL),(2,NULL,'HS000124','Nguyễn Văn An','2011-02-10','000000000002','9A1',1,'0900000002',NULL,NULL,'an@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','02 Đường Demo',NULL),(3,NULL,'HS000125','Trần Ngọc Bình','2011-03-12','000000000003','9A2',1,'0900000003',NULL,NULL,'binh@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','03 Đường Demo',NULL),(4,NULL,'HS000126','Lê Minh Châu','2011-04-15','000000000004','9B1',2,'0900000004',NULL,NULL,'chau@example.test','TP. Hồ Chí Minh','Phường Đa Kao','04 Đường Demo',NULL),(5,NULL,'HS000127','Phạm Hoàng Duy','2011-05-20','000000000005','9B1',2,'0900000005',NULL,NULL,'duy@example.test','TP. Hồ Chí Minh','Phường Đa Kao','05 Đường Demo',NULL),(6,NULL,'HS000128','Võ Thanh Hà','2011-06-25','000000000006','9B2',2,NULL,NULL,NULL,NULL,'TP. Hồ Chí Minh','Phường Đa Kao',NULL,NULL),(1001,7,'HSDEMO1001','Nguyễn Minh Anh','2011-01-10','000000001001','9C1',1,'0900010001',NULL,NULL,'nhapdiem1@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1002,NULL,'HSDEMO1002','Trần Gia Bảo','2011-01-11','000000001002','9C1',1,'0900010002',NULL,NULL,'nhapdiem2@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1003,6,'HSDEMO1003','Lê Hoàng Chi','2011-01-12','000000001003','9C1',1,'0900010003',NULL,NULL,'nhapdiem3@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1004,NULL,'HSDEMO1004','Phạm Quốc Đạt','2011-01-13','000000001004','9C1',1,'0900010004',NULL,NULL,'nhapdiem4@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1005,NULL,'HSDEMO1005','Võ Ngọc Diệp','2011-01-14','000000001005','9C1',1,'0900010005',NULL,NULL,'nhapdiem5@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1006,8,'HSDEMO1006','Đặng Minh Đức','2011-01-15','000000001006','9C2',1,'0900010006',NULL,NULL,'nhapdiem6@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1007,9,'HSDEMO1007','Bùi Thanh Giang','2011-01-16','000000001007','9C2',1,'0900010007',NULL,NULL,'nhapdiem7@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1008,NULL,'HSDEMO1008','Đỗ Khánh Hà','2011-01-17','000000001008','9C2',1,'0900010008',NULL,NULL,'nhapdiem8@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1009,NULL,'HSDEMO1009','Hồ Trung Hiếu','2011-01-18','000000001009','9C2',1,'0900010009',NULL,NULL,'nhapdiem9@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1010,NULL,'HSDEMO1010','Mai Quỳnh Hoa','2011-01-19','000000001010','9C2',1,'0900010010',NULL,NULL,'nhapdiem10@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm',NULL),(1011,5,'HSDAKAO001','Nguyễn Phương Anh','2011-07-15','000000001011','9B2',2,'0900020011',NULL,NULL,'dakao@example.test','TP. Hồ Chí Minh','Phường Đa Kao','11 Đường Demo',NULL);
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `truong_thong_tin` (
  `truong_id` int(11) NOT NULL,
  `dia_chi` varchar(255) NOT NULL default '',
  `hieu_truong` varchar(150) NOT NULL default '',
  `quan_huyen` varchar(100) NOT NULL default '',
  `loai_hinh` varchar(30) NOT NULL default 'unknown',
  `si_so` int(11) default NULL,
  `trang_thai` varchar(20) NOT NULL default 'active',
  PRIMARY KEY  (`truong_id`),
  CONSTRAINT `truong_thong_tin_ibfk_1` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `workflow_time_config` (
  `dot_id` int(11) NOT NULL,
  `config` text NOT NULL,
  `revision` int(11) NOT NULL default '1',
  `updated_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY  (`dot_id`),
  KEY `fk_full_workflow_user` (`updated_by`),
  CONSTRAINT `fk_full_workflow_period` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `fk_full_workflow_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `workflow_time_log` (
  `id` int(11) NOT NULL auto_increment,
  `dot_id` int(11) NOT NULL,
  `stage_key` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `change_text` text NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `idx_wt_dot` (`dot_id`),
  KEY `fk_full_workflow_log_user` (`user_id`),
  CONSTRAINT `fk_full_workflow_log_period` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `fk_full_workflow_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `xet_tuyen_duyet_dot` (
  `dot_id` int(11) NOT NULL,
  `chu_ky` char(40) NOT NULL,
  `nguoi_duyet` int(11) NOT NULL,
  `duyet_luc` datetime NOT NULL,
  `ghi_chu` text,
  PRIMARY KEY  (`dot_id`),
  KEY `nguoi_duyet` (`nguoi_duyet`),
  CONSTRAINT `xet_tuyen_duyet_dot_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `xet_tuyen_duyet_dot_ibfk_2` FOREIGN KEY (`nguoi_duyet`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `xet_tuyen_duyet_truong` (
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `chu_ky` char(40) NOT NULL,
  `da_kiem_tra` tinyint(4) NOT NULL default '0',
  `trang_thai` varchar(20) NOT NULL default 'chua_duyet',
  `nguoi_kiem_tra` int(11) default NULL,
  `kiem_tra_luc` datetime default NULL,
  `nguoi_duyet` int(11) default NULL,
  `duyet_luc` datetime default NULL,
  `ghi_chu` text,
  PRIMARY KEY  (`dot_id`,`truong_id`),
  KEY `truong_id` (`truong_id`),
  KEY `nguoi_kiem_tra` (`nguoi_kiem_tra`),
  KEY `nguoi_duyet` (`nguoi_duyet`),
  CONSTRAINT `xet_tuyen_duyet_truong_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `xet_tuyen_duyet_truong_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`),
  CONSTRAINT `xet_tuyen_duyet_truong_ibfk_3` FOREIGN KEY (`nguoi_kiem_tra`) REFERENCES `users` (`id`),
  CONSTRAINT `xet_tuyen_duyet_truong_ibfk_4` FOREIGN KEY (`nguoi_duyet`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `xet_tuyen_nhat_ky` (
  `id` int(11) NOT NULL auto_increment,
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) default NULL,
  `user_id` int(11) NOT NULL,
  `thao_tac` varchar(40) NOT NULL,
  `noi_dung` text NOT NULL,
  `chu_ky` char(40) NOT NULL,
  `thoi_gian` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  KEY `truong_id` (`truong_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_full_admission_history` (`dot_id`,`thoi_gian`),
  CONSTRAINT `xet_tuyen_nhat_ky_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `xet_tuyen_nhat_ky_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`),
  CONSTRAINT `xet_tuyen_nhat_ky_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `cham_thi_to` (
  `dot_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ten_to` varchar(100) NOT NULL,
  PRIMARY KEY  (`dot_id`,`mon_id`,`user_id`),
  CONSTRAINT `cham_thi_to_ibfk_1` FOREIGN KEY (`dot_id`, `mon_id`, `user_id`) REFERENCES `cham_thi_phan_cong` (`dot_id`, `mon_id`, `user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `chi_tieu_bo_sung` (
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `loai_hinh` varchar(30) NOT NULL default 'unknown',
  `khu_vuc` varchar(100) NOT NULL default '',
  `chuyen_tich_hop` int(11) NOT NULL default '0',
  `uu_tien` int(11) NOT NULL default '0',
  `trang_thai` varchar(30) NOT NULL default 'cho_duyet',
  PRIMARY KEY  (`dot_id`,`truong_id`),
  CONSTRAINT `chi_tieu_bo_sung_ibfk_1` FOREIGN KEY (`dot_id`, `truong_id`) REFERENCES `chi_tieu` (`dot_id`, `truong_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `dia_diem_thcs` (
  `dot_id` int(11) NOT NULL,
  `truong_thcs_id` int(11) NOT NULL,
  `dia_diem_id` int(11) NOT NULL,
  PRIMARY KEY  (`dot_id`,`truong_thcs_id`),
  KEY `idx_dot_dia_diem` (`dot_id`,`dia_diem_id`),
  KEY `truong_thcs_id` (`truong_thcs_id`),
  CONSTRAINT `dia_diem_thcs_ibfk_1` FOREIGN KEY (`dot_id`, `dia_diem_id`) REFERENCES `dia_diem_dot` (`dot_id`, `dia_diem_id`),
  CONSTRAINT `dia_diem_thcs_ibfk_2` FOREIGN KEY (`truong_thcs_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `ho_so` (
  `id` int(11) NOT NULL,
  `thi_sinh_id` int(11) NOT NULL,
  `ky_thi_id` int(11) NOT NULL,
  `so_bao_danh` varchar(100) default NULL,
  `diem_uu_tien` decimal(4,2) NOT NULL default '0.00',
  `trang_thai` enum('nhap','da_nop','da_duyet','tu_choi','da_khoa') NOT NULL,
  `ghi_chu` varchar(255) default NULL,
  `khu_vuc_id` int(11) default NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_ho_so` (`thi_sinh_id`,`ky_thi_id`),
  UNIQUE KEY `uq_sbd` (`ky_thi_id`,`so_bao_danh`),
  KEY `fk_ho_so_khu_vuc` (`khu_vuc_id`),
  KEY `idx_full_profile_status` (`ky_thi_id`,`trang_thai`),
  CONSTRAINT `fk_ho_so_khu_vuc` FOREIGN KEY (`khu_vuc_id`) REFERENCES `khu_vuc` (`id`),
  CONSTRAINT `ho_so_ibfk_1` FOREIGN KEY (`thi_sinh_id`) REFERENCES `thi_sinh` (`id`),
  CONSTRAINT `ho_so_ibfk_2` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `ho_so` (`id`, `thi_sinh_id`, `ky_thi_id`, `so_bao_danh`, `diem_uu_tien`, `trang_thai`, `ghi_chu`, `khu_vuc_id`) VALUES (1,1,1,'01001001','0.00','da_duyet','Đủ điểm, trúng tuyển NV1',1),(2,2,1,'01001002','0.00','da_duyet','Đủ điểm, trúng tuyển NV2',1),(3,3,1,'01001003','0.00','da_duyet','Có điểm 0, không đủ điều kiện',1),(4,4,1,'01001004','0.00','da_duyet','Vắng thi Ngoại ngữ',2),(5,5,1,'01002001','0.50','da_nop','Chưa nhập điểm, chờ xét',2),(6,6,1,'01001005','0.00','nhap','Chưa đăng ký nguyện vọng, thiếu liên hệ',2),(1001,1001,1,'0201001','0.00','da_duyet','Demo nhập điểm theo phách',1),(1002,1002,1,'0201002','0.00','da_duyet','Demo nhập điểm theo phách',1),(1003,1003,1,'0201003','0.00','da_duyet','Demo nhập điểm theo phách',1),(1004,1004,1,'0201004','0.00','da_duyet','Demo nhập điểm theo phách',1),(1005,1005,1,'0201005','0.00','da_duyet','Demo nhập điểm theo phách',1),(1006,1006,1,'0202001','0.00','da_duyet','Demo nhập điểm theo phách',1),(1007,1007,1,'0202002','0.00','da_duyet','Demo nhập điểm theo phách',1),(1008,1008,1,'0202003','0.00','da_duyet','Demo nhập điểm theo phách',1),(1009,1009,1,'0202004','0.00','da_duyet','Demo nhập điểm theo phách',1),(1010,1010,1,'0202005','0.00','da_duyet','Demo nhập điểm theo phách',1),(1011,1011,1,'01001006','0.00','nhap','Hồ sơ tài khoản dakao',2);
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `hoi_dong_thanh_vien` (
  `hoi_dong_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trang_thai` varchar(30) NOT NULL default 'hoat_dong',
  PRIMARY KEY  (`hoi_dong_id`,`user_id`),
  CONSTRAINT `hoi_dong_thanh_vien_ibfk_1` FOREIGN KEY (`hoi_dong_id`, `user_id`) REFERENCES `phan_cong` (`hoi_dong_id`, `user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `phong_thi_bo_sung` (
  `phong_id` int(11) NOT NULL,
  `ma_phong` varchar(30) NOT NULL,
  PRIMARY KEY  (`phong_id`),
  UNIQUE KEY `ma_phong` (`ma_phong`),
  CONSTRAINT `phong_thi_bo_sung_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `phong_thi_can_bo` (
  `phong_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vai_tro` enum('chinh','du_phong') NOT NULL,
  PRIMARY KEY  (`phong_id`,`mon_id`,`vai_tro`),
  UNIQUE KEY `uq_phong_mon_can_bo` (`phong_id`,`mon_id`,`user_id`),
  KEY `mon_id` (`mon_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `phong_thi_can_bo_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`),
  CONSTRAINT `phong_thi_can_bo_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`),
  CONSTRAINT `phong_thi_can_bo_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `phong_thi_van_hanh` (
  `phong_id` int(11) NOT NULL,
  `trang_thai` varchar(20) NOT NULL default 'ready',
  PRIMARY KEY  (`phong_id`),
  CONSTRAINT `phong_thi_van_hanh_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `thi_sinh_anh` (
  `thi_sinh_id` int(11) NOT NULL,
  `mime_type` varchar(30) NOT NULL,
  `ten_tep` varchar(200) NOT NULL,
  `noi_dung` mediumblob NOT NULL,
  `cap_nhat_luc` datetime NOT NULL,
  PRIMARY KEY  (`thi_sinh_id`),
  CONSTRAINT `thi_sinh_anh_ibfk_1` FOREIGN KEY (`thi_sinh_id`) REFERENCES `thi_sinh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `tui_bai_thi` (
  `id` int(11) NOT NULL,
  `ma_tui` varchar(30) NOT NULL,
  `phong_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `trang_thai` enum('chua_cap','da_cap','da_huy','dang_cham','da_cham') NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_tui` (`ma_tui`),
  UNIQUE KEY `uq_tui_mon` (`phong_id`,`mon_id`),
  KEY `mon_id` (`mon_id`),
  CONSTRAINT `tui_bai_thi_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`),
  CONSTRAINT `tui_bai_thi_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `tui_bai_thi` (`id`, `ma_tui`, `phong_id`, `mon_id`, `trang_thai`) VALUES (1,'TUI-TOAN-01',1,1,'da_cham'),(2,'TUI-VAN-01',1,2,'da_cham'),(3,'TUI-ANH-03',1,3,'da_cham'),(4,'TUI-TOAN-02',2,1,'chua_cap'),(5,'TUI-VAN-02',2,2,'da_cap'),(6,'TUI-ANH-02',2,3,'da_huy'),(1001,'TUI-DEMO-TOAN-01',1001,1,'da_cap'),(1002,'TUI-DEMO-VAN-01',1001,2,'da_cap'),(1003,'TUI-DEMO-ANH-01',1001,3,'da_cap'),(1004,'TUI-DEMO-TOAN-02',1002,1,'da_cap'),(1005,'TUI-DEMO-VAN-02',1002,2,'da_cap'),(1006,'TUI-DEMO-ANH-02',1002,3,'da_cap');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `bai_thi` (
  `id` int(11) NOT NULL,
  `ma_bai_thi` varchar(30) NOT NULL,
  `ho_so_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `tui_id` int(11) NOT NULL,
  `so_phach` varchar(30) default NULL,
  `trang_thai_phach` enum('chua_cap','da_cap','da_huy') NOT NULL,
  `vang_thi` tinyint(4) NOT NULL default '0',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_bai_thi` (`ma_bai_thi`),
  UNIQUE KEY `uq_bai_mon` (`ho_so_id`,`mon_id`),
  UNIQUE KEY `so_phach` (`so_phach`),
  KEY `mon_id` (`mon_id`),
  KEY `tui_id` (`tui_id`),
  CONSTRAINT `bai_thi_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `bai_thi_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`),
  CONSTRAINT `bai_thi_ibfk_3` FOREIGN KEY (`tui_id`) REFERENCES `tui_bai_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `bai_thi` (`id`, `ma_bai_thi`, `ho_so_id`, `mon_id`, `tui_id`, `so_phach`, `trang_thai_phach`, `vang_thi`) VALUES (1,'BT-300001-TOAN',1,1,1,'0101','da_cap',0),(2,'BT-300001-VAN',1,2,2,'0184','da_cap',0),(3,'BT-300001-ANH',1,3,3,'0316','da_cap',0),(4,'BT-300002-TOAN',2,1,1,'0183','da_cap',0),(5,'BT-300002-VAN',2,2,2,'0191','da_cap',0),(6,'BT-300002-ANH',2,3,3,'0386','da_cap',0),(7,'BT-300003-TOAN',3,1,1,'0173','da_cap',0),(8,'BT-300003-VAN',3,2,2,'0124','da_cap',0),(9,'BT-300003-ANH',3,3,3,'0309','da_cap',0),(10,'BT-300004-TOAN',4,1,1,'0156','da_cap',0),(11,'BT-300004-VAN',4,2,2,'0146','da_cap',0),(12,'BT-300004-ANH',4,3,3,NULL,'chua_cap',1),(13,'BT-300005-TOAN',5,1,4,NULL,'chua_cap',0),(14,'BT-300005-VAN',5,2,5,'0242','da_cap',0),(15,'BT-300005-ANH',5,3,6,NULL,'da_huy',0),(10001,'BT-DEMO-310001-TOAN',1001,1,1001,'0105','da_cap',0),(10002,'BT-DEMO-310002-TOAN',1002,1,1001,'0127','da_cap',0),(10003,'BT-DEMO-310003-TOAN',1003,1,1001,'0109','da_cap',0),(10004,'BT-DEMO-310004-TOAN',1004,1,1001,'0171','da_cap',0),(10005,'BT-DEMO-310005-TOAN',1005,1,1001,'0153','da_cap',0),(10006,'BT-DEMO-310001-VAN',1001,2,1002,'0178','da_cap',0),(10007,'BT-DEMO-310002-VAN',1002,2,1002,'0106','da_cap',0),(10008,'BT-DEMO-310003-VAN',1003,2,1002,'0149','da_cap',0),(10009,'BT-DEMO-310004-VAN',1004,2,1002,'0175','da_cap',0),(10010,'BT-DEMO-310005-VAN',1005,2,1002,'0139','da_cap',0),(10011,'BT-DEMO-310001-ANH',1001,3,1003,'0128','da_cap',0),(10012,'BT-DEMO-310002-ANH',1002,3,1003,'0148','da_cap',0),(10013,'BT-DEMO-310003-ANH',1003,3,1003,'0100','da_cap',0),(10014,'BT-DEMO-310004-ANH',1004,3,1003,'0113','da_cap',0),(10015,'BT-DEMO-310005-ANH',1005,3,1003,'0134','da_cap',0),(10016,'BT-DEMO-310006-TOAN',1006,1,1004,'0267','da_cap',0),(10017,'BT-DEMO-310007-TOAN',1007,1,1004,'0251','da_cap',0),(10018,'BT-DEMO-310008-TOAN',1008,1,1004,'0241','da_cap',0),(10019,'BT-DEMO-310009-TOAN',1009,1,1004,'0247','da_cap',0),(10020,'BT-DEMO-310010-TOAN',1010,1,1004,'0224','da_cap',0),(10021,'BT-DEMO-310006-VAN',1006,2,1005,'0270','da_cap',0),(10022,'BT-DEMO-310007-VAN',1007,2,1005,'0218','da_cap',0),(10023,'BT-DEMO-310008-VAN',1008,2,1005,'0275','da_cap',0),(10024,'BT-DEMO-310009-VAN',1009,2,1005,'0243','da_cap',0),(10025,'BT-DEMO-310010-VAN',1010,2,1005,'0280','da_cap',0),(10026,'BT-DEMO-310006-ANH',1006,3,1006,'0295','da_cap',0),(10027,'BT-DEMO-310007-ANH',1007,3,1006,'0205','da_cap',0),(10028,'BT-DEMO-310008-ANH',1008,3,1006,'0289','da_cap',0),(10029,'BT-DEMO-310009-ANH',1009,3,1006,'0223','da_cap',0),(10030,'BT-DEMO-310010-ANH',1010,3,1006,'0292','da_cap',0);
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `cham_thi_tui` (
  `dot_id` int(11) NOT NULL,
  `tui_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY  (`dot_id`,`tui_id`,`user_id`),
  KEY `idx_cham_tui_nhom` (`dot_id`,`mon_id`,`user_id`),
  KEY `tui_id` (`tui_id`),
  KEY `mon_id` (`mon_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `cham_thi_tui_ibfk_1` FOREIGN KEY (`dot_id`, `mon_id`, `user_id`) REFERENCES `cham_thi_phan_cong` (`dot_id`, `mon_id`, `user_id`) ON DELETE CASCADE,
  CONSTRAINT `cham_thi_tui_ibfk_2` FOREIGN KEY (`tui_id`) REFERENCES `tui_bai_thi` (`id`),
  CONSTRAINT `cham_thi_tui_ibfk_3` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`),
  CONSTRAINT `cham_thi_tui_ibfk_4` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `ho_so_tai_lieu` (
  `id` int(11) NOT NULL auto_increment,
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `loai` varchar(30) NOT NULL,
  `ten_tep` varchar(200) NOT NULL,
  `mime_type` varchar(40) NOT NULL,
  `dung_luong` int(11) NOT NULL,
  `trang_thai` varchar(30) NOT NULL default 'cho_tiep_nhan',
  `ngay_tai` datetime NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_tai_lieu_loai` (`ho_so_id`,`dot_id`,`loai`),
  KEY `idx_full_document_state` (`dot_id`,`trang_thai`),
  CONSTRAINT `ho_so_tai_lieu_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `ho_so_tai_lieu_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `ho_so_tiep_nhan` (
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `loai_nguyen_vong` varchar(20) default NULL,
  `ngay_nop` datetime default NULL,
  PRIMARY KEY  (`ho_so_id`,`dot_id`),
  KEY `dot_id` (`dot_id`),
  CONSTRAINT `ho_so_tiep_nhan_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `ho_so_tiep_nhan_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `ket_qua_xet_tuyen` (
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `diem_xet_tuyen` decimal(5,2) default NULL,
  `truong_trung_tuyen_id` int(11) default NULL,
  `thu_tu_trung_tuyen` tinyint(4) default NULL,
  `trang_thai` enum('cho_xet','trung_tuyen','khong_trung_tuyen','khong_du_dieu_kien') NOT NULL,
  `da_cong_bo` tinyint(4) NOT NULL default '0',
  `ghi_chu` varchar(255) default NULL,
  PRIMARY KEY  (`ho_so_id`,`dot_id`),
  KEY `truong_trung_tuyen_id` (`truong_trung_tuyen_id`),
  KEY `idx_full_result_school` (`dot_id`,`truong_trung_tuyen_id`,`trang_thai`),
  CONSTRAINT `ket_qua_xet_tuyen_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `ket_qua_xet_tuyen_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `ket_qua_xet_tuyen_ibfk_3` FOREIGN KEY (`truong_trung_tuyen_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `ket_qua_xet_tuyen` (`ho_so_id`, `dot_id`, `diem_xet_tuyen`, `truong_trung_tuyen_id`, `thu_tu_trung_tuyen`, `trang_thai`, `da_cong_bo`, `ghi_chu`) VALUES (1,1,'25.50',6,1,'trung_tuyen',0,'Kết quả mô phỏng NV1'),(2,1,'22.50',7,2,'trung_tuyen',0,'Không đạt NV1, đạt NV2'),(3,1,'13.00',NULL,NULL,'khong_du_dieu_kien',0,'Điểm Toán bằng 0'),(4,1,NULL,NULL,NULL,'khong_du_dieu_kien',0,'Vắng thi Ngoại ngữ'),(5,1,NULL,NULL,NULL,'cho_xet',0,'Chưa có đủ điểm');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `nguyen_vong` (
  `id` int(11) NOT NULL,
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `thu_tu` tinyint(4) NOT NULL COMMENT 'Ứng dụng kiểm tra giá trị 1 đến 3',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_thu_tu` (`ho_so_id`,`dot_id`,`thu_tu`),
  UNIQUE KEY `uq_truong_nv` (`ho_so_id`,`dot_id`,`truong_id`),
  KEY `truong_id` (`truong_id`),
  KEY `idx_full_wish_school` (`dot_id`,`truong_id`,`thu_tu`),
  CONSTRAINT `nguyen_vong_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `nguyen_vong_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `nguyen_vong_ibfk_3` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `nguyen_vong` (`id`, `ho_so_id`, `dot_id`, `truong_id`, `thu_tu`) VALUES (1,1,1,6,1),(2,1,1,5,2),(3,1,1,7,3),(4,2,1,3,1),(5,2,1,7,2),(6,2,1,8,3),(7,3,1,5,1),(8,3,1,7,2),(9,3,1,8,3),(10,4,1,4,1),(11,4,1,5,2),(12,4,1,7,3),(13,5,1,6,1),(14,5,1,7,2),(15,5,1,8,3);
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `phan_phong` (
  `ho_so_id` int(11) NOT NULL,
  `phong_id` int(11) NOT NULL,
  `so_ghe` int(11) NOT NULL,
  PRIMARY KEY  (`ho_so_id`),
  UNIQUE KEY `uq_ghe` (`phong_id`,`so_ghe`),
  CONSTRAINT `phan_phong_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `phan_phong_ibfk_2` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `phan_phong` (`ho_so_id`, `phong_id`, `so_ghe`) VALUES (1,1,1),(2,1,2),(3,1,3),(4,1,4),(5,2,1),(6,1,5),(1001,1001,1),(1002,1001,2),(1003,1001,3),(1004,1001,4),(1005,1001,5),(1006,1002,1),(1007,1002,2),(1008,1002,3),(1009,1002,4),(1010,1002,5),(1011,1,6);
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `sbd_lich_su` (
  `id` int(11) NOT NULL auto_increment,
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sbd_cu` varchar(100) default NULL,
  `sbd_moi` varchar(100) default NULL,
  `thao_tac` varchar(30) NOT NULL,
  `thoi_gian` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  KEY `ho_so_id` (`ho_so_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_full_sbd_history` (`dot_id`,`ho_so_id`,`thoi_gian`),
  CONSTRAINT `sbd_lich_su_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `sbd_lich_su_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `sbd_lich_su_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `diem_thi` (
  `bai_thi_id` int(11) NOT NULL,
  `diem` decimal(4,2) default NULL COMMENT '0 đến 10; NULL khi chưa có điểm hoặc vắng',
  `nguoi_nhap` int(11) NOT NULL,
  `nguon` enum('thu_cong','excel','phuc_khao') NOT NULL,
  `ghi_chu` varchar(255) default NULL,
  `cap_nhat_luc` datetime NOT NULL,
  PRIMARY KEY  (`bai_thi_id`),
  KEY `nguoi_nhap` (`nguoi_nhap`),
  CONSTRAINT `diem_thi_ibfk_1` FOREIGN KEY (`bai_thi_id`) REFERENCES `bai_thi` (`id`),
  CONSTRAINT `diem_thi_ibfk_2` FOREIGN KEY (`nguoi_nhap`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `diem_thi` (`bai_thi_id`, `diem`, `nguoi_nhap`, `nguon`, `ghi_chu`, `cap_nhat_luc`) VALUES (1,'8.50',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(2,'8.00',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(3,'9.00',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(4,'7.00',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(5,'7.50',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(6,'8.00',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(7,'0.00',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(8,'6.00',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(9,'7.00',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(10,'8.00',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(11,'7.50',1,'thu_cong','Điểm demo','2026-06-10 10:00:00'),(12,NULL,1,'thu_cong','Vắng thi, không quy đổi NULL thành điểm 0','2026-06-10 10:00:00');
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `don_phuc_khao` (
  `id` int(11) NOT NULL auto_increment,
  `ho_so_id` int(11) NOT NULL,
  `bai_thi_id` int(11) NOT NULL,
  `ly_do` text NOT NULL,
  `trang_thai` varchar(30) NOT NULL default 'cho_tiep_nhan',
  `ngay_gui` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_phuc_khao_bai` (`bai_thi_id`),
  KEY `idx_phuc_khao_hoso` (`ho_so_id`),
  CONSTRAINT `fk_full_appeal_profile` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `fk_full_appeal_paper` FOREIGN KEY (`bai_thi_id`) REFERENCES `bai_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `ghep_phach` (
  `bai_thi_id` int(11) NOT NULL,
  `so_phach` varchar(30) NOT NULL,
  `nguoi_ghep` int(11) NOT NULL,
  `ghep_luc` datetime NOT NULL,
  PRIMARY KEY  (`bai_thi_id`),
  KEY `fk_full_matching_user` (`nguoi_ghep`),
  CONSTRAINT `fk_full_matching_paper` FOREIGN KEY (`bai_thi_id`) REFERENCES `bai_thi` (`id`),
  CONSTRAINT `fk_full_matching_user` FOREIGN KEY (`nguoi_ghep`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `ho_so_tai_lieu_phan` (
  `tai_lieu_id` int(11) NOT NULL,
  `thu_tu` smallint(6) NOT NULL,
  `noi_dung` mediumblob NOT NULL,
  PRIMARY KEY  (`tai_lieu_id`,`thu_tu`),
  CONSTRAINT `ho_so_tai_lieu_phan_ibfk_1` FOREIGN KEY (`tai_lieu_id`) REFERENCES `ho_so_tai_lieu` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
CREATE TABLE `nhat_ky_phach` (
  `id` int(11) NOT NULL auto_increment,
  `bai_thi_id` int(11) NOT NULL,
  `thao_tac` enum('cap','huy') NOT NULL,
  `so_phach` varchar(30) NOT NULL,
  `ly_do` varchar(255) default NULL,
  `nguoi_thuc_hien` int(11) NOT NULL,
  `thoi_gian` datetime NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `nguoi_thuc_hien` (`nguoi_thuc_hien`),
  KEY `idx_full_phach_history` (`bai_thi_id`,`thoi_gian`),
  CONSTRAINT `nhat_ky_phach_ibfk_1` FOREIGN KEY (`bai_thi_id`) REFERENCES `bai_thi` (`id`),
  CONSTRAINT `nhat_ky_phach_ibfk_2` FOREIGN KEY (`nguoi_thuc_hien`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8;
SET character_set_client = @saved_cs_client;

INSERT INTO `nhat_ky_phach` (`id`, `bai_thi_id`, `thao_tac`, `so_phach`, `ly_do`, `nguoi_thuc_hien`, `thoi_gian`) VALUES (1,1,'cap','0101','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(2,2,'cap','0184','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(3,3,'cap','0316','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(4,4,'cap','0183','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(5,5,'cap','0191','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(6,6,'cap','0386','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(7,7,'cap','0173','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(8,8,'cap','0124','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(9,9,'cap','0309','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(10,10,'cap','0156','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(11,11,'cap','0146','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(12,14,'cap','0242','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(13,15,'cap','0256','Cấp phách mẫu',4,'2026-06-06 08:00:00'),(14,15,'huy','0256','Sai thông tin túi, hủy để cấp lại',4,'2026-06-06 09:00:00'),(15,10001,'cap','0105','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(16,10002,'cap','0127','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(17,10003,'cap','0109','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(18,10004,'cap','0171','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(19,10005,'cap','0153','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(20,10006,'cap','0178','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(21,10007,'cap','0106','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(22,10008,'cap','0149','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(23,10009,'cap','0175','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(24,10010,'cap','0139','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(25,10011,'cap','0128','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(26,10012,'cap','0148','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(27,10013,'cap','0100','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(28,10014,'cap','0113','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(29,10015,'cap','0134','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(30,10016,'cap','0267','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(31,10017,'cap','0251','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(32,10018,'cap','0241','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(33,10019,'cap','0247','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(34,10020,'cap','0224','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(35,10021,'cap','0270','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(36,10022,'cap','0218','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(37,10023,'cap','0275','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(38,10024,'cap','0243','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(39,10025,'cap','0280','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(40,10026,'cap','0295','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(41,10027,'cap','0205','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(42,10028,'cap','0289','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(43,10029,'cap','0223','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00'),(44,10030,'cap','0292','Cấp phách sẵn để thử nhập điểm',4,'2026-06-07 08:00:00');
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


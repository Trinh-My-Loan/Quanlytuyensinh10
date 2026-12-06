-- Tạo database tương thích mọi phiên bản MySQL cũ
CREATE DATABASE IF NOT EXISTS ql_tuyensinh10 CHARACTER SET utf8 COLLATE utf8_general_ci;
USE ql_tuyensinh10;
SET NAMES utf8;

-- Tạo bảng users quản lý tài khoản và phân quyền
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    hoten VARCHAR(100) NOT NULL,
    role ENUM('thisinh', 'canbo', 'thuky', 'admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Thêm dữ liệu mẫu cho các vai trò để test đăng nhập
INSERT IGNORE INTO users (username, password, hoten, role) VALUES
('myloan', '123456', 'Trịnh Mỹ Loan', 'canbo'),
('hieunghia', '123456', 'Lê Hiếu Nghĩa', 'thuky'),
('thuytrang', '123456', 'Nguyễn Thùy Trang', 'thisinh'),
('ngocluong', '123456', 'Nguyễn Ngọc Lương', 'admin');

-- DỮ LIỆU DEMO: thông tin, chỉ tiêu, lịch và điểm bên dưới chỉ dùng để test.
-- Có thể import lại: INSERT IGNORE giữ nguyên dữ liệu đã có, không xóa bảng.
SET NAMES utf8;

CREATE TABLE IF NOT EXISTS ky_thi (
    id INT PRIMARY KEY,
    ma_ky_thi VARCHAR(30) NOT NULL UNIQUE,
    ten_ky_thi VARCHAR(200) NOT NULL,
    nam_hoc VARCHAR(9) NOT NULL,
    ngay_thi DATE NOT NULL,
    trang_thai ENUM('nhan_ho_so','khoa_ho_so','dang_thi','cham_thi','hoan_tat') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS dot_tuyen_sinh (
    id INT PRIMARY KEY,
    ky_thi_id INT NOT NULL,
    ten_dot VARCHAR(200) NOT NULL,
    ngay_mo DATE NOT NULL,
    ngay_dong DATE NOT NULL,
    delta DECIMAL(4,2) NOT NULL DEFAULT 1.00,
    trang_thai ENUM('mo','khoa','da_xet','cong_bo') NOT NULL,
    FOREIGN KEY (ky_thi_id) REFERENCES ky_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS truong (
    id INT PRIMARY KEY,
    ma_truong VARCHAR(20) NOT NULL UNIQUE,
    ten_truong VARCHAR(150) NOT NULL,
    cap_hoc ENUM('THCS','THPT') NOT NULL,
    phuong_xa VARCHAR(100) NOT NULL,
    tinh_thanh VARCHAR(100) NOT NULL DEFAULT 'TP. Hồ Chí Minh'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS thi_sinh (
    id INT PRIMARY KEY,
    user_id INT NULL UNIQUE,
    ma_hoc_sinh VARCHAR(30) NOT NULL UNIQUE,
    ho_ten VARCHAR(100) NOT NULL,
    ngay_sinh DATE NOT NULL,
    so_dinh_danh VARCHAR(12) NOT NULL UNIQUE,
    lop VARCHAR(15) NOT NULL,
    truong_thcs_id INT NOT NULL,
    dien_thoai_1 VARCHAR(15),
    dien_thoai_2 VARCHAR(15),
    dien_thoai_3 VARCHAR(15),
    email VARCHAR(150),
    tinh_thanh VARCHAR(100),
    phuong_xa VARCHAR(100),
    dia_chi VARCHAR(200),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (truong_thcs_id) REFERENCES truong(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS ho_so (
    id INT PRIMARY KEY,
    thi_sinh_id INT NOT NULL,
    ky_thi_id INT NOT NULL,
    so_bao_danh VARCHAR(20) NOT NULL,
    diem_uu_tien DECIMAL(4,2) NOT NULL DEFAULT 0,
    trang_thai ENUM('nhap','da_nop','da_duyet','tu_choi','da_khoa') NOT NULL,
    ghi_chu VARCHAR(255),
    UNIQUE KEY uq_ho_so (thi_sinh_id, ky_thi_id),
    UNIQUE KEY uq_sbd (ky_thi_id, so_bao_danh),
    FOREIGN KEY (thi_sinh_id) REFERENCES thi_sinh(id),
    FOREIGN KEY (ky_thi_id) REFERENCES ky_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS nguyen_vong (
    id INT PRIMARY KEY,
    ho_so_id INT NOT NULL,
    dot_id INT NOT NULL,
    truong_id INT NOT NULL,
    thu_tu TINYINT NOT NULL COMMENT 'Ứng dụng kiểm tra giá trị 1 đến 3',
    UNIQUE KEY uq_thu_tu (ho_so_id, dot_id, thu_tu),
    UNIQUE KEY uq_truong_nv (ho_so_id, dot_id, truong_id),
    FOREIGN KEY (ho_so_id) REFERENCES ho_so(id),
    FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
    FOREIGN KEY (truong_id) REFERENCES truong(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS mon_thi (
    id INT PRIMARY KEY,
    ma_mon VARCHAR(15) NOT NULL UNIQUE,
    ten_mon VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS ky_thi_mon (
    ky_thi_id INT NOT NULL,
    mon_id INT NOT NULL,
    he_so DECIMAL(3,1) NOT NULL DEFAULT 1,
    PRIMARY KEY (ky_thi_id, mon_id),
    FOREIGN KEY (ky_thi_id) REFERENCES ky_thi(id),
    FOREIGN KEY (mon_id) REFERENCES mon_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS dia_diem_thi (
    id INT PRIMARY KEY,
    ky_thi_id INT NOT NULL,
    ma_dia_diem VARCHAR(20) NOT NULL UNIQUE,
    ten_dia_diem VARCHAR(150) NOT NULL,
    dia_chi VARCHAR(200) NOT NULL,
    FOREIGN KEY (ky_thi_id) REFERENCES ky_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS phong_thi (
    id INT PRIMARY KEY,
    dia_diem_id INT NOT NULL,
    ten_phong VARCHAR(30) NOT NULL,
    suc_chua INT NOT NULL DEFAULT 30,
    UNIQUE KEY uq_phong (dia_diem_id, ten_phong),
    FOREIGN KEY (dia_diem_id) REFERENCES dia_diem_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS phan_phong (
    ho_so_id INT NOT NULL,
    phong_id INT NOT NULL,
    so_ghe INT NOT NULL,
    PRIMARY KEY (ho_so_id),
    UNIQUE KEY uq_ghe (phong_id, so_ghe),
    FOREIGN KEY (ho_so_id) REFERENCES ho_so(id),
    FOREIGN KEY (phong_id) REFERENCES phong_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS tui_bai_thi (
    id INT PRIMARY KEY,
    ma_tui VARCHAR(30) NOT NULL UNIQUE,
    phong_id INT NOT NULL,
    mon_id INT NOT NULL,
    trang_thai ENUM('chua_cap','da_cap','da_huy','dang_cham','da_cham') NOT NULL,
    UNIQUE KEY uq_tui_mon (phong_id, mon_id),
    FOREIGN KEY (phong_id) REFERENCES phong_thi(id),
    FOREIGN KEY (mon_id) REFERENCES mon_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS bai_thi (
    id INT PRIMARY KEY,
    ma_bai_thi VARCHAR(30) NOT NULL UNIQUE,
    ho_so_id INT NOT NULL,
    mon_id INT NOT NULL,
    tui_id INT NOT NULL,
    so_phach VARCHAR(30) NULL UNIQUE,
    trang_thai_phach ENUM('chua_cap','da_cap','da_huy') NOT NULL,
    vang_thi TINYINT NOT NULL DEFAULT 0,
    UNIQUE KEY uq_bai_mon (ho_so_id, mon_id),
    FOREIGN KEY (ho_so_id) REFERENCES ho_so(id),
    FOREIGN KEY (mon_id) REFERENCES mon_thi(id),
    FOREIGN KEY (tui_id) REFERENCES tui_bai_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS nhat_ky_phach (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bai_thi_id INT NOT NULL,
    thao_tac ENUM('cap','huy') NOT NULL,
    so_phach VARCHAR(30) NOT NULL,
    ly_do VARCHAR(255),
    nguoi_thuc_hien INT NOT NULL,
    thoi_gian DATETIME NOT NULL,
    FOREIGN KEY (bai_thi_id) REFERENCES bai_thi(id),
    FOREIGN KEY (nguoi_thuc_hien) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS diem_thi (
    bai_thi_id INT PRIMARY KEY,
    diem DECIMAL(4,2) NULL COMMENT '0 đến 10; NULL khi chưa có điểm hoặc vắng',
    nguoi_nhap INT NOT NULL,
    nguon ENUM('thu_cong','excel','phuc_khao') NOT NULL,
    ghi_chu VARCHAR(255),
    cap_nhat_luc DATETIME NOT NULL,
    FOREIGN KEY (bai_thi_id) REFERENCES bai_thi(id),
    FOREIGN KEY (nguoi_nhap) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS chi_tieu (
    dot_id INT NOT NULL,
    truong_id INT NOT NULL,
    so_luong INT NOT NULL,
    diem_chuan_nv1 DECIMAL(5,2) NULL,
    diem_chuan_nv2 DECIMAL(5,2) NULL,
    diem_chuan_nv3 DECIMAL(5,2) NULL,
    PRIMARY KEY (dot_id, truong_id),
    FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
    FOREIGN KEY (truong_id) REFERENCES truong(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS ket_qua_xet_tuyen (
    ho_so_id INT NOT NULL,
    dot_id INT NOT NULL,
    diem_xet_tuyen DECIMAL(5,2) NULL,
    truong_trung_tuyen_id INT NULL,
    thu_tu_trung_tuyen TINYINT NULL,
    trang_thai ENUM('cho_xet','trung_tuyen','khong_trung_tuyen','khong_du_dieu_kien') NOT NULL,
    da_cong_bo TINYINT NOT NULL DEFAULT 0,
    ghi_chu VARCHAR(255),
    PRIMARY KEY (ho_so_id, dot_id),
    FOREIGN KEY (ho_so_id) REFERENCES ho_so(id),
    FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
    FOREIGN KEY (truong_trung_tuyen_id) REFERENCES truong(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS hoi_dong (
    id INT PRIMARY KEY,
    ky_thi_id INT NOT NULL,
    ten_hoi_dong VARCHAR(150) NOT NULL,
    loai ENUM('tuyen_sinh','coi_thi','cham_thi') NOT NULL,
    FOREIGN KEY (ky_thi_id) REFERENCES ky_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS phan_cong (
    hoi_dong_id INT NOT NULL,
    user_id INT NOT NULL,
    nhiem_vu VARCHAR(150) NOT NULL,
    PRIMARY KEY (hoi_dong_id, user_id),
    FOREIGN KEY (hoi_dong_id) REFERENCES hoi_dong(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS thong_bao (
    id INT PRIMARY KEY,
    tieu_de VARCHAR(255) NOT NULL,
    noi_dung TEXT NOT NULL,
    loai ENUM('tin_tuc','van_ban','huong_dan') NOT NULL,
    ngay_dang DATE NOT NULL,
    nguoi_dang INT NOT NULL,
    FOREIGN KEY (nguoi_dang) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Nâng cấp index cũ: cho phép cấp/hủy/cấp lại trong cùng một giây.
SET @has_old_index = (SELECT COUNT(*) FROM information_schema.STATISTICS
 WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='nhat_ky_phach' AND INDEX_NAME='uq_su_kien');
SET @upgrade_sql = IF(@has_old_index>0,
 'ALTER TABLE nhat_ky_phach ADD INDEX idx_journal_bai (bai_thi_id), DROP INDEX uq_su_kien',
 'SELECT 1');
PREPARE upgrade_stmt FROM @upgrade_sql;
EXECUTE upgrade_stmt;
DEALLOCATE PREPARE upgrade_stmt;

START TRANSACTION;
INSERT IGNORE INTO ky_thi VALUES
(1,'TS10-2026','Kỳ thi tuyển sinh lớp 10 THPT năm học 2026-2027','2026-2027','2026-06-05','cham_thi'),
(2,'CHUYEN-2026','Kỳ thi tuyển sinh hệ chuyên năm học 2026-2027','2026-2027','2026-06-06','nhan_ho_so');
INSERT IGNORE INTO dot_tuyen_sinh VALUES
(1,1,'Tuyển sinh lớp 10 THPT Đợt 1 - 2026','2026-10-01','2026-12-31',1,'mo'),
(2,2,'Tuyển sinh hệ chuyên - 2026','2026-04-01','2026-05-15',1,'mo');
INSERT IGNORE INTO truong (id,ma_truong,ten_truong,cap_hoc,phuong_xa,tinh_thanh) VALUES
(1,'THCS001','THCS Nguyễn Du','THCS','Phường Bến Nghé','TP. Hồ Chí Minh'),
(2,'THCS002','THCS Trần Văn Ơn','THCS','Phường Đa Kao','TP. Hồ Chí Minh'),
(3,'TH01','THPT Nguyễn Thượng Hiền','THPT','Phường Tân Sơn Hòa','TP. Hồ Chí Minh'),
(4,'TH02','THPT Gia Định','THPT','Phường Bình Thạnh','TP. Hồ Chí Minh'),
(5,'TH03','THPT Bùi Thị Xuân','THPT','Phường Bến Thành','TP. Hồ Chí Minh'),
(6,'TH04','THPT Nguyễn Thị Minh Khai','THPT','Phường Võ Thị Sáu','TP. Hồ Chí Minh'),
(7,'TH05','THPT Marie Curie','THPT','Phường Xuân Hòa','TP. Hồ Chí Minh'),
(8,'TH06','THPT Lê Quý Đôn','THPT','Phường Xuân Hòa','TP. Hồ Chí Minh');
INSERT IGNORE INTO thi_sinh VALUES
(1,(SELECT id FROM users WHERE username='thuytrang'),'HS000123','Nguyễn Thùy Trang','2011-01-01','000000000001','9A1',1,'0900000001',NULL,NULL,'thuytrang@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','01 Đường Demo'),
(2,NULL,'HS000124','Nguyễn Văn An','2011-02-10','000000000002','9A1',1,'0900000002',NULL,NULL,'an@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','02 Đường Demo'),
(3,NULL,'HS000125','Trần Ngọc Bình','2011-03-12','000000000003','9A2',1,'0900000003',NULL,NULL,'binh@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','03 Đường Demo'),
(4,NULL,'HS000126','Lê Minh Châu','2011-04-15','000000000004','9B1',2,'0900000004',NULL,NULL,'chau@example.test','TP. Hồ Chí Minh','Phường Đa Kao','04 Đường Demo'),
(5,NULL,'HS000127','Phạm Hoàng Duy','2011-05-20','000000000005','9B1',2,'0900000005',NULL,NULL,'duy@example.test','TP. Hồ Chí Minh','Phường Đa Kao','05 Đường Demo'),
(6,NULL,'HS000128','Võ Thanh Hà','2011-06-25','000000000006','9B2',2,NULL,NULL,NULL,NULL,'TP. Hồ Chí Minh','Phường Đa Kao',NULL);
INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu) VALUES
(1,1,1,'300001',0,'da_duyet','Đủ điểm, trúng tuyển NV1'),
(2,2,1,'300002',0,'da_duyet','Đủ điểm, trúng tuyển NV2'),
(3,3,1,'300003',0,'da_duyet','Có điểm 0, không đủ điều kiện'),
(4,4,1,'300004',0,'da_duyet','Vắng thi Ngoại ngữ'),
(5,5,1,'300005',0.5,'da_nop','Chưa nhập điểm, chờ xét'),
(6,6,1,'300006',0,'nhap','Chưa đăng ký nguyện vọng, thiếu liên hệ');
INSERT IGNORE INTO nguyen_vong VALUES
(1,1,1,6,1),(2,1,1,5,2),(3,1,1,7,3),
(4,2,1,3,1),(5,2,1,7,2),(6,2,1,8,3),
(7,3,1,5,1),(8,3,1,7,2),(9,3,1,8,3),
(10,4,1,4,1),(11,4,1,5,2),(12,4,1,7,3),
(13,5,1,6,1),(14,5,1,7,2),(15,5,1,8,3);
INSERT IGNORE INTO mon_thi VALUES (1,'TOAN','Toán'),(2,'VAN','Ngữ Văn'),(3,'ANH','Ngoại Ngữ');
INSERT IGNORE INTO ky_thi_mon VALUES (1,1,1),(1,2,1),(1,3,1),(2,1,1),(2,2,1),(2,3,1);
INSERT IGNORE INTO dia_diem_thi VALUES
(1,1,'DD01','Điểm thi THPT Bùi Thị Xuân','Địa chỉ demo 01'),
(2,1,'DD02','Điểm thi THPT Marie Curie','Địa chỉ demo 02');
INSERT IGNORE INTO phong_thi VALUES (1,1,'P001',30),(2,1,'P002',30),(3,2,'P001',30);
INSERT IGNORE INTO phan_phong VALUES (1,1,1),(2,1,2),(3,1,3),(4,1,4),(5,2,1);
INSERT IGNORE INTO tui_bai_thi VALUES
(1,'TUI-TOAN-01',1,1,'da_cham'),(2,'TUI-VAN-01',1,2,'da_cham'),
(3,'TUI-ANH-03',1,3,'da_cham'),(4,'TUI-TOAN-02',2,1,'chua_cap'),
(5,'TUI-VAN-02',2,2,'da_cap'),(6,'TUI-ANH-02',2,3,'da_huy');
INSERT IGNORE INTO bai_thi VALUES
(1,'BT-300001-TOAN',1,1,1,'0101','da_cap',0),
(2,'BT-300001-VAN',1,2,2,'0184','da_cap',0),
(3,'BT-300001-ANH',1,3,3,'0316','da_cap',0),
(4,'BT-300002-TOAN',2,1,1,'0183','da_cap',0),
(5,'BT-300002-VAN',2,2,2,'0191','da_cap',0),
(6,'BT-300002-ANH',2,3,3,'0386','da_cap',0),
(7,'BT-300003-TOAN',3,1,1,'0173','da_cap',0),
(8,'BT-300003-VAN',3,2,2,'0124','da_cap',0),
(9,'BT-300003-ANH',3,3,3,'0309','da_cap',0),
(10,'BT-300004-TOAN',4,1,1,'0156','da_cap',0),
(11,'BT-300004-VAN',4,2,2,'0146','da_cap',0),
(12,'BT-300004-ANH',4,3,3,NULL,'chua_cap',1),
(13,'BT-300005-TOAN',5,1,4,NULL,'chua_cap',0),
(14,'BT-300005-VAN',5,2,5,'0242','da_cap',0),
(15,'BT-300005-ANH',5,3,6,NULL,'da_huy',0);
-- Đổi mã cũ sang 2 chữ số từ mã túi + 2 chữ số ngẫu nhiên.
UPDATE bai_thi SET so_phach='0101' WHERE so_phach='P260001';
UPDATE nhat_ky_phach SET so_phach='0101' WHERE so_phach='P260001';
UPDATE bai_thi SET so_phach='0184' WHERE so_phach='P260002';
UPDATE nhat_ky_phach SET so_phach='0184' WHERE so_phach='P260002';
UPDATE bai_thi SET so_phach='0316' WHERE so_phach='P260003';
UPDATE nhat_ky_phach SET so_phach='0316' WHERE so_phach='P260003';
UPDATE bai_thi SET so_phach='0183' WHERE so_phach='P260004';
UPDATE nhat_ky_phach SET so_phach='0183' WHERE so_phach='P260004';
UPDATE bai_thi SET so_phach='0191' WHERE so_phach='P260005';
UPDATE nhat_ky_phach SET so_phach='0191' WHERE so_phach='P260005';
UPDATE bai_thi SET so_phach='0386' WHERE so_phach='P260006';
UPDATE nhat_ky_phach SET so_phach='0386' WHERE so_phach='P260006';
UPDATE bai_thi SET so_phach='0173' WHERE so_phach='P260007';
UPDATE nhat_ky_phach SET so_phach='0173' WHERE so_phach='P260007';
UPDATE bai_thi SET so_phach='0124' WHERE so_phach='P260008';
UPDATE nhat_ky_phach SET so_phach='0124' WHERE so_phach='P260008';
UPDATE bai_thi SET so_phach='0309' WHERE so_phach='P260009';
UPDATE nhat_ky_phach SET so_phach='0309' WHERE so_phach='P260009';
UPDATE bai_thi SET so_phach='0156' WHERE so_phach='P260010';
UPDATE nhat_ky_phach SET so_phach='0156' WHERE so_phach='P260010';
UPDATE bai_thi SET so_phach='0146' WHERE so_phach='P260011';
UPDATE nhat_ky_phach SET so_phach='0146' WHERE so_phach='P260011';
UPDATE bai_thi SET so_phach='0354' WHERE so_phach='P260012';
UPDATE nhat_ky_phach SET so_phach='0354' WHERE so_phach='P260012';
UPDATE bai_thi SET so_phach='0227' WHERE so_phach='P260013';
UPDATE nhat_ky_phach SET so_phach='0227' WHERE so_phach='P260013';
UPDATE bai_thi SET so_phach='0242' WHERE so_phach='P260014';
UPDATE nhat_ky_phach SET so_phach='0242' WHERE so_phach='P260014';
UPDATE bai_thi SET so_phach='0256' WHERE so_phach='P260015';
UPDATE nhat_ky_phach SET so_phach='0256' WHERE so_phach='P260015';
UPDATE bai_thi SET so_phach='0105' WHERE so_phach='P260016';
UPDATE nhat_ky_phach SET so_phach='0105' WHERE so_phach='P260016';
UPDATE bai_thi SET so_phach='0127' WHERE so_phach='P260017';
UPDATE nhat_ky_phach SET so_phach='0127' WHERE so_phach='P260017';
UPDATE bai_thi SET so_phach='0109' WHERE so_phach='P260018';
UPDATE nhat_ky_phach SET so_phach='0109' WHERE so_phach='P260018';
UPDATE bai_thi SET so_phach='0171' WHERE so_phach='P260019';
UPDATE nhat_ky_phach SET so_phach='0171' WHERE so_phach='P260019';
UPDATE bai_thi SET so_phach='0153' WHERE so_phach='P260020';
UPDATE nhat_ky_phach SET so_phach='0153' WHERE so_phach='P260020';
UPDATE bai_thi SET so_phach='0178' WHERE so_phach='P260021';
UPDATE nhat_ky_phach SET so_phach='0178' WHERE so_phach='P260021';
UPDATE bai_thi SET so_phach='0106' WHERE so_phach='P260022';
UPDATE nhat_ky_phach SET so_phach='0106' WHERE so_phach='P260022';
UPDATE bai_thi SET so_phach='0149' WHERE so_phach='P260023';
UPDATE nhat_ky_phach SET so_phach='0149' WHERE so_phach='P260023';
UPDATE bai_thi SET so_phach='0175' WHERE so_phach='P260024';
UPDATE nhat_ky_phach SET so_phach='0175' WHERE so_phach='P260024';
UPDATE bai_thi SET so_phach='0139' WHERE so_phach='P260025';
UPDATE nhat_ky_phach SET so_phach='0139' WHERE so_phach='P260025';
UPDATE bai_thi SET so_phach='0128' WHERE so_phach='P260026';
UPDATE nhat_ky_phach SET so_phach='0128' WHERE so_phach='P260026';
UPDATE bai_thi SET so_phach='0148' WHERE so_phach='P260027';
UPDATE nhat_ky_phach SET so_phach='0148' WHERE so_phach='P260027';
UPDATE bai_thi SET so_phach='0100' WHERE so_phach='P260028';
UPDATE nhat_ky_phach SET so_phach='0100' WHERE so_phach='P260028';
UPDATE bai_thi SET so_phach='0113' WHERE so_phach='P260029';
UPDATE nhat_ky_phach SET so_phach='0113' WHERE so_phach='P260029';
UPDATE bai_thi SET so_phach='0134' WHERE so_phach='P260030';
UPDATE nhat_ky_phach SET so_phach='0134' WHERE so_phach='P260030';
UPDATE bai_thi SET so_phach='0267' WHERE so_phach='P260031';
UPDATE nhat_ky_phach SET so_phach='0267' WHERE so_phach='P260031';
UPDATE bai_thi SET so_phach='0251' WHERE so_phach='P260032';
UPDATE nhat_ky_phach SET so_phach='0251' WHERE so_phach='P260032';
UPDATE bai_thi SET so_phach='0241' WHERE so_phach='P260033';
UPDATE nhat_ky_phach SET so_phach='0241' WHERE so_phach='P260033';
UPDATE bai_thi SET so_phach='0247' WHERE so_phach='P260034';
UPDATE nhat_ky_phach SET so_phach='0247' WHERE so_phach='P260034';
UPDATE bai_thi SET so_phach='0224' WHERE so_phach='P260035';
UPDATE nhat_ky_phach SET so_phach='0224' WHERE so_phach='P260035';
UPDATE bai_thi SET so_phach='0270' WHERE so_phach='P260036';
UPDATE nhat_ky_phach SET so_phach='0270' WHERE so_phach='P260036';
UPDATE bai_thi SET so_phach='0218' WHERE so_phach='P260037';
UPDATE nhat_ky_phach SET so_phach='0218' WHERE so_phach='P260037';
UPDATE bai_thi SET so_phach='0275' WHERE so_phach='P260038';
UPDATE nhat_ky_phach SET so_phach='0275' WHERE so_phach='P260038';
UPDATE bai_thi SET so_phach='0243' WHERE so_phach='P260039';
UPDATE nhat_ky_phach SET so_phach='0243' WHERE so_phach='P260039';
UPDATE bai_thi SET so_phach='0280' WHERE so_phach='P260040';
UPDATE nhat_ky_phach SET so_phach='0280' WHERE so_phach='P260040';
UPDATE bai_thi SET so_phach='0295' WHERE so_phach='P260041';
UPDATE nhat_ky_phach SET so_phach='0295' WHERE so_phach='P260041';
UPDATE bai_thi SET so_phach='0205' WHERE so_phach='P260042';
UPDATE nhat_ky_phach SET so_phach='0205' WHERE so_phach='P260042';
UPDATE bai_thi SET so_phach='0289' WHERE so_phach='P260043';
UPDATE nhat_ky_phach SET so_phach='0289' WHERE so_phach='P260043';
UPDATE bai_thi SET so_phach='0223' WHERE so_phach='P260044';
UPDATE nhat_ky_phach SET so_phach='0223' WHERE so_phach='P260044';
UPDATE bai_thi SET so_phach='0292' WHERE so_phach='P260045';
UPDATE nhat_ky_phach SET so_phach='0292' WHERE so_phach='P260045';
UPDATE bai_thi SET so_phach='0105' WHERE so_phach='PH26-TOAN-01-001';
UPDATE nhat_ky_phach SET so_phach='0105' WHERE so_phach='PH26-TOAN-01-001';
UPDATE bai_thi SET so_phach='0127' WHERE so_phach='PH26-TOAN-01-002';
UPDATE nhat_ky_phach SET so_phach='0127' WHERE so_phach='PH26-TOAN-01-002';
UPDATE bai_thi SET so_phach='0109' WHERE so_phach='PH26-TOAN-01-003';
UPDATE nhat_ky_phach SET so_phach='0109' WHERE so_phach='PH26-TOAN-01-003';
UPDATE bai_thi SET so_phach='0171' WHERE so_phach='PH26-TOAN-01-004';
UPDATE nhat_ky_phach SET so_phach='0171' WHERE so_phach='PH26-TOAN-01-004';
UPDATE bai_thi SET so_phach='0153' WHERE so_phach='PH26-TOAN-01-005';
UPDATE nhat_ky_phach SET so_phach='0153' WHERE so_phach='PH26-TOAN-01-005';
UPDATE bai_thi SET so_phach='0178' WHERE so_phach='PH26-VAN-01-001';
UPDATE nhat_ky_phach SET so_phach='0178' WHERE so_phach='PH26-VAN-01-001';
UPDATE bai_thi SET so_phach='0106' WHERE so_phach='PH26-VAN-01-002';
UPDATE nhat_ky_phach SET so_phach='0106' WHERE so_phach='PH26-VAN-01-002';
UPDATE bai_thi SET so_phach='0149' WHERE so_phach='PH26-VAN-01-003';
UPDATE nhat_ky_phach SET so_phach='0149' WHERE so_phach='PH26-VAN-01-003';
UPDATE bai_thi SET so_phach='0175' WHERE so_phach='PH26-VAN-01-004';
UPDATE nhat_ky_phach SET so_phach='0175' WHERE so_phach='PH26-VAN-01-004';
UPDATE bai_thi SET so_phach='0139' WHERE so_phach='PH26-VAN-01-005';
UPDATE nhat_ky_phach SET so_phach='0139' WHERE so_phach='PH26-VAN-01-005';
UPDATE bai_thi SET so_phach='0128' WHERE so_phach='PH26-ANH-01-001';
UPDATE nhat_ky_phach SET so_phach='0128' WHERE so_phach='PH26-ANH-01-001';
UPDATE bai_thi SET so_phach='0148' WHERE so_phach='PH26-ANH-01-002';
UPDATE nhat_ky_phach SET so_phach='0148' WHERE so_phach='PH26-ANH-01-002';
UPDATE bai_thi SET so_phach='0100' WHERE so_phach='PH26-ANH-01-003';
UPDATE nhat_ky_phach SET so_phach='0100' WHERE so_phach='PH26-ANH-01-003';
UPDATE bai_thi SET so_phach='0113' WHERE so_phach='PH26-ANH-01-004';
UPDATE nhat_ky_phach SET so_phach='0113' WHERE so_phach='PH26-ANH-01-004';
UPDATE bai_thi SET so_phach='0134' WHERE so_phach='PH26-ANH-01-005';
UPDATE nhat_ky_phach SET so_phach='0134' WHERE so_phach='PH26-ANH-01-005';
UPDATE bai_thi SET so_phach='0267' WHERE so_phach='PH26-TOAN-02-001';
UPDATE nhat_ky_phach SET so_phach='0267' WHERE so_phach='PH26-TOAN-02-001';
UPDATE bai_thi SET so_phach='0251' WHERE so_phach='PH26-TOAN-02-002';
UPDATE nhat_ky_phach SET so_phach='0251' WHERE so_phach='PH26-TOAN-02-002';
UPDATE bai_thi SET so_phach='0241' WHERE so_phach='PH26-TOAN-02-003';
UPDATE nhat_ky_phach SET so_phach='0241' WHERE so_phach='PH26-TOAN-02-003';
UPDATE bai_thi SET so_phach='0247' WHERE so_phach='PH26-TOAN-02-004';
UPDATE nhat_ky_phach SET so_phach='0247' WHERE so_phach='PH26-TOAN-02-004';
UPDATE bai_thi SET so_phach='0224' WHERE so_phach='PH26-TOAN-02-005';
UPDATE nhat_ky_phach SET so_phach='0224' WHERE so_phach='PH26-TOAN-02-005';
UPDATE bai_thi SET so_phach='0270' WHERE so_phach='PH26-VAN-02-001';
UPDATE nhat_ky_phach SET so_phach='0270' WHERE so_phach='PH26-VAN-02-001';
UPDATE bai_thi SET so_phach='0218' WHERE so_phach='PH26-VAN-02-002';
UPDATE nhat_ky_phach SET so_phach='0218' WHERE so_phach='PH26-VAN-02-002';
UPDATE bai_thi SET so_phach='0275' WHERE so_phach='PH26-VAN-02-003';
UPDATE nhat_ky_phach SET so_phach='0275' WHERE so_phach='PH26-VAN-02-003';
UPDATE bai_thi SET so_phach='0243' WHERE so_phach='PH26-VAN-02-004';
UPDATE nhat_ky_phach SET so_phach='0243' WHERE so_phach='PH26-VAN-02-004';
UPDATE bai_thi SET so_phach='0280' WHERE so_phach='PH26-VAN-02-005';
UPDATE nhat_ky_phach SET so_phach='0280' WHERE so_phach='PH26-VAN-02-005';
UPDATE bai_thi SET so_phach='0295' WHERE so_phach='PH26-ANH-02-001';
UPDATE nhat_ky_phach SET so_phach='0295' WHERE so_phach='PH26-ANH-02-001';
UPDATE bai_thi SET so_phach='0205' WHERE so_phach='PH26-ANH-02-002';
UPDATE nhat_ky_phach SET so_phach='0205' WHERE so_phach='PH26-ANH-02-002';
UPDATE bai_thi SET so_phach='0289' WHERE so_phach='PH26-ANH-02-003';
UPDATE nhat_ky_phach SET so_phach='0289' WHERE so_phach='PH26-ANH-02-003';
UPDATE bai_thi SET so_phach='0223' WHERE so_phach='PH26-ANH-02-004';
UPDATE nhat_ky_phach SET so_phach='0223' WHERE so_phach='PH26-ANH-02-004';
UPDATE bai_thi SET so_phach='0292' WHERE so_phach='PH26-ANH-02-005';
UPDATE nhat_ky_phach SET so_phach='0292' WHERE so_phach='PH26-ANH-02-005';

INSERT IGNORE INTO nhat_ky_phach (bai_thi_id,thao_tac,so_phach,ly_do,nguoi_thuc_hien,thoi_gian)
SELECT b.id,'cap',b.so_phach,'Cấp phách mẫu',
    (SELECT id FROM users WHERE username='ngocluong'),'2026-06-06 08:00:00'
FROM bai_thi b WHERE b.id BETWEEN 1 AND 14 AND b.so_phach REGEXP '^[0-9]{4}$'
AND NOT EXISTS (SELECT 1 FROM nhat_ky_phach n WHERE n.bai_thi_id=b.id AND n.thao_tac='cap' AND n.so_phach=b.so_phach);
INSERT IGNORE INTO nhat_ky_phach (bai_thi_id,thao_tac,so_phach,ly_do,nguoi_thuc_hien,thoi_gian)
SELECT 15,'cap','0256','Cấp phách mẫu',(SELECT id FROM users WHERE username='ngocluong'),'2026-06-06 08:00:00'
FROM bai_thi b WHERE b.id=15 AND NOT EXISTS (SELECT 1 FROM nhat_ky_phach n WHERE n.bai_thi_id=15 AND n.thao_tac='cap' AND n.so_phach='0256');
INSERT IGNORE INTO nhat_ky_phach (bai_thi_id,thao_tac,so_phach,ly_do,nguoi_thuc_hien,thoi_gian)
SELECT 15,'huy','0256','Sai thông tin túi, hủy để cấp lại',(SELECT id FROM users WHERE username='ngocluong'),'2026-06-06 09:00:00'
FROM bai_thi b WHERE b.id=15 AND NOT EXISTS (SELECT 1 FROM nhat_ky_phach n WHERE n.bai_thi_id=15 AND n.thao_tac='huy' AND n.so_phach='0256');
INSERT IGNORE INTO diem_thi (bai_thi_id,diem,nguoi_nhap,nguon,ghi_chu,cap_nhat_luc)
SELECT id,
    CASE id WHEN 1 THEN 8.5 WHEN 2 THEN 8 WHEN 3 THEN 9
    WHEN 4 THEN 7 WHEN 5 THEN 7.5 WHEN 6 THEN 8
    WHEN 7 THEN 0 WHEN 8 THEN 6 WHEN 9 THEN 7
    WHEN 10 THEN 8 WHEN 11 THEN 7.5 ELSE NULL END,
    (SELECT id FROM users WHERE username='myloan'),'thu_cong',
    CASE WHEN vang_thi=1 THEN 'Vắng thi, không quy đổi NULL thành điểm 0' ELSE 'Điểm demo' END,
    '2026-06-10 10:00:00'
FROM bai_thi WHERE id BETWEEN 1 AND 12;
INSERT IGNORE INTO chi_tieu VALUES
(1,3,675,24,25,26),(1,4,750,23,24,25),(1,5,800,23,24,25),
(1,6,600,24,25,26),(1,7,500,21,22,23),(1,8,450,20,21,22);
INSERT IGNORE INTO ket_qua_xet_tuyen VALUES
(1,1,25.5,6,1,'trung_tuyen',0,'Kết quả mô phỏng NV1'),
(2,1,22.5,7,2,'trung_tuyen',0,'Không đạt NV1, đạt NV2'),
(3,1,13,NULL,NULL,'khong_du_dieu_kien',0,'Điểm Toán bằng 0'),
(4,1,NULL,NULL,NULL,'khong_du_dieu_kien',0,'Vắng thi Ngoại ngữ'),
(5,1,NULL,NULL,NULL,'cho_xet',0,'Chưa có đủ điểm');
INSERT IGNORE INTO hoi_dong VALUES
(1,1,'Hội đồng tuyển sinh lớp 10 - Demo','tuyen_sinh'),
(2,1,'Hội đồng chấm thi lớp 10 - Demo','cham_thi');
INSERT IGNORE INTO phan_cong VALUES
(1,(SELECT id FROM users WHERE username='myloan'),'Quản lý hồ sơ, nhập điểm và xét tuyển'),
(2,(SELECT id FROM users WHERE username='hieunghia'),'Thư ký hội đồng chấm thi'),
(2,(SELECT id FROM users WHERE username='ngocluong'),'Quản lý cấp và hủy phách');
INSERT IGNORE INTO thong_bao VALUES
(1,'Thông báo tuyển sinh lớp 10 năm học 2026-2027','Nội dung demo phục vụ kiểm thử cổng thông tin.','tin_tuc','2026-04-01',(SELECT id FROM users WHERE username='myloan')),
(2,'Hướng dẫn đăng ký nguyện vọng','Chọn tối đa 3 trường khác nhau, sắp xếp ưu tiên từ 1 đến 3.','huong_dan','2026-04-02',(SELECT id FROM users WHERE username='myloan')),
(3,'Kế hoạch phân bổ chỉ tiêu tuyển sinh','Dữ liệu chỉ tiêu trong database chỉ dùng thử nghiệm.','van_ban','2026-04-03',(SELECT id FROM users WHERE username='myloan')),
(4,'Quy chế phúc khảo bài thi','Thông báo demo, không phải văn bản chính thức.','van_ban','2026-06-11',(SELECT id FROM users WHERE username='myloan'));
-- Demo nhập điểm: 10 thí sinh, 6 túi, 30 bài có sẵn phách, chưa có điểm.
-- Import lại không xóa hay ghi đè điểm đã nhập.

INSERT IGNORE INTO thi_sinh (id,user_id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id,dien_thoai_1,email,tinh_thanh,phuong_xa,dia_chi) VALUES
(1001,NULL,'HSDEMO1001','Nguyễn Minh Anh','2011-01-10','000000001001','9C1',1,'0900010001','nhapdiem1@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm'),
(1002,NULL,'HSDEMO1002','Trần Gia Bảo','2011-01-11','000000001002','9C1',1,'0900010002','nhapdiem2@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm'),
(1003,NULL,'HSDEMO1003','Lê Hoàng Chi','2011-01-12','000000001003','9C1',1,'0900010003','nhapdiem3@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm'),
(1004,NULL,'HSDEMO1004','Phạm Quốc Đạt','2011-01-13','000000001004','9C1',1,'0900010004','nhapdiem4@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm'),
(1005,NULL,'HSDEMO1005','Võ Ngọc Diệp','2011-01-14','000000001005','9C1',1,'0900010005','nhapdiem5@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm'),
(1006,NULL,'HSDEMO1006','Đặng Minh Đức','2011-01-15','000000001006','9C2',1,'0900010006','nhapdiem6@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm'),
(1007,NULL,'HSDEMO1007','Bùi Thanh Giang','2011-01-16','000000001007','9C2',1,'0900010007','nhapdiem7@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm'),
(1008,NULL,'HSDEMO1008','Đỗ Khánh Hà','2011-01-17','000000001008','9C2',1,'0900010008','nhapdiem8@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm'),
(1009,NULL,'HSDEMO1009','Hồ Trung Hiếu','2011-01-18','000000001009','9C2',1,'0900010009','nhapdiem9@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm'),
(1010,NULL,'HSDEMO1010','Mai Quỳnh Hoa','2011-01-19','000000001010','9C2',1,'0900010010','nhapdiem10@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo nhập điểm');

INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu) VALUES
(1001,1001,1,'310001',0,'da_duyet','Demo nhập điểm theo phách'),
(1002,1002,1,'310002',0,'da_duyet','Demo nhập điểm theo phách'),
(1003,1003,1,'310003',0,'da_duyet','Demo nhập điểm theo phách'),
(1004,1004,1,'310004',0,'da_duyet','Demo nhập điểm theo phách'),
(1005,1005,1,'310005',0,'da_duyet','Demo nhập điểm theo phách'),
(1006,1006,1,'310006',0,'da_duyet','Demo nhập điểm theo phách'),
(1007,1007,1,'310007',0,'da_duyet','Demo nhập điểm theo phách'),
(1008,1008,1,'310008',0,'da_duyet','Demo nhập điểm theo phách'),
(1009,1009,1,'310009',0,'da_duyet','Demo nhập điểm theo phách'),
(1010,1010,1,'310010',0,'da_duyet','Demo nhập điểm theo phách');

INSERT IGNORE INTO phong_thi (id,dia_diem_id,ten_phong,suc_chua) VALUES
(1001,2,'DEMO-P01',30),
(1002,2,'DEMO-P02',30);

INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES
(1001,1001,1),
(1002,1001,2),
(1003,1001,3),
(1004,1001,4),
(1005,1001,5),
(1006,1002,1),
(1007,1002,2),
(1008,1002,3),
(1009,1002,4),
(1010,1002,5);

INSERT IGNORE INTO tui_bai_thi (id,ma_tui,phong_id,mon_id,trang_thai) VALUES
(1001,'TUI-DEMO-TOAN-01',1001,1,'da_cap'),
(1002,'TUI-DEMO-VAN-01',1001,2,'da_cap'),
(1003,'TUI-DEMO-ANH-01',1001,3,'da_cap'),
(1004,'TUI-DEMO-TOAN-02',1002,1,'da_cap'),
(1005,'TUI-DEMO-VAN-02',1002,2,'da_cap'),
(1006,'TUI-DEMO-ANH-02',1002,3,'da_cap');

INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES
(10001,'BT-DEMO-310001-TOAN',1001,1,1001,'0105','da_cap',0),
(10002,'BT-DEMO-310002-TOAN',1002,1,1001,'0127','da_cap',0),
(10003,'BT-DEMO-310003-TOAN',1003,1,1001,'0109','da_cap',0),
(10004,'BT-DEMO-310004-TOAN',1004,1,1001,'0171','da_cap',0),
(10005,'BT-DEMO-310005-TOAN',1005,1,1001,'0153','da_cap',0),
(10006,'BT-DEMO-310001-VAN',1001,2,1002,'0178','da_cap',0),
(10007,'BT-DEMO-310002-VAN',1002,2,1002,'0106','da_cap',0),
(10008,'BT-DEMO-310003-VAN',1003,2,1002,'0149','da_cap',0),
(10009,'BT-DEMO-310004-VAN',1004,2,1002,'0175','da_cap',0),
(10010,'BT-DEMO-310005-VAN',1005,2,1002,'0139','da_cap',0),
(10011,'BT-DEMO-310001-ANH',1001,3,1003,'0128','da_cap',0),
(10012,'BT-DEMO-310002-ANH',1002,3,1003,'0148','da_cap',0),
(10013,'BT-DEMO-310003-ANH',1003,3,1003,'0100','da_cap',0),
(10014,'BT-DEMO-310004-ANH',1004,3,1003,'0113','da_cap',0),
(10015,'BT-DEMO-310005-ANH',1005,3,1003,'0134','da_cap',0),
(10016,'BT-DEMO-310006-TOAN',1006,1,1004,'0267','da_cap',0),
(10017,'BT-DEMO-310007-TOAN',1007,1,1004,'0251','da_cap',0),
(10018,'BT-DEMO-310008-TOAN',1008,1,1004,'0241','da_cap',0),
(10019,'BT-DEMO-310009-TOAN',1009,1,1004,'0247','da_cap',0),
(10020,'BT-DEMO-310010-TOAN',1010,1,1004,'0224','da_cap',0),
(10021,'BT-DEMO-310006-VAN',1006,2,1005,'0270','da_cap',0),
(10022,'BT-DEMO-310007-VAN',1007,2,1005,'0218','da_cap',0),
(10023,'BT-DEMO-310008-VAN',1008,2,1005,'0275','da_cap',0),
(10024,'BT-DEMO-310009-VAN',1009,2,1005,'0243','da_cap',0),
(10025,'BT-DEMO-310010-VAN',1010,2,1005,'0280','da_cap',0),
(10026,'BT-DEMO-310006-ANH',1006,3,1006,'0295','da_cap',0),
(10027,'BT-DEMO-310007-ANH',1007,3,1006,'0205','da_cap',0),
(10028,'BT-DEMO-310008-ANH',1008,3,1006,'0289','da_cap',0),
(10029,'BT-DEMO-310009-ANH',1009,3,1006,'0223','da_cap',0),
(10030,'BT-DEMO-310010-ANH',1010,3,1006,'0292','da_cap',0);

INSERT INTO nhat_ky_phach (bai_thi_id,thao_tac,so_phach,ly_do,nguoi_thuc_hien,thoi_gian)
SELECT b.id,'cap',b.so_phach,'Cấp phách sẵn để thử nhập điểm',(SELECT id FROM users WHERE username='ngocluong'),'2026-06-07 08:00:00'
FROM bai_thi b WHERE b.id BETWEEN 10001 AND 10030 AND b.so_phach REGEXP '^[0-9]{4}$'
AND NOT EXISTS (SELECT 1 FROM nhat_ky_phach n WHERE n.bai_thi_id=b.id AND n.thao_tac='cap' AND n.so_phach=b.so_phach);
COMMIT;

SET NAMES utf8;
USE ql_tuyensinh10;
-- Chưa có quy định mức điểm: mặc định 0, cán bộ cấu hình trên giao diện.
CREATE TABLE IF NOT EXISTS khu_vuc (
 id INT AUTO_INCREMENT PRIMARY KEY,
 ten_khu_vuc VARCHAR(100) NOT NULL UNIQUE,
 diem_uu_tien DECIMAL(4,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
SET @has_column=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='truong' AND COLUMN_NAME='khu_vuc_id');
SET @ddl=IF(@has_column=0,'ALTER TABLE truong ADD COLUMN khu_vuc_id INT NULL, ADD CONSTRAINT fk_truong_khu_vuc FOREIGN KEY (khu_vuc_id) REFERENCES khu_vuc(id)','SELECT 1');
PREPARE kv_stmt FROM @ddl; EXECUTE kv_stmt; DEALLOCATE PREPARE kv_stmt;
SET @has_column=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='ho_so' AND COLUMN_NAME='khu_vuc_id');
SET @ddl=IF(@has_column=0,'ALTER TABLE ho_so ADD COLUMN khu_vuc_id INT NULL, ADD CONSTRAINT fk_ho_so_khu_vuc FOREIGN KEY (khu_vuc_id) REFERENCES khu_vuc(id)','SELECT 1');
PREPARE kv_stmt FROM @ddl; EXECUTE kv_stmt; DEALLOCATE PREPARE kv_stmt;
INSERT IGNORE INTO khu_vuc (ten_khu_vuc)
SELECT phuong_xa FROM truong WHERE phuong_xa<>''
UNION SELECT phuong_xa FROM thi_sinh WHERE phuong_xa IS NOT NULL AND phuong_xa<>'';
UPDATE truong t JOIN khu_vuc kv ON kv.ten_khu_vuc=t.phuong_xa SET t.khu_vuc_id=kv.id WHERE t.khu_vuc_id IS NULL;
UPDATE ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN khu_vuc kv ON kv.ten_khu_vuc=ts.phuong_xa SET hs.khu_vuc_id=kv.id WHERE hs.khu_vuc_id IS NULL;

SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
-- Hồ sơ riêng, không thay đổi tài khoản/hồ sơ đã có.
INSERT IGNORE INTO users (username,password,hoten,role) VALUES ('dakao','123456','Nguyễn Phương Anh','thisinh');
INSERT IGNORE INTO thi_sinh (id,user_id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id,dien_thoai_1,email,tinh_thanh,phuong_xa,dia_chi)
VALUES (1011,(SELECT id FROM users WHERE username='dakao'),'HSDAKAO001','Nguyễn Phương Anh','2011-07-15','000000001011','9B2',2,'0900020011','dakao@example.test','TP. Hồ Chí Minh','Phường Đa Kao','11 Đường Demo');
INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu,khu_vuc_id)
VALUES (1011,1011,1,'310011',0,'nhap','Hồ sơ tài khoản dakao',(SELECT id FROM khu_vuc WHERE ten_khu_vuc='Phường Đa Kao'));
COMMIT;

USE ql_tuyensinh10;
-- Giữ kết quả đã chạy, mở lại đăng ký cho các đợt đang ở trạng thái Đã xét.
UPDATE dot_tuyen_sinh SET trang_thai='mo' WHERE trang_thai IN ('da_xet','cong_bo');

SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
INSERT IGNORE INTO users (username,password,hoten,role)
SELECT 'lehoangchi','123456',ho_ten,'thisinh'
FROM thi_sinh WHERE ma_hoc_sinh='HSDEMO1003' AND user_id IS NULL;
UPDATE thi_sinh ts JOIN users u ON u.username='lehoangchi' AND u.role='thisinh' AND u.hoten=ts.ho_ten
SET ts.user_id=u.id WHERE ts.ma_hoc_sinh='HSDEMO1003' AND ts.user_id IS NULL;
COMMIT;

SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
INSERT IGNORE INTO users (username,password,hoten,role)
SELECT 'nguyenminhanh','123456',ho_ten,'thisinh'
FROM thi_sinh WHERE ma_hoc_sinh='HSDEMO1001' AND user_id IS NULL;
UPDATE thi_sinh ts JOIN users u ON u.username='nguyenminhanh' AND u.role='thisinh' AND u.hoten=ts.ho_ten
SET ts.user_id=u.id WHERE ts.ma_hoc_sinh='HSDEMO1001' AND ts.user_id IS NULL;
COMMIT;

SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
INSERT IGNORE INTO users (username,password,hoten,role)
SELECT 'dangminhduc','123456',ho_ten,'thisinh'
FROM thi_sinh WHERE ma_hoc_sinh='HSDEMO1006' AND user_id IS NULL;
UPDATE thi_sinh ts JOIN users u ON u.username='dangminhduc' AND u.role='thisinh' AND u.hoten=ts.ho_ten
SET ts.user_id=u.id WHERE ts.ma_hoc_sinh='HSDEMO1006' AND ts.user_id IS NULL;
INSERT IGNORE INTO users (username,password,hoten,role)
SELECT 'buithanhgiang','123456',ho_ten,'thisinh'
FROM thi_sinh WHERE ma_hoc_sinh='HSDEMO1007' AND user_id IS NULL;
UPDATE thi_sinh ts JOIN users u ON u.username='buithanhgiang' AND u.role='thisinh' AND u.hoten=ts.ho_ten
SET ts.user_id=u.id WHERE ts.ma_hoc_sinh='HSDEMO1007' AND ts.user_id IS NULL;
COMMIT;

-- SBD = ma dia diem + ma phong + STT (3 chu so).
SET NAMES utf8;
USE ql_tuyensinh10;
ALTER TABLE ho_so MODIFY so_bao_danh VARCHAR(100) NOT NULL;
START TRANSACTION;
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) SELECT hs.id,p.id,5 FROM ho_so hs JOIN phong_thi p ON p.id=1 JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id WHERE hs.id=6;
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) SELECT hs.id,p.id,6 FROM ho_so hs JOIN phong_thi p ON p.id=1 JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id WHERE hs.id=1011;
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) SELECT hs.id,p.id,1 FROM ho_so hs JOIN phong_thi p ON p.id=9001 JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id WHERE hs.id=9001;
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) SELECT hs.id,p.id,2 FROM ho_so hs JOIN phong_thi p ON p.id=9001 JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id WHERE hs.id=9002;
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) SELECT hs.id,p.id,3 FROM ho_so hs JOIN phong_thi p ON p.id=9001 JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id WHERE hs.id=9003;
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) SELECT hs.id,p.id,4 FROM ho_so hs JOIN phong_thi p ON p.id=9001 JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id WHERE hs.id=9004;
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) SELECT hs.id,p.id,5 FROM ho_so hs JOIN phong_thi p ON p.id=9001 JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id WHERE hs.id=9005;
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) SELECT hs.id,p.id,6 FROM ho_so hs JOIN phong_thi p ON p.id=9001 JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id WHERE hs.id=9006;
UPDATE ho_so hs JOIN phan_phong pp ON pp.ho_so_id=hs.id JOIN phong_thi p ON p.id=pp.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id SET hs.so_bao_danh=CONCAT(dd.ma_dia_diem,p.ten_phong,LPAD(pp.so_ghe,GREATEST(3,LENGTH(pp.so_ghe)),'0'));
COMMIT;

-- SBD: 2 so cuoi dia diem + phan so phong + STT.
SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
UPDATE dia_diem_thi SET ma_dia_diem='DD91' WHERE ma_dia_diem='DD-TEST-PHACH';
UPDATE ho_so hs JOIN phan_phong pp ON pp.ho_so_id=hs.id JOIN phong_thi p ON p.id=pp.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id SET hs.so_bao_danh=CONCAT(LPAD(RIGHT(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(UPPER(dd.ma_dia_diem),'A',''),'B',''),'C',''),'D',''),'E',''),'F',''),'G',''),'H',''),'I',''),'J',''),'K',''),'L',''),'M',''),'N',''),'O',''),'P',''),'Q',''),'R',''),'S',''),'T',''),'U',''),'V',''),'W',''),'X',''),'Y',''),'Z',''),'-',''),'_',''),' ',''),2),2,'0'),REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(UPPER(p.ten_phong),'A',''),'B',''),'C',''),'D',''),'E',''),'F',''),'G',''),'H',''),'I',''),'J',''),'K',''),'L',''),'M',''),'N',''),'O',''),'P',''),'Q',''),'R',''),'S',''),'T',''),'U',''),'V',''),'W',''),'X',''),'Y',''),'Z',''),'-',''),'_',''),' ',''),LPAD(pp.so_ghe,GREATEST(3,LENGTH(pp.so_ghe)),'0'));
COMMIT;

SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
INSERT IGNORE INTO ky_thi_mon (ky_thi_id,mon_id,he_so) VALUES (9001,1,1.0),(9001,2,1.0),(9001,3,1.0);
INSERT IGNORE INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai)
SELECT 9001,id,'Đợt TEST cấp phách - nhập điểm - xét tuyển','2026-01-01','2027-12-31',1.00,'mo'
FROM ky_thi WHERE id=9001;
INSERT IGNORE INTO chi_tieu (dot_id,truong_id,so_luong,diem_chuan_nv1,diem_chuan_nv2,diem_chuan_nv3)
SELECT 9001,truong_id,so_luong,diem_chuan_nv1,diem_chuan_nv2,diem_chuan_nv3 FROM chi_tieu WHERE dot_id=1;
COMMIT;
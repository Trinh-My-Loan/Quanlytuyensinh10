SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
-- Kỳ thử riêng, không thay đổi bài thi và điểm của kỳ tuyển sinh đang dùng.
INSERT IGNORE INTO ky_thi (id,ma_ky_thi,ten_ky_thi,nam_hoc,ngay_thi,trang_thai)
VALUES (9001,'TEST-PHACH-2026','Kỳ thử chức năng quản lý phách','2026-2027','2026-11-01','cham_thi');
INSERT IGNORE INTO dia_diem_thi (id,ky_thi_id,ma_dia_diem,ten_dia_diem,dia_chi)
VALUES (9001,9001,'DD-TEST-PHACH','Điểm thi TEST quản lý phách','Dữ liệu thử chức năng');
INSERT IGNORE INTO phong_thi (id,dia_diem_id,ten_phong,suc_chua)
VALUES (9001,9001,'P-TEST-01',30);
INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu)
SELECT 9000+id,id,9001,CONCAT('TEST-PH-',id),0,'da_duyet','Hồ sơ thử cấp/hủy phách riêng'
FROM thi_sinh WHERE id BETWEEN 1 AND 6;
INSERT IGNORE INTO tui_bai_thi (id,ma_tui,phong_id,mon_id,trang_thai) VALUES
(9001,'TUI-TEST-91-TOAN',9001,1,'chua_cap'),
(9002,'TUI-TEST-92-VAN',9001,2,'chua_cap'),
(9003,'TUI-TEST-93-ANH',9001,3,'chua_cap');
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi)
SELECT 90000+(t.mon_id-1)*10+(hs.id-9000),CONCAT('BT-TEST-',t.mon_id,'-',hs.id),hs.id,t.mon_id,t.id,NULL,'chua_cap',IF(hs.id=9006,1,0)
FROM tui_bai_thi t JOIN ho_so hs ON hs.ky_thi_id=9001
WHERE t.id BETWEEN 9001 AND 9003 AND hs.id BETWEEN 9001 AND 9006;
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

SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
INSERT IGNORE INTO users (username,password,hoten,role)
SELECT '9101006','123456',ts.ho_ten,'thisinh'
FROM thi_sinh ts JOIN ho_so hs ON hs.thi_sinh_id=ts.id
WHERE hs.so_bao_danh='9101006' AND ts.user_id IS NULL;
UPDATE thi_sinh ts JOIN ho_so hs ON hs.thi_sinh_id=ts.id
JOIN users u ON u.username='9101006' AND u.role='thisinh' AND u.hoten=ts.ho_ten
SET ts.user_id=u.id WHERE hs.so_bao_danh='9101006' AND ts.user_id IS NULL;
COMMIT;

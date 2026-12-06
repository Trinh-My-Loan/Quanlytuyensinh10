SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
INSERT IGNORE INTO users (username,password,hoten,role) VALUES
('demo_thuky','123456','Thư ký demo nhóm','thuky'),
('demo_canbo','123456','Cán bộ demo nhóm','canbo');
INSERT IGNORE INTO ky_thi (id,ma_ky_thi,ten_ky_thi,nam_hoc,ngay_thi,trang_thai) VALUES
(9100,'DEMO-NHOM-2026','Kỳ DEMO NHÓM - 4 chức năng','2026-2027','2026-11-01','cham_thi');
INSERT IGNORE INTO ky_thi_mon (ky_thi_id,mon_id,he_so) VALUES (9100,1,1),(9100,2,1),(9100,3,1);
INSERT IGNORE INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES
(9100,9100,'DEMO NHÓM - Đăng ký - Phách - Điểm - Xét tuyển','2026-01-01','2030-12-31',1,'mo');
INSERT IGNORE INTO dia_diem_thi (id,ky_thi_id,ma_dia_diem,ten_dia_diem,dia_chi) VALUES
(9100,9100,'DD88','Điểm thi DEMO NHÓM 4 chức năng','Dữ liệu mô phỏng');
INSERT IGNORE INTO phong_thi (id,dia_diem_id,ten_phong,suc_chua) VALUES (9100,9100,'P001',30);
INSERT IGNORE INTO chi_tieu (dot_id,truong_id,so_luong,diem_chuan_nv1,diem_chuan_nv2,diem_chuan_nv3) VALUES
(9100,3,1,26,27,28),(9100,4,1,23,24,25),(9100,5,1,19,20,21);
INSERT IGNORE INTO tui_bai_thi (id,ma_tui,phong_id,mon_id,trang_thai) VALUES
(9101,'TUI-DEMO-81-TOAN',9100,1,'chua_cap'),
(9102,'TUI-DEMO-82-VAN',9100,2,'chua_cap'),
(9103,'TUI-DEMO-83-ANH',9100,3,'chua_cap');
INSERT IGNORE INTO users (username,password,hoten,role) VALUES ('demo_ts01','123456','Nguyễn An Demo','thisinh');
INSERT IGNORE INTO thi_sinh (id,user_id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id,dien_thoai_1,email,tinh_thanh,phuong_xa,dia_chi)
SELECT 9101,id,'HS-DEMO-NHOM-01','Nguyễn An Demo','2011-01-01','888800000001','9DEMO',1,'0988000001','demo01@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo 1' FROM users WHERE username='demo_ts01';
INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu) VALUES
(9101,9101,9100,'88001001',0,'da_duyet','Dữ liệu DEMO NHÓM riêng');
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (9101,9100,1);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91001,'BT-NHOM-1-01',9101,1,9101,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91011,'BT-NHOM-2-01',9101,2,9102,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91021,'BT-NHOM-3-01',9101,3,9103,NULL,'chua_cap',0);
INSERT IGNORE INTO users (username,password,hoten,role) VALUES ('demo_ts02','123456','Trần Bình Demo','thisinh');
INSERT IGNORE INTO thi_sinh (id,user_id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id,dien_thoai_1,email,tinh_thanh,phuong_xa,dia_chi)
SELECT 9102,id,'HS-DEMO-NHOM-02','Trần Bình Demo','2011-01-02','888800000002','9DEMO',1,'0988000002','demo02@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo 2' FROM users WHERE username='demo_ts02';
INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu) VALUES
(9102,9102,9100,'88001002',0,'da_duyet','Dữ liệu DEMO NHÓM riêng');
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (9102,9100,2);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91021,9102,9100,3,1);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91022,9102,9100,4,2);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91023,9102,9100,5,3);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91002,'BT-NHOM-1-02',9102,1,9101,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91012,'BT-NHOM-2-02',9102,2,9102,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91022,'BT-NHOM-3-02',9102,3,9103,NULL,'chua_cap',0);
INSERT IGNORE INTO users (username,password,hoten,role) VALUES ('demo_ts03','123456','Lê Chi Demo','thisinh');
INSERT IGNORE INTO thi_sinh (id,user_id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id,dien_thoai_1,email,tinh_thanh,phuong_xa,dia_chi)
SELECT 9103,id,'HS-DEMO-NHOM-03','Lê Chi Demo','2011-01-03','888800000003','9DEMO',1,'0988000003','demo03@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo 3' FROM users WHERE username='demo_ts03';
INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu) VALUES
(9103,9103,9100,'88001003',0,'da_duyet','Dữ liệu DEMO NHÓM riêng');
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (9103,9100,3);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91031,9103,9100,3,1);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91032,9103,9100,4,2);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91033,9103,9100,5,3);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91003,'BT-NHOM-1-03',9103,1,9101,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91013,'BT-NHOM-2-03',9103,2,9102,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91023,'BT-NHOM-3-03',9103,3,9103,NULL,'chua_cap',0);
INSERT IGNORE INTO users (username,password,hoten,role) VALUES ('demo_ts04','123456','Phạm Dũng Demo','thisinh');
INSERT IGNORE INTO thi_sinh (id,user_id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id,dien_thoai_1,email,tinh_thanh,phuong_xa,dia_chi)
SELECT 9104,id,'HS-DEMO-NHOM-04','Phạm Dũng Demo','2011-01-04','888800000004','9DEMO',1,'0988000004','demo04@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo 4' FROM users WHERE username='demo_ts04';
INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu) VALUES
(9104,9104,9100,'88001004',0,'da_duyet','Dữ liệu DEMO NHÓM riêng');
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (9104,9100,4);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91041,9104,9100,3,1);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91042,9104,9100,4,2);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91043,9104,9100,5,3);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91004,'BT-NHOM-1-04',9104,1,9101,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91014,'BT-NHOM-2-04',9104,2,9102,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91024,'BT-NHOM-3-04',9104,3,9103,NULL,'chua_cap',0);
INSERT IGNORE INTO users (username,password,hoten,role) VALUES ('demo_ts05','123456','Võ Hà Demo','thisinh');
INSERT IGNORE INTO thi_sinh (id,user_id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id,dien_thoai_1,email,tinh_thanh,phuong_xa,dia_chi)
SELECT 9105,id,'HS-DEMO-NHOM-05','Võ Hà Demo','2011-01-05','888800000005','9DEMO',1,'0988000005','demo05@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo 5' FROM users WHERE username='demo_ts05';
INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu) VALUES
(9105,9105,9100,'88001005',0,'da_duyet','Dữ liệu DEMO NHÓM riêng');
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (9105,9100,5);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91051,9105,9100,3,1);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91052,9105,9100,4,2);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91053,9105,9100,5,3);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91005,'BT-NHOM-1-05',9105,1,9101,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91015,'BT-NHOM-2-05',9105,2,9102,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91025,'BT-NHOM-3-05',9105,3,9103,NULL,'chua_cap',1);
INSERT IGNORE INTO users (username,password,hoten,role) VALUES ('demo_ts06','123456','Bùi Giang Demo','thisinh');
INSERT IGNORE INTO thi_sinh (id,user_id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id,dien_thoai_1,email,tinh_thanh,phuong_xa,dia_chi)
SELECT 9106,id,'HS-DEMO-NHOM-06','Bùi Giang Demo','2011-01-06','888800000006','9DEMO',1,'0988000006','demo06@example.test','TP. Hồ Chí Minh','Phường Bến Nghé','Địa chỉ demo 6' FROM users WHERE username='demo_ts06';
INSERT IGNORE INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai,ghi_chu) VALUES
(9106,9106,9100,'88001006',0,'da_duyet','Dữ liệu DEMO NHÓM riêng');
INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (9106,9100,6);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91061,9106,9100,3,1);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91062,9106,9100,4,2);
INSERT IGNORE INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (91063,9106,9100,5,3);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91006,'BT-NHOM-1-06',9106,1,9101,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91016,'BT-NHOM-2-06',9106,2,9102,NULL,'chua_cap',0);
INSERT IGNORE INTO bai_thi (id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (91026,'BT-NHOM-3-06',9106,3,9103,NULL,'chua_cap',0);
COMMIT;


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

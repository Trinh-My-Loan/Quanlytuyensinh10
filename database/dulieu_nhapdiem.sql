SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;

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

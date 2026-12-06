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

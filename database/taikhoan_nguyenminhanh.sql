SET NAMES utf8;
USE ql_tuyensinh10;
START TRANSACTION;
INSERT IGNORE INTO users (username,password,hoten,role)
SELECT 'nguyenminhanh','123456',ho_ten,'thisinh'
FROM thi_sinh WHERE ma_hoc_sinh='HSDEMO1001' AND user_id IS NULL;
UPDATE thi_sinh ts JOIN users u ON u.username='nguyenminhanh' AND u.role='thisinh' AND u.hoten=ts.ho_ten
SET ts.user_id=u.id WHERE ts.ma_hoc_sinh='HSDEMO1001' AND ts.user_id IS NULL;
COMMIT;

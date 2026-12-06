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
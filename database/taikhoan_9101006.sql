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
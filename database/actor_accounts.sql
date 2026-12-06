-- Run once on the existing database before deploying the new actor pages.
SET NAMES utf8;
ALTER TABLE users MODIFY role ENUM('thisinh','canbo','thuky','admin','coithi','chamthi') NOT NULL;
INSERT INTO users (username,password,hoten,role)
SELECT 'coithi_demo','CoiThi@2026','Cán bộ coi thi mẫu','coithi'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username='coithi_demo');
INSERT INTO users (username,password,hoten,role)
SELECT 'chamthi_demo','ChamThi@2026','Cán bộ chấm thi mẫu','chamthi'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username='chamthi_demo');
INSERT INTO can_bo_ho_so (user_id,ma_can_bo,vai_tro,trang_thai)
SELECT id,CONCAT('ACTOR-',id),IF(role='coithi','coi_thi','cham_thi'),'hoat_dong'
FROM users WHERE username IN ('coithi_demo','chamthi_demo') AND role IN ('coithi','chamthi')
AND NOT EXISTS (SELECT 1 FROM can_bo_ho_so cb WHERE cb.user_id=users.id);

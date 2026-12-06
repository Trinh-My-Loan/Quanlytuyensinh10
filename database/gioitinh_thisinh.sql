SET @has_gender = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='thi_sinh' AND COLUMN_NAME='gioi_tinh');
SET @gender_sql = IF(@has_gender=0,'ALTER TABLE thi_sinh ADD gioi_tinh VARCHAR(3) NULL','SELECT 1');
PREPARE gender_stmt FROM @gender_sql;
EXECUTE gender_stmt;
DEALLOCATE PREPARE gender_stmt;

SET NAMES utf8;
USE ql_tuyensinh10;
-- Chỉ gia hạn đúng đợt mẫu cũ, không mở đợt đã khóa/xét/công bố.
UPDATE dot_tuyen_sinh SET ngay_mo='2026-10-01',ngay_dong='2026-12-31'
WHERE id=1 AND ky_thi_id=1 AND trang_thai='mo'
AND ngay_mo='2026-04-01' AND ngay_dong='2026-05-15';

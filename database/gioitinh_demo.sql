-- Sample values for the six fictional records in ql_tuyensinh10.sql.
-- Run gioitinh_thisinh.sql first. Preserve all existing gender values.
UPDATE thi_sinh
SET gioi_tinh = CASE ma_hoc_sinh
    WHEN 'HS000123' THEN 'Nữ'
    WHEN 'HS000124' THEN 'Nam'
    WHEN 'HS000125' THEN 'Nam'
    WHEN 'HS000126' THEN 'Nữ'
    WHEN 'HS000127' THEN 'Nam'
    WHEN 'HS000128' THEN 'Nữ'
END
WHERE (gioi_tinh IS NULL OR TRIM(gioi_tinh) = '')
AND (
    (ma_hoc_sinh='HS000123' AND so_dinh_danh='000000000001') OR
    (ma_hoc_sinh='HS000124' AND so_dinh_danh='000000000002') OR
    (ma_hoc_sinh='HS000125' AND so_dinh_danh='000000000003') OR
    (ma_hoc_sinh='HS000126' AND so_dinh_danh='000000000004') OR
    (ma_hoc_sinh='HS000127' AND so_dinh_danh='000000000005') OR
    (ma_hoc_sinh='HS000128' AND so_dinh_danh='000000000006')
);

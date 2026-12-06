USE ql_tuyensinh10;
-- Giữ kết quả đã chạy, mở lại đăng ký cho các đợt đang ở trạng thái Đã xét.
UPDATE dot_tuyen_sinh SET trang_thai='mo' WHERE trang_thai IN ('da_xet','cong_bo');

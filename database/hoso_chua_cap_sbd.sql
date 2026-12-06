-- Hồ sơ được tạo trước khi cấp SBD; UNIQUE vẫn bảo vệ SBD đã cấp.
ALTER TABLE ho_so MODIFY so_bao_danh VARCHAR(100) NULL;

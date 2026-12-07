-- Apply once after database/appeal_period.sql.
ALTER TABLE don_phuc_khao
  ADD COLUMN diem_truoc DECIMAL(4,2) NULL,
  ADD COLUMN diem_sau DECIMAL(4,2) NULL,
  ADD COLUMN ket_qua_luc DATETIME NULL,
  ADD COLUMN nguoi_xu_ly INT NULL;

CREATE TABLE IF NOT EXISTS don_phuc_khao (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
 ho_so_id INT NOT NULL,
 bai_thi_id INT NOT NULL,
 ly_do TEXT NOT NULL,
 trang_thai VARCHAR(30) NOT NULL DEFAULT 'cho_tiep_nhan',
 ngay_gui TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_phuc_khao_bai (bai_thi_id),
 KEY idx_phuc_khao_hoso (ho_so_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

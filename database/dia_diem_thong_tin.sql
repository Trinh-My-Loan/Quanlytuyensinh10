CREATE TABLE IF NOT EXISTS dia_diem_thong_tin (
 dia_diem_id INT NOT NULL PRIMARY KEY,
 quan_huyen VARCHAR(100) NOT NULL DEFAULT '',
 truong_diem_id INT NULL,
 dien_thoai VARCHAR(15) NOT NULL DEFAULT '',
 trang_thai VARCHAR(20) NOT NULL DEFAULT 'active',
 FOREIGN KEY (dia_diem_id) REFERENCES dia_diem_thi(id) ON DELETE CASCADE,
 FOREIGN KEY (truong_diem_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

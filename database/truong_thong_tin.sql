CREATE TABLE IF NOT EXISTS truong_thong_tin (
 truong_id INT NOT NULL PRIMARY KEY,
 dia_chi VARCHAR(255) NOT NULL DEFAULT '',
 hieu_truong VARCHAR(150) NOT NULL DEFAULT '',
 quan_huyen VARCHAR(100) NOT NULL DEFAULT '',
 loai_hinh VARCHAR(30) NOT NULL DEFAULT 'unknown',
 si_so INT NULL,
 trang_thai VARCHAR(20) NOT NULL DEFAULT 'active',
 FOREIGN KEY (truong_id) REFERENCES truong(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

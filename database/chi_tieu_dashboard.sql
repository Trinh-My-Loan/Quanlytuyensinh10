CREATE TABLE IF NOT EXISTS chi_tieu_bo_sung (
 dot_id INT NOT NULL,
 truong_id INT NOT NULL,
 loai_hinh VARCHAR(30) NOT NULL DEFAULT 'unknown',
 khu_vuc VARCHAR(100) NOT NULL DEFAULT '',
 chuyen_tich_hop INT NOT NULL DEFAULT 0,
 uu_tien INT NOT NULL DEFAULT 0,
 trang_thai VARCHAR(30) NOT NULL DEFAULT 'cho_duyet',
 PRIMARY KEY (dot_id,truong_id),
 FOREIGN KEY (dot_id,truong_id) REFERENCES chi_tieu(dot_id,truong_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE IF NOT EXISTS chi_tieu_lich_su (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
 dot_id INT NOT NULL,
 truong_id INT NOT NULL,
 user_id INT NOT NULL,
 hanh_dong VARCHAR(30) NOT NULL,
 truoc TEXT,
 sau TEXT NOT NULL,
 thoi_gian TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
 FOREIGN KEY (truong_id) REFERENCES truong(id),
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

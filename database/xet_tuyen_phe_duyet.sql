CREATE TABLE IF NOT EXISTS xet_tuyen_duyet_truong (
 dot_id INT NOT NULL,
 truong_id INT NOT NULL,
 chu_ky CHAR(40) NOT NULL,
 da_kiem_tra TINYINT NOT NULL DEFAULT 0,
 trang_thai VARCHAR(20) NOT NULL DEFAULT 'chua_duyet',
 nguoi_kiem_tra INT NULL,
 kiem_tra_luc DATETIME NULL,
 nguoi_duyet INT NULL,
 duyet_luc DATETIME NULL,
 ghi_chu TEXT,
 PRIMARY KEY (dot_id,truong_id),
 FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
 FOREIGN KEY (truong_id) REFERENCES truong(id),
 FOREIGN KEY (nguoi_kiem_tra) REFERENCES users(id),
 FOREIGN KEY (nguoi_duyet) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE IF NOT EXISTS xet_tuyen_duyet_dot (
 dot_id INT NOT NULL PRIMARY KEY,
 chu_ky CHAR(40) NOT NULL,
 nguoi_duyet INT NOT NULL,
 duyet_luc DATETIME NOT NULL,
 ghi_chu TEXT,
 FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
 FOREIGN KEY (nguoi_duyet) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE IF NOT EXISTS xet_tuyen_nhat_ky (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
 dot_id INT NOT NULL,
 truong_id INT NULL,
 user_id INT NOT NULL,
 thao_tac VARCHAR(40) NOT NULL,
 noi_dung TEXT NOT NULL,
 chu_ky CHAR(40) NOT NULL,
 thoi_gian TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
 FOREIGN KEY (truong_id) REFERENCES truong(id),
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

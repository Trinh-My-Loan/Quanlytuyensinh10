CREATE TABLE IF NOT EXISTS phong_thi_bo_sung (
 phong_id INT NOT NULL PRIMARY KEY,
 ma_phong VARCHAR(30) NOT NULL UNIQUE,
 FOREIGN KEY (phong_id) REFERENCES phong_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE IF NOT EXISTS phong_thi_can_bo (
 phong_id INT NOT NULL,
 mon_id INT NOT NULL,
 user_id INT NOT NULL,
 vai_tro ENUM('chinh','du_phong') NOT NULL,
 PRIMARY KEY (phong_id,mon_id,vai_tro),
 UNIQUE KEY uq_phong_mon_can_bo (phong_id,mon_id,user_id),
 FOREIGN KEY (phong_id) REFERENCES phong_thi(id),
 FOREIGN KEY (mon_id) REFERENCES mon_thi(id),
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE IF NOT EXISTS phong_thi_nhat_ky (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
 phong_id INT NOT NULL,
 dia_diem_id INT NOT NULL,
 ma_phong VARCHAR(30) NOT NULL,
 ten_phong VARCHAR(30) NOT NULL,
 user_id INT NOT NULL,
 ly_do VARCHAR(500) NOT NULL,
 thoi_gian TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

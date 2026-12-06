CREATE TABLE IF NOT EXISTS can_bo_ho_so (
 user_id INT NOT NULL PRIMARY KEY,
 ma_can_bo VARCHAR(40) NOT NULL UNIQUE,
 truong_id INT NULL,
 mon_id INT NULL,
 dia_chi VARCHAR(250) NOT NULL DEFAULT '',
 dien_thoai VARCHAR(20) NOT NULL DEFAULT '',
 vai_tro VARCHAR(150) NOT NULL DEFAULT 'coi_thi,cham_thi',
 trang_thai VARCHAR(25) NOT NULL DEFAULT 'hoat_dong',
 gioi_han_ca INT NOT NULL DEFAULT 10,
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (truong_id) REFERENCES truong(id),
 FOREIGN KEY (mon_id) REFERENCES mon_thi(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE IF NOT EXISTS hoi_dong_dot (
 hoi_dong_id INT NOT NULL PRIMARY KEY,
 dot_id INT NOT NULL UNIQUE,
 quyet_dinh VARCHAR(250) NOT NULL,
 ngay_bat_dau DATE NOT NULL,
 ngay_ket_thuc DATE NOT NULL,
 FOREIGN KEY (hoi_dong_id) REFERENCES hoi_dong(id),
 FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE IF NOT EXISTS hoi_dong_thanh_vien (
 hoi_dong_id INT NOT NULL,
 user_id INT NOT NULL,
 trang_thai VARCHAR(30) NOT NULL DEFAULT 'hoat_dong',
 PRIMARY KEY (hoi_dong_id,user_id),
 FOREIGN KEY (hoi_dong_id,user_id) REFERENCES phan_cong(hoi_dong_id,user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE IF NOT EXISTS cham_thi_to (
 dot_id INT NOT NULL,
 mon_id INT NOT NULL,
 user_id INT NOT NULL,
 ten_to VARCHAR(100) NOT NULL,
 PRIMARY KEY (dot_id,mon_id,user_id),
 FOREIGN KEY (dot_id,mon_id,user_id) REFERENCES cham_thi_phan_cong(dot_id,mon_id,user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

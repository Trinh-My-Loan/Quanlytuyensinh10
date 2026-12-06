CREATE TABLE IF NOT EXISTS cham_thi_phan_cong (
 dot_id INT NOT NULL,
 mon_id INT NOT NULL,
 user_id INT NOT NULL,
 nhiem_vu VARCHAR(150) NOT NULL DEFAULT 'Cham thi',
 PRIMARY KEY (dot_id,mon_id,user_id),
 FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
 FOREIGN KEY (mon_id) REFERENCES mon_thi(id),
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

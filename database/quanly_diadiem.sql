CREATE TABLE IF NOT EXISTS dia_diem_dot (
 dia_diem_id INT NOT NULL PRIMARY KEY,
 dot_id INT NOT NULL,
 truong_thpt_id INT NOT NULL,
 da_su_dung TINYINT NOT NULL DEFAULT 0,
 UNIQUE KEY uq_dot_thpt (dot_id,truong_thpt_id),
 UNIQUE KEY uq_dot_dia_diem (dot_id,dia_diem_id),
 FOREIGN KEY (dia_diem_id) REFERENCES dia_diem_thi(id),
 FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
 FOREIGN KEY (truong_thpt_id) REFERENCES truong(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE IF NOT EXISTS dia_diem_thcs (
 dot_id INT NOT NULL,
 truong_thcs_id INT NOT NULL,
 dia_diem_id INT NOT NULL,
 PRIMARY KEY (dot_id,truong_thcs_id),
 KEY idx_dot_dia_diem (dot_id,dia_diem_id),
 FOREIGN KEY (dot_id,dia_diem_id) REFERENCES dia_diem_dot(dot_id,dia_diem_id),
 FOREIGN KEY (truong_thcs_id) REFERENCES truong(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

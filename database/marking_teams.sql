CREATE TABLE IF NOT EXISTS cham_thi_to_diem (
 dot_id INT NOT NULL,
 mon_id INT NOT NULL,
 ten_to VARCHAR(100) NOT NULL,
 dia_diem_id INT NOT NULL,
 PRIMARY KEY(dot_id,mon_id,ten_to),
 INDEX idx_marking_team_place(dot_id,dia_diem_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

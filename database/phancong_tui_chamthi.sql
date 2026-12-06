CREATE TABLE IF NOT EXISTS cham_thi_tui (
 dot_id INT NOT NULL,
 tui_id INT NOT NULL,
 mon_id INT NOT NULL,
 user_id INT NOT NULL,
 PRIMARY KEY (dot_id,tui_id,user_id),
 KEY idx_cham_tui_nhom (dot_id,mon_id,user_id),
 FOREIGN KEY (dot_id,mon_id,user_id) REFERENCES cham_thi_phan_cong(dot_id,mon_id,user_id) ON DELETE CASCADE,
 FOREIGN KEY (tui_id) REFERENCES tui_bai_thi(id),
 FOREIGN KEY (mon_id) REFERENCES mon_thi(id),
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

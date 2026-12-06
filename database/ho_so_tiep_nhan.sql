CREATE TABLE IF NOT EXISTS ho_so_tiep_nhan (
 ho_so_id INT NOT NULL,
 dot_id INT NOT NULL,
 loai_nguyen_vong VARCHAR(20) NULL,
 ngay_nop DATETIME NULL,
 PRIMARY KEY (ho_so_id,dot_id),
 FOREIGN KEY (ho_so_id) REFERENCES ho_so(id),
 FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

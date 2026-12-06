CREATE TABLE IF NOT EXISTS ho_so_tai_lieu (
 id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
 ho_so_id INT NOT NULL,
 dot_id INT NOT NULL,
 loai VARCHAR(30) NOT NULL,
 ten_tep VARCHAR(200) NOT NULL,
 mime_type VARCHAR(40) NOT NULL,
 dung_luong INT NOT NULL,
 trang_thai VARCHAR(30) NOT NULL DEFAULT 'cho_tiep_nhan',
 ngay_tai DATETIME NOT NULL,
 UNIQUE KEY uq_tai_lieu_loai (ho_so_id,dot_id,loai),
 FOREIGN KEY (ho_so_id) REFERENCES ho_so(id),
 FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS ho_so_tai_lieu_phan (
 tai_lieu_id INT NOT NULL,
 thu_tu SMALLINT NOT NULL,
 noi_dung MEDIUMBLOB NOT NULL,
 PRIMARY KEY (tai_lieu_id,thu_tu),
 FOREIGN KEY (tai_lieu_id) REFERENCES ho_so_tai_lieu(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS thi_sinh_anh (
    thi_sinh_id INT NOT NULL PRIMARY KEY,
    mime_type VARCHAR(30) NOT NULL,
    ten_tep VARCHAR(200) NOT NULL,
    noi_dung MEDIUMBLOB NOT NULL,
    cap_nhat_luc DATETIME NOT NULL,
    FOREIGN KEY (thi_sinh_id) REFERENCES thi_sinh(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

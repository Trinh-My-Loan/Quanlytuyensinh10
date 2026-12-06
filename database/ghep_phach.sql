CREATE TABLE IF NOT EXISTS ghep_phach (
    bai_thi_id INT NOT NULL PRIMARY KEY,
    so_phach VARCHAR(30) NOT NULL,
    nguoi_ghep INT NOT NULL,
    ghep_luc DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `admission_publication` (
  `dot_id` int(11) NOT NULL,
  `opens_at` datetime default NULL,
  `closes_at` datetime default NULL,
  `auto_open` tinyint(4) NOT NULL default '0',
  `mode` varchar(20) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY  (`dot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `bai_thi` (
  `id` int(11) NOT NULL,
  `ma_bai_thi` varchar(30) NOT NULL,
  `ho_so_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `tui_id` int(11) NOT NULL,
  `so_phach` varchar(30) default NULL,
  `trang_thai_phach` enum('chua_cap','da_cap','da_huy') NOT NULL,
  `vang_thi` tinyint(4) NOT NULL default '0',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_bai_thi` (`ma_bai_thi`),
  UNIQUE KEY `uq_bai_mon` (`ho_so_id`,`mon_id`),
  UNIQUE KEY `so_phach` (`so_phach`),
  KEY `mon_id` (`mon_id`),
  KEY `tui_id` (`tui_id`),
  CONSTRAINT `bai_thi_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `bai_thi_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`),
  CONSTRAINT `bai_thi_ibfk_3` FOREIGN KEY (`tui_id`) REFERENCES `tui_bai_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `can_bo_ho_so` (
  `user_id` int(11) NOT NULL,
  `ma_can_bo` varchar(40) NOT NULL,
  `truong_id` int(11) default NULL,
  `mon_id` int(11) default NULL,
  `dia_chi` varchar(250) NOT NULL default '',
  `dien_thoai` varchar(20) NOT NULL default '',
  `vai_tro` varchar(150) NOT NULL default 'coi_thi,cham_thi',
  `trang_thai` varchar(25) NOT NULL default 'hoat_dong',
  `gioi_han_ca` int(11) NOT NULL default '10',
  PRIMARY KEY  (`user_id`),
  UNIQUE KEY `ma_can_bo` (`ma_can_bo`),
  KEY `truong_id` (`truong_id`),
  KEY `mon_id` (`mon_id`),
  CONSTRAINT `can_bo_ho_so_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `can_bo_ho_so_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`),
  CONSTRAINT `can_bo_ho_so_ibfk_3` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `cham_thi_phan_cong` (
  `dot_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nhiem_vu` varchar(150) NOT NULL default 'Cham thi',
  PRIMARY KEY  (`dot_id`,`mon_id`,`user_id`),
  KEY `mon_id` (`mon_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `cham_thi_phan_cong_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `cham_thi_phan_cong_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`),
  CONSTRAINT `cham_thi_phan_cong_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `cham_thi_to` (
  `dot_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ten_to` varchar(100) NOT NULL,
  PRIMARY KEY  (`dot_id`,`mon_id`,`user_id`),
  CONSTRAINT `cham_thi_to_ibfk_1` FOREIGN KEY (`dot_id`, `mon_id`, `user_id`) REFERENCES `cham_thi_phan_cong` (`dot_id`, `mon_id`, `user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `cham_thi_to_diem` (
  `dot_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `ten_to` varchar(100) NOT NULL,
  `dia_diem_id` int(11) NOT NULL,
  PRIMARY KEY  (`dot_id`,`mon_id`,`ten_to`),
  KEY `idx_marking_team_place` (`dot_id`,`dia_diem_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `cham_thi_tui` (
  `dot_id` int(11) NOT NULL,
  `tui_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY  (`dot_id`,`tui_id`,`user_id`),
  KEY `idx_cham_tui_nhom` (`dot_id`,`mon_id`,`user_id`),
  KEY `tui_id` (`tui_id`),
  KEY `mon_id` (`mon_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `cham_thi_tui_ibfk_1` FOREIGN KEY (`dot_id`, `mon_id`, `user_id`) REFERENCES `cham_thi_phan_cong` (`dot_id`, `mon_id`, `user_id`) ON DELETE CASCADE,
  CONSTRAINT `cham_thi_tui_ibfk_2` FOREIGN KEY (`tui_id`) REFERENCES `tui_bai_thi` (`id`),
  CONSTRAINT `cham_thi_tui_ibfk_3` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`),
  CONSTRAINT `cham_thi_tui_ibfk_4` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `chi_tieu` (
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `diem_chuan_nv1` decimal(5,2) default NULL,
  `diem_chuan_nv2` decimal(5,2) default NULL,
  `diem_chuan_nv3` decimal(5,2) default NULL,
  PRIMARY KEY  (`dot_id`,`truong_id`),
  KEY `truong_id` (`truong_id`),
  CONSTRAINT `chi_tieu_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `chi_tieu_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `chi_tieu_bo_sung` (
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `loai_hinh` varchar(30) NOT NULL default 'unknown',
  `khu_vuc` varchar(100) NOT NULL default '',
  `chuyen_tich_hop` int(11) NOT NULL default '0',
  `uu_tien` int(11) NOT NULL default '0',
  `trang_thai` varchar(30) NOT NULL default 'cho_duyet',
  PRIMARY KEY  (`dot_id`,`truong_id`),
  CONSTRAINT `chi_tieu_bo_sung_ibfk_1` FOREIGN KEY (`dot_id`, `truong_id`) REFERENCES `chi_tieu` (`dot_id`, `truong_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `chi_tieu_lich_su` (
  `id` int(11) NOT NULL auto_increment,
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hanh_dong` varchar(30) NOT NULL,
  `truoc` text,
  `sau` text NOT NULL,
  `thoi_gian` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  KEY `dot_id` (`dot_id`),
  KEY `truong_id` (`truong_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `chi_tieu_lich_su_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `chi_tieu_lich_su_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`),
  CONSTRAINT `chi_tieu_lich_su_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
CREATE TABLE `dia_diem_dot` (
  `dia_diem_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `truong_thpt_id` int(11) NOT NULL,
  `da_su_dung` tinyint(4) NOT NULL default '0',
  PRIMARY KEY  (`dia_diem_id`),
  UNIQUE KEY `uq_dot_thpt` (`dot_id`,`truong_thpt_id`),
  UNIQUE KEY `uq_dot_dia_diem` (`dot_id`,`dia_diem_id`),
  KEY `truong_thpt_id` (`truong_thpt_id`),
  CONSTRAINT `dia_diem_dot_ibfk_1` FOREIGN KEY (`dia_diem_id`) REFERENCES `dia_diem_thi` (`id`),
  CONSTRAINT `dia_diem_dot_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `dia_diem_dot_ibfk_3` FOREIGN KEY (`truong_thpt_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `dia_diem_thcs` (
  `dot_id` int(11) NOT NULL,
  `truong_thcs_id` int(11) NOT NULL,
  `dia_diem_id` int(11) NOT NULL,
  PRIMARY KEY  (`dot_id`,`truong_thcs_id`),
  KEY `idx_dot_dia_diem` (`dot_id`,`dia_diem_id`),
  KEY `truong_thcs_id` (`truong_thcs_id`),
  CONSTRAINT `dia_diem_thcs_ibfk_1` FOREIGN KEY (`dot_id`, `dia_diem_id`) REFERENCES `dia_diem_dot` (`dot_id`, `dia_diem_id`),
  CONSTRAINT `dia_diem_thcs_ibfk_2` FOREIGN KEY (`truong_thcs_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `dia_diem_thi` (
  `id` int(11) NOT NULL,
  `ky_thi_id` int(11) NOT NULL,
  `ma_dia_diem` varchar(20) NOT NULL,
  `ten_dia_diem` varchar(150) NOT NULL,
  `dia_chi` varchar(200) NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_dia_diem` (`ma_dia_diem`),
  KEY `ky_thi_id` (`ky_thi_id`),
  CONSTRAINT `dia_diem_thi_ibfk_1` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `dia_diem_thi_sinh` (
  `dot_id` int(11) NOT NULL,
  `ho_so_id` int(11) NOT NULL,
  `dia_diem_id` int(11) default NULL,
  `updated_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY  (`dot_id`,`ho_so_id`),
  KEY `idx_lr_site` (`dot_id`,`dia_diem_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `dia_diem_thong_tin` (
  `dia_diem_id` int(11) NOT NULL,
  `quan_huyen` varchar(100) NOT NULL default '',
  `truong_diem_id` int(11) default NULL,
  `dien_thoai` varchar(15) NOT NULL default '',
  `trang_thai` varchar(20) NOT NULL default 'active',
  PRIMARY KEY  (`dia_diem_id`),
  KEY `truong_diem_id` (`truong_diem_id`),
  CONSTRAINT `dia_diem_thong_tin_ibfk_1` FOREIGN KEY (`dia_diem_id`) REFERENCES `dia_diem_thi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dia_diem_thong_tin_ibfk_2` FOREIGN KEY (`truong_diem_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `diem_thi` (
  `bai_thi_id` int(11) NOT NULL,
  `diem` decimal(4,2) default NULL COMMENT '0 ??n 10; NULL khi ch?a c� ?i?m ho?c v?ng',
  `nguoi_nhap` int(11) NOT NULL,
  `nguon` enum('thu_cong','excel','phuc_khao') NOT NULL,
  `ghi_chu` varchar(255) default NULL,
  `cap_nhat_luc` datetime NOT NULL,
  PRIMARY KEY  (`bai_thi_id`),
  KEY `nguoi_nhap` (`nguoi_nhap`),
  CONSTRAINT `diem_thi_ibfk_1` FOREIGN KEY (`bai_thi_id`) REFERENCES `bai_thi` (`id`),
  CONSTRAINT `diem_thi_ibfk_2` FOREIGN KEY (`nguoi_nhap`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `don_phuc_khao` (
  `id` int(11) NOT NULL auto_increment,
  `ho_so_id` int(11) NOT NULL,
  `bai_thi_id` int(11) NOT NULL,
  `ly_do` text NOT NULL,
  `trang_thai` varchar(30) NOT NULL default 'cho_tiep_nhan',
  `ngay_gui` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_phuc_khao_bai` (`bai_thi_id`),
  KEY `idx_phuc_khao_hoso` (`ho_so_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `dot_cau_hinh` (
  `dot_id` int(11) NOT NULL,
  `cau_hinh` mediumtext NOT NULL,
  PRIMARY KEY  (`dot_id`),
  CONSTRAINT `dot_cau_hinh_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `dot_tuyen_sinh` (
  `id` int(11) NOT NULL,
  `ky_thi_id` int(11) NOT NULL,
  `ten_dot` varchar(200) NOT NULL,
  `ngay_mo` date NOT NULL,
  `ngay_dong` date NOT NULL,
  `delta` decimal(4,2) NOT NULL default '1.00',
  `trang_thai` enum('mo','khoa','da_xet','cong_bo') NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `ky_thi_id` (`ky_thi_id`),
  CONSTRAINT `dot_tuyen_sinh_ibfk_1` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `ghep_phach` (
  `bai_thi_id` int(11) NOT NULL,
  `so_phach` varchar(30) NOT NULL,
  `nguoi_ghep` int(11) NOT NULL,
  `ghep_luc` datetime NOT NULL,
  PRIMARY KEY  (`bai_thi_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `ho_so` (
  `id` int(11) NOT NULL,
  `thi_sinh_id` int(11) NOT NULL,
  `ky_thi_id` int(11) NOT NULL,
  `so_bao_danh` varchar(100) default NULL,
  `diem_uu_tien` decimal(4,2) NOT NULL default '0.00',
  `trang_thai` enum('nhap','da_nop','da_duyet','tu_choi','da_khoa') NOT NULL,
  `ghi_chu` varchar(255) default NULL,
  `khu_vuc_id` int(11) default NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_ho_so` (`thi_sinh_id`,`ky_thi_id`),
  UNIQUE KEY `uq_sbd` (`ky_thi_id`,`so_bao_danh`),
  KEY `fk_ho_so_khu_vuc` (`khu_vuc_id`),
  CONSTRAINT `fk_ho_so_khu_vuc` FOREIGN KEY (`khu_vuc_id`) REFERENCES `khu_vuc` (`id`),
  CONSTRAINT `ho_so_ibfk_1` FOREIGN KEY (`thi_sinh_id`) REFERENCES `thi_sinh` (`id`),
  CONSTRAINT `ho_so_ibfk_2` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `ho_so_tai_lieu` (
  `id` int(11) NOT NULL auto_increment,
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `loai` varchar(30) NOT NULL,
  `ten_tep` varchar(200) NOT NULL,
  `mime_type` varchar(40) NOT NULL,
  `dung_luong` int(11) NOT NULL,
  `trang_thai` varchar(30) NOT NULL default 'cho_tiep_nhan',
  `ngay_tai` datetime NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_tai_lieu_loai` (`ho_so_id`,`dot_id`,`loai`),
  KEY `dot_id` (`dot_id`),
  CONSTRAINT `ho_so_tai_lieu_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `ho_so_tai_lieu_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `ho_so_tai_lieu_phan` (
  `tai_lieu_id` int(11) NOT NULL,
  `thu_tu` smallint(6) NOT NULL,
  `noi_dung` mediumblob NOT NULL,
  PRIMARY KEY  (`tai_lieu_id`,`thu_tu`),
  CONSTRAINT `ho_so_tai_lieu_phan_ibfk_1` FOREIGN KEY (`tai_lieu_id`) REFERENCES `ho_so_tai_lieu` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `ho_so_tiep_nhan` (
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `loai_nguyen_vong` varchar(20) default NULL,
  `ngay_nop` datetime default NULL,
  PRIMARY KEY  (`ho_so_id`,`dot_id`),
  KEY `dot_id` (`dot_id`),
  CONSTRAINT `ho_so_tiep_nhan_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `ho_so_tiep_nhan_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `hoi_dong` (
  `id` int(11) NOT NULL,
  `ky_thi_id` int(11) NOT NULL,
  `ten_hoi_dong` varchar(150) NOT NULL,
  `loai` enum('tuyen_sinh','coi_thi','cham_thi') NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `ky_thi_id` (`ky_thi_id`),
  CONSTRAINT `hoi_dong_ibfk_1` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `hoi_dong_dot` (
  `hoi_dong_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `quyet_dinh` varchar(250) NOT NULL,
  `ngay_bat_dau` date NOT NULL,
  `ngay_ket_thuc` date NOT NULL,
  PRIMARY KEY  (`hoi_dong_id`),
  UNIQUE KEY `dot_id` (`dot_id`),
  CONSTRAINT `hoi_dong_dot_ibfk_1` FOREIGN KEY (`hoi_dong_id`) REFERENCES `hoi_dong` (`id`),
  CONSTRAINT `hoi_dong_dot_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `hoi_dong_thanh_vien` (
  `hoi_dong_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trang_thai` varchar(30) NOT NULL default 'hoat_dong',
  PRIMARY KEY  (`hoi_dong_id`,`user_id`),
  CONSTRAINT `hoi_dong_thanh_vien_ibfk_1` FOREIGN KEY (`hoi_dong_id`, `user_id`) REFERENCES `phan_cong` (`hoi_dong_id`, `user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `ket_qua_xet_tuyen` (
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `diem_xet_tuyen` decimal(5,2) default NULL,
  `truong_trung_tuyen_id` int(11) default NULL,
  `thu_tu_trung_tuyen` tinyint(4) default NULL,
  `trang_thai` enum('cho_xet','trung_tuyen','khong_trung_tuyen','khong_du_dieu_kien') NOT NULL,
  `da_cong_bo` tinyint(4) NOT NULL default '0',
  `ghi_chu` varchar(255) default NULL,
  PRIMARY KEY  (`ho_so_id`,`dot_id`),
  KEY `dot_id` (`dot_id`),
  KEY `truong_trung_tuyen_id` (`truong_trung_tuyen_id`),
  CONSTRAINT `ket_qua_xet_tuyen_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `ket_qua_xet_tuyen_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `ket_qua_xet_tuyen_ibfk_3` FOREIGN KEY (`truong_trung_tuyen_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `khu_vuc` (
  `id` int(11) NOT NULL auto_increment,
  `ten_khu_vuc` varchar(100) NOT NULL,
  `diem_uu_tien` decimal(4,2) NOT NULL default '0.00',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ten_khu_vuc` (`ten_khu_vuc`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
CREATE TABLE `ky_thi` (
  `id` int(11) NOT NULL,
  `ma_ky_thi` varchar(30) NOT NULL,
  `ten_ky_thi` varchar(200) NOT NULL,
  `nam_hoc` varchar(9) NOT NULL,
  `ngay_thi` date NOT NULL,
  `trang_thai` enum('nhan_ho_so','khoa_ho_so','dang_thi','cham_thi','hoan_tat') NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_ky_thi` (`ma_ky_thi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `ky_thi_mon` (
  `ky_thi_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `he_so` decimal(3,1) NOT NULL default '1.0',
  PRIMARY KEY  (`ky_thi_id`,`mon_id`),
  KEY `mon_id` (`mon_id`),
  CONSTRAINT `ky_thi_mon_ibfk_1` FOREIGN KEY (`ky_thi_id`) REFERENCES `ky_thi` (`id`),
  CONSTRAINT `ky_thi_mon_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `mon_thi` (
  `id` int(11) NOT NULL,
  `ma_mon` varchar(15) NOT NULL,
  `ten_mon` varchar(100) NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_mon` (`ma_mon`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `nguyen_vong` (
  `id` int(11) NOT NULL,
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `thu_tu` tinyint(4) NOT NULL COMMENT '?ng d?ng ki?m tra gi� tr? 1 ??n 3',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_thu_tu` (`ho_so_id`,`dot_id`,`thu_tu`),
  UNIQUE KEY `uq_truong_nv` (`ho_so_id`,`dot_id`,`truong_id`),
  KEY `dot_id` (`dot_id`),
  KEY `truong_id` (`truong_id`),
  CONSTRAINT `nguyen_vong_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `nguyen_vong_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `nguyen_vong_ibfk_3` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `nhat_ky_phach` (
  `id` int(11) NOT NULL auto_increment,
  `bai_thi_id` int(11) NOT NULL,
  `thao_tac` enum('cap','huy') NOT NULL,
  `so_phach` varchar(30) NOT NULL,
  `ly_do` varchar(255) default NULL,
  `nguoi_thuc_hien` int(11) NOT NULL,
  `thoi_gian` datetime NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `nguoi_thuc_hien` (`nguoi_thuc_hien`),
  KEY `idx_journal_bai` (`bai_thi_id`),
  CONSTRAINT `nhat_ky_phach_ibfk_1` FOREIGN KEY (`bai_thi_id`) REFERENCES `bai_thi` (`id`),
  CONSTRAINT `nhat_ky_phach_ibfk_2` FOREIGN KEY (`nguoi_thuc_hien`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8;
CREATE TABLE `phan_cong` (
  `hoi_dong_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nhiem_vu` varchar(150) NOT NULL,
  PRIMARY KEY  (`hoi_dong_id`,`user_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `phan_cong_ibfk_1` FOREIGN KEY (`hoi_dong_id`) REFERENCES `hoi_dong` (`id`),
  CONSTRAINT `phan_cong_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `phan_phong` (
  `ho_so_id` int(11) NOT NULL,
  `phong_id` int(11) NOT NULL,
  `so_ghe` int(11) NOT NULL,
  PRIMARY KEY  (`ho_so_id`),
  UNIQUE KEY `uq_ghe` (`phong_id`,`so_ghe`),
  CONSTRAINT `phan_phong_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `phan_phong_ibfk_2` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `phong_thi` (
  `id` int(11) NOT NULL,
  `dia_diem_id` int(11) NOT NULL,
  `ten_phong` varchar(30) NOT NULL,
  `suc_chua` int(11) NOT NULL default '30',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uq_phong` (`dia_diem_id`,`ten_phong`),
  CONSTRAINT `phong_thi_ibfk_1` FOREIGN KEY (`dia_diem_id`) REFERENCES `dia_diem_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `phong_thi_bo_sung` (
  `phong_id` int(11) NOT NULL,
  `ma_phong` varchar(30) NOT NULL,
  PRIMARY KEY  (`phong_id`),
  UNIQUE KEY `ma_phong` (`ma_phong`),
  CONSTRAINT `phong_thi_bo_sung_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `phong_thi_can_bo` (
  `phong_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vai_tro` enum('chinh','du_phong') NOT NULL,
  PRIMARY KEY  (`phong_id`,`mon_id`,`vai_tro`),
  UNIQUE KEY `uq_phong_mon_can_bo` (`phong_id`,`mon_id`,`user_id`),
  KEY `mon_id` (`mon_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `phong_thi_can_bo_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`),
  CONSTRAINT `phong_thi_can_bo_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`),
  CONSTRAINT `phong_thi_can_bo_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `phong_thi_nhat_ky` (
  `id` int(11) NOT NULL auto_increment,
  `phong_id` int(11) NOT NULL,
  `dia_diem_id` int(11) NOT NULL,
  `ma_phong` varchar(30) NOT NULL,
  `ten_phong` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ly_do` varchar(500) NOT NULL,
  `thoi_gian` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;
CREATE TABLE `phong_thi_van_hanh` (
  `phong_id` int(11) NOT NULL,
  `trang_thai` varchar(20) NOT NULL default 'ready',
  PRIMARY KEY  (`phong_id`),
  CONSTRAINT `phong_thi_van_hanh_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `sbd_lich_su` (
  `id` int(11) NOT NULL auto_increment,
  `ho_so_id` int(11) NOT NULL,
  `dot_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sbd_cu` varchar(100) default NULL,
  `sbd_moi` varchar(100) default NULL,
  `thao_tac` varchar(30) NOT NULL,
  `thoi_gian` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  KEY `ho_so_id` (`ho_so_id`),
  KEY `dot_id` (`dot_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `sbd_lich_su_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `ho_so` (`id`),
  CONSTRAINT `sbd_lich_su_ibfk_2` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `sbd_lich_su_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=132 DEFAULT CHARSET=utf8;
CREATE TABLE `thi_sinh` (
  `id` int(11) NOT NULL,
  `user_id` int(11) default NULL,
  `ma_hoc_sinh` varchar(30) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `ngay_sinh` date NOT NULL,
  `so_dinh_danh` varchar(12) NOT NULL,
  `lop` varchar(15) NOT NULL,
  `truong_thcs_id` int(11) NOT NULL,
  `dien_thoai_1` varchar(15) default NULL,
  `dien_thoai_2` varchar(15) default NULL,
  `dien_thoai_3` varchar(15) default NULL,
  `email` varchar(150) default NULL,
  `tinh_thanh` varchar(100) default NULL,
  `phuong_xa` varchar(100) default NULL,
  `dia_chi` varchar(200) default NULL,
  `gioi_tinh` varchar(3) default NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_hoc_sinh` (`ma_hoc_sinh`),
  UNIQUE KEY `so_dinh_danh` (`so_dinh_danh`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `truong_thcs_id` (`truong_thcs_id`),
  CONSTRAINT `thi_sinh_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `thi_sinh_ibfk_2` FOREIGN KEY (`truong_thcs_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `thi_sinh_anh` (
  `thi_sinh_id` int(11) NOT NULL,
  `mime_type` varchar(30) NOT NULL,
  `ten_tep` varchar(200) NOT NULL,
  `noi_dung` mediumblob NOT NULL,
  `cap_nhat_luc` datetime NOT NULL,
  PRIMARY KEY  (`thi_sinh_id`),
  CONSTRAINT `thi_sinh_anh_ibfk_1` FOREIGN KEY (`thi_sinh_id`) REFERENCES `thi_sinh` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `thong_bao` (
  `id` int(11) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `loai` enum('tin_tuc','van_ban','huong_dan') NOT NULL,
  `ngay_dang` date NOT NULL,
  `nguoi_dang` int(11) NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `nguoi_dang` (`nguoi_dang`),
  CONSTRAINT `thong_bao_ibfk_1` FOREIGN KEY (`nguoi_dang`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `truong` (
  `id` int(11) NOT NULL,
  `ma_truong` varchar(20) NOT NULL,
  `ten_truong` varchar(150) NOT NULL,
  `cap_hoc` enum('THCS','THPT') NOT NULL,
  `phuong_xa` varchar(100) NOT NULL,
  `tinh_thanh` varchar(100) NOT NULL default 'TP. H? Ch� Minh',
  `khu_vuc_id` int(11) default NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_truong` (`ma_truong`),
  KEY `fk_truong_khu_vuc` (`khu_vuc_id`),
  CONSTRAINT `fk_truong_khu_vuc` FOREIGN KEY (`khu_vuc_id`) REFERENCES `khu_vuc` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `truong_thong_tin` (
  `truong_id` int(11) NOT NULL,
  `dia_chi` varchar(255) NOT NULL default '',
  `hieu_truong` varchar(150) NOT NULL default '',
  `quan_huyen` varchar(100) NOT NULL default '',
  `loai_hinh` varchar(30) NOT NULL default 'unknown',
  `si_so` int(11) default NULL,
  `trang_thai` varchar(20) NOT NULL default 'active',
  PRIMARY KEY  (`truong_id`),
  CONSTRAINT `truong_thong_tin_ibfk_1` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `tui_bai_thi` (
  `id` int(11) NOT NULL,
  `ma_tui` varchar(30) NOT NULL,
  `phong_id` int(11) NOT NULL,
  `mon_id` int(11) NOT NULL,
  `trang_thai` enum('chua_cap','da_cap','da_huy','dang_cham','da_cham') NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `ma_tui` (`ma_tui`),
  UNIQUE KEY `uq_tui_mon` (`phong_id`,`mon_id`),
  KEY `mon_id` (`mon_id`),
  CONSTRAINT `tui_bai_thi_ibfk_1` FOREIGN KEY (`phong_id`) REFERENCES `phong_thi` (`id`),
  CONSTRAINT `tui_bai_thi_ibfk_2` FOREIGN KEY (`mon_id`) REFERENCES `mon_thi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `users` (
  `id` int(11) NOT NULL auto_increment,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `hoten` varchar(100) NOT NULL,
  `role` enum('thisinh','canbo','thuky','admin','coithi','chamthi') NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=214 DEFAULT CHARSET=utf8;
CREATE TABLE `workflow_time_config` (
  `dot_id` int(11) NOT NULL,
  `config` text NOT NULL,
  `revision` int(11) NOT NULL default '1',
  `updated_by` int(11) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY  (`dot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `workflow_time_log` (
  `id` int(11) NOT NULL auto_increment,
  `dot_id` int(11) NOT NULL,
  `stage_key` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `change_text` text NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY  (`id`),
  KEY `idx_wt_dot` (`dot_id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8;
CREATE TABLE `xet_tuyen_duyet_dot` (
  `dot_id` int(11) NOT NULL,
  `chu_ky` char(40) NOT NULL,
  `nguoi_duyet` int(11) NOT NULL,
  `duyet_luc` datetime NOT NULL,
  `ghi_chu` text,
  PRIMARY KEY  (`dot_id`),
  KEY `nguoi_duyet` (`nguoi_duyet`),
  CONSTRAINT `xet_tuyen_duyet_dot_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `xet_tuyen_duyet_dot_ibfk_2` FOREIGN KEY (`nguoi_duyet`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `xet_tuyen_duyet_truong` (
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) NOT NULL,
  `chu_ky` char(40) NOT NULL,
  `da_kiem_tra` tinyint(4) NOT NULL default '0',
  `trang_thai` varchar(20) NOT NULL default 'chua_duyet',
  `nguoi_kiem_tra` int(11) default NULL,
  `kiem_tra_luc` datetime default NULL,
  `nguoi_duyet` int(11) default NULL,
  `duyet_luc` datetime default NULL,
  `ghi_chu` text,
  PRIMARY KEY  (`dot_id`,`truong_id`),
  KEY `truong_id` (`truong_id`),
  KEY `nguoi_kiem_tra` (`nguoi_kiem_tra`),
  KEY `nguoi_duyet` (`nguoi_duyet`),
  CONSTRAINT `xet_tuyen_duyet_truong_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `xet_tuyen_duyet_truong_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`),
  CONSTRAINT `xet_tuyen_duyet_truong_ibfk_3` FOREIGN KEY (`nguoi_kiem_tra`) REFERENCES `users` (`id`),
  CONSTRAINT `xet_tuyen_duyet_truong_ibfk_4` FOREIGN KEY (`nguoi_duyet`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `xet_tuyen_nhat_ky` (
  `id` int(11) NOT NULL auto_increment,
  `dot_id` int(11) NOT NULL,
  `truong_id` int(11) default NULL,
  `user_id` int(11) NOT NULL,
  `thao_tac` varchar(40) NOT NULL,
  `noi_dung` text NOT NULL,
  `chu_ky` char(40) NOT NULL,
  `thoi_gian` timestamp NOT NULL default CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`),
  KEY `dot_id` (`dot_id`),
  KEY `truong_id` (`truong_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `xet_tuyen_nhat_ky_ibfk_1` FOREIGN KEY (`dot_id`) REFERENCES `dot_tuyen_sinh` (`id`),
  CONSTRAINT `xet_tuyen_nhat_ky_ibfk_2` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`),
  CONSTRAINT `xet_tuyen_nhat_ky_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
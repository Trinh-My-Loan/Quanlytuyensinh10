-- Applied once in a NEW build database. Existing installations need an orphan audit first.
-- Keep audit logs without a room FK: room deletion intentionally preserves their history.
ALTER TABLE don_phuc_khao
 ADD CONSTRAINT fk_full_appeal_profile FOREIGN KEY (ho_so_id) REFERENCES ho_so(id),
 ADD CONSTRAINT fk_full_appeal_paper FOREIGN KEY (bai_thi_id) REFERENCES bai_thi(id);
ALTER TABLE ghep_phach
 ADD CONSTRAINT fk_full_matching_paper FOREIGN KEY (bai_thi_id) REFERENCES bai_thi(id),
 ADD CONSTRAINT fk_full_matching_user FOREIGN KEY (nguoi_ghep) REFERENCES users(id);
ALTER TABLE admission_publication
 ADD CONSTRAINT fk_full_publication_period FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
 ADD CONSTRAINT fk_full_publication_user FOREIGN KEY (updated_by) REFERENCES users(id);
ALTER TABLE workflow_time_config
 ADD CONSTRAINT fk_full_workflow_period FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
 ADD CONSTRAINT fk_full_workflow_user FOREIGN KEY (updated_by) REFERENCES users(id);
ALTER TABLE workflow_time_log
 ADD CONSTRAINT fk_full_workflow_log_period FOREIGN KEY (dot_id) REFERENCES dot_tuyen_sinh(id),
 ADD CONSTRAINT fk_full_workflow_log_user FOREIGN KEY (user_id) REFERENCES users(id);
-- Support common reverse lookups and history lists without changing business keys.
ALTER TABLE nhat_ky_phach ADD INDEX idx_full_phach_history (bai_thi_id,thoi_gian);
ALTER TABLE ho_so ADD INDEX idx_full_profile_status (ky_thi_id,trang_thai);
ALTER TABLE nguyen_vong ADD INDEX idx_full_wish_school (dot_id,truong_id,thu_tu);
ALTER TABLE ket_qua_xet_tuyen ADD INDEX idx_full_result_school (dot_id,truong_trung_tuyen_id,trang_thai);
ALTER TABLE ho_so_tai_lieu ADD INDEX idx_full_document_state (dot_id,trang_thai);
ALTER TABLE sbd_lich_su ADD INDEX idx_full_sbd_history (dot_id,ho_so_id,thoi_gian);
ALTER TABLE xet_tuyen_nhat_ky ADD INDEX idx_full_admission_history (dot_id,thoi_gian);

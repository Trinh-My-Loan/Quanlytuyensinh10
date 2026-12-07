-- Apply once to existing installations before deploying period-scoped appeals.
ALTER TABLE don_phuc_khao
  ADD COLUMN dot_id INT NULL,
  ADD INDEX idx_appeal_period_status (dot_id,trang_thai);

-- Recover legacy submissions only where the candidate has one result period.
UPDATE don_phuc_khao pk
JOIN (
  SELECT ho_so_id, MIN(dot_id) AS dot_id
  FROM ket_qua_xet_tuyen
  GROUP BY ho_so_id
  HAVING COUNT(DISTINCT dot_id)=1
) k ON k.ho_so_id=pk.ho_so_id
SET pk.dot_id=k.dot_id
WHERE pk.dot_id IS NULL;

-- Chỉ đọc dữ liệu để đối chiếu sau khi import ql_tuyensinh10.sql.
SET NAMES utf8;
USE ql_tuyensinh10;

-- 1. Đăng ký nguyện vọng: thông tin tài khoản thuytrang.
SELECT u.username, ts.* FROM thi_sinh ts
JOIN users u ON u.id=ts.user_id WHERE u.username='thuytrang';
SELECT hs.so_bao_danh, ts.ho_ten, nv.thu_tu, t.ten_truong
FROM nguyen_vong nv JOIN ho_so hs ON hs.id=nv.ho_so_id
JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id
JOIN truong t ON t.id=nv.truong_id
ORDER BY hs.so_bao_danh,nv.thu_tu;

-- 2. Phách: bộ lọc địa điểm -> phòng -> môn -> túi.
-- TUI-TOAN-02: cấp mới; TUI-VAN-02: có thể hủy vì chưa có điểm;
-- TUI-ANH-02: đã hủy, có thể cấp lại; TUI-TOAN-01: đã chấm, phải chặn hủy.
SELECT dd.ma_dia_diem, p.ten_phong, m.ten_mon, t.ma_tui,
       t.trang_thai, bt.ma_bai_thi, hs.so_bao_danh,
       bt.so_phach, bt.trang_thai_phach, bt.vang_thi, d.diem
FROM tui_bai_thi t JOIN phong_thi p ON p.id=t.phong_id
JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id
JOIN mon_thi m ON m.id=t.mon_id
LEFT JOIN bai_thi bt ON bt.tui_id=t.id
LEFT JOIN ho_so hs ON hs.id=bt.ho_so_id
LEFT JOIN diem_thi d ON d.bai_thi_id=bt.id
ORDER BY dd.id,p.id,m.id,bt.id;
SELECT * FROM nhat_ky_phach ORDER BY bai_thi_id,thoi_gian;

-- 3. Nhập điểm: không đổi điểm NULL của bài vắng thành 0.
SELECT hs.so_bao_danh,ts.ho_ten,
 MAX(CASE WHEN bt.mon_id=1 THEN d.diem END) AS diem_toan,
 MAX(CASE WHEN bt.mon_id=2 THEN d.diem END) AS diem_van,
 MAX(CASE WHEN bt.mon_id=3 THEN d.diem END) AS diem_ngoai_ngu,
 SUM(bt.vang_thi) AS so_mon_vang,
 CASE WHEN COUNT(d.diem)=3 AND SUM(bt.vang_thi)=0
 THEN SUM(d.diem*km.he_so)+hs.diem_uu_tien+COALESCE(kv.diem_uu_tien,0) ELSE NULL END AS tong_diem,
 CASE WHEN COUNT(d.diem)=3 AND MIN(d.diem)>0 AND SUM(bt.vang_thi)=0
 THEN 'du_diem_xet' ELSE 'chua_du_dieu_kien' END AS dieu_kien
FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id
LEFT JOIN khu_vuc kv ON kv.id=hs.khu_vuc_id
LEFT JOIN bai_thi bt ON bt.ho_so_id=hs.id
LEFT JOIN diem_thi d ON d.bai_thi_id=bt.id
LEFT JOIN ky_thi_mon km ON km.ky_thi_id=hs.ky_thi_id AND km.mon_id=bt.mon_id
GROUP BY hs.id,hs.so_bao_danh,ts.ho_ten,hs.diem_uu_tien,kv.diem_uu_tien;

-- 4. Xét tuyển: chỉ tiêu, số đăng ký NV1, tỷ lệ chọi tính từ dữ liệu thật.
SELECT t.ma_truong,t.ten_truong,ct.so_luong,
 COUNT(nv.id) AS dang_ky_nv1,
 ROUND(COUNT(nv.id)/ct.so_luong,2) AS ty_le_choi,
 ct.diem_chuan_nv1,ct.diem_chuan_nv2,ct.diem_chuan_nv3
FROM chi_tieu ct JOIN truong t ON t.id=ct.truong_id
LEFT JOIN nguyen_vong nv ON nv.truong_id=ct.truong_id
 AND nv.dot_id=ct.dot_id AND nv.thu_tu=1
WHERE ct.dot_id=1
GROUP BY t.id,t.ma_truong,t.ten_truong,ct.so_luong,
 ct.diem_chuan_nv1,ct.diem_chuan_nv2,ct.diem_chuan_nv3;
SELECT hs.so_bao_danh,ts.ho_ten,kq.diem_xet_tuyen,t.ten_truong,
 kq.thu_tu_trung_tuyen,kq.trang_thai,kq.da_cong_bo,kq.ghi_chu
FROM ket_qua_xet_tuyen kq JOIN ho_so hs ON hs.id=kq.ho_so_id
JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id
LEFT JOIN truong t ON t.id=kq.truong_trung_tuyen_id;

-- 5. Các kiểm tra toàn vẹn sau phải trả về 0 dòng.
SELECT nv.id FROM nguyen_vong nv JOIN truong t ON t.id=nv.truong_id
JOIN ho_so hs ON hs.id=nv.ho_so_id
JOIN dot_tuyen_sinh dt ON dt.id=nv.dot_id
WHERE nv.thu_tu NOT BETWEEN 1 AND 3 OR t.cap_hoc<>'THPT'
 OR hs.ky_thi_id<>dt.ky_thi_id;
SELECT bt.id FROM bai_thi bt JOIN tui_bai_thi t ON t.id=bt.tui_id
JOIN phong_thi p ON p.id=t.phong_id
JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id
JOIN ho_so hs ON hs.id=bt.ho_so_id
LEFT JOIN phan_phong pp ON pp.ho_so_id=hs.id
WHERE bt.mon_id<>t.mon_id OR dd.ky_thi_id<>hs.ky_thi_id
 OR pp.ho_so_id IS NULL OR pp.phong_id<>t.phong_id
 OR (bt.trang_thai_phach='da_cap' AND bt.so_phach IS NULL)
 OR (bt.trang_thai_phach<>'da_cap' AND bt.so_phach IS NOT NULL);
SELECT d.bai_thi_id FROM diem_thi d JOIN bai_thi bt ON bt.id=d.bai_thi_id
WHERE d.diem<0 OR d.diem>10 OR (bt.vang_thi=1 AND d.diem IS NOT NULL)
 OR (d.diem IS NOT NULL AND bt.trang_thai_phach<>'da_cap');

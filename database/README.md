# Database tuyển sinh lớp 10

## Cài mới đầy đủ bằng một file

Import **`database/ql_tuyensinh10_full.sql`** để có đầy đủ cấu trúc cho ứng dụng
hiện tại: 52 bảng InnoDB, 94 khóa ngoại và dữ liệu demo. Không cần import thêm
từng migration cho lần cài mới này. File đã được khôi phục thử trên MySQL
5.0.51b với kiểm tra khóa ngoại luôn bật, kiểm tra bản ghi mồ côi và đối chiếu
số lượng bản ghi sau xuất/nhập.

File này dành cho **database mới/rỗng**. Không import lên database đang có dữ liệu:
các lệnh CREATE TABLE cố ý không bỏ qua bảng tồn tại; file không DROP, TRUNCATE
hay tự thay thế dữ liệu thật. Database đang chạy chưa được nâng cấp bởi thay đổi này.
Trong phpMyAdmin, tab Import chạy file đầy đủ; tên database mặc định là
`ql_tuyensinh10`, khớp cấu hình ứng dụng. Nếu cần tên khác, đổi hai lệnh CREATE
DATABASE/USE đầu file và đặt biến môi trường `QL_DATABASE_NAME` tương ứng.

Các tài khoản minh họa gồm `ngocluong`, `myloan`, `hieunghia`, `thuytrang`, mật khẩu
`123456`. Toàn bộ thông tin trường, thí sinh, điểm và kết quả trong file là dữ liệu
mô phỏng. Lịch mẫu có ngày cố định; cấu hình lại đợt khi thử đăng ký ở thời điểm khác.
Đây là schema tương thích mã nguồn hiện tại, không phải bản triển khai của ERD
đề xuất 27 bảng trong tài liệu Word. Quy tắc điểm, thời gian, đúng kỳ/đợt và quyền
thao tác tiếp tục được kiểm tra ở tầng PHP; MySQL 5.0 không thực thi CHECK.
Mật khẩu demo giữ cách lưu cũ để tương thích trang đăng nhập hiện tại; chuyển
sang băm mật khẩu cần cập nhật đồng thời luồng đăng nhập/đổi mật khẩu/nhập tài khoản.

### Phạm vi cấu trúc đã hợp nhất

| Nhóm | Các bảng chính và mở rộng |
| --- | --- |
| Tài khoản, trường, kỳ thi | users, truong, truong_thong_tin, ky_thi, dot_tuyen_sinh, dot_cau_hinh, mon_thi, ky_thi_mon, khu_vuc |
| Hồ sơ thí sinh | thi_sinh, thi_sinh_anh, ho_so, ho_so_tiep_nhan, ho_so_tai_lieu, ho_so_tai_lieu_phan, nguyen_vong, don_phuc_khao |
| Địa điểm, phòng và SBD | dia_diem_thi, dia_diem_dot, dia_diem_thcs, dia_diem_thong_tin, phong_thi, phong_thi_bo_sung, phong_thi_can_bo, phong_thi_van_hanh, phong_thi_nhat_ky, phan_phong, sbd_lich_su |
| Cán bộ và phân công | can_bo_ho_so, hoi_dong, hoi_dong_dot, hoi_dong_thanh_vien, phan_cong, cham_thi_phan_cong, cham_thi_to, cham_thi_tui |
| Bài thi và chấm thi | tui_bai_thi, bai_thi, nhat_ky_phach, diem_thi, ghep_phach |
| Chỉ tiêu và kết quả | chi_tieu, chi_tieu_bo_sung, chi_tieu_lich_su, ket_qua_xet_tuyen, xet_tuyen_duyet_truong, xet_tuyen_duyet_dot, xet_tuyen_nhat_ky, admission_publication |
| Thời gian, thông báo | workflow_time_config, workflow_time_log, thong_bao |

Các bảng mở rộng 1–1 được giữ để ứng dụng không phải đổi câu truy vấn. Nhật ký
xóa phòng lưu mã/tên phòng làm bản chụp lịch sử, không ép FK về phòng đã xóa.
Hồ sơ chưa cấp SBD được lưu NULL, vẫn có khóa duy nhất SBD theo kỳ thi.

### Tái tạo và kiểm chứng

`full_manifest.json` xác định thứ tự nguồn; `build_full.py` ghép các migration
trong database tạm mới, kiểm tra PK/FK/InnoDB và xuất trạng thái cuối thành SQL
thuần, không chứa chuỗi ALTER/migration phải chạy tiếp. Không đọc dữ liệu từ
database chính. Cần Python 3, PHP CLI và MySQL CLI; đường dẫn MySQL mặc định
theo WAMP hiện có, có thể đổi bằng `--mysql`.

```powershell
python database/build_full.py
python tests/verify_full_database.py
python tests/full_database_http.py
```

Báo cáo nằm trong `tests/runtime/database-full/`. Hai chương trình kiểm thử chỉ
dùng database tên ngẫu nhiên do bước build tạo; không dùng hoặc đặt lại database
`ql_tuyensinh10_integration` đang có. `verify_full_database.py --cleanup` chạy lại
kiểm thử rồi xóa đúng database tạm đã ghi trong báo cáo. Chỉ dọn sau khi đã chạy
xong kiểm tra HTTP. Những file SQL cũ bên dưới giữ lại cho bảo trì dữ liệu cũ.

## SQL và dữ liệu demo cũ

Import `ql_tuyensinh10.sql` bằng phpMyAdmin hoặc MySQL client với charset UTF-8.
Script hỗ trợ MySQL 5.0, không xóa bảng; chạy lại giữ dữ liệu đã có bằng
`INSERT IGNORE`. Script không cập nhật lại các bản ghi mẫu đã bị chỉnh sửa.
Database có sẵn bảng cùng tên nhưng khác cấu trúc cần được đối chiếu trước khi import.

Tài khoản mẫu: `thuytrang` (thí sinh), `ngocluong` (admin quản lý phách),
`myloan` (cán bộ), `hieunghia` (thư ký). Mật khẩu mẫu: `123456`.
Hồ sơ Thùy Trang (`thuytrang`) và Nguyễn Phương Anh (`dakao`, Phường Đa Kao) có tài khoản đăng nhập; các hồ sơ còn lại
dùng kiểm thử tra cứu và nghiệp vụ cán bộ.

| Giao diện | Bảng liên quan |
| --- | --- |
| Đăng ký nguyện vọng | thi_sinh, truong, ho_so, nguyen_vong, dot_tuyen_sinh |
| Quản lý phách / thư ký | dia_diem_thi, phong_thi, phan_phong, mon_thi, tui_bai_thi, bai_thi, nhat_ky_phach |
| Nhập điểm / import Excel | diem_thi, bai_thi, ho_so, thi_sinh, ky_thi_mon |
| Xét tuyển / công bố | chi_tieu, nguyen_vong, ket_qua_xet_tuyen, dot_tuyen_sinh |
| Trang cán bộ | ky_thi, hoi_dong, phan_cong và thống kê từ các bảng nghiệp vụ |
| Cổng thông tin | thong_bao, truong, chi_tieu |

Chạy `test_chuc_nang.sql` để xem dữ liệu liên kết và kiểm tra toàn vẹn.

Các tình huống mẫu:

- 300001: Thùy Trang, tổng 25.5, trúng tuyển NV1.
- 300002: tổng 22.5, không đạt NV1, trúng tuyển NV2.
- 300003: điểm Toán 0, không đủ điều kiện theo quy tắc demo.
- 300004: vắng Ngoại ngữ, điểm môn này NULL.
- 300005: chưa có điểm; túi Toán chưa cấp phách, Văn đã cấp, Anh đã hủy.
- 300006: hồ sơ nháp, thiếu liên hệ, chưa có nguyện vọng hoặc phòng thi.
- Điểm thi DD02 / P001 chưa có túi, dùng test bộ lọc không có dữ liệu.

Mọi lịch, địa chỉ, chỉ tiêu, điểm chuẩn và kết quả đều là dữ liệu mô phỏng.
Tổng số hiển thị cứng trên HTML (85,420 hồ sơ...) không đại diện cho dữ liệu mẫu.
Kết quả xét tuyển được lưu sẵn để test tra cứu, script không chạy thuật toán xét tuyển.
Trạng thái và ngày tháng cố định để test nhiều tình huống, không dựa trên ngày hiện tại.

Các trang đã chuyển sang PHP, dùng `app.php` xử lý và `view.php` hiển thị.
Backend kiểm tra quyền, token chống giả mạo yêu cầu, kỳ thi của hồ sơ,
thứ tự NV 1–3, trường có chỉ tiêu, điểm 0–10 bước 0.25 và thời hạn đăng ký.
Cấp/hủy phách dùng transaction và khóa bản ghi, không cấp cho bài vắng,
không hủy bài đã có bản ghi điểm hoặc túi đang/đã chấm; giữ phách cũ trong nhật ký.
Index lịch sử cũ được nâng cấp để cho phép cấp/hủy/cấp lại trong cùng một giây.
Số phách đang sử dụng có UNIQUE toàn hệ thống và phần cấp tự động tránh tái sử dụng phách cũ.

Bộ dữ liệu bổ sung cho nhập điểm: `dulieu_nhapdiem.sql` (cũng có trong file SQL chính).
Gồm 10 thí sinh SBD 310001–310010, 6 túi `TUI-DEMO-TOAN/VAN/ANH-01/02`,
mỗi túi 5 bài đã cấp số phách riêng và chưa có điểm. Các túi thuộc kỳ thi THPT 2026–2027,
điểm thi DD02, phòng DEMO-P01 và DEMO-P02.
Tải mẫu theo túi để có sẵn SoPhach, chỉ điền Diem rồi upload CSV UTF-8.
Import SQL lại không thay đổi điểm đã nhập.

Phách thống nhất dạng 4 chữ số: 2 chữ số đầu lấy từ phần số của mã túi,
2 chữ số cuối ngẫu nhiên 00–99. Ví dụ TUI-TOAN-01 → 0147.
Mã được lưu dưới dạng chuỗi để giữ số 0 đầu. Không trùng toàn hệ thống
và không tái sử dụng phách đã hủy. Mỗi đầu mã có tối đa 100 số;
nếu đã hết dải, thao tác bị từ chối và rollback toàn túi.
Chạy `php database/doidang_phach.php` để nâng cấp toàn bộ mã cũ và lịch sử,
giữ nguyên điểm, ID bài thi và liên kết túi/thí sinh. Chạy lại không đổi mã đã đúng.
`doidang_phach.sql` cung cấp ánh xạ cho các mã mẫu cũ; file SQL chính và
`dulieu_nhapdiem.sql` cũng chứa nâng cấp này trước khi thêm lịch sử mẫu.
`phach_seed_map.php` giữ ánh xạ mẫu ổn định khi import lại.
Sau khi đổi phải tải lại CSV; file dùng mã cũ không còn hợp lệ.

`khu_vuc.sql` bổ sung bảng khu vực và liên kết từ trường/hồ sơ.
Điểm mặc định 0 để cán bộ nhập mức áp dụng; dữ liệu mẫu không gán mức ưu tiên chính thức.
Ưu tiên khu vực theo hồ sơ được cộng thêm vào điểm thi × hệ số và các ưu tiên khác khi xét tuyển.
Các SQL seed chính/nhập điểm đã tích hợp migration; INSERT có danh sách cột để tương thích schema nâng cấp.

SBD được ghép từ 2 số cuối mã địa điểm + phần số mã phòng (bỏ chữ và dấu phân cách) + số ghế/STT tối thiểu 3 chữ số; ví dụ DD01 + P001 + 001 = 01001001. Khi thêm hồ sơ hoặc đổi phòng, chạy php database/capnhat_sbd.php để đồng bộ. capnhat_sbd.sql là bản cập nhật cho dữ liệu hiện tại; đã tích hợp trong SQL tổng hợp và dữ liệu thử phách.
# Giới tính hồ sơ demo

## Giám thị phụ trách phòng DEMO

Tại thư mục gốc dự án, chạy `php seed_room_invigilators.php` để bổ sung nhân sự mẫu
và hai giám thị cho mỗi phòng trong kỳ `DEMO-PHONG-CRUD`, theo từng môn có lịch thi.
`--dry-run` kiểm tra rồi rollback. Chạy lại không tạo trùng; giữ phân công đã có và bỏ qua phòng bảo trì.
Nhân sự mang mã `DEMO_GT_*`, không có SĐT thật và không được cấp mật khẩu đăng nhập qua script này.

Nếu chưa có cột giới tính, chạy `gioitinh_thisinh.sql` trước. Chạy
`gioitinh_demo.sql` để bổ sung giới tính mẫu cho sáu hồ sơ demo ban đầu
(`HS000123`–`HS000128`). Script chỉ điền giá trị trống, kiểm tra cả mã học sinh
và số định danh demo, không ghi đè giới tính đã nhập.

# Thông tin vận hành địa điểm thi

Chạy `dia_diem_thong_tin.sql` sau `quanly_diadiem.sql` và `canbo_hoidong.sql` để lưu quận/huyện, trưởng điểm thi, SĐT và trạng thái vận hành. Script không thêm dữ liệu giả. Địa điểm chưa có thông tin vận hành được xem là đang hoạt động để tương thích dữ liệu cũ.

Trang Địa điểm thi thống kê theo đợt, lọc theo từ khóa/quận huyện/trạng thái và xuất CSV theo bộ lọc. Mở dấu `⋯` ở mỗi dòng để cập nhật thông tin vận hành hoặc sửa/xóa địa điểm. Điểm tạm ngưng/bảo trì bị chặn thay đổi phòng và phân công qua chức năng phòng thi.

# Chỉ tiêu tuyển sinh

Chạy `chi_tieu_dashboard.sql` để bổ sung loại hình, khu vực, cơ cấu và trạng thái chỉ tiêu cùng lịch sử điều chỉnh. Dữ liệu cũ giữ nguyên tổng chỉ tiêu/điểm chuẩn; loại hình chưa biết hiển thị “Chưa cập nhật”, trạng thái mặc định “Chờ phê duyệt”.

Trang `panel=chitieu` cho phép cập nhật từng trường, xem lịch sử và xuất CSV theo bộ lọc. Phân bổ tự động áp dụng cho mọi trường đã có chỉ tiêu trong đợt, theo tỷ trọng đăng ký NV1, tối thiểu một chỉ tiêu/trường; chia đều khi chưa có đăng ký. Có xem trước, xác nhận và kiểm tra dữ liệu thay đổi đồng thời. Cơ cấu chuyên/ưu tiên giữ tỷ lệ cũ, làm tròn xuống; diện chuẩn nhận phần dư. Phân bổ chuyển trạng thái thành “Điều chỉnh”.

Lưu hoặc phân bổ chỉ tiêu chỉ được phép ở đợt `mo`/`khoa`, ghi người thao tác và dữ liệu trước/sau, xóa kết quả xét tuyển của đợt để xét lại. Phê duyệt là trạng thái quản lý chỉ tiêu; quy tắc xét tuyển hiện có vẫn sử dụng tổng chỉ tiêu đã lưu.

# Cấp số báo danh

Chạy `sbd_lich_su.sql` sau `hoso_chua_cap_sbd.sql` để ghi nhận các thao tác cấp/đổi/xóa SBD của trang `panel=sbd`. Trường `so_bao_danh` cần cho phép NULL; ràng buộc duy nhất theo kỳ thi được giữ nguyên.

Danh sách gồm hồ sơ đã duyệt/khóa và có nguyện vọng trong đợt. Thống kê theo tìm kiếm/phòng/khu vực, bảng lọc thêm trạng thái cấp SBD. Cấp tự động chỉ điền hồ sơ chưa có số, theo họ tên/mã hồ sơ, bỏ qua số đã tồn tại trong toàn kỳ thi. Khi không chọn dòng, thao tác tự động dùng toàn bộ bộ lọc; xóa luôn yêu cầu chọn cụ thể và xác nhận. Gán thủ công và xóa kiểm tra SBD cũ để tránh ghi đè thay đổi đồng thời.

Chỉ cho sửa ở đợt `mo`/`khoa`, kỳ thi `nhan_ho_so`/`khoa_ho_so`; hồ sơ có bài thi hoặc kết quả xét tuyển bị chặn thay đổi SBD. Phòng/ghế vẫn liên kết bằng mã hồ sơ nên được giữ nguyên khi đổi số. Phân phòng và cấp SBD qua chức năng phòng thi hiện có vẫn được giữ lại.

# Danh mục trường THCS/THPT

Chạy `truong_thong_tin.sql` để lưu địa chỉ, hiệu trưởng, quận/huyện, loại hình, sĩ số và trạng thái. Trang `panel=truong` cho phép thêm/sửa, lọc, chọn nhóm trường và xuất CSV. Thông tin chưa nhập hiển thị “Chưa cập nhật”; sĩ số trống được lưu NULL. Chỉ tiêu tham chiếu lấy từ đợt có ngày mở gần nhất, không cộng nhiều đợt.

Nút Nhập dữ liệu / Đồng bộ cung cấp mẫu CSV UTF-8 với 10 cột cố định, không có `cap_hoc`, tối đa 500 trường/2 MB. Chọn cấp học THCS/THPT trên giao diện cho trường mới; trường đã tồn tại giữ nguyên cấp học. Mã trường dùng để nhận diện; trường trùng mã chỉ được cập nhật khi bật lựa chọn đồng bộ, ô trống sẽ ghi đè giá trị cũ. Lần nhập chạy trong một transaction; lỗi bất kỳ sẽ rollback toàn bộ. Không tự tạo dữ liệu giả. Trường có hồ sơ, chỉ tiêu, điểm thi, cán bộ hoặc cấu hình đợt liên quan không được đổi cấp học.

Trạng thái ở đây là thông tin của danh mục; tạm ngưng không tự gỡ dữ liệu tuyển sinh đang liên kết. Loại hình và quận/huyện được nhập trực tiếp, không suy đoán từ tên trường.


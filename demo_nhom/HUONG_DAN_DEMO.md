# Demo nhóm: 4 chức năng tuyển sinh lớp 10

Bộ dữ liệu đã được thêm vào database WAMP `ql_tuyensinh10`. Dùng duy nhất đợt **DEMO NHÓM - Đăng ký - Phách - Điểm - Xét tuyển** (ID 9100) trong suốt buổi demo. Dữ liệu chính và kỳ TEST cũ được giữ nguyên.

## Tài khoản và phân công

Tất cả tài khoản dưới đây có mật khẩu `123456`.

| Người trình bày | Chức năng | Tài khoản |
| --- | --- | --- |
| Thành viên 1 | Đăng ký, sắp xếp, lưu nguyện vọng | `demo_ts01` |
| Thành viên 2 | Xem, cấp, hủy và cấp lại phách | `demo_thuky` |
| Thành viên 3 | Tải mẫu, kiểm tra file, xem trước và lưu điểm | `demo_thuky` |
| Thành viên 4 | Tổng hợp, khảo sát, xét NV1/NV2/NV3, công bố | `demo_canbo` |

Các tài khoản `demo_ts02` đến `demo_ts06` dùng kiểm tra thêm từng tình huống. Mỗi tài khoản chỉ có một hồ sơ demo. Dùng trình duyệt hoặc cửa sổ ẩn danh riêng cho mỗi vai trò; các tab cùng trình duyệt dùng chung phiên đăng nhập.

## Kịch bản 1 — Đăng ký nguyện vọng (2 phút)

1. Đăng nhập `demo_ts01`. Kiểm tra SBD **88001001**, đợt **DEMO NHÓM**.
2. Chọn khu vực để lọc danh sách trường, thử tìm tên trường.
3. Chọn đúng thứ tự: **NV1 Nguyễn Thượng Hiền → NV2 Gia Định → NV3 Bùi Thị Xuân**.
4. Thử chuyển lên/xuống, xóa và thêm lại; tối đa 3 trường khác nhau.
5. Nhấn **Lưu nguyện vọng**, tải lại trang để chứng minh dữ liệu đã lưu.

Năm hồ sơ còn lại đã có sẵn cùng thứ tự nguyện vọng. Không tự điền nguyện vọng cho hồ sơ đầu tiên để nhóm có thể thao tác trực tiếp.

## Kịch bản 2 — Quản lý phách (2 phút)

1. Đăng nhập `demo_thuky`, mở **Quản lý phách**.
2. Chọn **Điểm thi DEMO NHÓM 4 chức năng → P001**.
3. Chọn **Toán → TUI-DEMO-81-TOAN**, cấp phách và xác nhận: 6 bài được cấp, mã bắt đầu `81`.
4. Qua **Hủy phách**, nhập lý do “Demo cấp lại phách”, xác nhận hủy; sau đó cấp lại và xem lịch sử. Phách mới khác phách đã hủy.
5. Cấp phách **Ngữ Văn → TUI-DEMO-82-VAN**: 6 bài, mã bắt đầu `82`.
6. Cấp phách **Ngoại Ngữ → TUI-DEMO-83-ANH**: 5 bài, mã bắt đầu `83`. Hồ sơ 88001005 vắng môn này nên bị bỏ qua.

Sau khi đã nhập điểm vào túi, chức năng hủy phách bị chặn đúng nghiệp vụ.

## Kịch bản 3 — Nhập điểm, kiểm tra và lưu (3 phút)

1. Qua **Nhập điểm thi (Excel)**. Chọn lần lượt môn và đúng túi DEMO 81/82/83.
2. Tải mẫu để minh họa: số phách được lấy từ chức năng cấp phách.
3. Để có 3 file đã điền điểm theo kịch bản, mở terminal tại thư mục `Quanlytuyensinh10` và chạy:

```powershell
php database/tao_csv_demo_nhom.php
```

4. Ba file `diem-TUI-DEMO-81-TOAN.csv`, `diem-TUI-DEMO-82-VAN.csv`, `diem-TUI-DEMO-83-ANH.csv` được tạo trong thư mục `demo_nhom` với đúng phách hiện tại. Nếu cấp lại phách, phải chạy lại lệnh để tạo file mới.
5. Upload từng file → **Kiểm tra file điểm** → xem danh sách → **Lưu điểm vào túi**. Chỉ kiểm tra chưa ghi database.
6. File Ngoại Ngữ cố tình để trống điểm của SBD 88001006 để demo thông báo thiếu điểm. Chỉ 4 dòng có điểm sẽ được lưu, bài vắng không xuất hiện trong file.
7. Sau khi lưu Toán, có thể mở bảng tổng hợp để chứng minh điểm Toán đã hiện trong khi Văn/Anh vẫn “Chưa nhập”. Tiếp tục lưu hai môn còn lại.

Có thể tự điền điểm theo bảng bên dưới nếu không dùng lệnh tạo CSV. Giữ nguyên cột SoPhach và lưu CSV UTF-8. Không nhập SBD vào cột SoPhach.

## Kịch bản 4 — Xét tuyển và công bố (3 phút)

1. Đăng nhập `demo_canbo`, mở [đợt DEMO NHÓM](http://localhost:88/tuyensinh10/Quanlytuyensinh10/HTML/xt.php?dot_id=9100&tab=0).
2. **Kết quả tổng hợp:** kiểm tra từng môn, tổng điểm, nguyện vọng và lý do không đủ điều kiện.
3. **Khảo sát & mô phỏng:** chọn nhóm đủ điều kiện; thử ngưỡng 24, chỉ tiêu 2. Đây là mô phỏng, không lưu kết quả chính thức.
4. **Tiến hành xét tuyển:** nhấn **Chạy Xét Tuyển Tự Động 3 Đợt**.
5. **Kiểm tra & phê duyệt:** mỗi trường có chỉ tiêu 1 và dự kiến đạt 1/1. Nhấn tên trường để xem thí sinh trúng tuyển, NV và điểm xếp giảm dần.
6. Nhấn **Xác nhận phê duyệt** để công bố. Đợt vẫn mở theo cấu hình hiện tại của dự án.
7. Có thể đăng nhập tài khoản thí sinh để xem kết quả đã công bố. Nếu thay đổi điểm/nguyện vọng sau đó, cần chạy lại xét tuyển rồi công bố lại vì kết quả cũ bị xóa.

## Dữ liệu và kết quả dự kiến

Điểm ưu tiên của bộ demo là 0. Mỗi trường có chỉ tiêu **1**. Ngưỡng NV1/NV2/NV3: Nguyễn Thượng Hiền **26/27/28**, Gia Định **23/24/25**, Bùi Thị Xuân **19/20/21**. Đây là cấu hình mô phỏng của nhóm.

| Tài khoản | SBD | Toán | Văn | Anh | Tổng | Kết quả dự kiến |
| --- | --- | --- | --- | --- | --- | --- |
| demo_ts01 | 88001001 | 9 | 9 | 9 | 27 | NV1 Nguyễn Thượng Hiền, sau khi lưu NV ở bước 1 |
| demo_ts02 | 88001002 | 8 | 8 | 8 | 24 | NV2 Gia Định |
| demo_ts03 | 88001003 | 7 | 7 | 7 | 21 | NV3 Bùi Thị Xuân |
| demo_ts04 | 88001004 | 0 | 8 | 8 | 16 | Không đủ điều kiện do Toán 0 |
| demo_ts05 | 88001005 | 8 | 8 | Vắng thi | Chưa đủ | Không đủ điều kiện do vắng Ngoại Ngữ |
| demo_ts06 | 88001006 | 8 | 8 | Để trống | Chưa đủ | Không đủ điều kiện do thiếu Ngoại Ngữ |

Nếu kết quả khác bảng này, kiểm tra đúng đợt, NV đã lưu, cả 3 file đã nhấn Lưu và ngưỡng/chỉ tiêu chưa bị đổi.

## Cài trên máy khác

1. Import `database/ql_tuyensinh10.sql` để có cấu trúc và dữ liệu nền.
2. Import `database/demo_nhom_4_chuc_nang.sql` để có bộ demo nhóm.
3. Kiểm tra `db.php` trỏ đúng database. Mở trang đăng nhập trên WAMP.

Script demo dùng INSERT IGNORE: import lại giữ nguyên tiến độ đã thao tác, không đặt lại điểm/phách/nguyện vọng. Dữ liệu hiện tại trên MySQL không tự đồng bộ vào file SQL; nếu cần chuyển nguyên trạng buổi demo, Export database bằng phpMyAdmin.

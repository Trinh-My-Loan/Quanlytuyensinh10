# Ứng dụng tuyển sinh lớp 10

**Cài database đầy đủ:** với máy/database mới, import
`database/ql_tuyensinh10_full.sql` để có toàn bộ 52 bảng và các cấu trúc bổ sung
cho các chức năng hiện tại. File có dữ liệu demo, dành cho database rỗng;
không import đè database đang dùng. Xem `database/README.md` để biết cách cài,
phạm vi schema và bộ kiểm chứng. Các hướng dẫn import SQL rời bên dưới áp dụng
cho bản cũ hoặc bảo trì từng chức năng.

**Ảnh định danh do cán bộ quản lý:** thí sinh chỉ xem ảnh, không được tải lên hoặc
thay ảnh. Trong phần nhập danh sách, cán bộ tải **mẫu CSV có cột ảnh (9 cột)**,
điền tên tệp JPG/PNG ở cột cuối `Ảnh thí sinh`, nén CSV và ảnh vào cùng một ZIP,
rồi chọn ZIP tại ô tải lên duy nhất. Không có ảnh thì chọn trực tiếp CSV hoặc XLSX.
Ví dụ giá trị cột ảnh: `000000000001.jpg`. Mỗi ảnh tối đa 500 KB; tổng sau giải nén
tối đa 20 MB, tệp ZIP còn phải nằm trong giới hạn upload của PHP.
Hệ thống xem trước và chỉ lưu ảnh khi cán bộ xác nhận nhập database.
CSV 8 cột và XLSX cũ tiếp tục hoạt động; không có tên ảnh sẽ giữ ảnh hiện có.

Chạy MySQL và Apache trong WAMP, import `database/ql_tuyensinh10.sql` nếu máy chưa có database.
Mở `http://localhost/tuyensinh10/Quanlytuyensinh10/HTML/index.php`.
Các đường dẫn `.html` đã chuyển thành `.php`; mở trang qua web server để PHP hoạt động.

`db.php` dùng MySQL tại `127.0.0.1`, database `ql_tuyensinh10`, user `root`, mật khẩu trống
theo cấu hình local ban đầu. Có thể đổi database bằng biến môi trường `QL_DATABASE_NAME`.
Mã PHP dùng cú pháp tương thích PHP 5.2; đã kiểm tra HTTP bằng PHP 8.0 với MySQL 5.0.51b.

## Tài khoản và chức năng

**Quản lý phòng thi:** giao diện có bốn thẻ thống kê, lọc theo đợt/địa điểm/trạng thái,
tìm mã hoặc tên phòng, thanh tỷ lệ sử dụng sức chứa và giám thị đã phân công.

Chức năng có hai tab **Phòng thi** và **Sơ đồ phòng thi**. Tab sơ đồ đọc trực tiếp số ghế từ `phan_phong`,
hiển thị 4 dãy bàn, lối đi giữa, SBD/họ tên/trường THCS/giới tính và giám thị theo môn thi đã chọn.
Bấm một bàn để xem chi tiết hoặc chọn bàn khác; có thể kéo thả để đổi hai thí sinh hoặc chuyển sang ghế trống.
Thay đổi chỉ áp dụng trong cùng phòng, dùng chung cho các môn và giữ nguyên SBD. Phương án cũ bị từ chối nếu sơ đồ đã đổi.
Tự động xếp chỗ sắp lại những thí sinh đã ở trong phòng theo SBD; không tự chuyển thí sinh giữa các phòng.
Phòng bảo trì, phòng đã có túi bài thi hoặc kỳ thi có kết quả công bố chỉ cho xem sơ đồ.
Nút Xuất PDF / In sơ đồ mở hộp in của trình duyệt, có thể chọn Save as PDF. Sơ đồ trên 100 ghế chia thành các nhóm bàn.

Chọn “Tất cả địa điểm thi” để xem toàn đợt; nút Xuất danh sách tải CSV theo bộ lọc hiện tại.
“Thêm phòng thi” tạo một phòng với tên/sức chứa do cán bộ nhập; mã phòng được sinh tự động.
“Phân phòng tự động” cho chọn điểm thi rồi mở phương án xem trước và cấp SBD; chỉ lưu khi xác nhận.
Phòng có thí sinh, cán bộ hoặc túi bài thi được bảo vệ khỏi xóa. Menu có thể thu gọn bằng nút ba gạch;
ở màn hình hẹp, menu được ẩn để ưu tiên bảng theo bố cục mới.
Nút sửa phòng cho đổi sang Bảo trì khi chưa có thí sinh, giám thị hoặc túi bài thi.
Phòng bảo trì không được tính vào chỗ còn có thể phân, không được gán giám thị và bị loại khỏi phân phòng tự động.
Thay đổi trạng thái làm hết hiệu lực phương án phân phòng đã xem trước; cần tạo lại trước khi lưu.
Database cũ cần chạy `database/phong_thi_van_hanh.sql`; máy local đã được bổ sung bảng.

**Nhập danh sách thí sinh:** mở Hồ sơ thí sinh, chọn đợt, bấm **Thêm hồ sơ bằng Excel**.
Tải mẫu `.xlsx` (có sheet mã trường THCS, khu vực và hướng dẫn), điền danh sách,
gồm đúng 8 cột: Họ và tên, Ngày sinh, Giới tính, Số CCCD, Số điện thoại, Email, Mã trường THCS, Khu vực.
Ngày sinh hiển thị DD/MM/YYYY; giới tính Nam/Nữ; mã khu vực KV1, KV2… tra trong danh mục của file mẫu.
Email có thể trống, các cột còn lại bắt buộc. File ban đầu không chứa nguyện vọng, điểm, SBD hoặc kết quả.
Mã học sinh được tạo nội bộ theo CCCD; lớp và địa chỉ có thể bổ sung sau.
chọn file và đặt mật khẩu khởi tạo cho tài khoản mới. Bấm Kiểm tra & Xem trước, sau đó Xác nhận nhập database.
Mỗi lần tối đa 2 MB/1000 dòng; một dòng lỗi không lưu bất kỳ dòng nào.
Hệ thống tạo `users` vai trò thí sinh, liên kết `thi_sinh` và hồ sơ nháp trong kỳ thi của đợt.
Tên đăng nhập mới là số định danh 12 chữ số. Thí sinh đăng nhập để bổ sung liên hệ và lưu NV1–NV3.
Nhập lại không tạo trùng, không đổi mật khẩu, thông tin cá nhân hoặc nguyện vọng đã có.
Danh sách tài khoản được hiển thị sau khi nhập; mật khẩu khởi tạo không hiển thị lại.
Trước khi triển khai trên database cũ, chạy `database/hoso_chua_cap_sbd.sql` để cho phép nhiều hồ sơ chưa cấp SBD.
Chạy thêm `database/gioitinh_thisinh.sql` để lưu giới tính; script có thể chạy lại.
SBD được để NULL cho đến khi phân phòng/cấp số, các SBD đã cấp vẫn được giữ nguyên và bảo vệ bằng UNIQUE.

Trang **Hồ sơ thí sinh** có thẻ thống kê, phân nhóm theo trường NV1/khu vực, lọc trạng thái,
loại nguyện vọng, ngày nộp, tìm mã hồ sơ/họ tên/CCCD/SBD, sắp xếp và phân trang.
Có thể xem chi tiết, duyệt/từ chối từng hồ sơ hoặc các hồ sơ được chọn, xuất CSV và in danh sách.
Duyệt tự động kiểm tra tối đa 100 hồ sơ trên trang hiện tại: chỉ nhận hồ sơ đã nộp, đủ định danh/liên hệ,
nguyện vọng liên tiếp, không trùng và trường có chỉ tiêu; cán bộ xác nhận đã kiểm tra giấy tờ trước khi duyệt.
Hồ sơ đã khóa và kỳ thi đã có kết quả công bố được bảo vệ.
Loại nguyện vọng hiển thị NV1, NV2, NV3 theo thứ tự thực tế trong bảng đăng ký; bộ lọc tìm hồ sơ có nguyện vọng tương ứng.
Import `database/ho_so_tiep_nhan.sql` khi triển khai database cũ để lưu ngày nộp.
Ngày nộp hồ sơ cũ hiển thị “Chưa cập nhật”; cán bộ có thể nhập ngày gốc trong cửa sổ chi tiết.
Lần nộp nguyện vọng đầu tiên của hồ sơ nháp sẽ ghi nhận ngày nộp, các lần sửa sau không đổi ngày này.

Giao diện cán bộ gồm Tổng quan và 4 nhóm: Quản lý tuyển sinh, Hồ sơ thí sinh,
Quản lý công tác thi, Quản lý xét tuyển. Tên/vai trò, Đổi mật khẩu và Đăng xuất nằm trên thanh đầu trang.
Trong Quản lý công tác thi, **Hội đồng tuyển sinh** quản lý quyết định, thời gian làm việc,
ban lãnh đạo/thư ký và thành viên theo đợt; **Cán bộ & Phân công** có 4 tab: danh sách cán bộ,
coi thi, chấm thi, lịch phân công. Cập nhật trường công tác, môn dạy, liên hệ và vai trò trước khi phân công.
Giới hạn ca được đặt riêng cho từng cán bộ và tính theo mỗi đợt; lịch cảnh báo trùng ngày/buổi giữa các nhiệm vụ.
Xóa cán bộ sẽ ẩn khỏi danh sách hoạt động và giữ lịch sử phân công.

Với database cũ, import `database/canbo_hoidong.sql` sau các bảng phòng thi và phân công chấm thi
(`quanly_diadiem.sql`, `quanly_phongthi.sql`, `lich_phancong_chamthi.sql`, `phancong_tui_chamthi.sql`).
Máy local hiện tại đã được bổ sung bảng. Excel cán bộ dùng `.xlsx` thật, yêu cầu PHP `zip` và `SimpleXML`;
tải mẫu ngay tại tab Danh sách cán bộ để tra ID trường/môn và định dạng cột. File nhập tối đa 2 MB/1000 dòng;
mã đã tồn tại sẽ được cập nhật, một dòng lỗi làm hủy toàn bộ lần nhập. Cán bộ thêm mới là hồ sơ nhân sự;
mật khẩu tài khoản không được cấp qua file Excel.

Mật khẩu mẫu của các tài khoản: `123456`.

| Tài khoản | Trang sau đăng nhập | Chức năng |
| --- | --- | --- |
| thuytrang | dangkynguyenvong.php | Xem hồ sơ, sửa liên hệ, chọn/sắp xếp 1–3 NV, xem kết quả công bố |
| dakao | dangkynguyenvong.php | Nguyễn Phương Anh, SBD 310011, khu vực Phường Đa Kao |
| ngocluong | demo_quan_ly_phach.php | Quản lý phách và mọi chức năng cán bộ/thư ký |
| myloan | trangchucanbo.php | Duyệt hồ sơ, cấu hình đợt, chỉ tiêu, nhập điểm, xét tuyển/công bố |
| hieunghia | trangchuthuky.php | Danh sách bài thi, nhập điểm, CSV, thống kê và quản lý phách |

Khách xem thông báo, chỉ tiêu và tra cứu kết quả công bố bằng SBD + số định danh.
Số định danh mẫu của Thùy Trang là `000000000001`.

## Quy trình test trên giao diện

1. Đăng nhập `ngocluong` hoặc `myloan`, mở Chỉ tiêu & xét tuyển.
2. Cấu hình ngày mở/đóng bao gồm hôm nay, chọn Mở nhận hồ sơ rồi lưu.
   Đợt mẫu THPT đã đặt lịch từ 01/10 đến 31/12/2026 để thử đăng ký.
   Database còn dùng lịch mẫu cũ tháng 4–5 có thể chạy `database/capnhat_dot_dangky.sql`.
3. Đăng nhập `thuytrang`, sửa liên hệ và chọn nguyện vọng rồi lưu; tải lại để kiểm tra.
4. Đăng nhập `ngocluong`, chọn TUI-TOAN-02 để test cấp phách hoặc TUI-VAN-02 để test hủy.
   Phải bấm Lọc/xem danh sách sau khi đổi bộ lọc. Túi đã chấm không cho hủy.
5. Vào Nhập điểm, chọn bài đã có phách hoặc bấm liên kết bài để nạp điểm hiện tại.
   Có thể tải mẫu CSV của túi đang lọc, mở trong Excel, nhập điểm và lưu CSV UTF-8 để upload.
   Chưa hỗ trợ đọc trực tiếp `.xlsx`/`.xls`. Mẫu CSV có 2 cột `SoPhach,Diem`, số phách điền sẵn.
   Chỉ điền điểm rồi upload lại đúng túi; có thể thêm cột `GhiChu` ở cuối nếu cần.
   Hỗ trợ dấu phẩy hoặc dấu chấm phẩy phân cách khi Excel xuất CSV; điểm `7,25` và `7.25` đều hợp lệ.
   File tối đa 2 MB; điểm trống được bỏ qua; một dòng sai làm rollback cả lần nhập.
6. Cán bộ duyệt hồ sơ, đặt chỉ tiêu/điểm chuẩn rồi bấm Chạy xét tuyển tự động.
   Nút chạy xét NV1 → NV2 → NV3 trong cùng giao dịch, không cần khóa thủ công.
   Sau khi chạy đợt vẫn ở trạng thái Mở để thí sinh tiếp tục đăng ký/sửa NV.
   Sửa điểm, NV, trạng thái hồ sơ hoặc ưu tiên sẽ xóa kết quả chưa công bố của kỳ thi,
   cần chạy lại xét tuyển trước khi công bố. Kết quả đã công bố vẫn được bảo vệ.
7. Công bố kết quả để thí sinh/khách tra cứu. Muốn sửa điểm sau đó phải mở lại đợt.

Lưu lại cấu hình đợt sẽ xóa kết quả xét tuyển cũ và gỡ công bố.
Sửa chỉ tiêu hoặc điểm khi đợt chưa xét sẽ làm mất kết quả mẫu để tránh hiển thị dữ liệu cũ.
Xét tuyển theo từng vòng NV1 → NV2 → NV3, điểm giảm dần, bằng điểm ưu tiên ID hồ sơ nhỏ hơn;
đây là quy tắc demo để kiểm thử, cần điều chỉnh theo quy chế thực tế khi triển khai.
Điểm chuẩn lấy từ cấu hình; trường thiếu điểm chuẩn NV2/NV3 dùng NV1 + Delta theo thứ tự NV.
Hội đồng, phân công, phòng thi và thông báo hiện hỗ trợ xem dữ liệu đã có.

## Cấu trúc

- `HTML/*.php`: giao diện từng màn hình theo bố cục HTML/CSS ban đầu, gắn dữ liệu PHP vào biểu mẫu và nút cũ.
- `app.php`: truy vấn PDO, xác thực, quyền, xử lý POST và giao dịch.
- `ui.php`, `view.php`: lấy dữ liệu và tái sử dụng các thành phần biểu mẫu/bảng trong giao diện gốc.
- CSS gốc được giữ lại; `CSS/chucnang.css` chỉ bổ sung định dạng thông báo và thành phần dữ liệu.
- `JS/giaodien.js`: xác nhận thao tác, nhận file kéo/thả và hiển thị tên file.
- `database/`: cấu trúc, dữ liệu mẫu và truy vấn đối chiếu.
- `tests/integration.mjs`: kiểm thử HTTP các luồng chính bằng Node.js, chỉ chạy với database riêng.
- `tests/visual.mjs`: mở Chrome nền, đối chiếu CSS gốc, chụp màn hình và kiểm tra thao tác trình duyệt.

Các tài khoản/mật khẩu hiện giữ theo dữ liệu demo ban đầu của dự án.

## Đăng ký nguyện vọng

Giữ bố cục ban đầu, tải đúng hồ sơ của tài khoản thí sinh và các trường có chỉ tiêu trong đợt.
Tìm trường theo tên/phường (có hoặc không dấu), chọn 1–3 trường, xóa hoặc đổi thứ tự ưu tiên.
Trường đã chọn không được chọn trùng; khi đủ 3 NV phải xóa bớt trước khi thêm trường mới.
Lưu cả liên hệ và thứ tự NV trong một transaction; dữ liệu không hợp lệ không làm mất bản đã lưu.
Tải lại trang sẽ đọc dữ liệu từ MySQL. Trang báo thay đổi chưa lưu và nhắc khi rời trang.
Hết hạn, chưa đến ngày mở, đợt khóa hoặc hồ sơ bị khóa/từ chối thì chỉ được xem.
Server vẫn kiểm tra đầy đủ dù có sửa nút/biểu mẫu từ trình duyệt.
Lưu lại NV khi đợt mở sẽ xóa kết quả xét tuyển nháp của riêng hồ sơ đó để tránh dùng kết quả cũ.

## Nguồn dữ liệu xét tuyển

`xettuyen_data.php` tổng hợp chung cho giao diện và thuật toán: `diem_thi` → `bai_thi`
→ `ho_so`, kết hợp `nguyen_vong` theo đúng hồ sơ và đợt đang chọn.
Tổng điểm XT = tổng (điểm các môn cấu hình trong `ky_thi_mon` × hệ số) + ưu tiên khác + điểm ưu tiên khu vực.
Chỉ điểm đã bấm Lưu mới tham gia tổng hợp; bản kiểm tra file trong session không được tính.
Tab Tổng hợp dữ liệu hiển thị điểm từng môn, tổng XT, NV1–NV3 và lý do chưa đủ điều kiện.
Phổ điểm cho phép chọn tất cả hồ sơ đủ điểm hoặc chỉ hồ sơ đủ điều kiện xét tuyển,
dùng cùng hệ số môn và điểm ưu tiên như nguồn xét tuyển.
Khi chạy xét tuyển, hệ thống đọc lại nguồn, xét lần lượt NV1 → NV2 → NV3,
điểm cao trước, trong chỉ tiêu và đạt điểm chuẩn đã cấu hình; mỗi hồ sơ chỉ trúng một trường.
Kết quả tổng điểm, trường, thứ tự NV và lý do được lưu vào `ket_qua_xet_tuyen`.
Bấm tên trường ở bảng Kiểm tra & phê duyệt để mở danh sách trúng tuyển của đúng trường/đợt,
gồm SBD, họ tên, nguyện vọng trúng tuyển và điểm XT. Danh sách sắp xếp điểm giảm dần,
bằng điểm thì theo SBD. Có thể đóng bằng nút Đóng, phím Escape hoặc bấm bên ngoài cửa sổ.

### Khảo sát và mô phỏng

Tab Khảo sát lấy dữ liệu thật từ `admission_source`, không dùng các con số cố định.
Lọc theo phạm vi hồ sơ, khu vực ưu tiên và trường đã đăng ký trong NV1–NV3.
Biểu đồ thống kê số lượng/tỷ lệ ở các khoảng <15, 15–<20, 20–<25, 25–<30, ≥30 điểm.
Các thống kê gồm trung bình, trung vị, độ lệch chuẩn, thấp nhất, cao nhất và các điểm đồng mốt.
Hồ sơ thiếu điểm không tham gia tính thống kê; điểm 0 vẫn là dữ liệu điểm hợp lệ để khảo sát.
Mô phỏng nhận ngưỡng điểm và chỉ tiêu tùy chọn, xếp hạng các hồ sơ đủ điều kiện đạt ngưỡng.
Đây là mô phỏng trên bộ lọc hiện tại, không thực thi phân bổ nhiều vòng NV toàn hệ thống,
không ghi bảng kết quả và không công bố. Bảng dữ liệu chi tiết bên dưới dùng để đối chiếu.

## Khu vực trường và ưu tiên khu vực

Trang đăng ký có bộ lọc Khu vực trường THPT trước ô tìm trường, kết hợp được với tìm tên không dấu.
Bộ lọc dựa trên khu vực được gán cho trường trong database. Đổi bộ lọc không xóa NV đã chọn
và không đổi điểm ưu tiên của thí sinh.

Điểm ưu tiên lấy từ `ho_so.khu_vuc_id` → `khu_vuc.diem_uu_tien`.
Thông tin khu vực và số điểm cộng được hiển thị trên hồ sơ thí sinh, bảng tổng hợp xét tuyển
và được cộng đúng một lần khi chạy xét tuyển. `ho_so.diem_uu_tien` vẫn giữ các ưu tiên khác trước đây.
Thí sinh không thể tự sửa khu vực ưu tiên bằng form đăng ký hoặc thay đổi địa chỉ liên hệ.

Cán bộ/admin mở **Xét tuyển → Khu vực & điểm ưu tiên** để thêm/sửa khu vực và mức điểm,
gán khu vực cho trường hoặc hồ sơ thí sinh. Khi có đợt đã xét/công bố liên quan,
phải mở lại đợt trước khi đổi điểm hoặc khu vực hồ sơ để tránh sai kết quả đã lưu.

Dữ liệu khu vực ban đầu được tạo từ phường/xã hiện có, điểm mặc định **0** vì chưa có mức điểm cụ thể.
Cán bộ có thể tạo các nhóm khu vực khác và gán lại trường/hồ sơ theo cách chia thực tế.
Database đang dùng bản cũ cần import `database/khu_vuc.sql`; file SQL chính đã bao gồm nâng cấp này.
Chạy lại migration giữ nguyên khu vực/điểm đã cấu hình, chỉ gán các bản ghi chưa có khu vực.

## Túi mẫu có sẵn phách để nhập điểm

Đã thêm 10 thí sinh (SBD 310001–310010), 30 bài thi chưa có điểm.
Chọn kỳ thi lớp 10 THPT 2026–2027 và các túi sau trong trang Nhập điểm hoặc Thư ký:

| Môn | Túi 1 (5 bài) | Túi 2 (5 bài) |
| --- | --- | --- |
| Toán | TUI-DEMO-TOAN-01 | TUI-DEMO-TOAN-02 |
| Ngữ Văn | TUI-DEMO-VAN-01 | TUI-DEMO-VAN-02 |
| Ngoại ngữ | TUI-DEMO-ANH-01 | TUI-DEMO-ANH-02 |

Tải mẫu CSV, giữ nguyên SoPhach, nhập Diem từ 0 đến 10 bước 0.25,
lưu CSV UTF-8 và upload lại túi vừa tải. Ví dụ: `0147,8.25`.
Số phách có 4 chữ số: hai số đầu lấy từ mã túi, hai số cuối ngẫu nhiên.
Nên đặt cột SoPhach là Text trong Excel để giữ số 0 đầu. Nếu Excel bỏ số 0,
hệ thống tự bù lại đủ 4 chữ số khi kiểm tra file (ví dụ 147 → 0147).
Upload nhầm túi, phách trùng hoặc điểm sai sẽ bị từ chối và không lưu cả lần nhập.
Dòng không nhập điểm được bỏ qua. Tải lại sau khi lưu sẽ thấy điểm đã nhập.
Chọn file rồi nhấn **Kiểm tra file điểm**: hệ thống chỉ kiểm tra và hiển thị bảng xem trước,
gồm Môn thi, Túi bài thi, Số phách và Điểm được nhập, chưa ghi điểm vào database.
Nhấn **Lưu điểm vào túi** bên dưới bảng để lưu toàn bộ dữ liệu đã kiểm tra.
Hệ thống kiểm tra lại phách/trạng thái tại thời điểm lưu; không cần chọn file lại.
Chức năng có ở cả trang Nhập điểm và Thư ký; file lỗi không có nút lưu.
Sau khi lưu, bảng chuyển thành danh sách đã lưu; không thể gửi lại cùng lượt kiểm tra.
Bảng kiểm tra hiển thị đủ các bài có phách hợp lệ, không vắng thi trong túi.
Nếu file thiếu dòng hoặc để trống điểm, hệ thống báo số bài có điểm/tổng số bài,
liệt kê các phách thiếu và đánh dấu Chưa nhập điểm trong file.
Vẫn có thể lưu các bài đã điền; các bài thiếu giữ nguyên dữ liệu trong database.

Nếu database đã có cấu trúc, có thể import riêng `database/dulieu_nhapdiem.sql`.
File chính `ql_tuyensinh10.sql` cũng có cùng bộ dữ liệu. Import lại giữ nguyên điểm đã nhập.
# Bước 3: Xét tuyển và lọc NV

Trang `HTML/xt.php?tab=2` có danh sách trường, chọn nhóm, sắp xếp tỷ lệ NV1/chỉ tiêu, chi tiết thí sinh và tổng kết từng NV theo trường. Chỉ tiêu/điểm chuẩn vẫn chỉnh qua phần cấu hình đang có.

“Xét” từng trường và chạy từng vòng là mô phỏng trong phiên cán bộ, không ghi kết quả chính thức. Mô phỏng luôn tính đủ các trường từ NV1 đến vòng chọn để giữ đúng thứ tự ưu tiên, mỗi thí sinh tối đa một trường. Các trường được chọn dùng để đánh dấu phạm vi rà soát ở phần A; phần B tổng hợp toàn bộ đợt. Bản mô phỏng hết hạn sau 30 phút hoặc khi dữ liệu/cấu hình/kết quả thay đổi. CSV ghi rõ mô phỏng hay kết quả đã lưu. “Đặt lại mô phỏng” chỉ xóa bản xem trước trong phiên.

“Chạy tự động 3 NV” dùng controller xét tuyển hiện có để thay thế kết quả của toàn đợt; không tự công bố. Hàm `admission_evaluate` dùng chung cho mô phỏng và lưu thật, giữ thuật toán NV1 → NV2 → NV3, điểm chuẩn/delta và thứ tự điểm hiện tại.

# Luồng cán bộ làm việc theo đợt

Sau đăng nhập, cán bộ vào danh sách thẻ đợt tuyển sinh, có thêm đợt, chọn/xóa, sửa tên/thời gian và mở/khóa từng đợt. Nút vào đợt mở không gian làm việc có nav; mục Đợt tuyển sinh không còn trong nav. Dùng “Đổi đợt” để quay về danh sách.

Đợt được lưu theo tài khoản trong phiên, đồng thời có `dot_id` trên liên kết từng trang để không lẫn dữ liệu giữa các tab. Đăng nhập lại sẽ xóa đợt nhớ trước đó. Các ô chọn đợt ở chức năng được cố định về đợt hiện tại và ẩn khỏi giao diện, vẫn giữ giá trị biểu mẫu cho các module hiện có. Server kiểm tra các trường đợt của POST khớp ngữ cảnh URL. Các danh mục dùng chung như trường/cán bộ vẫn là dữ liệu dùng chung.

Sửa tên/ngày và mở/khóa không xóa kết quả, hồ sơ hay chỉ tiêu. Xóa nhiều đợt chạy nguyên khối, chỉ cho xóa khi không có dữ liệu nghiệp vụ liên quan (kiểm tra các tham chiếu theo database); cấu hình trống có thể được xóa cùng đợt. Không xóa kỳ thi đi kèm.


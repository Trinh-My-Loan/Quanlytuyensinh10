# Kiểm thử tích hợp

Phòng thi: `php tests/room_dashboard.php` chạy 33 kiểm tra dữ liệu, gồm trạng thái bảo trì và sơ đồ ghế; `php tests/room_management.php`
chạy 108 kiểm tra luồng hiện có. Dùng `QL_DATABASE_NAME=ql_tuyensinh10_integration`, toàn bộ fixture được rollback.
Với server test ở port 8101, `node tests/room_dashboard_browser.mjs` kiểm tra tạo/xóa phòng, bộ lọc,
xuất CSV, hộp thoại và bố cục desktop/800 px/điện thoại. Dữ liệu thử được dọn sau khi chạy.

Giấy tờ minh chứng đã có cấu trúc trong `database/ql_tuyensinh10_full.sql`; không cần SQL phụ.
`node tests/candidate_documents.mjs` dùng server test port 8101, database
`ql_tuyensinh10_integration`, PHP upload limit 5M/post limit 8M và thư mục tạm
có quyền ghi. Kiểm tra tải theo loại, thay tệp, reset trạng thái, tải xuống,
tệp lớn hơn max_allowed_packet, quyền sở hữu, CSRF và đợt khóa.
Hồ sơ/kỳ thi thử được tạo riêng và dọn sau khi kiểm tra.

Ảnh định danh: chỉ cán bộ/admin được nhập ảnh qua CSV 9 cột và ZIP ảnh đi kèm.
`php tests/candidate_import.php` với database test kiểm tra cả CSV 8 cột cũ,
CSV có ảnh, ghép ZIP, lưu ảnh và giữ ảnh cũ khi cột ảnh trống; dữ liệu được rollback.
Với server test port 8101 dùng `ql_tuyensinh10_integration`, chạy
`node tests/candidate_photo.mjs` để kiểm tra thí sinh không có nút sửa ảnh,
yêu cầu upload giả mạo bị chặn và ảnh trong database không thay đổi.

Đăng ký nguyện vọng: `node tests/wish_registration.mjs` kiểm tra thao tác trên bản nháp.
`node tests/candidate_wishes_browser.mjs` đọc dữ liệu database chính qua WAMP port 88,
kiểm tra đường dẫn lệch hồ sơ/đợt, thêm/xếp/xóa nguyện vọng và giao diện desktop/mobile;
không gửi yêu cầu lưu. Ảnh lưu trong `tests/runtime/candidate-wishes-*.png`.
Với PHP server port 8101 dùng `QL_DATABASE_NAME=ql_tuyensinh10_integration` và thư mục
session có quyền ghi, chạy `node tests/wishes_save_database.mjs` để kiểm tra lưu,
tải lại, đổi thứ tự, từ chối trùng trường và CSRF. Script tạo và dọn hồ sơ/đợt thử riêng.

Nhập thí sinh: sau khi chuẩn bị database test, chạy `php tests/candidate_import.php`
với `QL_DATABASE_NAME=ql_tuyensinh10_integration` (29 kiểm tra, rollback dữ liệu), dùng mẫu 8 cột mới.
Với PHP server test ở port 8101, chạy `node tests/candidate_import_browser.mjs` để kiểm tra
upload XLSX → xem trước → xác nhận → đăng nhập tài khoản mới → lưu NV1–NV3 → nhập lại giữ dữ liệu.
Script dùng database test riêng, tự dọn tài khoản/hồ sơ và đợt thử, ảnh lưu trong `tests/runtime/candidate-import-*.png`.

Trang hồ sơ: `QL_DATABASE_NAME=ql_tuyensinh10_integration`, chạy `php tests/profile_management.php`.
27 kiểm tra bao gồm lọc NV1/NV2/NV3, phân trang, duyệt tự động, duyệt hàng loạt, bảo vệ hồ sơ khóa/kết quả công bố;
toàn bộ dữ liệu thử được rollback. Kiểm tra giao diện với server test ở port 8101: `node tests/profile_browser.mjs`.

Kiểm tra cán bộ, hội đồng và phân công (25 kiểm tra, dữ liệu thử được rollback):

```powershell
$env:QL_DATABASE_NAME='ql_tuyensinh10_integration'
php tests/staff_management.php
```

Chạy `prepare.ps1` bên dưới trước lần đầu để tạo đầy đủ bảng bổ sung.

Kiểm thử HTTP, nhập/xuất XLSX và chụp giao diện desktop/mobile: chạy PHP server tại gốc repository,
port 8101 với `QL_DATABASE_NAME=ql_tuyensinh10_integration`, rồi chạy `node tests/staff_browser.mjs`.
Script chỉ nhập nhân sự thử vào database test và dọn lại khi kết thúc; ảnh lưu trong `tests/runtime/staff-*.png`.

Chạy tại thư mục `C:/wamp/www/tuyensinh10`. Cần MySQL local và Node.js.

```powershell
powershell -ExecutionPolicy Bypass -File Quanlytuyensinh10/tests/prepare.ps1
$env:QL_DATABASE_NAME='ql_tuyensinh10_integration'
php -d session.save_path=C:/wamp/www/tuyensinh10/Quanlytuyensinh10/tests/runtime/sessions -d upload_tmp_dir=C:/wamp/www/tuyensinh10/Quanlytuyensinh10/tests/runtime -S 127.0.0.1:8099 -t C:/wamp/www/tuyensinh10
```

Mở terminal khác và chạy:

```powershell
node Quanlytuyensinh10/tests/integration.mjs
```

Test kiểm tra tên database cả qua MySQL client và header từ server trước khi thay đổi fixture.
Không dùng database chính. Database test được giữ riêng để xem kết quả sau khi chạy.
Test có thể chạy lại, tự đặt lại bài 13/túi 4 và cấu hình đợt trong database test.
Tắt server bằng Ctrl+C sau khi hoàn tất. Không đưa thư mục `runtime` lên hosting.

Sau khi integration PASS, chạy `node Quanlytuyensinh10/tests/visual.mjs` để kiểm tra bằng Chrome nền.
Script dùng Chrome cài sẵn tại `C:/Program Files/Google/Chrome/Application/chrome.exe`,
cổng debugging riêng 9228 và profile riêng trong runtime. Ảnh chụp lưu tại `tests/runtime/*.png`.
Script đối chiếu CSS inline với bản HTML trong Git; kiểm tra thêm việc chọn/xóa/đổi thứ tự
và lưu NV, tự tra tên/điểm theo SBD, tab thư ký và hộp xác nhận hủy phách.
# Kiểm tra dashboard địa điểm thi

Sau `prepare.ps1`, đặt `QL_DATABASE_NAME=ql_tuyensinh10_integration` rồi chạy `php tests/location_dashboard.php`: kiểm tra lưu thông tin, bộ lọc, thống kê, phân quyền và dữ liệu không hợp lệ; fixtures luôn rollback.

`node tests/location_dashboard_browser.mjs` dùng máy chủ PHP tại `127.0.0.1:8102`, đăng nhập tài khoản cán bộ mẫu, chỉ đọc dữ liệu và kiểm tra bố cục ở 1600/800/390px cùng hộp thoại thông tin vận hành. Ảnh chụp lưu tại `tests/runtime/location-dashboard-*.png`.

# Kiểm tra chỉ tiêu tuyển sinh

Sau khi chuẩn bị database test, đặt `QL_DATABASE_NAME=ql_tuyensinh10_integration`, chạy `php tests/quota_dashboard.php`. Kiểm tra cơ cấu, thống kê, bộ lọc, lịch sử, dữ liệu không hợp lệ, phân quyền, khóa đợt, phân bổ đúng tổng và từ chối xem trước đã lỗi thời. Fixtures rollback.

`node tests/quota_dashboard_browser.mjs` dùng PHP server port 8102, chỉ đọc database và kiểm tra bố cục 1600/800/390px, thêm/sửa, xem trước phân bổ, CSV và lịch sử. Ảnh chụp lưu ở `tests/runtime/quota-dashboard-*.png`.

# Kiểm tra cấp SBD

Đặt `QL_DATABASE_NAME=ql_tuyensinh10_integration`, chạy `php tests/sbd_dashboard.php`: kiểm tra điều kiện hồ sơ, bộ lọc, cấp số không trùng giữa các đợt cùng kỳ, thủ công, xóa về NULL, lịch sử, bảo vệ bài thi, phân quyền và khóa kỳ thi. Fixtures rollback.

`node tests/sbd_dashboard_browser.mjs` dùng PHP server port 8102, chỉ đọc dữ liệu; kiểm tra 1600/800/390px, chọn nhiều dòng, các hộp thoại, lọc trạng thái và CSV. Ảnh lưu tại `tests/runtime/sbd-dashboard-*.png`.

# Kiểm tra danh mục trường

Đặt `QL_DATABASE_NAME=ql_tuyensinh10_integration`, chạy `php tests/school_dashboard.php`. Kiểm tra thêm/sửa, mã trùng, sĩ số NULL, bộ lọc, thống kê, xuất nhóm, nhập/đồng bộ CSV và phân quyền. Fixtures rollback.

`node tests/school_dashboard_browser.mjs` dùng PHP server port 8102, chỉ đọc dữ liệu; kiểm tra bố cục 1600/800/390px, thêm/sửa rồi thêm mới, hộp thoại nhập, mẫu CSV, xuất nhóm và lọc cấp học. Ảnh lưu tại `tests/runtime/school-dashboard-*.png`.

# Kết quả tổng hợp dữ liệu xét tuyển

Đặt `QL_DATABASE_NAME=ql_tuyensinh10_integration`, chạy `php tests/admission_summary.php`: kiểm tra tổng hồ sơ, điều kiện, số NV theo đợt, tổng theo trường, danh sách chi tiết và trường có NV nhưng chưa có chỉ tiêu. Fixtures rollback.

`node tests/admission_summary_browser.mjs` dùng PHP server port 8102 và tài khoản cán bộ mẫu; chỉ đọc dữ liệu, kiểm tra 1920/940/390px, thanh 4 bước, bộ lọc/tổng cộng theo trường, hộp thoại thí sinh, kiểm tra đồng bộ và CSV. Ảnh chụp tại `tests/runtime/admission-summary-*.png`.

# Tiến hành xét tuyển và lọc nguyện vọng

`php tests/admission_engine.php` so sánh 300 lượt mô phỏng NV1–NV3 với thuật toán cũ, gồm điểm bằng nhau, ngưỡng NULL, delta, chỉ tiêu và điều kiện hồ sơ.

Với `QL_DATABASE_NAME=ql_tuyensinh10_integration`, chạy `php tests/admission_run.php` để kiểm tra chọn trường/vòng, tổng chỉ tiêu, mô phỏng không thay kết quả đã lưu, từ chối bản xem trước lỗi thời và phân quyền. `node tests/admission_save.mjs` tạo/xóa fixtures riêng trong database integration, gửi POST thật vào controller để kiểm tra trúng tuyển NV1/NV2/NV3, thiếu điểm và trạng thái công bố. Không ghi main database.

`node tests/admission_run_browser.mjs` dùng PHP server port 8102: kiểm tra 1920/940/390px, lọc/sắp xếp trường, chi tiết thí sinh, chọn nhóm mô phỏng NV1, mô phỏng NV2, CSV và đặt lại phiên. Không nhấn nút lưu xét tuyển thật trên database chính. Ảnh lưu tại `tests/runtime/admission-run-*.png`.

# Màn hình chọn đợt và ngữ cảnh cán bộ

Đặt `QL_DATABASE_NAME=ql_tuyensinh10_integration`, chạy `php tests/staff_period_context.php`: sửa, mở/khóa, trạng thái cũ, xóa đợt rỗng, chặn xóa đợt có dữ liệu, xóa nhóm nguyên khối, cố định đợt và kiểm tra POST khác ngữ cảnh. Fixtures rollback. `node tests/staff_period_actions.mjs` tạo/xóa fixtures integration riêng và kiểm tra các thao tác qua controller POST thật.

`node tests/staff_period_context_browser.mjs` dùng PHP server port 8104, tài khoản cán bộ mẫu; không sửa database chính. Kiểm tra landing 1600/800/390px, hộp thoại sửa/xóa, vào/đổi đợt, menu không có mục Đợt tuyển sinh, đợt cố định trên 16 màn hình, URL chuẩn và hai đợt ở hai địa chỉ khác nhau. Ảnh ở `tests/runtime/staff-period-*.png`.


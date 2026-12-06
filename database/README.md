# Database chính của hệ thống

Chỉ import **`database/ql_tuyensinh10_full.sql`** để cài đặt trên database mới/rỗng.
Không cần SQL phụ hoặc migration riêng. File gồm 54 bảng, 94 khóa ngoại, cấu trúc
các chức năng hiện tại và dữ liệu demo; không chứa bản sao dữ liệu vận hành trên máy.

Trong phpMyAdmin, mở tab Import và chọn file trên. Tên database mặc định là
`ql_tuyensinh10`. Nếu dùng tên khác, sửa CREATE DATABASE/USE trong file SQL và
cấu hình `QL_DATABASE_NAME` tương ứng. Không import đè lên database đang có dữ liệu.

Sao chép `db.local.example.php` ở thư mục gốc thành `db.local.php`, điền thông tin
kết nối của máy/hosting. File cấu hình riêng được loại khỏi Git.

Tài khoản demo: `ngocluong`, `myloan`, `hieunghia`, `thuytrang`, mật khẩu `123456`.
Tài khoản coi thi: `coithi_demo` / `CoiThi@2026`; chấm thi:
`chamthi_demo` / `ChamThi@2026`. Đây là các tài khoản mô phỏng để chạy thử.
Thiết lập lại lịch tuyển sinh và phân công trước khi thử quy trình.

File hỗ trợ MySQL 5.0+, sử dụng InnoDB và các khóa ngoại. MySQL 5.0 không thực thi
CHECK; các quy tắc nghiệp vụ tiếp tục được kiểm tra trong PHP.

`build_full.py` đọc chính file SQL này, import vào database tạm, kiểm tra khóa
chính/ngoại, bản ghi mồ côi, xuất và import lại để đối chiếu số bản ghi. Không đọc
hoặc thay đổi dữ liệu của database đang chạy. Có thể dùng Python 3 với MySQL CLI:

```powershell
python database/build_full.py
python tests/verify_full_database.py
python tests/full_database_http.py
```

Báo cáo tạo trong `tests/runtime/database-full/`, được loại khỏi Git. Sau khi chạy
xong có thể dùng `python tests/verify_full_database.py --cleanup` để dọn đúng
database thử nghiệm do bộ kiểm chứng tạo.

Các file SQL cũ được bỏ khỏi Git và giữ trên máy, không thuộc quy trình cài đặt.

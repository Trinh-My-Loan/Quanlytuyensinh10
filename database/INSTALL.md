# Cài đặt database

1. Tạo database mới/rỗng và import `ql_tuyensinh10_full.sql` (cấu trúc cùng dữ liệu demo).
2. Import `marking_teams.sql` để thêm bảng tổ chấm điểm.
3. Import `actor_accounts.sql` để cập nhật vai trò và tài khoản demo coi thi/chấm thi.

Đọc `README.md` trong thư mục này để biết giới hạn của bản SQL đầy đủ. Không import
bản cài mới vào database đang có dữ liệu. Các bản sao dữ liệu vận hành trong
`backups/` không được đưa lên Git.

## Cấu hình kết nối

Mặc định local dùng host `127.0.0.1`, database `ql_tuyensinh10`, user `root`, mật khẩu trống.
Sao chép `db.local.example.php` ở thư mục gốc thành `db.local.php`, bỏ dấu comment ở
các biến cần đổi và điền cấu hình của máy/hosting. File `db.local.php` không được Git theo dõi.
Cũng có thể đặt biến môi trường `QL_DATABASE_NAME` và `QL_DATABASE_PASSWORD`.

Nhánh Alwaysdata trong `db.php` được chọn theo HTTP_HOST chứa `alwaysdata.net`.
Nếu dùng tên miền riêng, đặt đầy đủ host, database, username, password trong `db.local.php`.

Sơ đồ cấu trúc CSDL trên máy nằm trong `artifacts/csdl/`; đây là ảnh cấu trúc,
không phải bản sao dữ liệu thực tế và có thể khác bản cài mới theo các cập nhật vận hành.

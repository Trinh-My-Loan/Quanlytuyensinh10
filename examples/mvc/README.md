# Mẫu MVC PHP thuần: đợt tuyển sinh

Mẫu độc lập để tham khảo, chưa thay thế module `periods.php` đang chạy.
Chức năng: danh sách/tìm kiếm và tạo đợt ở trạng thái `khoa`; không gồm sửa/xóa,
mở đăng ký, cấu hình chi tiết hay vô hiệu hóa kết quả xét tuyển.

## Chạy với WAMP hiện có

1. Không cần Composer, framework, rewrite URL hoặc import schema mới.
2. Đăng nhập trang cũ bằng tài khoản cán bộ/admin, trên cùng hostname và port.
3. Mở `http://localhost:88/tuyensinh10/Quanlytuyensinh10/examples/mvc/public/index.php?route=periods.index`.
4. Đổi URL gốc trong `config/app.php` nếu đường dẫn cài đặt khác.

Mẫu dùng phiên đăng nhập `$_SESSION['user_id']` sẵn có nhưng đọc lại vai trò từ
database trong mỗi request. Không include `app.php` cũ vì file đó tự xử lý POST.
Trang đăng nhập cũ vẫn chuyển tới dashboard cũ; đăng nhập xong mở lại URL mẫu.

Kết nối PDO cấu hình ở `config/database.php`, hỗ trợ biến môi trường
`QL_DATABASE_HOST`, `QL_DATABASE_NAME`, `QL_DATABASE_USER`, `QL_DATABASE_PASSWORD`.
Mặc định là database local `ql_tuyensinh10`; thao tác tạo đợt sẽ ghi thật vào database
được chọn. Khi thử lưu, dùng `ql_tuyensinh10_integration`.

Ví dụ máy chủ riêng cho test, chạy từ gốc repository:

```powershell
$env:QL_DATABASE_NAME='ql_tuyensinh10_integration'
$env:QL_MVC_BASE_URL='/examples/mvc/public'
$env:QL_MVC_LOGIN_URL='/HTML/dangnhap.php'
php -d session.save_path=C:/wamp/www/tuyensinh10/Quanlytuyensinh10/tests/runtime/candidate-sessions -S 127.0.0.1:8101 -t .
```

Thư mục session cần tồn tại và có quyền ghi. Đăng nhập tại
`http://127.0.0.1:8101/HTML/dangnhap.php`, rồi mở
`http://127.0.0.1:8101/examples/mvc/public/index.php`.
`QL_MVC_LOGIN_URL` đặt đường dẫn đăng nhập đúng với server thử.
Chạy `node examples/mvc/tests/http.mjs` từ gốc repository để kiểm tra HTTP,
phân quyền, form/CSRF, validation, tạo đợt và tìm kiếm trên database test;
đợt thử được dọn sau kiểm tra.

## Luồng và trách nhiệm

```text
public/index.php (route + xác thực/phân quyền)
  -> PeriodController (GET/POST, CSRF, dữ liệu form, redirect)
     -> PeriodService (kiểm tra nghiệp vụ + transaction)
        -> Period (SQL/PDO)
     -> views/periods/* (HTML + escape)
```

`views/layouts/main.php` ghép layout với view được controller chỉ định.
View không truy vấn database; model/service không in HTML; không dùng regex để
trích lại giao diện đã render. Router chỉ nhận route trong danh sách cho phép.

Mẫu giữ cách cấp ID thủ công tương thích schema cũ: khóa các kỳ thi trong cùng
transaction trước khi lấy MAX(id)+1. Các luồng ghi khác phải tuân theo cùng cơ chế
khóa. Chuyển sang AUTO_INCREMENT là migration riêng sau khi rà soát mọi nơi ghi ID.

Cú pháp chủ ý giữ `array()`, `dirname(__FILE__)` và không dùng namespace/type hints
để phù hợp code cũ; điều này không thay thế việc nâng PHP cho môi trường triển khai.
Token CSRF được dùng chung với ứng dụng cũ; không viết thêm luồng đăng nhập/mật khẩu.

Khi chuyển thật, cấu hình Apache DocumentRoot vào `public/`, đưa app/config/database/
storage/tests ra ngoài thư mục được phục vụ. Các `.htaccess` trong mẫu chặn truy cập
trực tiếp mã app/config trên Apache tương thích; không thay thế cấu hình DocumentRoot.

## Chuyển module kế tiếp

1. Sao chép khung route/controller/model/view, đổi tên theo module.
2. Chuyển SQL khỏi UI vào model, giữ nguyên query và thứ tự sắp xếp trước.
3. Chuyển validation, transaction, khóa và tác dụng phụ vào service.
4. Controller chỉ đọc request, kiểm tra CSRF/quyền, gọi service, render/redirect.
5. Chuyển HTML sang view và giữ đúng tên input, action, URL trong giai đoạn nối.
6. Kiểm tra với database test rồi mới chuyển entry point cũ sang controller mới.

Không sao chép logic tạo đợt của mẫu để mở đợt thật: module đầy đủ còn phải giữ
validation trong `periods_config.php`, cấu hình trường/môn/lịch/giấy tờ, cũng như
các quy tắc bảo vệ kết quả đã công bố của ứng dụng.

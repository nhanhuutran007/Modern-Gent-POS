# BÁO CÁO DỰ ÁN: MODERN GENT POS SYSTEM

Hệ thống Quản lý Bán hàng tại Quầy (Point of Sale) chuyên biệt cho chuỗi cửa hàng thời trang nam Modern Gent.

---

## 1. Giới thiệu sản phẩm

Modern Gent POS là một ứng dụng web quản lý bán hàng tại quầy, được xây dựng nhằm số hóa toàn bộ quy trình vận hành của các cửa hàng bán lẻ thời trang nam cao cấp, bao gồm: quần áo, giày dép và phụ kiện.

Hệ thống tập trung vào ba mục tiêu cốt lõi:

- Tốc độ xử lý giao dịch: Giao diện POS thời gian thực, không tải lại trang.
- Quản lý kho hàng chặt chẽ: Tự động trừ tồn kho sau mỗi giao dịch và hỗ trợ module Nhập kho.
- Bảo mật dữ liệu nhân sự: Phân quyền nghiêm ngặt, mã hóa mật khẩu, ghi log hoạt động, chống SQL Injection.

---

## 2. Mục đích và Đối tượng sử dụng

| Vai trò | Quyền hạn |
|---|---|
| Quản trị viên (Admin) | Toàn quyền kiểm soát hệ thống: quản lý nhân viên, danh mục, sản phẩm, định giá, nhập kho, xem lợi nhuận, xem nhật ký, xuất báo cáo |
| Nhân viên bán hàng (Staff) | Thực hiện bán hàng POS, tra cứu tồn kho, quản lý khách hàng, xem doanh số cá nhân |

Lưu ý: Khách mua hàng không có quyền truy cập vào hệ thống này.

---

## 3. Công nghệ sử dụng

| Tầng | Công nghệ |
|---|---|
| Backend | PHP 8.x thuần — kiến trúc MVC tự viết, không sử dụng Framework |
| Database | MySQL — PDO với Prepared Statements (chống SQL Injection 100%) |
| Frontend | Bootstrap 5, jQuery, AJAX (Single Page Experience), Vanilla JS Live Search |
| Thư viện bổ trợ | PHPMailer (gửi email), Dompdf (xuất PDF hóa đơn/báo cáo), PhpSpreadsheet (xuất Excel), Chart.js (biểu đồ) |

---

## 4. Yêu cầu hệ thống

- PHP >= 8.0
- MySQL >= 5.7
- Apache Web Server (khuyến nghị XAMPP)
- Composer

---

## 5. Hướng dẫn cài đặt

Bước 1 — Khởi tạo cơ sở dữ liệu:

    mysql -u root -p < database/schema.sql
    mysql -u root -p < database/seed_data.sql

Bước 2 — Cài đặt thư viện phụ thuộc (Composer):

    composer install

Bước 3 — Cấu hình kết nối cơ sở dữ liệu và Mail Server:

- **Database**: Chỉnh sửa file `config/db.php` với thông tin host, tên database, username và password phù hợp với môi trường triển khai.
- **SMTP Email**: Chỉnh sửa file `config/mail.php` để hệ thống có thể gửi email (cấp tài khoản, quên mật khẩu):
  - `MAIL_USERNAME`: Điền địa chỉ Gmail của bạn.
  - `MAIL_PASSWORD`: Điền **Mật khẩu Ứng dụng (App Password)** sinh từ tài khoản Google của bạn (Lưu ý: Không dùng mật khẩu đăng nhập gốc).
  - `MAIL_FROM_ADDRESS`: Điền lại số Gmail của bạn để làm địa chỉ người gửi mặc định.

Bước 4 — Truy cập hệ thống:

    URL: http://localhost/modern-gent/

Tài khoản Admin mặc định để hệ thống tự động sinh trong file seed_data:

| Thông tin | Giá trị |
|---|---|
| Username | admin |
| Password | admin |

Ghi chú: Mật khẩu tạm thời mặc định cho nhân viên mới là `52300265`. Hệ thống sẽ yêu cầu thực hiện đổi mật khẩu ngay lập tức ở lần đăng nhập đầu tiên.

---

## 6. Cấu trúc thư mục cốt lõi

```
modern-gent/
|
|-- config/
|   └── db.php                            # Kết nối Database (PDO) & Timezone
|
|-- controllers/                          # Xử lý logic nghiệp vụ
|   |-- AuthLoginController.php           # Đăng nhập
|   |-- AuthRegisterController.php        # Đăng ký hồ sơ nhân viên
|   |-- AuthActivateController.php        # Kích hoạt qua email token
|   |-- AuthChangePasswordController.php  # Đổi mật khẩu bắt buộc
|   |-- ForgotPasswordController.php      # Quên mật khẩu và Reset OTP
|   |-- ProfileController.php             # Quản lý hồ sơ cá nhân
|   |-- UserController.php                # Quản lý nhân viên (Admin)
|   |-- CategoryController.php            # Quản lý danh mục
|   |-- ProductController.php             # Quản lý sản phẩm (CRUD + Live Search)
|   |-- InventoryController.php           # Quản lý nhập kho (Inventory)
|   |-- CustomerController.php            # Quản lý khách hàng
|   |-- POSController.php                 # Xử lý giao dịch POS
|   |-- ReportController.php              # Báo cáo và thống kê
|   |-- ExportReportController.php        # Khởi tạo xuất báo cáo Excel, PDF
|   └── ActivityLogController.php         # Kiểm soát nhật ký hoạt động (Audit Trails)
|
|-- models/                               # Tầng truy xuất dữ liệu (Database)
|   |-- AuthModel.php                     
|   |-- UserModel.php                     
|   |-- CategoryModel.php                 
|   |-- ProductModel.php                  # Product & Stock update
|   |-- CustomerModel.php                 
|   |-- OrderModel.php                    
|   |-- DashboardModel.php                
|   └── ActivityLogModel.php              # Lưu trữ track hành động user
|
|-- views/                                # Tầng HTML/Giao diện 
|   |-- auth/                             # Các trang Đăng nhập, Profile Setting...
|   |-- admin/                            # Giao diện dành riêng cho Admin
|   |   |-- inventory.php                 # Giao diện nhập kho trực quan
|   |   |-- activity_log.php              # Bảng theo dõi lịch sử hệ thống
|   |   |-- categories.php, products.php  ...
|   |-- staff/                            # Giao diện cho Nhân viên (Dashboard, POS, My Sales)
|   |-- layouts/                          # Khung Layout dùng chung (Admin, Staff)
|   └── shared/                           # Header, Sidebar menu thiết kế theo quyền
|
|-- api/                                  # AJAX Endpoints JSON 
|-- includes/                             # Middleware auth_check, session, error 404
|-- assets/                               # CSS tùy chỉnh, Script xử lý, Images
|-- database/                             # schema.sql, seed_data.sql
|-- index.php                             # Router trung tâm điều phối toàn bộ MVC
└── README.md                             # Tài liệu dự án
```

---

## 7. Các chức năng đã hoàn thiện

### 7.1. Phân hệ Quản lý Tài khoản, Bảo mật và Ghi Log

- Xác thực Đăng nhập / Đăng xuất với phiên an toàn (Session HttpOnly).
- Phân quyền nghiêm ngặt từng Controller với các hàm Middleware chuyên biệt.
- Tạo tài khoản Nhân viên thông qua Mail: Token link kích hoạt hết hạn qua thời gian, bắt buộc đổi Password vòng lặp ngay khi Login thành công.
- Ngăn chặn triệt để SQL Injection (Prepared Statements) trên 100% queries và mã hóa Password Bcrypt.
- Quản lý hồ sơ: đổi Avatar, thông tin, reset quên mật khẩu qua mã OTP.
- **Activity Logging (Nhật ký hoạt động)**: Lịch sử tác động vào hệ thống (thêm, sửa, xóa, nhập kho, thanh toán) đều được lưu trữ hoàn chỉnh từng hành động dạng audit trail chống chối bỏ.

### 7.2. Phân hệ Sản phẩm và Quản lý Kho hàng (Inventory)

- Giao diện Admin CRUD toàn bộ danh mục, dòng sản phẩm. Khống chế Data Integrity (không xóa khi đang chứa giao dịch).
- Soft Delete hoàn chỉnh để giữ lại thông tin đơn hàng cổ.
- **Trình quản lý Nhập Kho (Inventory)**: Màn hình theo dõi tồn kho theo thời gian thực phân định màu sắc (hết hàng báo đỏ). Tính năng Update số lượng tồn kho tự động cộng dồn.
- **Live Search (Tìm kiếm JS)**: Trình tìm kiếm nội bộ hoạt động mượt mà không load trang trên các thư viện danh mục của Admin.

### 7.3. Phân hệ Khách hàng

- Cơ chế tự nhận dạng thông tin và lưu tự động bằng SĐT lúc Checkout.
- Tự động vinh danh phân hạng khách (Đồng, Bạc, Vàng, Bạch kim) căn cứ trên dữ liệu chi tiêu (Total Spent).
- Tìm kiếm nội kho Khách hàng dựa vào SĐT nhanh.

### 7.4. Phân hệ Xử lý Giao dịch POS (Core)

- Màn hình POS thiết kế tối ưu hóa tốc độ cao thao tác quét mã vạch và search.
- Tính toán trực tiếp không Reload các định mức (giảm giá, tiền khách, thối lại).
- Lấy thông tin Snapshot vào thời điểm tạo Order để chốt sổ (giá vốn, tên, giá bán).
- Hỗ trợ in trực xuất PDF Phiếu thanh toán tại chỗ ngay lúc Checkout (DomPDF).

### 7.5. Phân hệ Báo cáo và Xuất dữ liệu

- Bảng Dashboard, Báo cáo kinh doanh có bộ lọc động theo Ngày, Tuần, Tháng, Custom.
- Tích hợp biểu đồ Analytics về doanh thu & lợi nhuận bằng Chart.js rất trực quan.
- **Export Reports (Xuất báo cáo PDF/Excel)**: Tính năng xuất toàn bộ dòng báo cáo doanh thu ra file XLS, XLSX và chuẩn PDF cho Admin.
- Nhân viên có quyền độc lập tra cứu danh mục "My Sales" để tự đánh giá KPI.

### 7.6. Giao diện UX/UI

- CSS, HTML sử dụng Bootstrap 5 tương thích đa màn hình, tùy chỉnh tỉ mỉ theo Brand Identity Modern Gent.
- Đầy đủ Dark Theme/Light Theme Toggle.
- Sidebar Dashboard sắp xếp rõ ràng, logic phù hợp cho cả 2 Role làm việc.

---

## 8. Thông tin Bản quyền và Tác giả

| Thông tin | Chi tiết |
|---|---|
| Tên đề tài | Thiết kế và xây dựng hệ thống quản lý bán hàng tại quầy cho chuỗi cửa hàng thời trang nam Modern Gent |
| Định hướng | Hệ thống chuyên sâu Web App - POS |
| Sinh viên thực hiện | Trần Hữu Nhân |
| Email liên lạc | nhanhuutran007@gmail.com |
| Bản quyền (Copyright) | © 2026 Trần Hữu Nhân |
| Cập nhật lần cuối | Tháng 03/2026 |

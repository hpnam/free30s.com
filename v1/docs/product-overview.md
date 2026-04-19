# Free30s Product Overview

## 1. Mục đích sản phẩm

Free30s là một nền tảng hỗ trợ team marketing và vận hành social proof tạo, theo dõi và quản trị các đơn dịch vụ tăng trưởng trên mạng xã hội trong cùng một hệ thống. Sản phẩm tập trung vào 4 trục chính:

- Khởi tạo chiến dịch thử nghiệm nhanh bằng `Fast Sampling`
- Tạo và theo dõi đơn dịch vụ social proof
- Quản lý ví nội bộ cho nạp, rút và đối soát giao dịch
- Vận hành catalog dịch vụ và phê duyệt giao dịch ở phía admin

Từ codebase hiện tại, Free30s không chỉ là một landing page hoặc form đặt hàng đơn lẻ. Đây là một hệ thống vận hành nội bộ kèm cổng self-service cho người dùng đã đăng nhập.

## 2. Đối tượng sử dụng

### Người dùng cuối

Người dùng có thể:

- đăng ký/đăng nhập bằng tài khoản thường hoặc social login
- xác minh email và quản lý hồ sơ bằng Jetstream/Fortify
- nạp tiền, gửi yêu cầu rút tiền và theo dõi số dư ví
- tạo đơn Fast Sampling hoặc đơn dịch vụ thông thường
- theo dõi lịch sử đơn hàng, trạng thái xử lý và tiến độ ví
- dùng `Workspace` để duyệt catalog dịch vụ theo platform và category

### Quản trị viên

Admin có thể:

- quản lý người dùng
- quản lý danh mục platform, service category, booster service
- xem danh sách đơn hàng và cập nhật trạng thái
- duyệt hoặc từ chối giao dịch ví
- cấu hình dịch vụ ở chế độ `manual` hoặc `automation`

## 3. Các module chính

### 3.1. Public onboarding và truy cập ban đầu

Các route public chính:

- `/` hoặc route `home`: trang welcome giới thiệu hệ thống
- `auth/{provider}/redirect` và `auth/{provider}/callback`: social login qua Google, Facebook, LinkedIn
- `orders/fast-sampling`: màn hình tạo chiến dịch thử nghiệm

Từ code hiện tại, hệ thống cho phép guest tạo đơn `Fast Sampling`, nhưng có kiểm tra reCAPTCHA nếu khóa reCAPTCHA được cấu hình.

### 3.2. Fast Sampling

Fast Sampling là tính năng nổi bật nhất ở tầng public.

Hành vi hiện tại:

- chỉ hiển thị các dịch vụ nằm trong cấu hình Fast Sampling
- có thể ép `quantity` và `opacity` theo cấu hình từng service
- ghi metadata `fast_sampling` vào đơn hàng
- gắn tag `fast-sampling` vào metadata
- nếu là guest thì có thể yêu cầu reCAPTCHA
- tổng giá được tính lại ở backend, không tin giá phía client gửi lên

Ý nghĩa nghiệp vụ:

- cho phép marketer test nội dung hoặc test gói dịch vụ trước khi chi ngân sách lớn
- tạo một luồng dùng thử nhanh, ít bước hơn luồng đặt đơn tiêu chuẩn

### 3.3. Orders

Module Orders dành cho người dùng đã đăng nhập.

Khả năng chính:

- tạo đơn dịch vụ social proof
- lọc danh sách đơn theo trạng thái
- lọc theo mã dịch vụ
- phân trang lịch sử đơn hàng
- tự tính lại tổng tiền ở backend
- trừ tiền ví khi đặt đơn thành công

Trạng thái đơn đang thấy trong code:

- `pending`
- `processing`
- `completed`
- `failed`

Ngoài ra, nếu dịch vụ chạy ở `operation_mode = automation`, hệ thống có thể tự đẩy đơn sang nhà cung cấp ngay sau khi tạo.

### 3.4. Workspace

`Workspace` là một màn hình làm việc theo cây catalog.

Chức năng chính:

- duyệt dịch vụ theo `Platform -> Service Category -> Booster Service`
- tìm category hoặc platform
- xem trước danh sách service thuộc một category
- tạo đơn trực tiếp từ cùng màn hình

Về mặt sản phẩm, `Workspace` đóng vai trò như một control surface giúp operator thao tác nhanh hơn thay vì đi qua nhiều trang rời rạc.

### 3.5. Wallet

Hệ thống sử dụng ví nội bộ dựa trên `bavix/laravel-wallet`.

Khả năng hiện tại:

- xem số dư khả dụng
- xem tổng tiền chờ duyệt
- xem lifetime earnings
- xem lịch sử giao dịch có phân trang
- gửi yêu cầu nạp tiền
- gửi yêu cầu rút tiền

Các phương thức nạp và đích rút đang có trong code:

- Deposit methods:
  - `bank_transfer`
  - `mono_transfer`
- Withdraw destinations:
  - `bank`
  - `e_wallet`
  - `crypto`

Điểm quan trọng:

- giao dịch nạp/rút được tạo ở trạng thái chưa xác nhận
- admin phải duyệt thì số dư mới được cập nhật hoặc yêu cầu mới được chốt

### 3.6. Dashboard

Dashboard người dùng hiện cung cấp góc nhìn phân tích cơ bản:

- xu hướng số lượng đơn theo tháng
- phân bố trạng thái đơn
- luồng nạp/rút ví theo thời gian
- tỷ trọng loại giao dịch

Điều này cho thấy sản phẩm không chỉ phục vụ thao tác giao dịch mà còn hỗ trợ đọc tín hiệu vận hành.

### 3.7. Admin console

Phần quản trị hiện bao gồm:

- `Users`
- `Transactions`
- `Orders`
- `Booster Services`
- `Service Categories`
- `Platforms`

Khả năng nổi bật:

- lọc transaction theo trạng thái, loại, ngày, người dùng
- confirm hoặc reject transaction
- quản lý dịch vụ theo status, category, operation mode
- CRUD cho platform và category
- chỉnh trạng thái đơn hàng

## 4. Mô hình dữ liệu cốt lõi

Từ model hiện tại, các thực thể chính là:

- `User`
  - có wallet
  - có orders
  - có cờ `is_admin`
- `BoosterService`
  - có `code`, `unit_price`, `validation_config`, `api_config`, `operation_mode`, `status`
  - thuộc nhiều category
- `BoosterServiceOrder`
  - thuộc về user
  - thuộc về booster service
  - lưu `url`, `quantity`, `total_price`, `status`, `meta_data`
- `Platform`
- `ServiceCategory`

Từ quan hệ này có thể hiểu sản phẩm đang tổ chức catalog theo:

`Platform -> Service Category -> Booster Service -> BoosterServiceOrder`

## 5. Tự động hóa và tích hợp

### Social login

Đã tích hợp Socialite cho:

- Google
- Facebook
- LinkedIn

### reCAPTCHA

Đã có kiểm tra reCAPTCHA cho guest order nếu cấu hình khóa có mặt trong `services.recaptcha`.

### Nhà cung cấp dịch vụ bên ngoài

Từ model `BoosterServiceOrder`, hệ thống có tích hợp gửi đơn sang nhà cung cấp SMM theo cấu hình `api_config`.

Hiện tại có dấu hiệu hỗ trợ:

- provider `smmcost`
- endpoint, headers, method, payload mapping theo từng service
- thay placeholder dữ liệu order vào payload trước khi gửi

Nếu gọi provider thành công:

- order có thể được đánh dấu `completed`

Nếu thất bại:

- order có thể chuyển sang `failed`

Điều này cho thấy Free30s đang đi theo hướng `catalog-driven automation`, tức là hành vi xử lý đơn phụ thuộc vào cấu hình dịch vụ hơn là code cứng cho từng loại dịch vụ.

## 6. Quy tắc nghiệp vụ đáng chú ý

- Backend luôn tính lại `total_price` khi tạo order
- User phải có đủ số dư để đặt đơn trả phí
- Guest có thể đi qua Fast Sampling nhưng không có ví nội bộ
- Deposit/withdraw đều cần admin duyệt
- Một service có thể ở `manual` hoặc `automation`
- Chỉ service có `status = enable` mới xuất hiện cho user

## 7. Công nghệ và kiến trúc hiện tại

Stack chính theo codebase:

- Backend: Laravel 12, PHP 8.2
- Auth/Profile/Teams: Jetstream + Fortify + Sanctum
- Frontend server-rendered: Blade
- Realtime-ish UI layer: Livewire 3
- Frontend tooling: Vite + Tailwind CSS
- Wallet engine: Bavix Wallet
- Charts: LarapexCharts
- Social auth: Laravel Socialite
- Container/dev setup: Docker Compose + Laravel Sail có mặt trong dependency dev

Về mặt kiến trúc sản phẩm, đây là một ứng dụng Laravel monolith với:

- controller-based HTTP flow
- Blade views cho UI
- model-centric business rules
- tích hợp provider ngoài ở tầng model/service config

## 8. Trạng thái phạm vi sản phẩm hiện tại

Từ codebase đang có, Free30s hiện phù hợp để mô tả là:

> Nền tảng vận hành social proof cho team marketing, cho phép test nhanh dịch vụ, đặt đơn tăng trưởng, quản lý ví nội bộ và vận hành catalog/dòng tiền từ một giao diện thống nhất.

Sản phẩm đã có đầy đủ các khối nền tảng của một hệ thống vận hành:

- authentication
- profile & team
- service catalog
- order pipeline
- wallet
- admin approval
- provider automation

Những gì chưa thể khẳng định chỉ từ code hiện tại:

- có hay không SLA/queue worker thực sự cho xử lý provider ở production
- mức độ hoàn thiện của báo cáo tài chính ngoài dashboard cơ bản
- có đối soát ngân hàng tự động hay chỉ là phê duyệt thủ công
- có phân quyền admin nhiều cấp hay mới chỉ dùng cờ `is_admin`

## 9. Gợi ý mô tả sản phẩm ngắn gọn

### Bản ngắn

Free30s là nền tảng giúp marketer và operator chạy thử, đặt và quản lý các chiến dịch social proof trong một hệ thống duy nhất, kết hợp catalog dịch vụ, ví nội bộ và bảng điều khiển admin.

### Bản dùng cho landing page hoặc deck nội bộ

Free30s giúp team marketing khởi động chiến dịch social proof nhanh hơn bằng cách gom Fast Sampling, đặt đơn, quản lý ví và vận hành catalog vào cùng một control surface. Người dùng có thể test nhanh nội dung, theo dõi trạng thái xử lý và kiểm soát ngân sách, trong khi admin quản lý dịch vụ, duyệt giao dịch và điều phối pipeline vận hành từ một back office thống nhất.

## 10. Nguồn suy luận

Tài liệu này được tổng hợp trực tiếp từ codebase hiện tại, chủ yếu dựa trên:

- `routes/web.php`
- `app/Http/Controllers/*`
- `app/Models/*`
- các view chính như `welcome`, `workspace`, `orders/fast-sampling`, `wallet/*`

Một số mô tả ở mức sản phẩm là suy luận có kiểm soát từ route, controller và model hiện có, không phải từ tài liệu kinh doanh gốc.

# Free30s Technical Architecture

## 1. Mục tiêu tài liệu

Tài liệu này mô tả kiến trúc kỹ thuật hiện tại của Free30s dựa trên codebase đang có. Mục tiêu là giúp developer, tech lead hoặc người bảo trì hiểu:

- hệ thống được chia thành những lớp nào
- luồng request và nghiệp vụ chính chạy ra sao
- module nào chịu trách nhiệm cho phần nào của sản phẩm
- các tích hợp ngoài hệ thống đang được dùng
- các điểm cần lưu ý khi mở rộng hoặc vận hành

## 2. Snapshot hệ thống

Free30s hiện là một ứng dụng Laravel monolith theo hướng server-rendered, lấy Blade làm giao diện chính và dùng Eloquent làm hạt nhân domain/data access.

Các trụ cột kỹ thuật chính:

- Laravel 12
- PHP 8.2
- Blade + Livewire 3
- Tailwind CSS + Vite
- Jetstream + Fortify + Sanctum
- Bavix Wallet
- Socialite
- LarapexCharts
- Docker Compose cho môi trường local

## 3. Runtime topology

Theo `docker-compose.yml`, môi trường local hiện có 4 service:

- `app`
  - PHP application container
  - mount source code vào `/var/www/html`
- `web`
  - Nginx reverse proxy/public web server
  - map cổng `8080:80`
- `db`
  - MySQL 8.0
  - map cổng `33060:3306`
- `pma`
  - phpMyAdmin
  - map cổng `8081:80`

Điều này cho thấy local dev flow hiện tại là mô hình PHP-FPM + Nginx + MySQL truyền thống.

## 4. Cấu trúc ứng dụng

### 4.1. Presentation layer

UI chính nằm ở:

- `resources/views/*`
- component Blade cho navigation, dropdown, banner
- các màn hình cho welcome, orders, workspace, wallet, dashboard, admin

Ứng dụng hiện không dùng SPA tách biệt. Trải nghiệm phần lớn dựa trên:

- Blade server-rendered
- form submit truyền thống
- JavaScript nhẹ cho tương tác cục bộ
- Livewire/Jetstream cho các thành phần account/team/profile

### 4.2. HTTP/controller layer

Các controller hiện được chia theo domain:

- `Auth/*`
- `Order/*`
- `Wallet/*`
- `Admin/*`
- controller dashboard/workspace ở root namespace

Thiết kế này phản ánh module boundary khá rõ theo nghiệp vụ.

### 4.3. Domain/data layer

Model quan trọng:

- `User`
- `BoosterService`
- `BoosterServiceOrder`
- `Platform`
- `ServiceCategory`
- `Team`

Ngoài ra hệ thống dùng thêm model từ package:

- `Bavix\Wallet\Models\Transaction`

## 5. Route architecture

Từ `routes/web.php`, các nhóm route hiện tại gồm:

### Public / guest

- `home`
- social login redirect/callback
- `orders.fast-sampling`
- `orders.store`

### Authenticated user

- `dashboard`
- `workspace`
- `orders.index`
- `wallet.dashboard`
- `wallet.transactions`
- `wallet.deposit`
- `wallet.withdraw`

### Admin

- `admin.users.*`
- `admin.orders.*`
- `admin.transactions.*`
- `admin.booster-services.*`
- `admin.service-categories.*`
- `admin.platforms.*`

### Localization

Một phần route đang được bọc trong `LaravelLocalization::setLocale()`, cho thấy hệ thống hỗ trợ nhiều ngôn ngữ ở tầng route prefix.

## 6. Module map

## 6.1. Authentication and user identity

Free30s dùng:

- Jetstream/Fortify cho login, register, email verification, profile, password, 2FA
- Sanctum cho API/auth token support
- Socialite cho Google/Facebook/LinkedIn login

Trong `User` model:

- có `is_admin`
- có `provider_name` và `provider_id`
- dùng `HasTeams`
- dùng `HasWalletFloat`

Điều này cho thấy user identity hiện vừa phục vụ self-service vừa phục vụ internal operations.

## 6.2. Orders and service fulfillment

`BoosterServiceOrderController` là entrypoint chính cho order flow:

- guest có thể tạo Fast Sampling
- authenticated user có thể xem danh sách orders
- backend validate request và tính lại giá
- nếu user đã đăng nhập và đủ số dư, tiền bị trừ ngay khi tạo đơn

Order status trong code:

- `pending`
- `processing`
- `completed`
- `cancelled`
- `failed`

`BoosterServiceOrder` có hook `created()` để tự động dispatch sang provider nếu service chạy ở `automation`.

## 6.3. Catalog and workspace

`WorkspaceController` tải:

- `Platform`
- `ServiceCategory`
- `BoosterService`

Workspace đang đóng vai trò như:

- catalog browser
- category filter
- order creation surface

Tức là UI layer gộp discovery + ordering trong cùng một màn hình.

## 6.4. Wallet and transaction control

Wallet layer dựa trên `bavix/laravel-wallet`.

Các flow hiện tại:

- user tạo request deposit
- user tạo request withdraw
- transaction được tạo ở trạng thái chưa confirm
- admin xác nhận hoặc từ chối transaction

Dashboard ví có:

- available balance
- pending total
- lifetime earnings
- transaction history

## 6.5. Admin operations

Admin side gồm 3 nhóm chính:

- Operational approval:
  - orders
  - transactions
- Catalog management:
  - booster services
  - service categories
  - platforms
- User management

`Admin\BoosterServiceController` cho thấy service được quản trị dưới dạng config-driven entity, có các trường:

- `validation_config`
- `api_config`
- `operation_mode`
- `status`

Điều này làm cho behavior của hệ thống phụ thuộc mạnh vào cấu hình dữ liệu hơn là code tĩnh.

## 7. Data model and persistence

Các migration cho thấy database hiện có ít nhất các nhóm bảng sau:

- user/auth tables
- cache/jobs tables
- booster service order table
- team tables
- service catalog tables
- social login columns
- admin flag trên users

### 7.1. Entity relationships

Các quan hệ đáng chú ý:

- `User` -> hasMany -> `BoosterServiceOrder`
- `BoosterServiceOrder` -> belongsTo -> `User`
- `BoosterServiceOrder` -> belongsTo -> `BoosterService`
- `BoosterService` -> belongsToMany -> `ServiceCategory`
- `ServiceCategory` -> belongsTo -> `Platform`
- `User` -> belongsToMany -> `Team`

### 7.2. Flexible configuration fields

`BoosterService` dùng JSON-like fields:

- `tags`
- `validation_config`
- `api_config`

`BoosterServiceOrder` dùng:

- `meta_data`

Đây là tín hiệu rõ ràng rằng domain model đang ưu tiên khả năng cấu hình linh hoạt hơn là schema quá cứng.

## 8. Key request/data flows

## 8.1. Guest Fast Sampling flow

1. User mở `orders/fast-sampling`
2. Controller lấy danh sách service hợp lệ cho Fast Sampling
3. User submit form
4. Backend validate input
5. Nếu có cấu hình reCAPTCHA và user là guest, backend verify token
6. Backend tính lại giá
7. Tạo `BoosterServiceOrder`
8. Nếu service là automation, model hook có thể gửi order sang provider

## 8.2. Authenticated paid order flow

1. User chọn service và submit order
2. Backend validate
3. Backend tính lại `total_price`
4. Kiểm tra số dư ví
5. Tạo order
6. Gọi `withdraw()` trên wallet user để trừ tiền
7. Redirect về `orders.index` hoặc route được chỉ định

## 8.3. Deposit approval flow

1. User tạo deposit request
2. Wallet transaction được tạo ở trạng thái unconfirmed
3. Admin mở transaction queue
4. Admin confirm
5. Wallet package cập nhật balance thực

## 8.4. Withdraw approval flow

1. User tạo withdraw request
2. Transaction được tạo unconfirmed
3. Admin review
4. Admin confirm hoặc reject
5. Metadata transaction được cập nhật trạng thái

## 8.5. Provider automation flow

1. Order được tạo
2. `BoosterServiceOrder::booted()` bắt event `created`
3. Nếu service có `operation_mode = automation`
4. Đọc `api_config`
5. Build payload từ config + order data
6. Gọi `SmmcostService`
7. Cập nhật trạng thái order dựa trên kết quả

## 9. Security model

Lớp bảo vệ hiện tại gồm:

- guest/auth/admin middleware
- email verification
- Jetstream/Fortify profile security
- optional reCAPTCHA cho guest Fast Sampling
- backend recalculation cho order total
- admin gate qua cờ `is_admin`

Điểm tốt:

- không tin dữ liệu giá từ frontend
- giao dịch ví cần approval
- social login có fallback khi provider không trả email

Điểm cần lưu ý:

- phân quyền hiện tại có vẻ chủ yếu dựa trên `is_admin`, chưa thấy role matrix nhiều cấp
- automation flow đang gắn vào model event, dễ mạnh về convenience nhưng có thể khó scale nếu sau này cần queue tách biệt

## 10. Frontend architecture

Frontend hiện là hybrid server-rendered UI:

- Blade layout chung
- component hóa một phần ở navigation/dropdown/banner
- page-specific CSS inline cho các màn hình nhiều art direction
- một số JavaScript cục bộ cho autocomplete, filters, reveal motion

Ưu điểm:

- triển khai nhanh
- ít complexity ở client
- phù hợp admin tools và CRUD-heavy flows

Giới hạn:

- design system chưa thực sự tách thành component library rõ ràng
- CSS page-level có thể tăng phân mảnh khi sản phẩm lớn lên

## 11. Configuration and external dependencies

Các điểm cấu hình đáng chú ý:

- social provider config
- reCAPTCHA keys
- service-specific `api_config`
- wallet behavior từ package
- database credentials trong local Docker

Các tích hợp ngoài hệ thống:

- Google/Facebook/LinkedIn OAuth
- Google reCAPTCHA
- SMM provider qua `SmmcostService`

## 12. Operational considerations

### 12.1. Monitoring and logging

Code hiện đã có `Log::warning()` / `Log::info()` cho:

- order total mismatch
- SMM provider success/failure
- deposit/withdraw unexpected errors

Đây là nền tảng tốt, nhưng chưa thấy trong codebase hiện tại:

- centralized observability strategy
- queue metrics
- retry/backoff policy rõ cho provider automation

### 12.2. Scalability considerations

Các điểm có thể thành bottleneck khi scale:

- automation chạy trực tiếp qua model event thay vì queue worker chuyên dụng
- nhiều business rule nằm ở controller/model, chưa tách mạnh thành service layer
- UI phần lớn server-rendered, phù hợp hiện tại nhưng sẽ khó hơn nếu cần realtime ops dashboard phức tạp

## 13. Technical debt and open questions

Các điểm nên coi là câu hỏi mở:

- order automation nên chuyển sang queue/job riêng không
- approval flow cho wallet có cần audit log sâu hơn không
- phân quyền admin có cần chi tiết theo capability thay vì `is_admin`
- catalog config JSON có cần schema validation mạnh hơn
- localized routes và hardcoded path trong một số view có cần chuẩn hóa hoàn toàn sang named route không

## 14. Đề xuất tài liệu kỹ thuật tiếp theo

Sau tài liệu này, nếu muốn hoàn thiện bộ technical docs, nên bổ sung:

- API/route contract document
- database schema reference
- service configuration guide cho `BoosterService.api_config`
- deployment/runbook
- admin moderation SOP

## 15. Tài liệu liên quan

- [Product Overview](./product-overview.md)
- [Product Design](./product-design.md)

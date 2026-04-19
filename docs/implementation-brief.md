# Free30s Implementation Brief

## 1. Mục tiêu tài liệu

Tài liệu này chuyển bộ docs hiện có thành một brief triển khai thực tế để có thể bắt đầu implement lại Free30s từ đầu trong workspace hiện tại.

Trạng thái hiện tại của workspace:

- chỉ có tài liệu trong `docs/`
- chưa có codebase Laravel gốc
- chưa có `composer.json`, `package.json`, `docker-compose.yml` hay migration thực tế

Vì vậy, mọi bước implement từ đây cần được hiểu là `reconstruction from documentation`, không phải chỉnh sửa trên code hiện hữu.

## 2. Những gì đã đủ rõ để bắt đầu

Từ tài liệu hiện có, có thể chốt được các quyết định nền sau:

- Kiến trúc mục tiêu là `Laravel monolith`
- Stack mục tiêu:
  - Laravel
  - PHP
  - Blade
  - Livewire 3
  - Tailwind CSS + Vite
  - Jetstream + Fortify + Sanctum
  - Bavix Wallet
  - Socialite
  - PostgreSQL
- Hướng UI:
  - public marketing + onboarding ở frontend
  - application shell cho user đã đăng nhập
  - admin console trong cùng codebase
- Các domain cốt lõi:
  - auth / profile
  - service catalog
  - orders
  - wallet
  - admin moderation
  - provider automation

## 3. Các khoảng trống đang chặn implement trực tiếp

Tài liệu hiện tại mô tả khá rõ `what`, nhưng vẫn thiếu nhiều chi tiết để implement chính xác `how`.

### Đã chốt với user

- Mục tiêu vòng đầu: `MVP chạy được`
- Nền tảng backend: `Laravel`
- Database mục tiêu: `PostgreSQL`
- Chiến lược delivery phase hiện tại: `mock UI toàn bộ để review trước`
- Repo layout:
  - source Laravel đặt trong `free30s.com/`
  - `Dockerfile` đặt ở thư mục gốc
  - file `.env` cho môi trường container đặt ở thư mục gốc
  - `docker-compose.yml` đặt ở thư mục gốc
- Runtime ưu tiên:
  - chạy qua Docker trước
  - PostgreSQL chạy bằng container riêng
- I18n hiện tại:
  - đã hỗ trợ song ngữ `en` và `vi` cho lớp UI mock
  - locale được lưu bằng session và đổi qua language switcher toàn cục
- Tiến độ backend hiện tại:
  - auth / profile / forgot password đã chạy thật
  - wallet đã có schema + request flow + admin approve/reject
  - catalog `platform -> category -> booster service` đã có schema thật
  - `workspace`, `orders`, `fast sampling`, `dashboard`, `admin overview`, `admin orders`, `admin users`, `admin services`, `admin platforms` đã không còn đọc dữ liệu mock tĩnh
  - đã có demo catalog seeder cho môi trường local / Docker
  - đã thêm `is_admin` và gate admin routes
  - user admin bootstrap:
    - user đầu tiên sẽ được gắn `is_admin = true`
    - migration cũng sẽ nâng user đầu tiên hiện có thành admin nếu hệ thống chưa có admin nào

Các điểm chưa đủ rõ:

- phạm vi delivery mong muốn cho vòng đầu:
  - đã chốt là MVP chạy được
  - chưa chốt MVP này bao gồm các module nào là bắt buộc
- ưu tiên module đầu tiên:
  - auth
  - catalog/workspace
  - fast sampling
  - wallet
  - admin
- source of truth cho database schema:
  - chưa có migration gốc
  - chưa có field list đầy đủ cho từng bảng
- source of truth cho UI:
  - chưa có Figma
  - chưa có screenshot
  - chưa có component spec
- mức độ cần tích hợp package/service thật ở phase đầu:
  - đã chốt mock UI trước
  - chưa cần social login thật
  - chưa cần wallet package thật
  - chưa cần provider automation thật
- tiêu chí done:
  - review được các màn hình chính
  - điều hướng được qua app shell
  - chưa yêu cầu CRUD hay business flow thật

### Cập nhật trạng thái thực tế sau vòng implement hiện tại

- `home` vẫn là marketing shell tĩnh
- `fast sampling` đã submit order thật vào bảng `booster_service_orders`
- `orders` đã có form tạo đơn thật + lịch sử đơn thật theo user
- `workspace` đã đọc tree catalog thật từ database
- `dashboard` đã đọc số liệu thật từ orders + wallet transactions
- `wallet` đã chạy flow thật trong phạm vi MVP
- `admin transactions` đã chạy flow thật trong phạm vi MVP
- `admin overview`, `admin orders`, `admin services`, `admin users`, `admin platforms` đã đọc dữ liệu thật
- chưa làm:
  - social login thật
  - email verification
  - provider automation thật
  - CRUD đầy đủ cho catalog phía admin
  - order charge ledger riêng trong wallet history

## 4. Đề xuất phạm vi MVP để triển khai trước

Vì user đã chốt hướng `MVP chạy được`, phạm vi an toàn nhất để bắt đầu là:

### Phase 1: Foundation

- scaffold Laravel app trong `free30s.com/`
- layout chung cho public/app/admin
- route mock cho các màn hình chính
- dữ liệu giả trong view composer/controller hoặc file config tạm

### Phase 2: Core operations

- workspace mock
- orders mock
- fast sampling mock
- dashboard mock

### Phase 3: Finance + admin

- wallet mock
- admin queue mock
- catalog management mock

### Phase 4: Integrations

- social login
- reCAPTCHA
- provider automation
- logging/audit/tối ưu hóa queue

## 5. Giả định triển khai tạm thời

Các giả định sau có thể dùng để bắt đầu code nếu chưa có thêm đầu vào:

- dùng `Blade + Livewire` thay vì SPA tách riêng
- vòng hiện tại ưu tiên `Blade mock screens`; chưa cần Livewire interaction phức tạp
- giữ `is_admin` làm permission gate ban đầu
- provider automation chạy qua service class, sẵn sàng đẩy sang queue sau
- wallet phase đầu có thể dùng transaction table riêng nếu package thật chưa được bật ngay
- UI ưu tiên tính vận hành, không đợi design system hoàn chỉnh mới code

## 6. Câu hỏi cần user chốt trước khi scaffold

Các câu hỏi này là blocker chính:

1. Vòng đầu anh/chị muốn tôi dựng `MVP chạy được` hay `khung đầy đủ tất cả module`?
   - Đã chốt: `MVP chạy được`
2. Có muốn bám đúng stack Laravel trong docs không, hay được phép đổi stack?
   - Đã chốt: giữ `Laravel`
   - Đã chốt: dùng `PostgreSQL` thay cho `MySQL` trong docs gốc
3. Có codebase gốc, repo cũ, dump DB hoặc screenshot nào để đối chiếu không?
4. Phase đầu có cần tích hợp thật với:
   - Social login
   - Wallet package
   - reCAPTCHA
   - SMM provider
   - Tạm hiểu là: `chưa`, vì user muốn mock UI để review trước
5. Module ưu tiên số 1 là gì:
   - Fast Sampling
   - Workspace + Orders
   - Wallet
   - Admin
   - Tạm hiểu là: mock toàn bộ các màn hình chính trước khi chọn module đi sâu
6. Anh/chị muốn tôi bổ sung tài liệu tiếp theo theo hướng nào:
   - database schema draft
   - route/module map
   - screen-by-screen spec
   - implementation roadmap

## 7. Đề xuất cách làm tiếp theo

Nếu chưa có thêm artifact từ dự án cũ, cách làm có tỷ lệ thành công cao nhất là:

1. chốt phạm vi MVP
2. chốt stack
3. dựng skeleton Laravel trong `free30s.com/`
4. dựng mock routes + mock views cho các màn hình chính
5. review UI với user
6. sau khi chốt UI mới viết schema draft và business flows
7. cập nhật lại `docs/` song song với code để mọi giả định mới đều được ghi lại

## 8. Ghi chú đồng bộ tài liệu

Một số tài liệu hiện có vẫn nhắc đến `MySQL` và topology local từ codebase cũ. Với quyết định mới của user, các phần đó chỉ còn giá trị tham chiếu lịch sử; target implementation mới phải dùng `PostgreSQL`.

Ngoài ra, docs cũ nhắc `Laravel 12` như snapshot của codebase cũ. Bản scaffold mới trong workspace hiện tại đang dùng skeleton Laravel mới nhất tải bởi Composer, nên version thực tế trong mã nguồn đang là `Laravel 13`.

Tương tự, code được scaffold trong workspace hiện tại đang chạy với `PHP 8.4`, nên runtime Docker cũng phải bám `PHP 8.4` để khớp lock file thực tế.

## 9. Tài liệu liên quan

- [Product Overview](./product-overview.md)
- [Technical Architecture](./technical-architecture.md)
- [Product Design](./product-design.md)

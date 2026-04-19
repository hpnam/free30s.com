# Free30s Product Design

## 1. Mục tiêu tài liệu

Tài liệu này mô tả thiết kế sản phẩm của Free30s dựa trên implementation hiện tại trong codebase. Trọng tâm là:

- cấu trúc trải nghiệm người dùng
- các vai trò chính
- navigation và information architecture
- các flow quan trọng
- ngôn ngữ giao diện hiện tại
- những điểm UX mạnh/yếu có thể quan sát từ code

Đây không phải design spec từ Figma gốc. Nó là một tài liệu product design suy luận từ hệ thống đang chạy.

## 2. Product vision ở góc nhìn UX

Free30s đang được thiết kế như một `control surface` cho team marketing và vận hành social proof, thay vì một storefront thương mại điện tử truyền thống.

Ý tưởng UX trung tâm:

- bắt đầu nhanh
- nhìn trạng thái rõ
- giữ ngân sách trong tầm mắt
- để user và admin đều làm việc được trên cùng hệ thống

## 3. Design goals

Các mục tiêu thiết kế có thể rút ra từ codebase hiện tại:

- giảm ma sát cho bước tạo đơn đầu tiên
- hỗ trợ test chiến dịch trước khi trả tiền thật
- giúp người dùng hiểu catalog dịch vụ theo cấu trúc platform/category
- tạo cảm giác “vận hành được” hơn là “marketing page thuần túy”
- giữ admin UI đủ trực tiếp để duyệt đơn, duyệt giao dịch và quản lý catalog

## 4. Personas

### 4.1. Marketer mới vào hệ thống

Nhu cầu:

- hiểu Free30s dùng để làm gì
- test nhanh một dịch vụ trước
- không cần biết toàn bộ catalog ngay

Màn hình phù hợp:

- Welcome
- Fast Sampling
- Profile

### 4.2. Operator / campaign executor

Nhu cầu:

- tìm đúng service
- tạo đơn nhanh
- theo dõi trạng thái và lịch sử

Màn hình phù hợp:

- Workspace
- Orders
- Dashboard

### 4.3. Finance / account owner

Nhu cầu:

- xem số dư
- nạp/rút tiền
- đối soát transaction

Màn hình phù hợp:

- Wallet dashboard
- Wallet transactions
- Deposit / Withdraw

### 4.4. Admin / operations manager

Nhu cầu:

- duyệt queue
- chỉnh trạng thái order
- quản lý catalog và người dùng

Màn hình phù hợp:

- Admin transactions
- Admin orders
- Admin users
- Admin booster services / categories / platforms

## 5. Information architecture

### 5.1. Top-level navigation

Ở trạng thái hiện tại, IA cấp cao của sản phẩm xoay quanh:

- Home / Welcome
- Dashboard
- Orders
- Workspace
- Fast Sampling
- Wallet
- Profile
- Admin

Điều này cho thấy hệ thống đã vượt qua giai đoạn một landing page đơn lẻ và chuyển thành application shell hoàn chỉnh.

### 5.2. Functional grouping

Các feature có thể nhóm thành 4 cụm:

#### Acquisition / onboarding

- Welcome
- Social login
- Registration / login
- Fast Sampling

#### Operations

- Workspace
- Orders
- Order detail / status tracking

#### Finance

- Wallet dashboard
- Deposit
- Withdraw
- Transactions

#### Administration

- Orders moderation
- Transaction approval
- User management
- Catalog management

## 6. Core user journeys

## 6.1. Journey A: test first, then scale

1. User vào Welcome
2. User click Fast Sampling
3. Chọn service thử nghiệm
4. Submit order
5. Nếu user là guest, hoàn tất reCAPTCHA nếu cần
6. Khi có tín hiệu tốt, chuyển sang order chính thức

Mục tiêu UX:

- cho phép cảm nhận giá trị sản phẩm trước
- giảm rào cản ở bước đầu

## 6.2. Journey B: catalog-driven order creation

1. User mở Workspace
2. Chọn platform
3. Chọn category
4. Xem shortlist dịch vụ
5. Điền form order
6. Theo dõi đơn trong Orders

Mục tiêu UX:

- giúp user hiểu catalog theo cấu trúc logic
- giảm sai sót khi chọn nhầm service

## 6.3. Journey C: finance control

1. User vào Wallet
2. Xem available balance, pending total, lifetime earnings
3. Tạo deposit/withdraw request
4. Theo dõi transaction history
5. Admin xác nhận hoặc từ chối

Mục tiêu UX:

- tạo cảm giác minh bạch cho dòng tiền
- giúp user không bị mù trạng thái tài chính

## 6.4. Journey D: admin moderation

1. Admin mở dashboard quản trị
2. Lọc queue order hoặc transaction
3. Review theo search/filter/date
4. Confirm/reject/update status
5. Quay lại hàng đợi tiếp theo

Mục tiêu UX:

- giảm cognitive load cho người vận hành
- ưu tiên scanability hơn visual decoration

## 7. Screen inventory

Từ codebase hiện tại, các màn hình product-facing chính là:

- Welcome
- Dashboard
- Orders index
- Fast Sampling
- Workspace
- Wallet dashboard
- Wallet transactions
- Wallet deposit
- Wallet withdraw
- Profile / account settings
- Admin users
- Admin orders
- Admin transactions
- Admin booster services
- Admin categories
- Admin platforms

## 8. Interaction model

## 8.1. Form-first interaction

Nhiều flow trong Free30s là form-driven:

- order creation
- deposit
- withdraw
- admin status update
- admin CRUD catalog

Điều này khiến thiết kế sản phẩm cần ưu tiên:

- label rõ
- validation dễ hiểu
- summary hoặc total hiển thị trước khi submit

## 8.2. Filter-first interaction

Orders, transactions và admin queue đều có filter/search/date/status.

Điều này cho thấy sản phẩm phục vụ công việc vận hành lặp lại, không phải chỉ thao tác một lần.

## 8.3. Split-view interaction

Workspace có cấu trúc ba cột:

- cây platform/category
- vùng mô tả/preview
- form order

Đây là một pattern tốt cho thao tác chuyên môn vì:

- giữ context khi chọn
- giảm nhảy trang
- giúp user chuyển từ discovery sang action ngay tại chỗ

## 9. Current design language

## 9.1. Visual direction

Từ code hiện tại có thể thấy giao diện đi theo hướng:

- nền sáng ấm
- navigation tối đậm ở đầu trang
- surface dạng panel/card sáng
- typography mạnh ở hero và section heading
- accent màu đỏ và xanh chanh/cyan tùy ngữ cảnh

Đây là hybrid giữa:

- marketing-led visual ở welcome / fast-sampling
- operator UI ở workspace / wallet / admin

## 9.2. Header

Header hiện được dùng như application control bar:

- logo/brand
- route chính
- context actions cho user
- admin menu riêng
- locale switcher
- profile trigger

Thiết kế này phù hợp nếu Free30s được xem là một tool nội bộ có nhiều mặt bằng chức năng, không chỉ một site public.

## 9.3. Footer

Footer hiện đóng vai trò:

- recap giá trị hệ thống
- quick links
- secondary navigation / orientation

Tức là footer không chỉ mang tính trang trí mà còn bổ trợ điều hướng.

## 10. UX strengths hiện tại

Từ code có thể thấy một số điểm mạnh:

- Fast Sampling tạo “aha moment” tốt cho user mới
- Workspace có cấu trúc thông tin logic
- Wallet cho user cảm giác kiểm soát tài chính rõ
- Admin flows có filter/search đủ dùng cho moderation
- Header mới đang đi theo hướng application shell thống nhất

## 11. UX gaps hiện tại

Các khoảng trống UX có thể suy ra:

- một số flow vẫn trải dài trên nhiều màn hình thay vì có summary step rõ ràng
- ngôn ngữ sản phẩm giữa marketing-facing và admin-facing đôi lúc chưa thật thống nhất
- design system chưa được đóng gói thành component spec rõ
- trạng thái hệ thống, SLA hoặc processing explanation chưa thấy thành một pattern thống nhất

## 12. Product design principles đề xuất

Nếu tiếp tục phát triển dựa trên codebase hiện tại, nên giữ các nguyên tắc sau:

- **Start narrow**: luôn cho user một điểm bắt đầu rõ ràng thay vì đưa toàn bộ catalog cùng lúc
- **Show the system state**: mọi order/transaction phải có trạng thái rõ và dễ scan
- **Let finance stay visible**: wallet, total, pending, confirmed nên luôn gần nơi user ra quyết định
- **Keep admin fast**: admin UI ưu tiên tốc độ scan, lọc và xử lý hơn là visual decoration
- **Use structure before flourish**: platform/category/service phải luôn là backbone của catalog

## 13. IA và navigation đề xuất theo hiện trạng

Navigation nên tiếp tục theo 3 lớp:

### Primary

- Home
- Dashboard
- Orders
- Workspace
- Fast Sampling

### Contextual user actions

- Wallet
- Deposit
- Profile

### Admin actions

- một entrypoint `Admin`
- xổ ra mini-subnav hoặc utility menu

Đây cũng là hướng đang khớp với code UI hiện tại sau các thay đổi gần đây.

## 14. Thiết kế cho mobile

Từ code hiện tại, mobile navigation dựa trên hamburger và responsive panels.

Hướng nên giữ:

- không cố nhồi mọi link vào hàng đầu
- tách account/admin/language thành các section riêng trong mobile panel
- giữ CTA quan trọng như Fast Sampling dễ chạm

## 15. Trạng thái, phản hồi và trust

Một sản phẩm như Free30s cần đặc biệt tốt ở phần phản hồi hệ thống:

- success/error flash messages
- pending/completed/rejected/failed states
- total price recalculated
- wallet balance updated after approval
- admin approval result

Từ góc nhìn design, các trạng thái này quan trọng không kém layout.

## 16. Thiết kế sản phẩm cho admin

Admin side nên được xem như một sản phẩm con trong cùng hệ thống.

Đặc tính UX của admin:

- thao tác lặp lại
- scan nhiều bảng
- ra quyết định nhanh
- ít cần cảm xúc, nhiều cần tín hiệu

Do đó phần admin nên:

- ưu tiên density hợp lý
- giữ filter ở gần dữ liệu
- dùng status chips rõ ràng
- tránh visual noise

## 17. Đề xuất tài liệu design tiếp theo

Sau tài liệu này, nếu cần hoàn thiện hơn, nên có thêm:

- screen-by-screen UX spec
- component inventory
- copy guideline
- status and feedback guideline
- admin UX rulebook
- information architecture diagram

## 18. Tài liệu liên quan

- [Product Overview](./product-overview.md)
- [Technical Architecture](./technical-architecture.md)

@php
    $signals = [
        [
            'value' => '03',
            'label' => __('minutes'),
            'detail' => __('Từ ý tưởng đến đơn thử đầu tiên.'),
        ],
        [
            'value' => '04',
            'label' => __('workstreams'),
            'detail' => __('Fast Sampling, Profile, Orders, Wallet trên cùng một nhịp vận hành.'),
        ],
        [
            'value' => '24/7',
            'label' => __('visibility'),
            'detail' => __('Theo dõi trạng thái, ngân sách và lịch sử chiến dịch bất kỳ lúc nào.'),
        ],
    ];

    $sections = [
        [
            'index' => '01',
            'eyebrow' => __('Fast Sampling'),
            'title' => __('Kiểm thử social proof trước khi chi ngân sách lớn'),
            'summary' => __('Khởi động một campaign mẫu trong vài phút để kiểm tra nội dung, độ hút tương tác và mức hỗ trợ trước khi scale.'),
            'points' => [
                [
                    'title' => __('Chọn sẵn dịch vụ và số lượng mẫu gợi ý để bật chiến dịch thử gần như ngay lập tức.'),
                    'detail' => __('Các ưu đãi đã được tính sẵn để bạn tập trung vào giả thuyết cần kiểm chứng.'),
                ],
                [
                    'title' => __('Đọc mô tả dịch vụ, chuẩn bị link nội dung và kiểm tra yêu cầu ngay trong một màn hình.'),
                    'detail' => __('Tổng phí cập nhật theo thời gian thực, tách rõ phần Free30s hỗ trợ và phần bạn thực trả.'),
                ],
                [
                    'title' => __('Gửi yêu cầu bằng Fast Sample và hoàn tất reCAPTCHA chỉ trong vài giây.'),
                    'detail' => __('Đơn thử được gắn nhãn riêng để so sánh dễ với các đơn chính thức về sau.'),
                ],
            ],
            'cta' => __('Bắt đầu Fast Sampling'),
            'href' => '/orders/fast-sampling',
            'meta' => __('Phù hợp cho: test nội dung mới, benchmark gói dịch vụ, duyệt nhanh với team.'),
        ],
        [
            'index' => '02',
            'eyebrow' => __('Profile & Security'),
            'title' => __('Giữ tài khoản gọn gàng, đồng bộ và an toàn cho cả đội'),
            'summary' => __('Trang hồ sơ gom mọi thiết lập cá nhân để team thống nhất nhận diện, quản lý đăng nhập và siết an toàn tài khoản.'),
            'points' => [
                [
                    'title' => __('Cập nhật tên hiển thị, email, ảnh đại diện và thông tin liên hệ ngay trong tab Profile Information.'),
                    'detail' => __('Mỗi thay đổi phản ánh tức thì trên toàn hệ thống nên trải nghiệm nội bộ luôn nhất quán.'),
                ],
                [
                    'title' => __('Tăng bảo mật bằng đổi mật khẩu, bật xác thực hai bước và lưu mã dự phòng tại chỗ.'),
                    'detail' => __('Bạn quét QR, xác nhận OTP và hoàn tất quy trình ngay trên cùng một flow rõ ràng.'),
                ],
                [
                    'title' => __('Theo dõi thiết bị đang đăng nhập và chủ động đăng xuất từ xa nếu có dấu hiệu bất thường.'),
                    'detail' => __('Các thao tác nhạy cảm đều yêu cầu xác nhận lại mật khẩu để tránh sai sót.'),
                ],
                [
                    'title' => __('Onboarding thành viên mới với form đăng ký rõ ràng, có gợi ý mật khẩu mạnh và điều khoản.'),
                    'detail' => __('Cả marketer mới lẫn operator đều vào hệ thống nhanh mà không rối.'),
                ],
            ],
            'cta' => __('Quản lý hồ sơ'),
            'href' => '/user/profile',
            'meta' => __('Phù hợp cho: thiết lập tài khoản đầu tiên, quản trị team, tăng cường bảo mật.'),
        ],
        [
            'index' => '03',
            'eyebrow' => __('Orders Flow'),
            'title' => __('Tạo đơn và theo dõi tiến độ theo một tuyến vận hành dễ đọc'),
            'summary' => __('Biến một ý tưởng campaign thành đơn chính thức với pricing rõ, trạng thái rõ và lịch sử xử lý dễ dò lại.'),
            'points' => [
                [
                    'title' => __('Chọn dịch vụ, dán link nội dung và nhập số lượng trong một form nhắc đúng các điều kiện cần chuẩn bị.'),
                    'detail' => __('Bạn biết chính xác mình cần gì trước khi gửi sang đội vận hành.'),
                ],
                [
                    'title' => __('Tổng phí tự tính theo số lượng thực tế và trừ ngay các hỗ trợ liên quan như Fast Sampling.'),
                    'detail' => __('Ngân sách campaign luôn bám sát số tiền thực trừ trong ví.'),
                ],
                [
                    'title' => __('Lọc theo mục tiêu, dịch vụ, trạng thái và thời gian để tìm lại từng campaign trong vài giây.'),
                    'detail' => __('Dễ tách đơn thử với đơn chuẩn khi cần báo cáo hoặc review hiệu suất.'),
                ],
                [
                    'title' => __('Đọc trạng thái Pending, Processing, Completed cùng ghi chú và link gốc trên cùng một trục.'),
                    'detail' => __('Việc mở lại URL chiến dịch và đối chiếu lịch sử trở nên tuyến tính, không bị đứt mạch.'),
                ],
            ],
            'cta' => __('Mở Orders'),
            'href' => '/orders',
            'meta' => __('Phù hợp cho: operator, account manager, theo dõi campaign đang chạy.'),
        ],
        [
            'index' => '04',
            'eyebrow' => __('Wallet Control'),
            'title' => __('Điều phối dòng tiền chiến dịch trên một trục duy nhất'),
            'summary' => __('Ví Free30s gom số dư, chờ duyệt, lịch sử giao dịch và form nạp rút thành một bề mặt tài chính ngắn gọn.'),
            'points' => [
                [
                    'title' => __('Nhìn thấy số dư khả dụng, khoản chờ duyệt và tổng tiền đã nhận ngay khi vào trang.'),
                    'detail' => __('Các khối thống kê có dấu thời gian cập nhật để báo cáo nhanh không cần xuất file phụ.'),
                ],
                [
                    'title' => __('Đọc Transactions theo loại giao dịch, trạng thái, ngày và ghi chú trên cùng một bảng lịch sử.'),
                    'detail' => __('Bạn theo dõi từng chiến dịch hoặc từng kênh chi tiêu mà không mất ngữ cảnh.'),
                ],
                [
                    'title' => __('Sao chép mã giao dịch và nhìn trạng thái Pending hay Completed qua nhãn màu dễ quét.'),
                    'detail' => __('Thông tin gửi sang tài chính hoặc chăm sóc khách hàng luôn đủ và nhanh.'),
                ],
                [
                    'title' => __('Nạp hoặc rút tiền bằng flow có kiểm tra lỗi, hướng dẫn chứng từ và thông tin nhận rõ ràng.'),
                    'detail' => __('Mọi yêu cầu tài chính hợp lệ hơn và minh bạch hơn ngay từ bước nhập liệu.'),
                ],
            ],
            'cta' => __('Mở Wallet'),
            'href' => '/wallet',
            'meta' => __('Phù hợp cho: kiểm soát ngân sách, đối soát giao dịch, chuẩn bị nạp rút.'),
        ],
    ];
@endphp

<x-base-layout>
    <x-slot name="header">
        <div class="welcome-header-wrap">
            <p class="welcome-header-kicker">{{ __('Welcome') }}</p>
            <h2 class="welcome-header-title">{{ __('Khởi động cùng Free30s') }}</h2>
        </div>
    </x-slot>

    <style>
        .welcome-header-wrap {
            display: grid;
            gap: 0.2rem;
        }

        .welcome-header-kicker {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.32em;
            color: rgba(84, 21, 28, 0.72);
        }

        .welcome-header-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #241e1a;
            letter-spacing: -0.02em;
        }

        .welcome-page {
            --welcome-ink: #f7f2ea;
            --welcome-ink-muted: rgba(247, 242, 234, 0.72);
            --welcome-surface: rgba(14, 18, 17, 0.88);
            --welcome-surface-strong: #0f1413;
            --welcome-line: rgba(202, 247, 99, 0.18);
            --welcome-accent: #caf763;
            --welcome-accent-strong: #ddff88;
            --welcome-shadow: 0 36px 90px rgba(17, 19, 18, 0.24);
            color: #171412;
        }

        .welcome-shell {
            display: grid;
            gap: clamp(1.2rem, 2vw, 1.75rem);
        }

        .welcome-hero {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(280px, 0.85fr);
            gap: clamp(1.5rem, 3vw, 2.5rem);
            padding: clamp(1.5rem, 3vw, 2.5rem);
            border: 1px solid rgba(202, 247, 99, 0.16);
            border-radius: 2rem;
            background:
                radial-gradient(circle at top left, rgba(221, 255, 136, 0.16), transparent 42%),
                linear-gradient(135deg, rgba(13, 18, 17, 0.97), rgba(20, 25, 23, 0.92));
            box-shadow: var(--welcome-shadow);
            isolation: isolate;
        }

        .welcome-hero::before {
            content: "";
            position: absolute;
            inset: -10% auto auto -5%;
            width: 18rem;
            aspect-ratio: 1;
            border-radius: 999px;
            background: rgba(202, 247, 99, 0.12);
            filter: blur(28px);
            animation: welcomePulse 8s ease-in-out infinite;
            z-index: -1;
        }

        .welcome-hero-copy {
            display: grid;
            align-content: start;
            gap: 1rem;
            padding-top: 0.3rem;
            color: var(--welcome-ink);
        }

        .welcome-eyebrow {
            display: inline-flex;
            width: fit-content;
            align-items: center;
            gap: 0.55rem;
            padding: 0.45rem 0.75rem;
            border-radius: 999px;
            border: 1px solid rgba(247, 242, 234, 0.14);
            background: rgba(247, 242, 234, 0.06);
            font-size: 0.72rem;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: rgba(247, 242, 234, 0.84);
        }

        .welcome-eyebrow::before {
            content: "";
            width: 0.45rem;
            height: 0.45rem;
            border-radius: 999px;
            background: var(--welcome-accent);
            box-shadow: 0 0 14px rgba(202, 247, 99, 0.65);
        }

        .welcome-hero-title {
            max-width: 10ch;
            font-size: clamp(2.5rem, 5.6vw, 5rem);
            line-height: 0.96;
            letter-spacing: -0.07em;
            font-weight: 600;
        }

        .welcome-hero-summary {
            max-width: 56ch;
            font-size: clamp(1rem, 1.5vw, 1.08rem);
            line-height: 1.75;
            color: var(--welcome-ink-muted);
        }

        .welcome-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.85rem;
            padding-top: 0.4rem;
        }

        .welcome-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            min-height: 3.1rem;
            padding: 0.8rem 1.25rem;
            border-radius: 999px;
            border: 1px solid transparent;
            font-size: 0.83rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            transition: transform 180ms ease, border-color 180ms ease, background-color 180ms ease, color 180ms ease;
        }

        .welcome-cta-primary {
            background: var(--welcome-accent);
            color: #12110d;
            box-shadow: 0 16px 34px rgba(202, 247, 99, 0.24);
        }

        .welcome-cta-primary:hover {
            transform: translateY(-2px);
            background: var(--welcome-accent-strong);
        }

        .welcome-cta-secondary {
            border-color: rgba(247, 242, 234, 0.18);
            background: transparent;
            color: var(--welcome-ink);
        }

        .welcome-cta-secondary:hover {
            transform: translateY(-2px);
            border-color: rgba(202, 247, 99, 0.4);
            color: var(--welcome-accent-strong);
        }

        .welcome-hero-note {
            display: grid;
            gap: 0.75rem;
            margin-top: 0.5rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(247, 242, 234, 0.12);
        }

        .welcome-hero-note-label {
            font-size: 0.72rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: rgba(247, 242, 234, 0.52);
        }

        .welcome-hero-note-copy {
            display: grid;
            gap: 0.35rem;
            color: rgba(247, 242, 234, 0.74);
            line-height: 1.6;
        }

        .welcome-hero-visual {
            position: relative;
            min-height: 25rem;
            border-radius: 1.6rem;
            overflow: hidden;
            border: 1px solid rgba(247, 242, 234, 0.08);
            background:
                linear-gradient(180deg, rgba(13, 18, 17, 0.18), rgba(13, 18, 17, 0.8)),
                url('/images/net-bg.jpg') center/cover no-repeat;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        .welcome-hero-visual::after {
            content: "";
            position: absolute;
            inset: auto -8% -14% auto;
            width: 15rem;
            aspect-ratio: 1;
            border-radius: 999px;
            background: rgba(202, 247, 99, 0.12);
            filter: blur(20px);
        }

        .welcome-visual-grid {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(rgba(247, 242, 234, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(247, 242, 234, 0.08) 1px, transparent 1px);
            background-size: 18% 18%;
            mask-image: linear-gradient(180deg, transparent 8%, rgba(0, 0, 0, 0.9) 30%, rgba(0, 0, 0, 0.9) 100%);
            opacity: 0.25;
        }

        .welcome-visual-badge {
            position: absolute;
            backdrop-filter: blur(14px);
            background: rgba(12, 16, 15, 0.64);
            border: 1px solid rgba(247, 242, 234, 0.14);
            color: var(--welcome-ink);
            box-shadow: 0 22px 36px rgba(12, 14, 13, 0.28);
        }

        .welcome-visual-badge strong,
        .welcome-visual-badge span {
            display: block;
        }

        .welcome-visual-badge strong {
            font-size: 1.9rem;
            line-height: 1;
            letter-spacing: -0.05em;
        }

        .welcome-visual-badge span {
            margin-top: 0.4rem;
            font-size: 0.72rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(247, 242, 234, 0.6);
        }

        .welcome-visual-badge-primary {
            top: 1.35rem;
            left: 1.35rem;
            padding: 1rem 1.15rem;
            border-radius: 1.2rem;
            animation: welcomeFloat 7s ease-in-out infinite;
        }

        .welcome-visual-badge-secondary {
            right: 1.35rem;
            bottom: 1.35rem;
            max-width: 13rem;
            padding: 1rem 1.1rem;
            border-radius: 1.2rem;
            animation: welcomeFloat 9s ease-in-out infinite reverse;
        }

        .welcome-visual-badge-secondary strong {
            font-size: 1rem;
            line-height: 1.35;
            letter-spacing: -0.03em;
        }

        .welcome-signal-band {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .welcome-signal {
            display: grid;
            gap: 0.65rem;
            padding: 1.2rem 1.3rem;
            border: 1px solid rgba(36, 30, 26, 0.08);
            border-radius: 1.5rem;
            background: rgba(255, 250, 244, 0.84);
            box-shadow: 0 16px 34px rgba(58, 43, 28, 0.08);
        }

        .welcome-signal-value {
            display: flex;
            align-items: baseline;
            gap: 0.45rem;
        }

        .welcome-signal-value strong {
            font-size: clamp(1.8rem, 3vw, 2.4rem);
            line-height: 1;
            letter-spacing: -0.06em;
            color: #171412;
        }

        .welcome-signal-value span {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: rgba(84, 21, 28, 0.7);
        }

        .welcome-signal p {
            margin: 0;
            line-height: 1.65;
            color: rgba(23, 20, 18, 0.68);
        }

        .welcome-section-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: clamp(1rem, 2vw, 1.4rem);
        }

        .welcome-section {
            position: relative;
            display: grid;
            gap: 1.25rem;
            padding: clamp(1.35rem, 2.4vw, 2rem);
            border-radius: 1.7rem;
            border: 1px solid rgba(36, 30, 26, 0.08);
            background:
                linear-gradient(180deg, rgba(255, 252, 248, 0.96), rgba(249, 243, 233, 0.88));
            box-shadow: 0 20px 44px rgba(48, 36, 24, 0.08);
            overflow: hidden;
        }

        .welcome-section::before {
            content: "";
            position: absolute;
            inset: 0 auto auto 0;
            width: 100%;
            height: 0.25rem;
            background: linear-gradient(90deg, rgba(84, 21, 28, 0.85), rgba(202, 247, 99, 0.9));
            opacity: 0.95;
        }

        .welcome-section-head {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 1rem;
            align-items: start;
        }

        .welcome-section-index {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3rem;
            height: 3rem;
            border-radius: 999px;
            border: 1px solid rgba(84, 21, 28, 0.16);
            background: rgba(84, 21, 28, 0.04);
            color: #54151c;
            font-size: 0.82rem;
            letter-spacing: 0.16em;
            font-weight: 700;
        }

        .welcome-section-eyebrow {
            margin: 0 0 0.45rem;
            font-size: 0.72rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: rgba(84, 21, 28, 0.62);
        }

        .welcome-section-title {
            font-size: clamp(1.3rem, 2.4vw, 1.85rem);
            line-height: 1.05;
            letter-spacing: -0.04em;
            color: #171412;
            font-weight: 600;
        }

        .welcome-section-summary {
            margin: 0;
            max-width: 58ch;
            line-height: 1.75;
            color: rgba(23, 20, 18, 0.72);
        }

        .welcome-points {
            display: grid;
            gap: 0.9rem;
        }

        .welcome-point {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 0.85rem;
            align-items: start;
            padding: 0.85rem 0 0;
            border-top: 1px solid rgba(36, 30, 26, 0.08);
        }

        .welcome-point-index {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border-radius: 0.6rem;
            background: rgba(23, 20, 18, 0.06);
            color: #171412;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .welcome-point-title {
            margin: 0;
            font-size: 0.98rem;
            line-height: 1.55;
            font-weight: 600;
            color: #171412;
        }

        .welcome-point-detail {
            margin: 0.3rem 0 0;
            font-size: 0.88rem;
            line-height: 1.65;
            color: rgba(23, 20, 18, 0.66);
        }

        .welcome-section-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-top: 0.25rem;
        }

        .welcome-section-meta {
            max-width: 34ch;
            font-size: 0.84rem;
            line-height: 1.6;
            color: rgba(84, 21, 28, 0.72);
        }

        .welcome-section-link {
            color: #171412;
            border-color: rgba(23, 20, 18, 0.12);
            background: rgba(255, 255, 255, 0.58);
        }

        .welcome-section-link:hover {
            transform: translateY(-2px);
            border-color: rgba(84, 21, 28, 0.28);
            background: #ffffff;
        }

        .welcome-final {
            position: relative;
            overflow: hidden;
            display: grid;
            gap: 1rem;
            padding: clamp(1.5rem, 2.8vw, 2.2rem);
            border-radius: 1.8rem;
            background:
                radial-gradient(circle at right center, rgba(202, 247, 99, 0.16), transparent 35%),
                linear-gradient(135deg, #faf3e7, #fffdfa);
            border: 1px solid rgba(36, 30, 26, 0.08);
            box-shadow: 0 18px 40px rgba(48, 36, 24, 0.08);
        }

        .welcome-final-title {
            font-size: clamp(1.7rem, 3.4vw, 2.6rem);
            line-height: 1;
            letter-spacing: -0.05em;
            color: #171412;
            font-weight: 600;
        }

        .welcome-final-copy {
            max-width: 52ch;
            line-height: 1.75;
            color: rgba(23, 20, 18, 0.7);
        }

        .welcome-final-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.85rem;
        }

        [data-welcome-reveal] {
            transition: transform 680ms cubic-bezier(0.2, 1, 0.2, 1), opacity 680ms ease;
        }

        .welcome-motion [data-welcome-reveal] {
            opacity: 0;
            transform: translateY(34px);
        }

        .welcome-motion [data-welcome-reveal].is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes welcomeFloat {
            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }
            50% {
                transform: translate3d(0, -10px, 0);
            }
        }

        @keyframes welcomePulse {
            0%,
            100% {
                transform: scale(1);
                opacity: 0.62;
            }
            50% {
                transform: scale(1.08);
                opacity: 1;
            }
        }

        @media (max-width: 1024px) {
            .welcome-hero,
            .welcome-section-grid,
            .welcome-signal-band {
                grid-template-columns: 1fr;
            }

            .welcome-hero-title {
                max-width: 12ch;
            }

            .welcome-hero-visual {
                min-height: 21rem;
            }
        }

        @media (max-width: 640px) {
            .welcome-page {
                padding-top: 1.75rem;
            }

            .welcome-section-head {
                grid-template-columns: 1fr;
            }

            .welcome-section-foot,
            .welcome-hero-actions,
            .welcome-final-actions {
                align-items: stretch;
            }

            .welcome-cta {
                width: 100%;
            }

            .welcome-hero-visual {
                min-height: 18rem;
            }

            .welcome-visual-badge-primary,
            .welcome-visual-badge-secondary {
                max-width: calc(100% - 2rem);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .welcome-hero::before,
            .welcome-visual-badge-primary,
            .welcome-visual-badge-secondary {
                animation: none;
            }

            [data-welcome-reveal] {
                transition: none;
            }

            .welcome-motion [data-welcome-reveal] {
                opacity: 1;
                transform: none;
            }

            .welcome-cta {
                transition: none;
            }
        }
    </style>

    <div class="welcome-page py-10 orders-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="welcome-shell">
                <section class="welcome-hero" data-welcome-reveal>
                    <div class="welcome-hero-copy">
                        <p class="welcome-eyebrow">{{ __('Free30s Control Surface') }}</p>
                        <h1 class="welcome-hero-title">{{ __('Khởi động chiến dịch nhanh, nhìn ngân sách rõ, xử lý đơn không đứt mạch.') }}</h1>
                        <p class="welcome-hero-summary">
                            {{ __('Free30s gom Fast Sampling, Orders, Wallet và bảo mật tài khoản vào một nhịp vận hành gọn. Bạn bắt đầu bằng thử nghiệm nhỏ, theo dõi trạng thái xử lý và scale khi dữ liệu đã đủ thuyết phục.') }}
                        </p>
                        <div class="welcome-hero-actions">
                            <a href="/orders/fast-sampling" class="welcome-cta welcome-cta-primary">
                                {{ __('Bắt đầu chiến dịch thử') }}
                            </a>
                            <a href="/orders" class="welcome-cta welcome-cta-secondary">
                                {{ __('Xem luồng Orders') }}
                            </a>
                        </div>
                        <div class="welcome-hero-note">
                            <span class="welcome-hero-note-label">{{ __('Suggested start') }}</span>
                            <div class="welcome-hero-note-copy">
                                <p>{{ __('Nếu bạn mới vào hệ thống, đi theo thứ tự: Fast Sampling để test, Profile để khóa tài khoản, Orders để chạy campaign thật, Wallet để kiểm soát dòng tiền.') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="welcome-hero-visual" aria-hidden="true">
                        <div class="welcome-visual-grid"></div>
                        <div class="welcome-visual-badge welcome-visual-badge-primary">
                            <strong>4</strong>
                            <span>{{ __('core flows aligned') }}</span>
                        </div>
                        <div class="welcome-visual-badge welcome-visual-badge-secondary">
                            <strong>{{ __('Launch small. Observe clearly. Scale with confidence.') }}</strong>
                            <span>{{ __('Free30s operating rhythm') }}</span>
                        </div>
                    </div>
                </section>

                <section class="welcome-signal-band" data-welcome-reveal>
                    @foreach ($signals as $signal)
                        <article class="welcome-signal">
                            <div class="welcome-signal-value">
                                <strong>{{ $signal['value'] }}</strong>
                                <span>{{ $signal['label'] }}</span>
                            </div>
                            <p>{{ $signal['detail'] }}</p>
                        </article>
                    @endforeach
                </section>

                <section class="welcome-section-grid">
                    @foreach ($sections as $section)
                        <article class="welcome-section" data-welcome-reveal>
                            <div class="welcome-section-head">
                                <span class="welcome-section-index">{{ $section['index'] }}</span>
                                <div>
                                    <p class="welcome-section-eyebrow">{{ $section['eyebrow'] }}</p>
                                    <h2 class="welcome-section-title">{{ $section['title'] }}</h2>
                                </div>
                            </div>

                            <p class="welcome-section-summary">{{ $section['summary'] }}</p>

                            <div class="welcome-points">
                                @foreach ($section['points'] as $pointIndex => $point)
                                    <article class="welcome-point">
                                        <span class="welcome-point-index">{{ $pointIndex + 1 }}</span>
                                        <div>
                                            <p class="welcome-point-title">{{ $point['title'] }}</p>
                                            <p class="welcome-point-detail">{{ $point['detail'] }}</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <div class="welcome-section-foot">
                                <p class="welcome-section-meta">{{ $section['meta'] }}</p>
                                <a href="{{ $section['href'] }}" class="welcome-cta welcome-section-link">
                                    {{ $section['cta'] }}
                                </a>
                            </div>
                        </article>
                    @endforeach
                </section>

                <section class="welcome-final" data-welcome-reveal>
                    <p class="welcome-section-eyebrow">{{ __('Next move') }}</p>
                    <h2 class="welcome-final-title">{{ __('Chọn một điểm bắt đầu rõ ràng thay vì mở cả hệ thống cùng lúc.') }}</h2>
                    <p class="welcome-final-copy">
                        {{ __('Marketer mới nên bắt đầu ở Fast Sampling. Người đang vận hành campaign nên vào Orders. Người kiểm soát ngân sách nên mở Wallet trước. Nếu bạn chưa khóa tài khoản, vào Profile ngay từ đầu.') }}
                    </p>
                    <div class="welcome-final-actions">
                        <a href="/orders/fast-sampling" class="welcome-cta welcome-cta-primary">{{ __('Đi từ Fast Sampling') }}</a>
                        <a href="/wallet" class="welcome-cta welcome-cta-secondary">{{ __('Kiểm tra Wallet') }}</a>
                    </div>
                </section>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function () {
                if (typeof window === 'undefined') {
                    return;
                }

                const initializeWelcomeMotion = () => {
                    const elements = Array.from(document.querySelectorAll('[data-welcome-reveal]'));

                    if (!elements.length) {
                        return;
                    }

                    document.body.classList.add('welcome-motion');

                    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        elements.forEach((element) => element.classList.add('is-visible'));
                        return;
                    }

                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (!entry.isIntersecting) {
                                return;
                            }

                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        });
                    }, {
                        threshold: 0.18,
                        rootMargin: '0px 0px -8% 0px',
                    });

                    elements.forEach((element, index) => {
                        element.style.transitionDelay = `${Math.min(index * 90, 260)}ms`;
                        observer.observe(element);
                    });
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initializeWelcomeMotion, { once: true });
                } else {
                    initializeWelcomeMotion();
                }
            })();
        </script>
    @endpush
</x-base-layout>

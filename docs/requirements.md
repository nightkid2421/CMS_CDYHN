# TÀI LIỆU YÊU CẦU TỔNG HỢP — HỆ THỐNG CMS QUẢN TRỊ NỘI BỘ
## Trường Cao đẳng Y Hà Nội — Phiên bản 2

> [!NOTE]
> Tài liệu này tổng hợp từ 4 nguồn:
> 1. [Yêu cầu PM_Main.docx](file:///d:/Code%20PM/CMS_CDYHN/Y%C3%AAu%20c%E1%BA%A7u%20PM_Main.docx) — Yêu cầu chính
> 2. [Bao_cao_tong_hop_nghiep_vu_cac_phong_ban_CMS.docx](file:///d:/Code%20PM/CMS_CDYHN/Bao_cao_tong_hop_nghiep_vu_cac_phong_ban_CMS.docx) — Báo cáo nghiệp vụ phòng ban
> 3. [Bo_sung_nghiep_vu_Dao_tao_Tot_nghiep_Cong_van.docx](file:///d:/Code%20PM/CMS_CDYHN/Bo_sung_nghiep_vu_Dao_tao_Tot_nghiep_Cong_van.docx) — Bổ sung Đào tạo/Tốt nghiệp/Công văn
> 4. [Góp ý phần mềm nội bộ phòng Kế hoạch tài chính.docx](file:///d:/Code%20PM/CMS_CDYHN/G%C3%B3p%20%C3%BD%20ph%E1%BA%A7n%20m%E1%BB%81m%20n%E1%BB%99i%20b%C3%B4%20ph%C3%B2ng%20K%E1%BA%BF%20ho%E1%BA%A1ch%20t%C3%A0i%20ch%C3%ADnh.docx) — Góp ý phòng KT-TC
>
> Bổ sung thêm best practices từ các hệ thống CMS giáo dục tương tự.

> [!IMPORTANT]
> **Thay đổi so với v1**: Tái cấu trúc từ 8 module → **5 module** theo chỉ đạo:
> - HCNS + HSSV + Công văn → gộp thành **Module TCHC-HSSV** (3 nhóm menu)
> - Tốt nghiệp & Văn bằng → nhập vào **Module Đào tạo** (nhóm menu riêng)

---

## MỤC LỤC

1. [Tổng quan dự án](#1-tổng-quan-dự-án)
2. [Kiến trúc hệ thống](#2-kiến-trúc-hệ-thống)
3. [Module Core — Nền tảng dùng chung](#3-module-core--nền-tảng-dùng-chung)
4. [Module TCHC-HSSV](#4-module-tchc-hssv)
5. [Module Đào tạo](#5-module-đào-tạo)
6. [Module Kế toán — Tài chính (KT-TC)](#6-module-kế-toán--tài-chính-kt-tc)
7. [Module Tuyển sinh](#7-module-tuyển-sinh)
8. [Liên kết dữ liệu & Quy trình liên phòng ban](#8-liên-kết-dữ-liệu--quy-trình-liên-phòng-ban)
9. [Báo cáo, Tra cứu & Import/Export](#9-báo-cáo-tra-cứu--importexport)
10. [Yêu cầu phi chức năng](#10-yêu-cầu-phi-chức-năng)
11. [Cơ sở dữ liệu & Mô hình dữ liệu](#11-cơ-sở-dữ-liệu--mô-hình-dữ-liệu)
12. [Triển khai trên cPanel & Vận hành](#12-triển-khai-trên-cpanel--vận-hành)
13. [Tiêu chí nghiệm thu & UAT](#13-tiêu-chí-nghiệm-thu--uat)
14. [Lộ trình triển khai](#14-lộ-trình-triển-khai)
15. [Rủi ro & Giả định](#15-rủi-ro--giả-định)
16. [Phụ lục](#16-phụ-lục)

---

## 1. TỔNG QUAN DỰ ÁN

### 1.1. Mục tiêu
Xây dựng hệ thống **CMS quản trị nội bộ thống nhất** cho Trường Cao đẳng Y Hà Nội, cho phép:
- Cán bộ/nhân viên đăng nhập bằng **một tài khoản duy nhất**, tự động điều hướng đến đúng module nghiệp vụ
- Dùng chung **một cơ sở dữ liệu**, chia sẻ dữ liệu có kiểm soát giữa các phòng ban
- Có **Admin tổng** quản trị toàn bộ hệ thống
- Quản lý toàn diện từ **tuyển sinh → nhập học → đào tạo → tốt nghiệp → cấp bằng**

### 1.2. Nền tảng kỹ thuật

| Hạng mục | Công nghệ |
|----------|-----------|
| Backend | PHP 8.x (**Laravel**) |
| Database | MySQL 8.x / MariaDB |
| Frontend | HTML5, CSS3, JavaScript (responsive) |
| Hosting | **VPS thuê ngoài** + cPanel + Apache/LiteSpeed |
| DB Admin | phpMyAdmin |
| Email | SMTP (email trường hoặc dịch vụ) |

### 1.3. Phạm vi giai đoạn 1 — 5 Module chính

| # | Module | Nhóm menu | Phạm vi |
|---|--------|-----------|---------|
| 1 | **Core** | — | Đăng nhập, phân quyền RBAC, tài khoản, danh mục, audit, thông báo |
| 2 | **TCHC-HSSV** | Tổ chức HC | Cơ cấu tổ chức, hồ sơ cán bộ, hợp đồng, lương/phụ cấp cơ bản |
|   |               | Học sinh SV | Hồ sơ sinh viên, biến động, rèn luyện, chính sách |
|   |               | Công văn Văn thư | Sổ công văn đi/đến, cấp số tự động, lưu trữ |
| 3 | **Đào tạo** | Đào tạo chính | Chương trình, lớp, TKB, điểm, trạng thái học vụ |
|   |             | Tốt nghiệp & Văn bằng | Xét TN, cấp bằng, sổ bằng, tra cứu, cấp lại, xác nhận học vụ |
| 4 | **KT-TC** | — | Học phí, công nợ, thu/chi, chứng từ, khóa kỳ, báo cáo TC |
| 5 | **Tuyển sinh** | — | Hồ sơ xét tuyển, giấy báo, chuyển đổi SV |

### 1.4. Ngoài phạm vi (giai đoạn 1)
- Ứng dụng mobile native iOS/Android (dùng responsive web)
- Tích hợp thanh toán trực tuyến, chữ ký số, hóa đơn điện tử
- Kế toán chuyên sâu theo chuẩn phần mềm kế toán chuyên dụng
- Chuyển đổi toàn bộ dữ liệu lịch sử (migrate riêng)
- LMS / E-learning
- Đa ngôn ngữ

### 1.5. Nguyên tắc thiết kế

1. **Một tài khoản — một lần đăng nhập — nhiều module** theo quyền
2. **Single Source of Truth** — mỗi dữ liệu chỉ có 1 nguồn gốc duy nhất
3. **Kiểm tra quyền phía backend** — không chỉ ẩn nút ở giao diện
4. **Lưu vết mọi thay đổi** quan trọng (audit trail)
5. **Module hóa** nhưng dùng chung chuẩn kỹ thuật, giao diện, dữ liệu
6. **Soft delete** — không xóa cứng dữ liệu đã phát sinh

### 1.6. Thuật ngữ

| Thuật ngữ | Giải thích |
|-----------|-----------|
| CMS | Hệ thống quản trị nội bộ theo module (không phải CMS website) |
| Core | Chức năng nền tảng dùng chung |
| RBAC | Role-Based Access Control — Phân quyền theo vai trò |
| Admin tổng | Tài khoản quản trị cao nhất, toàn hệ thống |
| Module | Phân hệ nghiệp vụ của phòng ban |
| TCHC-HSSV | Module gộp Tổ chức HC + Học sinh SV + Công văn Văn thư |
| MVP | Phiên bản tối thiểu có thể vận hành |
| MoSCoW | Must / Should / Could / Won't — phân loại ưu tiên |
| MSSV | Mã số sinh viên |
| GPA | Grade Point Average — Điểm trung bình tích lũy |
| TKB | Thời khóa biểu |

---

## 2. KIẾN TRÚC HỆ THỐNG

### 2.1. Kiến trúc logic

```mermaid
graph TB
    subgraph "Giao diện người dùng"
        UI["HTML5/CSS3/JS Responsive"]
    end
    
    subgraph "Lớp ứng dụng PHP 8.x"
        AUTH["Xác thực & Phân quyền"]
        CORE["Core Services"]
        MOD_TCHC["Module TCHC-HSSV"]
        MOD_DT["Module Đào tạo"]
        MOD_KTTC["Module KT-TC"]
        MOD_TS["Module Tuyển sinh"]
        API["API Nội bộ"]
    end
    
    subgraph "Module TCHC-HSSV - Chi tiết"
        TCHC_HC["Nhóm: Tổ chức HC"]
        TCHC_SV["Nhóm: Học sinh SV"]
        TCHC_CV["Nhóm: Công văn Văn thư"]
    end
    
    subgraph "Module Đào tạo - Chi tiết"
        DT_MAIN["Nhóm: Đào tạo chính"]
        DT_TN["Nhóm: Tốt nghiệp & Văn bằng"]
    end
    
    subgraph "Cơ sở dữ liệu"
        DB["MySQL 8.x / MariaDB - Single Database"]
    end
    
    subgraph "Hạ tầng"
        CPANEL["cPanel / Apache / LiteSpeed"]
        SMTP["SMTP Email"]
        CRON["Cron Jobs"]
        STORAGE["File Storage"]
    end
    
    UI --> AUTH
    AUTH --> CORE
    CORE --> MOD_TCHC & MOD_DT & MOD_KTTC & MOD_TS
    MOD_TCHC --> TCHC_HC & TCHC_SV & TCHC_CV
    MOD_DT --> DT_MAIN & DT_TN
    MOD_TCHC & MOD_DT & MOD_KTTC & MOD_TS --> API
    API --> DB
    CPANEL --> SMTP & CRON & STORAGE
```

### 2.2. Luồng đăng nhập

```mermaid
flowchart TD
    A["Người dùng nhập Username/Email/Mã CB + Mật khẩu"] --> B{"Xác thực?"}
    B -- Sai --> C["Thông báo lỗi chung<br/>Ghi log thất bại<br/>Đếm số lần sai"]
    B -- Đúng --> D["Tải vai trò + quyền + phạm vi dữ liệu"]
    D --> E{"Số module?"}
    E -- "1 module" --> F["Chuyển thẳng vào Dashboard module"]
    E -- "Nhiều module" --> G["Dashboard tổng hợp / Trang chọn module"]
    E -- "Admin tổng" --> H["Trang quản trị toàn hệ thống"]
    C --> I{"Quá 5 lần?"}
    I -- Có --> J["Khóa tạm thời 30 phút"]
    I -- Không --> A
```

### 2.3. Cấu trúc kỹ thuật

| Lớp | Thành phần | Yêu cầu |
|-----|-----------|---------|
| Giao diện | HTML5, CSS, JS; responsive | Layout thống nhất, menu theo quyền, Chrome/Edge/Firefox |
| Ứng dụng | PHP 8.x + framework | Controller/Service/Repository, validation & auth phía server |
| Dữ liệu | MySQL 8.x / MariaDB | UTF8MB4, transaction, FK, index, migration có version |
| Hạ tầng | cPanel/Apache/LiteSpeed | HTTPS, PHP extensions, cron, SMTP, backup |
| Tệp tin | Lưu ngoài public root | Phân quyền tải, chống thực thi file upload |

### 2.4. Hệ thống thiết kế UI/UX — Phong cách Liquid Glass

> [!IMPORTANT]
> Giao diện lấy cảm hứng từ **Liquid Glass** (macOS/iOS 26) — kính mờ trong suốt, ánh sáng phản chiếu, chiều sâu layer, bo tròn mềm mại. Tạo cảm giác **premium, hiện đại, chuyên nghiệp** cho hệ thống nội bộ trường học.

#### 2.4.1. Design Tokens

| Token | Giá trị | Ghi chú |
|-------|---------|--------|
| **Font chính** | `'Be Vietnam Pro', 'Inter', system-ui, sans-serif` | Google Fonts, hỗ trợ tiếng Việt tốt |
| **Font mono** | `'JetBrains Mono', 'Fira Code', monospace` | Dùng cho mã, số liệu |
| **Font size base** | `14px` | Scale: 12/13/14/16/18/20/24/30/36 |
| **Màu nền chính (Light)** | `#f0f2f5` gradient → `#e8ecf1` | Nền tổng thể |
| **Màu nền Glass** | `rgba(255, 255, 255, 0.45)` | Card, modal, sidebar |
| **Viền Glass** | `1px solid rgba(255, 255, 255, 0.6)` | Tạo viền sáng mép trên |
| **Blur Glass** | `backdrop-filter: blur(20px) saturate(180%)` | Hiệu ứng kính mờ |
| **Shadow Glass** | `0 8px 32px rgba(0, 0, 0, 0.08)` | Bóng đổ nhẹ |
| **Border radius** | `16px` (card), `12px` (button/input), `24px` (modal) | Bo tròn mềm mại |
| **Accent chính** | `#007AFF` (xanh iOS) | Nút chính, link, active |
| **Accent phụ** | `#5856D6` (tím), `#34C759` (xanh lá), `#FF9500` (cam), `#FF3B30` (đỏ) | Trạng thái, badge, chart |
| **Màu nền Dark mode** | `#1a1a2e` gradient → `#16213e` | Nền tối |
| **Glass Dark** | `rgba(30, 30, 50, 0.6)` | Card tối |
| **Transition** | `all 0.3s cubic-bezier(0.4, 0, 0.2, 1)` | Mọi animation |

#### 2.4.2. Thành phần giao diện chính

**① Sidebar (Menu trái)**
- Nền: Glass blur, chiều rộng `260px`, thu gọn `72px`
- Logo trường + tên hệ thống phía trên
- Nhóm menu theo module (TCHC-HSSV, Đào tạo, KT-TC, Tuyển sinh) — có icon + label
- Menu item active: nền accent nhẹ `rgba(0, 122, 255, 0.12)`, viền trái `3px` accent
- Collapse/expand animation mượt
- Avatar + tên user + vai trò ở cuối sidebar

**② Top Bar**
- Nền: Glass blur, chiều cao `64px`
- Breadcrumb bên trái
- Bên phải: Tìm kiếm (⌘K), **🔔 Chuông thông báo** (badge đỏ đếm chưa đọc), Dark mode toggle, Avatar dropdown
- Chuông thông báo click → mở **Notification Center** dạng dropdown panel Glass

**③ Card / Panel**
- Nền: Glass `rgba(255,255,255,0.45)`, blur `20px`
- Viền: `1px solid rgba(255,255,255,0.6)` (mép sáng)
- Shadow: `0 8px 32px rgba(0,0,0,0.08)`
- Radius: `16px`
- Hover: shadow tăng nhẹ + translate Y `-2px`

**④ Bảng dữ liệu (Table)**
- Header: nền Glass đậm hơn, font semi-bold, sticky
- Row: hover highlight `rgba(0,122,255,0.04)`
- Zebra striping nhẹ
- Pagination + chọn số dòng/trang
- Responsive: trên mobile → chuyển dạng card list

**⑤ Form / Input**
- Input: nền `rgba(255,255,255,0.6)`, border `1px solid rgba(0,0,0,0.08)`, radius `12px`
- Focus: border accent `#007AFF`, glow nhẹ `0 0 0 3px rgba(0,122,255,0.15)`
- Label: font-weight `500`, màu `#374151`
- Error: border đỏ + message bên dưới
- Select, datepicker, file upload cùng design language

**⑥ Button**
- Primary: nền gradient accent, text trắng, radius `12px`, hover sáng hơn
- Secondary: nền Glass, text accent, border accent nhẹ
- Danger: gradient đỏ cho xóa/hủy
- Disabled: opacity `0.5`, cursor not-allowed
- Loading: spinner thay icon

**⑦ Modal / Dialog**
- Overlay: `rgba(0,0,0,0.3)` + blur nền
- Modal: Glass, radius `24px`, max-width `560px`, animation scale-in
- Close button góc phải trên

**⑧ Toast / Snackbar (Thông báo nhanh)**
- Slide-in từ góc phải trên
- Nền Glass + viền trái màu theo loại (xanh=success, cam=warning, đỏ=error, xanh dương=info)
- Auto dismiss sau 5 giây, có nút đóng

#### 2.4.3. Micro-animations

| Thành phần | Animation |
|-----------|----------|
| Page transition | Fade-in `0.2s` |
| Card hover | `translateY(-2px)` + shadow tăng |
| Button click | Scale `0.97` → `1.0` |
| Modal mở | Scale `0.95 → 1.0` + fade |
| Sidebar collapse | Width `260px → 72px`, label fade-out |
| Notification bell | Shake nhẹ khi có TB mới |
| Badge count | Scale bounce khi số tăng |
| Loading data | Skeleton shimmer (gradient chạy) |
| Toast | Slide-in từ phải + fade |
| Table row | Fade-in stagger khi load |
| Chart | Draw-in animation khi render |
| Dropdown | Slide-down `0.15s` + fade |

#### 2.4.4. Responsive Breakpoints

| Breakpoint | Hành vi |
|-----------|--------|
| `≥1440px` | Full layout, sidebar mở, 3-4 cột dashboard |
| `1024–1439px` | Sidebar thu gọn, 2-3 cột dashboard |
| `768–1023px` | Sidebar ẩn (hamburger), 2 cột |
| `<768px` | Mobile: 1 cột, table → card list, bottom nav |

#### 2.4.5. Dark Mode
- Toggle qua icon 🌙/☀️ trên Top Bar
- Lưu preference vào `localStorage` + DB user settings
- Nền: `#1a1a2e`, Glass: `rgba(30,30,50,0.6)`, viền: `rgba(255,255,255,0.1)`
- Text: `#e2e8f0`, accent giữ nguyên
- Chart/badge điều chỉnh contrast

#### 2.4.6. Nguyên tắc UX bắt buộc
1. **Tiếng Việt 100%** — mọi label, thông báo, lỗi, placeholder
2. **Breadcrumb** trên mọi trang (trừ dashboard)
3. **Loading state** — skeleton shimmer, không để trang trắng
4. **Empty state** — illustration + hướng dẫn hành động
5. **Confirmation** trước mọi thao tác xóa/hủy/khóa
6. **Keyboard shortcut** — `⌘K` tìm kiếm, `Esc` đóng modal
7. **Tooltip** cho icon không có label
8. **Consistent spacing** — bội số `4px` (4/8/12/16/24/32/48)

---

## 3. MODULE CORE — NỀN TẢNG DÙNG CHUNG

### 3.1. Danh sách yêu cầu

| Mã | Yêu cầu chức năng | Ưu tiên | Tiêu chí nghiệm thu |
|----|-------------------|---------|---------------------|
| CORE-01 | **Đăng nhập** bằng username/email/mã CB; xác thực mật khẩu an toàn; khóa tạm sau N lần sai | Must | Đăng nhập đúng → vào hệ thống; sai → thông báo chung, không lộ tài khoản |
| CORE-02 | **Tải vai trò, quyền, phạm vi dữ liệu** tự động sau đăng nhập | Must | Backend trả đúng menu, chức năng, dữ liệu theo ma trận quyền |
| CORE-03 | **Điều hướng tự động** vào module duy nhất hoặc dashboard chọn module | Must | 1 module / nhiều module / Admin tổng hoạt động đúng |
| CORE-04 | **Quản lý tài khoản**: tạo, sửa, khóa/mở, reset password, ngày hiệu lực, **gán module được phép truy cập** | Must | Admin quản lý đầy đủ; TK khóa không đăng nhập được; TK không được gán module nào thì không vào được hệ thống |
| CORE-05 | **Quản lý vai trò, nhóm quyền, quyền chi tiết** theo module/nhóm menu (CRUD, duyệt, xuất, cấu hình) | Must | Thay đổi quyền có hiệu lực theo chính sách phiên, ghi log |
| CORE-06 | **Menu động theo quyền**; truy cập URL trực tiếp vẫn bị chặn nếu không có quyền | Must | Menu ẩn mục không được cấp; truy cập URL bị từ chối |
| CORE-07 | **Danh mục dùng chung** (mã, tên, trạng thái, thứ tự, hiệu lực) | Must | Dùng được ở nhiều module; không xóa cứng khi đã phát sinh |
| CORE-08 | **Nhật ký hoạt động & thay đổi dữ liệu** (Audit Trail) | Must | Tra cứu: người dùng, thời gian, IP, chức năng, bản ghi, trước/sau |
| CORE-09 | **Hệ thống thông báo liên module**: Notification Center, thông báo real-time trong app + email, routing tự động giữa các module/phòng ban, escalation khi quá hạn *(xem chi tiết mục 3.3)* | Must | Thông báo đúng người, đúng module; đánh dấu đã đọc; escalation hoạt động; lỗi email không mất giao dịch |
| CORE-10 | **Tìm kiếm toàn hệ thống** theo quyền | Should | Kết quả chỉ chứa dữ liệu được phép xem |
| CORE-11 | **Quản lý tệp đính kèm**, phiên bản, phân quyền tải | Must | Chỉ định dạng cho phép; tệp không thể thực thi |
| CORE-12 | **Import từ Excel/CSV** có kiểm tra lỗi, bản xem trước | Must | Hiển thị dòng lỗi; chỉ ghi khi xác nhận |
| CORE-13 | **Export Excel/PDF** theo bộ lọc và quyền | Must | Tệp đúng dữ liệu, tiêu đề, thời gian, người xuất |
| CORE-14 | **Dashboard cá nhân** — việc cần xử lý, thông báo, số liệu | Should | Số liệu khớp báo cáo, liên kết được tới nguồn |
| CORE-15 | **Cấu hình hệ thống**: tên đơn vị, năm học, định dạng mã, email, timeout | Must | Chỉ Admin tổng; kiểm tra hợp lệ và ghi log |
| CORE-16 | **Quản lý phiên đăng nhập**, đăng xuất, thu hồi phiên | Must | Đăng xuất vô hiệu phiên; Admin thu hồi được |
| CORE-17 | **Khôi phục mật khẩu** qua email/Admin reset | Should | Token có thời hạn, dùng 1 lần |
| CORE-18 | **API nội bộ chuẩn hóa** cho module gọi dữ liệu dùng chung | Must | Có auth, validation, log lỗi, tài liệu endpoint |
| CORE-19 | **Quản lý năm học/học kỳ hiện hành** — dùng chung toàn hệ thống | Must | Chỉ Admin tổng đổi; ảnh hưởng lọc dữ liệu mặc định |
| CORE-20 | **Bảng tin nội bộ** — thông báo chung từ BGH/Admin cho toàn trường | Could | Ghim, phân loại, lịch sử đọc |
| CORE-21 | **Cấp quyền truy cập module cho user**: Admin gán/gỡ module (TCHC-HSSV, Đào tạo, KT-TC, Tuyển sinh) và nhóm menu trong module cho từng tài khoản; giao diện tick chọn module + nhóm menu; có hiệu lực ngay hoặc theo lịch | Must | Admin gán module A cho user X → user X thấy module A trên dashboard; gỡ module → user không truy cập được nữa; ghi log đầy đủ |

### 3.2. Hệ thống Thông báo liên module (chi tiết CORE-09)

> [!IMPORTANT]
> Đây là thành phần **khó nhất và quan trọng nhất** để các module phòng ban phối hợp trơn tru. Khi một phòng ban thực hiện nghiệp vụ ảnh hưởng phòng khác, hệ thống phải **tự động gửi thông báo đến đúng người, đúng module, đúng mức độ** — không cần gọi điện/nhắn tin ngoài hệ thống.

#### 3.2.1. Phân loại thông báo

| Loại | Icon | Màu | Mô tả | Ví dụ |
|------|------|-----|-------|-------|
| 🔴 **Hành động cần xử lý** | ⚡ | Đỏ/Cam | Yêu cầu người nhận **phải thao tác** trên hệ thống | "SV Nguyễn A nộp đơn bảo lưu — cần kiểm tra điều kiện học vụ" |
| 🔵 **Cập nhật liên module** | 🔄 | Xanh dương | Thông tin **dữ liệu đã thay đổi** ở module khác ảnh hưởng đến bạn | "KT-TC đã ghi nhận thanh toán HP cho SV Nguyễn A — số dư cập nhật" |
| 🟡 **Cảnh báo hệ thống** | ⚠️ | Vàng/Cam | Deadline sắp đến, dữ liệu bất thường, cần chú ý | "Còn 3 ngày để nhập điểm lớp CĐD-K15A — sau đó hệ thống tự khóa" |
| ⚪ **Thông tin** | ℹ️ | Xám/Xanh nhạt | Thông báo chung, không yêu cầu hành động | "Admin đã cập nhật cấu hình năm học 2026-2027" |

#### 3.2.2. Sự kiện trigger thông báo giữa các module

| # | Sự kiện trigger | Module gửi | Module nhận | Loại TB | Người nhận |
|---|----------------|-----------|------------|---------|------------|
| 1 | SV nộp đơn bảo lưu/thôi học/chuyển lớp | TCHC-HSSV | Đào tạo | 🔴 Hành động | CV phụ trách lớp/khóa |
| 2 | Đào tạo xác nhận điều kiện học vụ cho đơn | Đào tạo | TCHC-HSSV | 🔴 Hành động | CV đã tạo đơn |
| 3 | TCHC-HSSV chuyển đơn kiểm tra công nợ | TCHC-HSSV | KT-TC | 🔴 Hành động | KTV phụ trách khóa/lớp |
| 4 | KT-TC xác nhận tình trạng công nợ | KT-TC | TCHC-HSSV | 🔴 Hành động | CV đã tạo đơn |
| 5 | QĐ bảo lưu/thôi học được duyệt | TCHC-HSSV | Đào tạo + KT-TC | 🔵 Cập nhật | Admin module + CV liên quan |
| 6 | Đào tạo xếp lớp/chuyển lớp SV | Đào tạo | TCHC-HSSV + KT-TC | 🔵 Cập nhật | CV quản lý SV + KTV |
| 7 | Đào tạo thay đổi trạng thái học vụ SV | Đào tạo | TCHC-HSSV + KT-TC | 🔵 Cập nhật | CV + KTV liên quan |
| 8 | KT-TC ghi nhận thanh toán HP | KT-TC | TCHC-HSSV + Đào tạo | 🔵 Cập nhật | CV quản lý SV |
| 9 | KT-TC sinh công nợ hàng loạt đầu kỳ | KT-TC | TCHC-HSSV | 🔵 Cập nhật | Trưởng phòng TCHC-HSSV |
| 10 | KT-TC cảnh báo SV nợ HP quá hạn | KT-TC | TCHC-HSSV + Đào tạo | 🟡 Cảnh báo | CV + Trưởng phòng |
| 11 | SV đóng phí nhập học → auto sinh MSSV | Tuyển sinh + KT-TC | TCHC-HSSV | 🔵 Cập nhật | CV tiếp nhận nhập học |
| 12 | Tuyển sinh bàn giao danh sách nhập học | Tuyển sinh | TCHC-HSSV | 🔴 Hành động | CV tiếp nhận |
| 13 | TCHC-HSSV cập nhật CB nghỉ việc/chuyển đơn vị | TCHC-HSSV | Đào tạo | 🟡 Cảnh báo | CV phân công GV |
| 14 | TCHC-HSSV danh sách miễn giảm HP | TCHC-HSSV | KT-TC | 🔴 Hành động | KTV cấu hình HP |
| 15 | Đào tạo kế hoạch mở lớp HP mới | Đào tạo | KT-TC | 🔵 Cập nhật | KTV sinh công nợ |
| 16 | Đào tạo khóa điểm thành công | Đào tạo | TCHC-HSSV | ⚪ Thông tin | Trưởng phòng |
| 17 | GV chưa nhập điểm sắp hết hạn (còn 3 ngày) | Đào tạo | Đào tạo (GV) | 🟡 Cảnh báo | GV được phân công |
| 18 | Đào tạo xét TN → danh sách TN | Đào tạo | TCHC-HSSV + KT-TC | 🔵 Cập nhật | Trưởng phòng + KTV |
| 19 | HĐ lao động sắp hết hạn (30 ngày) | TCHC-HSSV | TCHC-HSSV | 🟡 Cảnh báo | Trưởng phòng TCHC |
| 20 | Hồ sơ SV thiếu giấy tờ quá 30 ngày | TCHC-HSSV | TCHC-HSSV | 🟡 Cảnh báo | CV quản lý SV |
| 21 | SV yêu cầu cấp bảng điểm/xác nhận/cấp lại bằng | TCHC-HSSV (đơn SV) | Đào tạo (TN) | 🔴 Hành động | CV tốt nghiệp |
| 22 | Đào tạo xác nhận dịch vụ → thu phí | Đào tạo | KT-TC | 🔴 Hành động | KTV thu phí |
| 23 | Đào tạo lịch dạy thực tế → tính lương | Đào tạo | TCHC-HSSV (TCHC) | 🔵 Cập nhật | CV tính lương |
| 24 | Khóa kỳ kế toán thành công | KT-TC | Admin tổng | ⚪ Thông tin | Admin tổng |
| 25 | Công văn đến cần xử lý gấp (Hỏa tốc/Khẩn) | TCHC-HSSV (CV) | Phòng ban liên quan | 🔴 Hành động | Trưởng phòng |
| 26 | Phê duyệt QĐ chờ BGH | Bất kỳ | Core (BGH) | 🔴 Hành động | BGH |
| 27 | Backup thất bại / Dung lượng sắp đầy | Core | Admin tổng | 🟡 Cảnh báo | Admin tổng |

#### 3.2.3. Yêu cầu chức năng hệ thống thông báo

| Mã | Yêu cầu | Ưu tiên | Tiêu chí nghiệm thu |
|----|---------|---------|---------------------|
| NTF-01 | **Notification Center** — dropdown panel Glass từ icon chuông trên Top Bar; hiển thị danh sách TB mới nhất, phân loại theo tab (Tất cả / Hành động / Cập nhật / Cảnh báo) | Must | Click chuông → mở panel; TB mới nhất lên đầu; có tab lọc |
| NTF-02 | **Badge đếm chưa đọc** — số đỏ trên icon chuông; cập nhật real-time hoặc polling 30s | Must | Số badge khớp số TB chưa đọc; tự giảm khi đọc |
| NTF-03 | **Đánh dấu đã đọc** — click vào TB hoặc nút "Đánh dấu tất cả đã đọc" | Must | TB đã đọc chuyển style mờ; badge giảm |
| NTF-04 | **Link trực tiếp** — mỗi TB có link đến đúng trang/bản ghi cần xử lý | Must | Click TB "SV bảo lưu" → mở trang chi tiết đơn bảo lưu đó |
| NTF-05 | **Routing tự động** — hệ thống tự xác định người nhận dựa trên: module, vai trò, phạm vi dữ liệu (lớp/khóa/cơ sở) | Must | TB gửi đúng người phụ trách, không gửi nhầm/thiếu |
| NTF-06 | **Kênh gửi: In-app + Email** — Admin cấu hình sự kiện nào gửi email, sự kiện nào chỉ in-app | Must | TB in-app luôn có; email chỉ khi được cấu hình; lỗi email không mất TB |
| NTF-07 | **Template thông báo** — mỗi sự kiện có template riêng: tiêu đề, nội dung, biến động ({student_name}, {class_name}, {amount}...) | Must | TB hiển thị nội dung có ý nghĩa, không phải mã thô |
| NTF-08 | **Escalation tự động** — TB loại 🔴 (Hành động) quá hạn không xử lý: 24h → nhắc lại, 48h → gửi Trưởng phòng, 72h → gửi Admin tổng | Must | Sau 24h chưa xử lý → nhận lại TB nhắc; sau 48h → TP nhận; sau 72h → Admin |
| NTF-09 | **Cấu hình quy tắc routing** — Admin tổng thiết lập: sự kiện nào → vai trò/người nào nhận → kênh nào → deadline bao lâu | Must | Admin thay đổi routing → TB gửi đúng người mới |
| NTF-10 | **Trang lịch sử thông báo** — danh sách toàn bộ TB đã nhận, lọc theo: loại, module, thời gian, trạng thái đọc/chưa đọc, đã xử lý/chưa | Should | Lọc chính xác; phân trang; export được |
| NTF-11 | **Dashboard widget thông báo** — trên Dashboard cá nhân hiển thị: số TB chưa đọc, TB Hành động chưa xử lý, TB Cảnh báo gần nhất | Must | Widget khớp dữ liệu Notification Center |
| NTF-12 | **Không gửi spam** — gom nhóm TB cùng loại trong khoảng thời gian ngắn; VD: 50 SV đóng HP cùng lúc → 1 TB tổng hợp thay vì 50 TB riêng | Should | Gom nhóm đúng; vẫn truy vết được từng giao dịch |
| NTF-13 | **User tự cấu hình** — user chọn TB nào muốn nhận email, TB nào chỉ in-app (trong phạm vi Admin cho phép) | Should | User tắt email cho TB loại Thông tin → không nhận email nhưng vẫn thấy in-app |
| NTF-14 | **Âm thanh/hiệu ứng** — sound notification nhẹ khi có TB mới (user có thể tắt); icon chuông shake animation | Could | Có âm thanh; có nút tắt; animation chuông hoạt động |
| NTF-15 | **TB theo cơ sở (Campus)** — TB chỉ gửi cho người cùng cơ sở với dữ liệu liên quan | Must | KTV cơ sở A không nhận TB về HP cơ sở B |
| NTF-16 | **Log thông báo** — Admin tra cứu: TB nào gửi cho ai, khi nào, đã đọc/xử lý chưa, escalation lần nào | Must | Admin thấy được toàn bộ lịch sử TB hệ thống |

#### 3.2.4. Luồng thông báo liên module

```mermaid
sequenceDiagram
    participant M1 as Module gửi
    participant NE as Notification Engine
    participant RT as Routing Rules
    participant DB as notifications table
    participant M2 as Module nhận (In-app)
    participant EM as Email Service
    participant ES as Escalation Scheduler
    
    M1->>NE: Phát sự kiện (event_type, data, module_source)
    NE->>RT: Tra quy tắc routing
    RT-->>NE: Danh sách người nhận + kênh + deadline
    NE->>DB: Lưu notification record
    NE->>M2: Push in-app (real-time / polling)
    
    alt Email được cấu hình
        NE->>EM: Gửi email (async, queue)
        EM-->>NE: Kết quả gửi (success/fail)
    end
    
    alt TB loại Hành động có deadline
        NE->>ES: Đăng ký escalation timer
        ES-->>ES: Sau 24h chưa xử lý → nhắc lại
        ES-->>ES: Sau 48h → gửi Trưởng phòng
        ES-->>ES: Sau 72h → gửi Admin tổng
    end
    
    M2->>DB: User đọc → đánh dấu read
    M2->>DB: User xử lý → đánh dấu resolved
```

#### 3.2.5. Bảng dữ liệu thông báo

| Bảng | Trường chính |
|------|-------------|
| `notifications` | id, type (action/update/warning/info), title, body, link, module_source, module_target, event_type, data_json, created_at |
| `notification_recipients` | notification_id, user_id, read_at, resolved_at, escalation_level, campus_id |
| `notification_templates` | event_type, title_template, body_template, channels (in-app/email), deadline_hours |
| `notification_routing_rules` | event_type, target_roles, target_module, channel, deadline_hours, escalation_enabled |
| `notification_preferences` | user_id, event_type, email_enabled, sound_enabled |
| `notification_logs` | notification_id, channel, status (sent/failed/escalated), sent_at, error_message |

#### 3.2.6. Giao diện Notification Center (Liquid Glass)

```
┌─────────────────────────────────────────────┐
│  🔔 Thông báo                    Đọc tất cả │
├─────────────────────────────────────────────┤
│  Tất cả │ ⚡ Hành động (3) │ 🔄 Cập nhật │ ⚠️  │
├─────────────────────────────────────────────┤
│ ⚡ SV Nguyễn Văn A nộp đơn bảo lưu        │
│    Phòng TCHC-HSSV → Bạn (Đào tạo)         │
│    Cần kiểm tra điều kiện học vụ             │
│    🕐 5 phút trước                    [Xem] │
│─────────────────────────────────────────────│
│ 🔄 KT-TC đã ghi nhận thanh toán HP          │
│    SV Trần B — Lớp CĐD-K15A — 8.500.000đ   │
│    Số dư công nợ: 0đ ✅                      │
│    🕐 15 phút trước                         │
│─────────────────────────────────────────────│
│ ⚠️ Còn 3 ngày để nhập điểm                  │
│    Lớp CĐD-K15A — Môn Giải phẫu học         │
│    Sau thời hạn hệ thống tự khóa điểm       │
│    🕐 1 giờ trước                   [Nhập]  │
├─────────────────────────────────────────────┤
│           Xem tất cả thông báo →             │
└─────────────────────────────────────────────┘
```

---

### 3.3. Vai trò & Phân quyền (RBAC)

#### Ma trận vai trò chuẩn

| Vai trò | Phạm vi | Quyền điển hình |
|---------|---------|----------------|
| Admin tổng | Toàn hệ thống | Toàn quyền mọi module, cấu hình, backup |
| Admin TCHC-HSSV | Module TCHC-HSSV | Toàn quyền module, quản lý cả 3 nhóm menu |
| Admin Đào tạo | Module Đào tạo | Toàn quyền module, bao gồm tốt nghiệp |
| Admin KT-TC | Module KT-TC | Toàn quyền module |
| Trưởng/Phó phòng | Phòng ban/module | Xem tổng hợp, phê duyệt, khóa kỳ, xuất báo cáo |
| Chuyên viên | Theo nhiệm vụ | Tạo, sửa, xử lý hồ sơ trong nhóm menu được cấp |
| Giảng viên | Theo phân công | Nhập điểm, xem lịch dạy, xem lương |
| Chỉ xem | Theo phạm vi | Tra cứu, không tạo/sửa |
| Kiểm tra | Theo đợt | Xem dữ liệu + log, không can thiệp |

#### Ma trận quyền cấp cao

| Vai trò | Core/Admin | TCHC-HSSV | KT-TC | Đào tạo | Tuyển sinh | Báo cáo tổng |
|---------|-----------|-----------|-------|---------|-----------|-------------|
| Admin tổng | Toàn quyền | Toàn quyền | Toàn quyền | Toàn quyền | Toàn quyền | Toàn quyền |
| Admin TCHC-HSSV | Theo phân cấp | Toàn quyền module | Xem liên quan | Xem liên quan | Xem liên quan | Theo phân cấp |
| Admin KT-TC | Theo phân cấp | Xem liên quan | Toàn quyền module | Xem liên quan | — | Theo phân cấp |
| Admin Đào tạo | Theo phân cấp | Xem liên quan | Xem liên quan | Toàn quyền module | — | Theo phân cấp |
| Chuyên viên | Không | Theo nhiệm vụ | Theo nhiệm vụ | Theo nhiệm vụ | Theo nhiệm vụ | Theo quyền |

#### Quy tắc bắt buộc
1. Không tự cấp quyền cho chính mình
2. Quyền nhạy cảm (xóa, duyệt, khóa sổ, sửa sau duyệt, xuất hàng loạt) cấp riêng
3. Nguyên tắc **"4 mắt"**: người tạo ≠ người duyệt (nghiệp vụ quan trọng)
4. Mọi thay đổi quyền ghi log (ai, khi nào, trước/sau, lý do)
5. Khóa TK / nghỉ việc → thu hồi phiên ngay lập tức
6. **Phân quyền theo cơ sở** (Campus) — KTV cơ sở nào chỉ thấy dữ liệu cơ sở đó *(Nguồn: góp ý KT-TC)*
7. Trong module TCHC-HSSV, có thể cấp quyền theo **nhóm menu** (VD: chỉ quyền nhóm Học sinh SV, không có quyền nhóm Tổ chức HC)

---

## 4. MODULE TCHC-HSSV

> Module gộp quản lý **Tổ chức Hành chính**, **Học sinh — Sinh viên** và **Công văn — Văn thư** trong cùng một module. Giao diện chia thành 3 nhóm menu, phân quyền có thể theo từng nhóm.

### 4.1. Nhóm A — Tổ chức Hành chính (Nhân sự)

> [!NOTE]
> **Nguồn bổ sung**: Báo cáo phòng ban — Mục I (Phòng TCHC-NS): lương, chấm công, phụ cấp đứng lớp, GV thỉnh giảng.

| Mã | Yêu cầu chức năng | Ưu tiên | Nguồn |
|----|-------------------|---------|-------|
| TCHC-01 | **Quản lý cơ cấu tổ chức**: đơn vị, phòng ban, bộ môn, tổ bộ môn, chức vụ + lịch sử thay đổi | Must | Main |
| TCHC-02 | **Hồ sơ cán bộ/nhân viên**: mã duy nhất, thông tin cá nhân, liên hệ, đơn vị, chức vụ, trạng thái | Must | Main |
| TCHC-03 | **Phân loại nhân sự**: GV cơ hữu / GV thỉnh giảng / Cán bộ NV + gán tổ bộ môn | Must | Phòng ban |
| TCHC-04 | **Quản lý hợp đồng lao động**: loại HĐ, thời hạn, lịch sử gia hạn, cảnh báo HĐ sắp hết (30 ngày) | Must | Phòng ban |
| TCHC-05 | **Quá trình công tác**: điều động, bổ nhiệm, kiêm nhiệm, luân chuyển + QĐ đính kèm | Should | Main |
| TCHC-06 | **Bằng cấp/chứng chỉ**: văn bằng, chứng chỉ hành nghề, ngày hết hạn, nhắc việc | Should | Main + Phòng ban |
| TCHC-07 | **Nâng lương**: lịch sử, ngày xét tiếp theo, cảnh báo | Should | Phòng ban |
| TCHC-08 | **Khen thưởng/kỷ luật cán bộ**: QĐ, ngày hiệu lực, lưu vết | Should | Phòng ban |
| TCHC-09 | **Chấm công & nghỉ phép** (cơ bản): đăng ký, duyệt, thống kê phép còn | ~~Won't GD1~~ | Main + Phòng ban |
| TCHC-10 | **Tính lương & phụ cấp** (cơ bản): phụ cấp đứng lớp, thâm niên, bảng lương → KT-TC | ~~Won't GD1~~ | Phòng ban |
| TCHC-11 | **Lương thỉnh giảng**: tính dựa trên lịch dạy thực tế từ Đào tạo | ~~Won't GD1~~ | Phòng ban |
| TCHC-12 | **Danh sách GV đủ điều kiện giảng dạy** → cung cấp cho Đào tạo | Must | Phòng ban |
| TCHC-13 | **Báo cáo nhân sự**: cơ cấu theo trình độ (TS, ThS, BS CK), biến động, HĐ sắp hết, chứng chỉ hết hạn | Should | Main + Phòng ban |

#### Quy tắc nghiệp vụ — Tổ chức HC
- Không xóa cứng cán bộ đã có phát sinh → chuyển trạng thái "Nghỉ việc/Lưu trữ"
- Thông tin nhạy cảm (CMND, lương) chỉ hiển thị cho quyền phù hợp
- Mọi thay đổi trạng thái nhân sự có ngày hiệu lực + người duyệt
- Lịch dạy thực tế từ Đào tạo đồng bộ ngược → căn cứ tính phụ cấp/lương thỉnh giảng

---

### 4.2. Nhóm B — Học sinh — Sinh viên

> [!NOTE]
> **Nguồn bổ sung**: Báo cáo phòng ban — Mục II (Phòng HSSV): điểm rèn luyện, nội trú, chính sách miễn giảm 70%/100%.

| Mã | Yêu cầu chức năng | Ưu tiên | Nguồn |
|----|-------------------|---------|-------|
| HSSV-01 | **Hồ sơ SV điện tử**: MSSV duy nhất, thông tin định danh, liên hệ, ảnh, từ nhập học → TN | Must | Main |
| HSSV-02 | **Tiếp nhận nhập học**: checklist hồ sơ (Học bạ, Bằng TN, Khai sinh, Giấy ưu tiên), trạng thái đủ/thiếu, scan | Must | Main + Phòng ban |
| HSSV-03 | **Người liên hệ, hộ khẩu, đối tượng chính sách** (con TB/LS, hộ nghèo, dân tộc…) | Should | Main |
| HSSV-04 | **Quyết định hành chính**: bảo lưu, thôi học, chuyển lớp/ngành, khen thưởng, kỷ luật | Must | Main |
| HSSV-05 | **Đơn/yêu cầu SV**: tiếp nhận → xử lý → trả kết quả + SLA | Should | Main |
| HSSV-06 | **Đồng bộ trạng thái học vụ** từ Đào tạo (Đang học, Bảo lưu, Đình chỉ, TN, Thôi học) | Must | Main + Phòng ban |
| HSSV-07 | **Xem trạng thái học phí/công nợ** từ KT-TC (chỉ xem, không sửa) | Must | Main |
| HSSV-08 | **Điểm rèn luyện**: đánh giá định kỳ theo học kỳ, tiêu chí cấu hình | Should | Phòng ban |
| HSSV-09 | **Kỷ luật SV**: vắng nhiều, gian lận thi, vi phạm nội quy → ghi vào hồ sơ | Should | Phòng ban |
| HSSV-10 | **Chính sách miễn giảm**: miễn 70% (nhóm ngành Y tế), miễn 100% (HB phân hiệu BN), danh sách ưu tiên | Must | Phòng ban |
| HSSV-12 | **Quy trình phê duyệt liên phòng**: TCHC-HSSV tiếp nhận → Đào tạo kiểm tra → KT-TC chốt nợ → BGH duyệt | Must | Phòng ban |
| HSSV-13 | **Báo cáo**: danh sách SV theo trạng thái/lớp/khóa, hồ sơ thiếu, yêu cầu quá hạn | Must | Main |
| HSSV-14 | **Cảnh báo**: hồ sơ thiếu, giấy tờ sắp hết hạn, yêu cầu quá hạn → dashboard | Should | Main |

#### Quy tắc nghiệp vụ — Học sinh SV
- Hồ sơ SV = bản ghi dùng chung; nhóm HSSV quản lý phần hành chính, Đào tạo quản lý phần học vụ, KT-TC quản lý phần tài chính
- Không xóa cứng SV đã có phát sinh → chuyển trạng thái
- Thông tin nhạy cảm (CMND, sổ hộ khẩu) → quyền xem riêng
- Quyết định thay đổi trạng thái → có ngày hiệu lực + người duyệt trước khi đồng bộ

---

### 4.3. Nhóm C — Công văn — Văn thư

> [!NOTE]
> **Nguồn**: Báo cáo phòng ban (HCNS) + Bổ sung Đào tạo (công văn chuyên môn). Nằm trong module TCHC-HSSV vì phòng TCHC là đầu mối quản lý sổ công văn toàn trường.

| Mã | Yêu cầu chức năng | Ưu tiên | Nguồn |
|----|-------------------|---------|-------|
| CV-01 | **Sổ công văn đến**: tiếp nhận, phân phối, người xử lý, trạng thái, lưu scan | Must | Phòng ban |
| CV-02 | **Sổ công văn đi**: đăng ký, cấp số tự động theo quy tắc trường (VD: [Số]/LĐXH-CVĐI-[Năm]) | Must | Phòng ban |
| CV-03 | **Phân loại công văn**: chung / chuyên môn đào tạo; mức độ: Hỏa tốc / Thượng khẩn / Khẩn / Thường | Must | BS Đào tạo |
| CV-04 | **Tải lên tệp đính kèm**: PDF/ảnh bản scan gốc | Must | Phòng ban |
| CV-05 | **Tìm kiếm**: theo trích yếu, ngày ban hành, số CV, loại, phòng ban | Must | Phòng ban |
| CV-06 | **Luồng duyệt văn bản trả lời**: Chuyên viên → Trưởng phòng → BGH → cấp số CV đi | Should | BS Đào tạo |
| CV-07 | **Công văn chuyên môn ĐT**: từ Bộ LĐ-TB&XH, Sở, Tổng cục GDNN, trường liên kết | Should | BS Đào tạo |
| CV-08 | **Thống nhất sổ số CV đi** giữa các phòng ban (tránh chồng lấn) | Must | BS Đào tạo |
| CV-09 | **Báo cáo**: thống kê CV đi/đến theo thời gian, phòng ban, loại, trạng thái | Should | Best practice |

#### Quy tắc nghiệp vụ — Công văn
- Sổ số công văn đi là **duy nhất toàn trường** — các phòng ban (kể cả Đào tạo) khi cần gửi công văn đi đều phải lấy số từ cùng 1 sổ
- Phòng Đào tạo có thể xem/tạo công văn chuyên môn đào tạo qua quyền truy cập nhóm menu Công văn trong module TCHC-HSSV, hoặc qua liên kết nhanh từ module Đào tạo
- Công văn đã cấp số không được xóa, chỉ hủy có ghi lý do

---

## 5. MODULE ĐÀO TẠO

> Module quản lý toàn bộ quy trình đào tạo từ **chương trình → giảng dạy → đánh giá → tốt nghiệp → cấp bằng**. Giao diện chia thành 2 nhóm menu: **Đào tạo chính** và **Tốt nghiệp & Văn bằng**.

### 5.1. Nhóm A — Đào tạo chính

> [!NOTE]
> **Nguồn bổ sung**: Báo cáo phòng ban — Mục III (Phòng ĐT): cảnh báo trùng lịch, khóa điểm, GPA tự động.

| Mã | Yêu cầu chức năng | Ưu tiên | Nguồn |
|----|-------------------|---------|-------|
| DT-01 | **Năm học, học kỳ, khóa, ngành, chuyên ngành, hệ đào tạo, cơ sở** | Must | Main |
| DT-02 | **Chương trình đào tạo theo phiên bản**: môn/học phần, tín chỉ, điều kiện tiên quyết | Must | Main |
| DT-03 | **Quản lý lớp**: lớp hành chính, lớp học phần, sĩ số, cố vấn, danh sách SV, lịch sử chuyển lớp | Must | Main |
| DT-04 | **Kế hoạch đào tạo & mở lớp HP** theo học kỳ; kiểm tra trùng mã/thời gian/phòng | Must | Main |
| DT-05 | **Phân công giảng viên** từ danh sách TCHC-HSSV (chỉ GV đang hiệu lực + đủ điều kiện) | Must | Main + Phòng ban |
| DT-06 | **Xếp TKB, phòng học, lịch thi** — cảnh báo trùng lịch GV/lớp/phòng tự động | Should | Main + Phòng ban |
| DT-07 | **Đăng ký/xếp SV vào lớp HP**: kiểm tra điều kiện, giới hạn sĩ số, lịch sử | Must | Main |
| DT-08 | **Nhập điểm**: thành phần (hệ số 1, hệ số 2, thi cuối kỳ), tính điểm tổng theo quy chế | Must | Main + Phòng ban |
| DT-09 | **Khóa điểm tự động** sau thời hạn; sửa điểm sau khóa cần Trưởng phòng duyệt + ghi vết | Must | Phòng ban |
| DT-10 | **GV tự nhập điểm** trên web trong thời hạn; sau thời hạn → khóa tự động | Must | Phòng ban |
| DT-11 | **Tính GPA tự động**: điểm TB học kỳ, điểm tích lũy, xếp loại học lực | Must | Phòng ban |
| DT-12 | **Cảnh báo học vụ**: SV nợ môn, GPA dưới ngưỡng → thông báo tự động | Should | Phòng ban |
| DT-13 | **Chuyên cần/điểm danh** (cơ bản): tổng hợp buổi vắng, cảnh báo ngưỡng | Should | Main |
| DT-14 | **Trạng thái học vụ**: đang học, bảo lưu, cảnh báo, thôi học, tốt nghiệp | Must | Main |
| DT-15 | **Xét điều kiện**: dự thi, lên lớp, tốt nghiệp — quy tắc cấu hình được | Should | Main |
| DT-16 | **Cung cấp dữ liệu** lớp/chương trình/trạng thái/khối lượng cho module khác | Must | Main |
| DT-17 | **Báo cáo**: sĩ số, tiến độ, kết quả, nợ môn, tải giảng dạy | Must | Main |
| DT-18 | **Import**: danh sách lớp, môn, phân công, điểm theo mẫu có validation | Must | Main |

#### Quy tắc nghiệp vụ — Đào tạo chính
- Chương trình quản lý theo phiên bản; SV khóa nào → phiên bản khóa đó
- Điểm đã khóa/duyệt → không sửa trực tiếp → cần đề nghị + duyệt + lý do + lịch sử
- Thay đổi lớp/khóa/ngành/trạng thái → phát sự kiện cho KT-TC đánh giá tác động công nợ
- Số tiền lưu DECIMAL, không dùng float

---

### 5.2. Nhóm B — Tốt nghiệp & Văn bằng

> [!NOTE]
> **Nguồn**: File bổ sung nghiệp vụ Đào tạo/Tốt nghiệp/Công văn. Thuộc module Đào tạo, hiển thị dưới nhóm menu riêng.

| Mã | Yêu cầu chức năng | Ưu tiên | Nguồn |
|----|-------------------|---------|-------|
| TN-01 | **Xét tốt nghiệp**: lọc SV đủ điều kiện, danh sách đề xuất, kết quả xét (đạt/không + lý do) | Must | Main + BS |
| TN-02 | **Quyết định tốt nghiệp**: số QĐ, ngày, danh sách SV, loại TN (Xuất sắc/Giỏi/Khá/TB Khá/TB) | Must | BS |
| TN-03 | **Sổ cấp bằng**: số hiệu bằng, số vào sổ, ngày cấp, lưu scan bằng gốc | Must | BS |
| TN-04 | **CSDL tốt nghiệp**: lưu trữ toàn bộ lịch sử học tập, QĐ tốt nghiệp, số hiệu bằng | Must | BS |
| TN-06 | **Cấp lại bằng (bản sao)**: tiếp nhận đơn → phê duyệt → thu phí → in → trả kết quả | Should | BS |
| TN-07 | **Cấp bảng điểm tích lũy**: đơn xin → trích xuất tự động từ sổ điểm → PDF/in ấn | Should | BS |
| TN-08 | **Giấy xác nhận học vụ**: đang học, hoãn NVQS, hoàn thành CT → mẫu cấu hình, ký duyệt | Should | BS |

#### Luồng dịch vụ sinh viên (cấp lại bằng/bảng điểm)

```mermaid
flowchart LR
    A["SV làm đơn trên hệ thống"] --> B["Phòng Đào tạo kiểm tra dữ liệu gốc"]
    B --> C{"Hợp lệ?"}
    C -- Không --> D["Từ chối + lý do"]
    C -- Có --> E["Đẩy phí → KT-TC"]
    E --> F["KT-TC xác nhận đóng phí"]
    F --> G["Đào tạo in + bàn giao"]
```

#### Bảng dữ liệu bổ sung (thuộc nhóm Đào tạo)

| Bảng | Mô tả | Trường chính |
|------|-------|-------------|
| `graduation_records` | Văn bằng tốt nghiệp | student_id, số hiệu bằng, số vào sổ, ngày QĐ, loại TN, file scan |
| `diploma_reissue_requests` | Cấp lại bằng | student_id, ngày tiếp nhận, trạng thái, lệ phí, người xử lý |
| `student_service_requests` | Yêu cầu dịch vụ SV | student_id, loại (bảng điểm/xác nhận), số bản, mục đích, trạng thái |

---

## 6. MODULE KẾ TOÁN — TÀI CHÍNH (KT-TC)

> [!NOTE]
> **Nguồn bổ sung**:
> - Báo cáo phòng ban — Mục IV (Phòng TC-KT): sinh công nợ tự động, biên lai điện tử, khóa kỳ
> - Góp ý phòng KT-TC: phân quyền Campus, đa nguồn thu, kiểm soát nợ theo thời hạn, audit trail, API hóa đơn

| Mã | Yêu cầu chức năng | Ưu tiên | Nguồn |
|----|-------------------|---------|-------|
| KTTC-01 | **Danh mục khoản thu/chi**: mã, nhóm, kỳ áp dụng, đơn vị tính, trạng thái | Must | Main |
| KTTC-02 | **Cấu hình mức thu**: theo khóa/lớp/ngành/đối tượng/học kỳ/tín chỉ + lệ phí nhập học, thẻ SV, BHYT | Must | Main + Phòng ban |
| KTTC-03 | **Sinh công nợ tự động/hàng loạt** đầu kỳ cho SV "Đang học" + áp miễn giảm | Must | Main + Phòng ban |
| KTTC-04 | **Ghi nhận thu tiền**: tiền mặt/CK ngân hàng, miễn/giảm, điều chỉnh, hoàn trả | Must | Main |
| KTTC-05 | **Gạch nợ tự động/bán tự động** khi nhận thanh toán hợp lệ | Must | Phòng ban |
| KTTC-06 | **Phiếu thu/phiếu chi/chứng từ**: số duy nhất theo quy tắc, trạng thái lập-duyệt-hủy | Must | Main |
| KTTC-07 | **Biên lai điện tử**: xuất biên lai PDF, tự động khấu trừ nợ khi xác nhận thanh toán | Must | Phòng ban |
| KTTC-08 | **Quản lý đa nguồn thu**: tách biệt dòng tiền học phí / lệ phí / học lại thi lại | Must | Góp ý KT-TC |
| KTTC-09 | **Theo dõi công nợ**: theo SV/lớp/khóa/khoản thu/thời hạn; số dư = phải thu - đã thu - miễn giảm | Must | Main |
| KTTC-10 | **Kiểm soát công nợ theo thời hạn**: phân loại nợ chậm 1 tuần/2 tuần/1 tháng → nhắc nhở | Must | Góp ý KT-TC |
| KTTC-11 | **Cảnh báo nợ HP** → gửi sang TCHC-HSSV + Đào tạo để đình chỉ thi/khóa kết quả | Should | Phòng ban |
| KTTC-12 | **Cung cấp trạng thái HP/công nợ** cho TCHC-HSSV + Đào tạo (chỉ đọc) | Must | Main |
| KTTC-13 | **Nhận dữ liệu SV/lớp/trạng thái** từ Đào tạo/TCHC-HSSV — không nhập lại | Must | Main |
| KTTC-14 | **Khóa kỳ kế toán**: ngăn sửa/xóa chứng từ cũ; mở khóa cần quyền đặc biệt + lý do | Must | Main + Phòng ban |
| KTTC-15 | **Báo cáo**: thu/chi/công nợ/miễn giảm/đối soát theo kỳ/lớp/khóa/người thu | Must | Main |
| KTTC-16 | **Import giao dịch/đối soát** từ file theo mẫu | Should | Main |
| KTTC-17 | **Phân quyền theo cơ sở (Campus)**: KTV cơ sở nào chỉ thấy HP cơ sở đó | Must | Góp ý KT-TC |
| KTTC-18 | **Audit Trail tài chính**: ai sửa cấu hình HP, ai duyệt/hủy phiếu thu, thời gian | Must | Góp ý KT-TC |
| KTTC-19 | **Áp dụng miễn giảm** từ danh sách TCHC-HSSV phê duyệt (70%, 100%) | Must | Phòng ban |
| KTTC-20 | **API đồng bộ hóa đơn**: đẩy dữ liệu phiếu báo HP lên App/cổng SV khi đóng tiền | Could | Góp ý KT-TC |
| KTTC-21 | **Tra cứu lịch sử đóng tiền** + tải phiếu thu điện tử (SV/phụ huynh) | Could | Góp ý KT-TC |
| KTTC-22 | **Hỗ trợ tích hợp thanh toán/HĐĐT** giai đoạn sau qua API | Could | Main |

### 6.1. Quy tắc nghiệp vụ
- **Không xóa cứng** giao dịch tài chính → hủy/điều chỉnh bằng bút toán/chứng từ đối ứng
- Số tiền lưu **DECIMAL**, không dùng FLOAT; có đơn vị tiền tệ + quy tắc làm tròn
- Dữ liệu đã khóa kỳ → chỉ xem; mở khóa → quyền đặc biệt + lý do + log
- Báo cáo truy ngược được từ số tổng → từng giao dịch → chứng từ nguồn
- **Phân quyền chỉnh sửa**: sau khi nhập, chỉ Trưởng/Phó phòng mới được sửa *(Nguồn: góp ý KT-TC)*
- **Backup tự động theo giờ** cho dữ liệu tài chính *(Nguồn: góp ý KT-TC)*

---

## 7. MODULE TUYỂN SINH

> [!NOTE]
> **Nguồn**: Báo cáo nghiệp vụ phòng ban — Mục V (Phòng Tuyển sinh).

| Mã | Yêu cầu chức năng | Ưu tiên | Nguồn |
|----|-------------------|---------|-------|
| TS-01 | **Tiếp nhận hồ sơ xét tuyển**: form online + nhập tay hồ sơ giấy | Must | Phòng ban |
| TS-02 | **Xét tuyển**: học bạ / điểm TN THPT, kiểm tra điều kiện theo quy chế trường | Must | Phòng ban |
| TS-03 | **Cấp giấy báo trúng tuyển**: tạo, in hàng loạt PDF theo mẫu chuẩn | Must | Phòng ban |
| TS-04 | **Gửi email thông báo tự động** đến thí sinh trúng tuyển | Should | Phòng ban |
| TS-05 | **Quản lý trạng thái thí sinh**: đăng ký → xét tuyển → trúng tuyển → xác nhận nhập học | Must | Phòng ban |
| TS-06 | **Chuyển đổi tự động Thí sinh → Sinh viên**: khi đóng phí nhập học → sinh MSSV → hồ sơ TCHC-HSSV | Must | Phòng ban |
| TS-07 | **Bàn giao danh sách** thí sinh xác nhận nhập học → TCHC-HSSV | Must | Phòng ban |
| TS-08 | **Báo cáo tuyển sinh**: số hồ sơ, tỷ lệ trúng tuyển, tỷ lệ nhập học theo ngành/đợt | Should | Best practice |
| TS-09 | **Quản lý đợt tuyển sinh**: nhiều đợt/năm, cấu hình thời gian, chỉ tiêu | Should | Best practice |

### 7.1. Luồng dữ liệu Tuyển sinh → TCHC-HSSV

```mermaid
flowchart LR
    A["Thí sinh đăng ký"] --> B["Phòng TS xét tuyển"]
    B --> C["Trúng tuyển → Giấy báo"]
    C --> D["Thí sinh đến nhập học"]
    D --> E["Đóng phí nhập học @ KT-TC"]
    E --> F["Hệ thống auto: Sinh MSSV + Tạo hồ sơ SV"]
    F --> G["TCHC-HSSV quản lý chính thức"]
```

---

## 8. LIÊN KẾT DỮ LIỆU & QUY TRÌNH LIÊN PHÒNG BAN

### 8.1. Nguồn dữ liệu gốc (Source of Truth)

| Dữ liệu | Module sở hữu | Module sử dụng (chỉ đọc) | Quy tắc |
|----------|---------------|--------------------------|---------|
| Tài khoản/Quyền | Core/Admin tổng | Tất cả | Chỉ Core thay đổi |
| Cơ cấu tổ chức/Cán bộ | TCHC-HSSV (nhóm TCHC) | Đào tạo, KT-TC | Đọc qua service, không tạo bản sao |
| Hồ sơ sinh viên | TCHC-HSSV (nhóm HSSV) | Đào tạo, KT-TC | Dùng chung `student_id` |
| Khóa/Lớp/CT/Trạng thái học vụ | Đào tạo | TCHC-HSSV, KT-TC | Thay đổi phát sự kiện |
| Tốt nghiệp/Văn bằng | Đào tạo (nhóm TN) | TCHC-HSSV | Cập nhật trạng thái "Tốt nghiệp" |
| Khoản thu/Công nợ/Giao dịch | KT-TC | TCHC-HSSV, Đào tạo | Chỉ xem trạng thái/tổng hợp |
| Quyết định hành chính | TCHC-HSSV + Đào tạo | KT-TC | Ngày hiệu lực → cập nhật tài chính |
| Hồ sơ thí sinh → SV | Tuyển sinh | TCHC-HSSV | Chuyển đổi 1 lần khi nhập học |
| Số công văn đi | TCHC-HSSV (nhóm CV) | — | Sổ số dùng chung toàn trường |
| Lịch dạy thực tế | Đào tạo | TCHC-HSSV (nhóm TCHC) | Căn cứ tính phụ cấp/lương |

### 8.2. Các luồng tích hợp bắt buộc

| Mã | Luồng | Ưu tiên |
|----|-------|---------|
| INT-01 | Tạo hồ sơ SV 1 lần → `student_id` dùng chung giữa TCHC-HSSV, Đào tạo, KT-TC | Must |
| INT-02 | Xếp/chuyển lớp tại Đào tạo → TCHC-HSSV + KT-TC đọc được ngay | Must |
| INT-03 | QĐ bảo lưu/thôi học → quy trình phối hợp TCHC-HSSV ↔ Đào tạo ↔ KT-TC | Must |
| INT-04 | KT-TC ghi nhận thanh toán → TCHC-HSSV/Đào tạo xem trạng thái HP | Must |
| INT-05 | TCHC-HSSV cập nhật CB nghỉ việc → Đào tạo cảnh báo phân công tương lai | Should |
| INT-06 | Mọi liên kết dùng khóa định danh chung + transaction | Must |
| INT-07 | Hàng đợi/sự kiện đồng bộ + xử lý lỗi/thử lại | Should |
| INT-08 | Tuyển sinh → KT-TC đóng phí → Auto sinh MSSV → TCHC-HSSV | Must |
| INT-09 | Đào tạo kế hoạch môn → Auto báo KT-TC sinh công nợ tương ứng | Must |
| INT-10 | TCHC-HSSV danh sách miễn giảm → KT-TC áp dụng tự động | Must |
| INT-11 | Đào tạo lịch dạy thực tế → TCHC-HSSV tính phụ cấp/lương thỉnh giảng | Should |
| INT-12 | KT-TC cảnh báo nợ HP → TCHC-HSSV + Đào tạo đình chỉ thi/khóa kết quả | Should |

### 8.3. Ví dụ quy trình: Sinh viên bảo lưu

```mermaid
sequenceDiagram
    participant SV as Sinh viên
    participant TCHC as TCHC-HSSV
    participant DT as Đào tạo
    participant KT as KT-TC
    participant BGH as Ban Giám hiệu
    
    SV->>TCHC: Nộp đơn bảo lưu
    TCHC->>TCHC: Tiếp nhận, tạo yêu cầu (Dự thảo)
    TCHC->>DT: Chuyển kiểm tra điều kiện học vụ
    DT->>DT: Kiểm tra tín chỉ, nợ môn, thời gian
    DT->>TCHC: Xác nhận ý kiến + kỳ bảo lưu
    TCHC->>KT: Chuyển kiểm tra công nợ
    KT->>KT: Kiểm tra HP, xác định thu/hoàn/giữ
    KT->>TCHC: Xác nhận tài chính
    TCHC->>BGH: Trình duyệt
    BGH->>TCHC: Phê duyệt QĐ
    TCHC->>DT: Cập nhật trạng thái "Bảo lưu"
    TCHC->>KT: Cập nhật công nợ (nếu cần)
    Note over TCHC,KT: Toàn bộ lịch sử, người xử lý, thời gian được lưu
```

---

## 9. BÁO CÁO, TRA CỨU & IMPORT/EXPORT

### 9.1. Yêu cầu chung

| Mã | Yêu cầu | Ưu tiên |
|----|---------|---------|
| REP-01 | Bộ lọc theo quyền; tìm kiếm nhanh + lọc nâng cao; giữ điều kiện khi phân trang | Must |
| REP-02 | Export Excel/PDF theo cột/mẫu chuẩn; có tiêu đề, thời gian, bộ lọc, người xuất | Must |
| REP-03 | Báo cáo tổng hợp Admin kết hợp dữ liệu đa module | Must |
| REP-04 | Import file mẫu: tải mẫu, kiểm tra lỗi, xem trước, biên bản kết quả | Must |
| REP-05 | Báo cáo lớn xử lý nền + thông báo hoàn thành | Should |
| REP-06 | Lịch sử xuất dữ liệu nhạy cảm (ai xuất, khi nào, loại dữ liệu) | Must |

### 9.2. Báo cáo theo module

| Module / Nhóm | Báo cáo tối thiểu |
|---------------|-------------------|
| **Admin/Core** | Người dùng, quyền, đăng nhập thất bại, thao tác nhạy cảm, dung lượng, đồng bộ |
| **TCHC-HSSV → Tổ chức HC** | Cơ cấu nhân sự theo trình độ (TS/ThS/BS CK), biến động CB, HĐ sắp hết, chứng chỉ hết hạn, bảng lương |
| **TCHC-HSSV → Học sinh SV** | Hồ sơ SV, thiếu hồ sơ, quyết định, yêu cầu quá hạn, điểm rèn luyện, chính sách miễn giảm |
| **TCHC-HSSV → Công văn** | CV đi/đến theo thời gian, phòng ban, loại, trạng thái, CV quá hạn xử lý |
| **Đào tạo → Đào tạo chính** | Sĩ số, tiến độ CT, lịch học, kết quả, nợ môn, trạng thái, tải giảng dạy, GPA |
| **Đào tạo → Tốt nghiệp** | Danh sách TN theo khóa/ngành/loại, sổ bằng, yêu cầu cấp lại, tra cứu văn bằng |
| **KT-TC** | Phải thu, đã thu, công nợ, miễn giảm, nợ chậm theo thời hạn, chứng từ, đối soát, dòng tiền theo nguồn |
| **Tuyển sinh** | Hồ sơ theo đợt, tỷ lệ trúng tuyển, tỷ lệ nhập học, chuyển đổi thí sinh → SV |
| **Tổng hợp** | SV theo trạng thái, hoàn thiện hồ sơ, công nợ, kết quả học tập, cảnh báo liên phòng |

---

## 10. YÊU CẦU PHI CHỨC NĂNG

| Mã | Nhóm | Mô tả/Tiêu chí |
|----|------|----------------|
| NFR-01 | Bảo mật truyền tải | Toàn bộ HTTPS; cookie Secure, HttpOnly, SameSite |
| NFR-02 | Mật khẩu | Hash an toàn (bcrypt/Argon2); không lưu/gửi mật khẩu rõ |
| NFR-03 | Chống tấn công | CSRF, SQL injection (prepared statement), XSS (escaping), upload validation |
| NFR-04 | Phân quyền backend | Mọi endpoint kiểm tra quyền + phạm vi; không phụ thuộc ẩn menu |
| NFR-05 | Hiệu năng | 95% trang < 3s; báo cáo lớn xử lý nền; phân trang server-side |
| NFR-06 | Quy mô | 200 TK, 50 đồng thời, hàng chục nghìn hồ sơ (đo lại khi khảo sát) |
| NFR-07 | Sẵn sàng | 99,5% trong giờ làm việc (trừ bảo trì có TB) |
| NFR-08 | Sao lưu | DB hằng ngày (KT-TC: theo giờ), file định kỳ; ≥7 bản ngày + 4 bản tuần |
| NFR-09 | Khôi phục | RPO 24h, RTO 8h (giai đoạn đầu); test restore định kỳ |
| NFR-10 | Tương thích | Chrome/Edge/Firefox hiện hành; responsive từ 1024px, dùng được mobile |
| NFR-11 | Dễ sử dụng | Tiếng Việt, nút/thông báo thống nhất, breadcrumb, tìm kiếm, hướng dẫn lỗi |
| NFR-12 | Bảo trì | Module hóa, coding standard, migration, env config, tài liệu triển khai |
| NFR-13 | Giám sát lỗi | Log tách môi trường, mã lỗi; không hiển thị stack trace cho user |
| NFR-14 | Kiểm toán | Log ≥12 tháng (hoặc theo quy định trường) |
| NFR-15 | Bảo vệ DLCN | Thu thập tối thiểu, phân quyền tối thiểu, có quy trình cấp/thu hồi |
| NFR-16 | Mở rộng | Thêm module/phòng ban mới không sửa logic đăng nhập cốt lõi |
| NFR-17 | Failover | Backup tự động theo giờ, khôi phục ngay khi sự cố mất kết nối *(Góp ý KT-TC)* |

---

## 11. CƠ SỞ DỮ LIỆU & MÔ HÌNH DỮ LIỆU

### 11.1. Nền tảng
- **MySQL 8.x / MariaDB** trên cPanel, quản trị qua phpMyAdmin
- Encoding: **UTF8MB4**
- Múi giờ: **Asia/Ho_Chi_Minh**
- Thời điểm quan trọng lưu kèm timezone hoặc UTC

### 11.2. Thực thể dữ liệu sơ bộ

| Nhóm Module | Bảng/Thực thể chính | Ghi chú |
|-------------|---------------------|---------|
| **Core** | users, roles, permissions, role_permissions, user_roles, modules, menus, audit_logs, settings, sessions, notifications | Bổ sung user_scopes |
| **TCHC-HSSV → TCHC** | organizations, departments, positions, staff, staff_assignments, staff_documents, contracts, salary_records | Lưu lịch sử, hiệu lực |
| **TCHC-HSSV → HSSV** | students, student_contacts, student_documents, student_requests, decisions, rewards_disciplines, conduct_scores, policy_objects | student_id khóa dùng chung |
| **TCHC-HSSV → CV** | documents_incoming, documents_outgoing, training_documents, document_attachments | Cấp số tự động |
| **Đào tạo → Chính** | academic_years, semesters, programs, curricula, courses, classes, enrollments, schedules, grades, attendance | Phiên bản CT, khóa điểm |
| **Đào tạo → TN** | graduation_records, diploma_reissue_requests, student_service_requests | Số hiệu bằng, sổ bằng |
| **KT-TC** | fee_items, fee_rules, receivables, payments, receipts, adjustments, waivers, financial_periods | DECIMAL; không xóa cứng |
| **Tuyển sinh** | applicants, admission_batches, admission_results, enrollment_confirmations | Chuyển đổi → students |
| **Liên kết** | workflows, workflow_tasks, attachments, integration_events, sync_logs | Quy trình liên phòng |

### 11.3. Quy tắc toàn vẹn
1. Mọi bảng: khóa chính + created_at/updated_at + created_by/updated_by + status (nếu phù hợp)
2. Khóa ngoại cho quan hệ cốt lõi; chặn xóa khi phụ thuộc / soft delete
3. Mã nghiệp vụ → unique index theo phạm vi
4. Transaction cho thao tác nhiều bảng / liên module
5. Index cho: mã SV, mã CB, lớp, khóa, kỳ, trạng thái, ngày chứng từ
6. Tệp đính kèm: metadata trong DB, file ngoài web root
7. Dữ liệu nhạy cảm: mã hóa ở mức ứng dụng nếu cần
8. **Không xóa cứng** bất kỳ bản ghi nghiệp vụ nào đã phát sinh

### 11.4. Danh mục dữ liệu chủ

| Danh mục | Thuộc tính tối thiểu |
|----------|---------------------|
| Cơ sở/Địa điểm | Mã, tên, địa chỉ, trạng thái |
| Phòng ban/Đơn vị | Mã, tên, đơn vị cha, người phụ trách, hiệu lực |
| Chức vụ/Chức danh | Mã, tên, nhóm, trạng thái |
| Năm học/Học kỳ | Mã, ngày bắt đầu/kết thúc, trạng thái hiện hành |
| Khóa/Ngành/Hệ ĐT | Mã, tên, thời gian, quy chế áp dụng |
| Lớp | Mã, khóa, ngành, cố vấn, sĩ số, trạng thái |
| Môn/Học phần | Mã, tên, tín chỉ/tiết, loại môn |
| Loại quyết định | Mã, tên, quy trình duyệt, ảnh hưởng module |
| Khoản thu/chi | Mã, tên, nhóm, kỳ áp dụng, trạng thái |
| Đối tượng chính sách | Mã, tên, quy tắc miễn/giảm/hỗ trợ |
| Loại giấy tờ/tệp | Mã, tên, định dạng, bắt buộc, thời hạn |
| Trạng thái dùng chung | Mã, tên, thứ tự, module áp dụng |
| Trình độ học vấn | Mã, tên (TS, ThS, BS CK, CN…) |

---

## 12. TRIỂN KHAI TRÊN CPANEL & VẬN HÀNH

### 12.1. Yêu cầu môi trường

| Hạng mục | Yêu cầu |
|----------|---------|
| PHP | 8.x + extensions: PDO/MySQL, mbstring, openssl, intl, fileinfo, gd/imagick |
| Database | MySQL 8.x / MariaDB, tài khoản DB riêng, quyền tối thiểu |
| Web server | Apache/LiteSpeed, bật rewrite, document root → thư mục public |
| SSL | Chứng thư hợp lệ, auto gia hạn, redirect HTTP → HTTPS |
| Cron | Hàng đợi, thông báo, backup, tác vụ định kỳ (mỗi phút/5 phút) |
| Email | SMTP trường hoặc dịch vụ; SPF/DKIM/DMARC nếu gửi ra ngoài |
| Storage | Đủ DB + file + backup; cảnh báo khi vượt ngưỡng |
| Môi trường | Tách **Production** và **Staging/UAT** — không test trực tiếp trên Production |

### 12.2. Quy trình triển khai
1. Chuẩn bị domain/subdomain, SSL, database, PHP config
2. Đưa mã nguồn lên staging, cấu hình `.env`, chạy migration/seed
3. Import dữ liệu mẫu / dữ liệu chuyển đổi
4. Kiểm thử chức năng, quyền, bảo mật, hiệu năng, backup/restore
5. Chốt phiên bản, backup trước deploy, đưa lên production, smoke test
6. Bàn giao tài liệu vận hành, TK admin, quy trình backup/restore

### 12.3. Vận hành
- Ghi nhận yêu cầu hỗ trợ/sự cố + SLA xử lý
- Theo dõi: lỗi, dung lượng, backup, SSL, cron, email
- Cập nhật bảo mật PHP/framework/libs định kỳ
- Rà soát TK không sử dụng, quyền quá mức, log bất thường

---

## 13. TIÊU CHÍ NGHIỆM THU & UAT

### 13.1. Điều kiện nghiệm thu
- ✅ 100% yêu cầu **Must** đạt kiểm thử hoặc có biên bản ngoại lệ
- ✅ Ma trận quyền test với: Admin tổng, Admin module, trưởng phòng, chuyên viên, giảng viên, chỉ xem
- ✅ Dữ liệu liên module nhất quán, không trùng hồ sơ, truy vết lịch sử
- ✅ Báo cáo trọng yếu đối chiếu với dữ liệu mẫu phòng ban xác nhận
- ✅ Import/export, tệp đính kèm, log, backup/restore kiểm thử thực tế
- ✅ Trong module TCHC-HSSV, phân quyền theo nhóm menu hoạt động đúng

### 13.2. Kịch bản UAT tối thiểu

| Mã | Kịch bản |
|----|---------|
| UAT-01 | TK chỉ có quyền nhóm HSSV trong TCHC-HSSV → vào module, thấy menu HSSV nhưng **không thấy** menu Tổ chức HC và Công văn |
| UAT-02 | TK có 2 module (VD: TCHC-HSSV + Đào tạo) → trang chọn/dashboard; chuyển module không cần đăng nhập lại |
| UAT-03 | Admin tổng tạo vai trò, cấp quyền chi tiết (theo nhóm menu), gán TK, kiểm tra hiệu lực |
| UAT-04 | Tạo hồ sơ SV 1 lần tại TCHC-HSSV → xếp lớp (Đào tạo) → sinh công nợ (KT-TC) bằng cùng student_id |
| UAT-05 | Ghi nhận thanh toán → TCHC-HSSV/Đào tạo xem đúng trạng thái HP (chỉ xem, không sửa) |
| UAT-06 | Quy trình bảo lưu liên phòng (TCHC-HSSV → Đào tạo → KT-TC → BGH) + kiểm tra log |
| UAT-07 | Khóa điểm (Đào tạo) / khóa kỳ TC (KT-TC) → người không có quyền không sửa được |
| UAT-08 | Import file có dòng đúng/sai → hiển thị lỗi, không ghi sai dữ liệu |
| UAT-09 | Export theo quyền → TK giới hạn không nhận dữ liệu ngoài phạm vi |
| UAT-10 | Restore từ backup trên staging → đối chiếu dữ liệu |
| UAT-11 | Thí sinh đóng phí nhập học → auto sinh MSSV → xuất hiện trong TCHC-HSSV |
| UAT-12 | Cấp số CV đi tự động (từ nhóm Công văn) → kiểm tra không trùng/nhảy số |
| UAT-13 | GV nhập điểm trong hạn → hết hạn → hệ thống khóa → Trưởng phòng mở khóa |
| UAT-14 | KTV cơ sở A không thấy HP cơ sở B (phân quyền Campus) |
| UAT-15 | Tra cứu văn bằng TN từ cổng thông tin (bên ngoài) — nhóm Tốt nghiệp trong Đào tạo |
| UAT-16 | Xét tốt nghiệp tại Đào tạo → SV đạt → trạng thái "Tốt nghiệp" đồng bộ sang TCHC-HSSV + KT-TC |

### 13.3. Sản phẩm bàn giao
1. Mã nguồn + hướng dẫn triển khai cPanel
2. Database migration + dữ liệu danh mục khởi tạo + tài liệu mô hình dữ liệu
3. Tài liệu hướng dẫn Admin tổng + hướng dẫn user theo module/nhóm menu
4. Bộ test case/UAT + biên bản kiểm thử + danh sách lỗi tồn
5. Tài liệu backup/restore, cron, SMTP, quy trình vận hành
6. TK admin ban đầu bàn giao bảo mật, yêu cầu đổi MK lần đầu

---

## 14. LỘ TRÌNH TRIỂN KHAI

> [!IMPORTANT]
> Triển khai theo hướng: **Core trước → Module nghiệp vụ → Tích hợp**. Không xây module độc lập rồi ghép!

| Giai đoạn | Thời lượng | Module/Nhóm | Kết quả chính |
|-----------|-----------|-------------|---------------|
| **GĐ 0 — Khảo sát** | 2-4 tuần | — | Chốt quy trình, biểu mẫu, dữ liệu hiện có, vai trò, phạm vi MVP |
| **GĐ 1 — Core** | 4-6 tuần | Core | Đăng nhập, RBAC, TK, danh mục, audit, tệp, import/export, dashboard |
| **GĐ 2 — TCHC-HSSV** | 8-12 tuần | TCHC-HSSV (3 nhóm) | Cơ cấu tổ chức, hồ sơ CB, hồ sơ SV, QĐ, yêu cầu, sổ CV, báo cáo |
| **GĐ 3 — Đào tạo** | 8-12 tuần | Đào tạo (2 nhóm) | CT, lớp, TKB, phân công, điểm, GPA, trạng thái, TN, sổ bằng, xác nhận |
| **GĐ 4 — KT-TC** | 6-10 tuần | KT-TC | Mức thu, công nợ, thu/chi, CT, biên lai, khóa kỳ, đối soát, báo cáo |
| **GĐ 5 — Tuyển sinh** | 3-5 tuần | Tuyển sinh | Xét tuyển, giấy báo, chuyển đổi thí sinh → SV |
| **GĐ 6 — Tích hợp & UAT** | 4-6 tuần | Tất cả | Luồng liên phòng, migrate dữ liệu, kiểm thử bảo mật/hiệu năng, đào tạo, go-live |

### 14.1. Thứ tự ưu tiên MVP
1. Core đăng nhập + phân quyền (theo module + nhóm menu)
2. Danh mục & hồ sơ dùng chung (phòng ban, CB, SV, khóa/lớp)
3. Chức năng **Must** của từng module
4. Luồng liên kết TCHC-HSSV ↔ Đào tạo ↔ KT-TC + báo cáo trọng yếu
5. Import dữ liệu ban đầu, UAT, đào tạo người dùng, go-live
6. Chức năng Should/Could triển khai sau vận hành ổn định

---

## 15. RỦI RO & GIẢ ĐỊNH

### 15.1. Rủi ro chính

| Rủi ro | Ảnh hưởng | Biện pháp |
|--------|-----------|-----------|
| Quy trình phòng ban chưa thống nhất | Thay đổi phạm vi, sửa nhiều lần | Workshop trước lập trình; ký duyệt flow + biểu mẫu |
| Dữ liệu cũ thiếu/trùng/sai | Import lỗi, báo cáo sai | Profiling, quy tắc làm sạch, migrate nhiều vòng |
| Phân quyền quá phức tạp (nhóm menu trong module) | Rò rỉ DL hoặc user không làm được việc | Ma trận quyền chức năng + phạm vi DL + nhóm menu, UAT theo vai trò |
| cPanel thiếu tài nguyên | Chậm, lỗi cron, giới hạn upload | Đo tải sớm; cân nhắc VPS/Cloud |
| Module TCHC-HSSV quá lớn (3 nhóm) | Phát triển lâu, phức tạp | Phát triển tuần tự theo nhóm: TCHC → HSSV → CV |
| Không có người sở hữu dữ liệu | Không biết phòng nào được sửa | Chốt source of truth + người duyệt |

### 15.2. Giả định
- Nhà trường có domain/subdomain + hosting cPanel (hoặc cấp mới)
- Các phòng ban cử đầu mối nghiệp vụ + tham gia UAT
- CSDL dùng chung triển khai trong 1 schema
- Giao diện tiếng Việt; chưa cần đa ngôn ngữ giai đoạn 1
- Quy chế, mẫu biểu do nhà trường cung cấp

### 15.3. Nội dung cần chốt khi khảo sát
1. Tên chính thức hệ thống + domain dự kiến
2. Danh sách vai trò thực tế, quyền từng vai trò, trường hợp 1 user nhiều phòng/nhóm menu
3. Phạm vi TCHC-HSSV giai đoạn 1: nhân sự, văn thư, lương, nghỉ phép, nội trú — nội dung nào vào?
4. Quy chế thu HP, miễn giảm, hoàn trả, khóa kỳ, mẫu phiếu/chứng từ
5. Quy chế đào tạo, niên chế/tín chỉ, thành phần điểm, khóa điểm, xét TN
6. Quy trình cấp bằng TN, sổ bằng, tra cứu văn bằng — trách nhiệm Phòng Đào tạo
7. Danh sách báo cáo bắt buộc + mẫu file đang dùng
8. Nguồn dữ liệu cũ, số lượng bản ghi, định dạng, yêu cầu lịch sử
9. Số user đồng thời, dung lượng file, SLA, thời gian lưu log/backup
10. Tích hợp: website, email trường, PM kế toán, HĐĐT, thanh toán, LMS
11. Quy tắc cấp số công văn đi hiện tại (format, reset hằng năm?)
12. Số lượng cơ sở (Campus) và quy tắc phân quyền theo cơ sở
13. Quy trình tuyển sinh hiện tại: bao nhiêu đợt/năm, tiêu chí xét tuyển

---

## 16. PHỤ LỤC

### Phụ lục A. Sơ đồ tổng quan Module & Nhóm menu

```mermaid
graph LR
    subgraph "HỆ THỐNG CMS"
        CORE["🔧 Core"]
        
        subgraph MOD_TCHC["📋 Module TCHC-HSSV"]
            A1["Nhóm A: Tổ chức HC<br/>13 yêu cầu"]
            A2["Nhóm B: Học sinh SV<br/>14 yêu cầu"]
            A3["Nhóm C: Công văn VT<br/>9 yêu cầu"]
        end
        
        subgraph MOD_DT["📚 Module Đào tạo"]
            B1["Nhóm A: Đào tạo chính<br/>18 yêu cầu"]
            B2["Nhóm B: Tốt nghiệp & VB<br/>8 yêu cầu"]
        end
        
        KTTC["💰 Module KT-TC<br/>22 yêu cầu"]
        TS["🎓 Module Tuyển sinh<br/>9 yêu cầu"]
    end
```

### Phụ lục B. Ma trận yêu cầu & ưu tiên (tổng hợp)

| Module | Nhóm menu | Số yêu cầu | Phạm vi |
|--------|-----------|-----------|---------|
| Core | — | 20 | Đăng nhập, RBAC, TK, audit, danh mục, import/export, thông báo |
| TCHC-HSSV | Tổ chức HC | 13 | Cơ cấu tổ chức, CB, HĐ, bằng cấp, lương cơ bản, báo cáo |
| TCHC-HSSV | Học sinh SV | 14 | Hồ sơ, QĐ, yêu cầu, rèn luyện, chính sách, trạng thái, báo cáo |
| TCHC-HSSV | Công văn VT | 9 | CV đi/đến, cấp số, phân loại, tìm kiếm, duyệt |
| Đào tạo | Đào tạo chính | 18 | CT, lớp, TKB, điểm, GPA, trạng thái, báo cáo |
| Đào tạo | Tốt nghiệp & VB | 8 | Xét TN, sổ bằng, tra cứu, cấp lại, xác nhận học vụ |
| KT-TC | — | 22 | Khoản thu, công nợ, giao dịch, biên lai, CT, khóa kỳ, phân quyền Campus |
| Tuyển sinh | — | 9 | Hồ sơ, xét tuyển, giấy báo, chuyển đổi SV |
| — | Tích hợp liên phòng | 12 | Luồng DL liên module, đồng bộ, sự kiện |
| — | Báo cáo chung | 6 | Tra cứu, import/export, báo cáo tổng hợp |
| — | Phi chức năng | 17 | Bảo mật, hiệu năng, backup, vận hành, mở rộng |

**Tổng: ~148 yêu cầu chức năng + phi chức năng trong 5 module (7 nhóm menu)**

### Phụ lục C. Quy ước ưu tiên MoSCoW

| Mức | Ý nghĩa |
|-----|---------|
| **Must** | Bắt buộc để nghiệm thu + vận hành |
| **Should** | Quan trọng, nên có; có thể lùi nếu phê duyệt |
| **Could** | Bổ sung, khi còn thời gian/ngân sách |
| **Won't** | Không trong phạm vi hiện tại, xem xét sau |

---

> [!NOTE]
> ## ✅ TẤT CẢ QUYẾT ĐỊNH ĐÃ ĐƯỢC CHỐT
>
> | # | Quyết định | Kết quả |
> |---|-----------|---------|
> | 1 | **Framework PHP** | ✅ **Laravel** |
> | 2 | **Hosting** | ✅ **VPS thuê bên ngoài** (có cPanel) |
> | 3 | **Quản lý lương/chấm công** (TCHC-09, TCHC-10, TCHC-11) | ⏳ Đưa vào **sau giai đoạn 1** |
> | 4 | **Nội trú SV** (HSSV-11) | ❌ **Không làm** — loại khỏi phạm vi |
> | 5 | **Tra cứu văn bằng công khai** (TN-05) | ❌ **Không làm** — loại khỏi phạm vi |
> | 6 | **API đồng bộ hóa đơn/App SV** (KTTC-20, KTTC-21) | ⏳ Đưa vào **giai đoạn sau** |
>
> 🚀 **Sẵn sàng bắt đầu phát triển!**


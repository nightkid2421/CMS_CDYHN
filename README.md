# CMS Quản trị nội bộ — Trường Cao đẳng Y Hà Nội

## Giai đoạn 1 — Module Core

### Cài đặt trên VPS

```bash
# 1. Clone repo
git clone <repo-url> cms-cdyhn
cd cms-cdyhn

# 2. Cài dependencies
composer install

# 3. Cấu hình
cp .env.example .env
php artisan key:generate
# Sửa .env: DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 4. Chạy migration + seed
php artisan migrate
php artisan db:seed --class=CoreSeeder

# 5. Link storage
php artisan storage:link

# 6. Set permissions
chmod -R 775 storage bootstrap/cache
```

### Tài khoản Admin mặc định
- Username: `admin`
- Mật khẩu: `CdYhn@2024!`
- ⚠️ Yêu cầu đổi mật khẩu lần đầu

### Cấu trúc Module

| Module | Code | Nhóm menu |
|--------|------|-----------|
| TCHC-HSSV | `TCHC_HSSV` | Tổ chức HC, Học sinh SV, Công văn VT |
| Đào tạo | `DAO_TAO` | Đào tạo chính, Tốt nghiệp & VB |
| KT-TC | `KT_TC` | — |
| Tuyển sinh | `TUYEN_SINH` | — |

### Tech Stack
- PHP 8.x + **Laravel 10**
- MySQL 8.x / MariaDB
- UI: Liquid Glass Design System (macOS-inspired)
- VPS + cPanel

### Tài liệu
- Xem file `docs/requirements.md` cho tài liệu yêu cầu đầy đủ

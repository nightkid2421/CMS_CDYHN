<!DOCTYPE html>
<html lang="vi" data-theme="{{ auth()->user()->settings['theme'] ?? 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CMS Quản trị nội bộ - Trường Cao đẳng Y Hà Nội">
    <title>@yield('title', 'Dashboard') — CMS CĐYHN</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body>
    <div class="app-layout">
        {{-- ============================================================ --}}
        {{-- SIDEBAR --}}
        {{-- ============================================================ --}}
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <img src="{{ asset('logo.png') }}" alt="Logo HMC">
                <div class="brand-text">
                    CMS CĐYHN
                    <div class="brand-sub">Cao đẳng Y Hà Nội</div>
                </div>
            </div>

            <nav class="sidebar-menu">
                {{-- Dashboard --}}
                <div class="menu-section">
                    <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-solid fa-chart-pie"></i></span>
                        <span>Dashboard</span>
                    </a>
                </div>

                {{-- Modules mà user có quyền truy cập --}}
                @php $userModules = auth()->user()->accessibleModules(); @endphp
                @foreach($userModules as $module)
                <div class="menu-section">
                    <div class="menu-section-title">{{ $module->name }}</div>
                    @php $groups = $module->groups; @endphp
                    @if($groups->isNotEmpty())
                        @foreach($groups as $group)
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasModuleGroupAccess($group->code))
                            @php
                                // Xác định URL thực cho nhóm menu đã phát triển
                                $groupUrl = 'javascript:void(0)';
                                $groupOnclick = "showComingSoon('{$group->name}')";
                                $isGroupActive = false;

                                if ($module->code === 'TCHC' || $module->code === 'TCHC_HSSV') {
                                    switch ($group->code) {
                                        case 'TCHC':
                                            $groupUrl = route('tchc-hssv.tchc.organizations.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/to-chuc*');
                                            break;
                                        case 'CONG_VAN':
                                            $groupUrl = route('tchc-hssv.congvan.incoming.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/cong-van*');
                                            break;
                                        case 'HSSV':
                                            $groupUrl = route('tchc-hssv.hssv.students.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv*');
                                            break;
                                    }
                                }

                                if ($module->code === 'HSSV') {
                                    switch ($group->code) {
                                        case 'HSSV':
                                        case 'HSSV_QLSV':
                                            $groupUrl = route('tchc-hssv.hssv.students.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv*') && !request()->is('tchc-hssv/hssv/khoa-hoc*') && !request()->is('tchc-hssv/hssv/lop-hoc*');
                                            break;
                                        case 'HSSV_HOCVU':
                                            $groupUrl = route('tchc-hssv.hssv.batches.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/khoa-hoc*') || request()->is('tchc-hssv/hssv/lop-hoc*');
                                            break;
                                    }
                                }

                                if ($module->code === 'DAO_TAO') {
                                    switch ($group->code) {
                                        case 'DAO_TAO_CHINH':
                                            $groupUrl = route('dao-tao.dt.programs.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('dao-tao/dao-tao*');
                                            break;
                                        case 'TOT_NGHIEP':
                                            $groupUrl = route('dao-tao.tn.batches.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('dao-tao/tot-nghiep*');
                                            break;
                                    }
                                }
                            @endphp
                            <a href="{{ $groupUrl }}" class="menu-item {{ $isGroupActive ? 'active' : '' }} {{ $groupOnclick ? 'menu-coming-soon' : '' }}" title="{{ $group->name }}" @if($groupOnclick) onclick="{{ $groupOnclick }}" @endif>
                                <span class="menu-icon">
                                    @switch($group->icon)
                                        @case('building') <i class="fa-solid fa-building"></i> @break
                                        @case('graduation-cap') <i class="fa-solid fa-graduation-cap"></i> @break
                                        @case('file-text') <i class="fa-solid fa-file-lines"></i> @break
                                        @case('book-open') <i class="fa-solid fa-book-open"></i> @break
                                        @case('award') <i class="fa-solid fa-award"></i> @break
                                        @case('clipboard-list') <i class="fa-solid fa-clipboard-list"></i> @break
                                        @default <i class="fa-solid fa-folder"></i>
                                    @endswitch
                                </span>
                                <span>{{ $group->name }}</span>
                            </a>
                            {{-- Sub-menu: HSSV Quản lý SV --}}
                            @if($module->code === 'HSSV' && $group->code === 'HSSV_QLSV' && $isGroupActive)
                            <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/sinh-vien*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-user-graduate"></i></span><span>Sinh viên</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.decisions.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/quyet-dinh*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-file-signature"></i></span><span>Quyết định</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.requests.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/yeu-cau*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-envelope-open-text"></i></span><span>Yêu cầu SV</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.conduct.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/ren-luyen*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-star"></i></span><span>Điểm rèn luyện</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.reports.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/bao-cao*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-chart-pie"></i></span><span>Báo cáo HSSV</span>
                            </a>
                            @endif
                            {{-- Sub-menu: HSSV Học vụ --}}
                            @if($module->code === 'HSSV' && $group->code === 'HSSV_HOCVU' && $isGroupActive)
                            <a href="{{ route('tchc-hssv.hssv.batches.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/khoa-hoc*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-calendar-days"></i></span><span>Khóa học</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.classes.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/lop-hoc*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-users-rectangle"></i></span><span>Lớp học</span>
                            </a>
                            @endif
                            {{-- Sub-menu: Khóa & Lớp cho nhóm HSSV (compat cũ) --}}
                            @if(($module->code === 'TCHC' || $module->code === 'TCHC_HSSV') && $group->code === 'HSSV' && $isGroupActive)
                            <a href="{{ route('tchc-hssv.hssv.batches.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/khoa-hoc*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-calendar-days"></i></span><span>Khóa học</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.classes.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/lop-hoc*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-users-rectangle"></i></span><span>Lớp học</span>
                            </a>
                            @endif
                            {{-- Sub-menu: Đánh giá & CSVC & Nhân viên cho nhóm TCHC --}}
                            @if(($module->code === 'TCHC' || $module->code === 'TCHC_HSSV') && $group->code === 'TCHC' && $isGroupActive)
                            <a href="{{ route('tchc-hssv.tchc.staff.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/to-chuc/can-bo*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-users"></i></span><span>Nhân viên</span>
                            </a>
                            <a href="{{ route('tchc-hssv.tchc.evaluations.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/to-chuc/danh-gia*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-clipboard-check"></i></span><span>Đánh giá CB</span>
                            </a>
                            <a href="{{ route('tchc-hssv.tchc.facilities.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/to-chuc/csvc*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-school"></i></span><span>Cơ sở vật chất</span>
                            </a>
                            @endif
                            {{-- Sub-menu: Đào tạo chính --}}
                            @if($module->code === 'DAO_TAO' && $group->code === 'DAO_TAO_CHINH' && $isGroupActive)
                            <a href="{{ route('dao-tao.dt.reports.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/bao-cao*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-chart-bar"></i></span><span>Báo cáo ĐT</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.programs.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/chuong-trinh*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-list-ol"></i></span><span>CTĐT</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.subjects.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/mon-hoc*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-book"></i></span><span>Môn học</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.semesters.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/hoc-ky*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-calendar"></i></span><span>Học kỳ</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.teaching.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/phan-cong-gd*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-chalkboard-user"></i></span><span>Phân công GD</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.grades.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/diem*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-marker"></i></span><span>Điểm</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.timetable.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/thoi-khoa-bieu*') || request()->is('dao-tao/dao-tao/tkb*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-calendar-week"></i></span><span>TKB</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.exams.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/lich-thi*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-file-pen"></i></span><span>Lịch thi</span>
                            </a>
                            @endif
                            {{-- Sub-menu: Tốt nghiệp --}}
                            @if($module->code === 'DAO_TAO' && $group->code === 'TOT_NGHIEP' && $isGroupActive)
                            <a href="{{ route('dao-tao.tn.batches.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/tot-nghiep/dot-xet*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-clipboard-check"></i></span><span>Đợt xét TN</span>
                            </a>
                            <a href="{{ route('dao-tao.tn.results.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/tot-nghiep/ket-qua*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-file-circle-check"></i></span><span>Kết quả TN</span>
                            </a>
                            <a href="{{ route('dao-tao.tn.diplomas.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/tot-nghiep/van-bang*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-certificate"></i></span><span>Văn bằng</span>
                            </a>
                            @endif
                            @endif
                        @endforeach
                    @else
                        <a href="javascript:void(0)" class="menu-item menu-coming-soon" onclick="showComingSoon('{{ $module->name }}')">
                            <span class="menu-icon">
                                @switch($module->icon)
                                    @case('dollar-sign') <i class="fa-solid fa-dollar-sign"></i> @break
                                    @case('user-plus') <i class="fa-solid fa-user-plus"></i> @break
                                    @case('users') <i class="fa-solid fa-users"></i> @break
                                    @case('book-open') <i class="fa-solid fa-book-open"></i> @break
                                    @default <i class="fa-solid fa-folder"></i>
                                @endswitch
                            </span>
                            <span>{{ $module->name }}</span>
                        </a>
                    @endif
                </div>
                @endforeach

                {{-- Admin Menu --}}
                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasAnyPermission(['users.view','roles.view','settings.view','audit_logs.view']))
                <div class="menu-section">
                    <div class="menu-section-title">Quản trị hệ thống</div>

                    @can('users.view')
                    <a href="{{ route('admin.users.index') }}" class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-solid fa-users-gear"></i></span>
                        <span>Tài khoản</span>
                    </a>
                    @endcan

                    @can('roles.view')
                    <a href="{{ route('admin.roles.index') }}" class="menu-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-solid fa-shield-halved"></i></span>
                        <span>Vai trò & Quyền</span>
                    </a>
                    @endcan

                    {{-- Danh mục dùng chung (CORE-07) --}}
                    <a href="{{ route('admin.catalogs.index') }}" class="menu-item {{ request()->routeIs('admin.catalogs.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-solid fa-list-check"></i></span>
                        <span>Danh mục</span>
                    </a>

                    @can('audit_logs.view')
                    <a href="{{ route('admin.audit-logs.index') }}" class="menu-item {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-solid fa-clock-rotate-left"></i></span>
                        <span>Nhật ký</span>
                    </a>
                    @endcan

                    @can('settings.view')
                    <a href="{{ route('admin.settings.index') }}" class="menu-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-solid fa-gear"></i></span>
                        <span>Cấu hình</span>
                    </a>
                    @endcan
                </div>
                @endif
            </nav>

            {{-- User info + Logout --}}
            <div class="sidebar-user">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="sidebar-user-avatar">{{ mb_substr(auth()->user()->full_name, 0, 1) }}</div>
                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name">{{ auth()->user()->full_name }}</div>
                        <div class="sidebar-user-role">{{ auth()->user()->roles->first()?->name ?? 'User' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
                    @csrf
                    <button type="submit" class="logout-sidebar">
                        <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile overlay --}}
        <div class="mobile-overlay" onclick="document.getElementById('sidebar').classList.remove('mobile-open')"></div>

        {{-- ============================================================ --}}
        {{-- MAIN CONTENT --}}
        {{-- ============================================================ --}}
        <div class="main-content">
            {{-- TOP BAR --}}
            <header class="topbar">
                <div class="topbar-left">
                    <button onclick="document.getElementById('sidebar').classList.toggle('mobile-open')" class="mobile-menu-btn" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-primary);">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h2 id="page-title" style="font-size:17px;font-weight:700;color:var(--text-primary);margin-bottom:2px;">@yield('page-title', 'Dashboard')</h2>
                        <div class="breadcrumb">@yield('breadcrumb')</div>
                    </div>
                </div>

                <div class="topbar-right">
                    {{-- Notification Bell --}}
                    <div class="notification-bell" id="notifBell" onclick="toggleNotifPanel()" style="position:relative;">
                        <i class="fa-regular fa-bell" style="font-size:18px;"></i>
                        <span class="badge" id="notifBadge" style="display:none;">0</span>

                        {{-- Notification Panel --}}
                        <div class="notification-panel" id="notifPanel">
                            <div class="notif-header">
                                <h3><i class="fa-solid fa-bell"></i> Thông báo</h3>
                                <span class="notif-mark-read" onclick="markAllRead()">Đọc tất cả</span>
                            </div>
                            <div class="notif-tabs">
                                <div class="notif-tab active" data-tab="all">Tất cả</div>
                                <div class="notif-tab" data-tab="action">⚡ Hành động</div>
                                <div class="notif-tab" data-tab="update">🔄 Cập nhật</div>
                            </div>
                            <div class="notif-list" id="notifList">
                                <div style="padding:40px;text-align:center;color:var(--text-muted);font-size:13px;">
                                    Không có thông báo mới
                                </div>
                            </div>
                            <div class="notif-footer">
                                <a href="{{ route('notifications.index') }}">Xem tất cả thông báo →</a>
                            </div>
                        </div>
                    </div>

                    {{-- Dark Mode Toggle --}}
                    <button class="theme-toggle" onclick="toggleTheme()" title="Chuyển đổi sáng/tối">
                        <span id="themeIcon"><i class="fa-regular fa-moon"></i></span>
                    </button>

                    {{-- User Dropdown --}}
                    <div class="user-dropdown">
                        <div class="user-dropdown-trigger" onclick="document.getElementById('userDropdown').classList.toggle('open')">
                            <div class="sidebar-user-avatar" style="width:34px;height:34px;font-size:13px;cursor:pointer;">
                                {{ mb_substr(auth()->user()->full_name, 0, 1) }}
                            </div>
                        </div>
                        <div id="userDropdown" class="user-dropdown-menu">
                            <div class="dropdown-header">
                                <div style="font-weight:600;font-size:14px;color:var(--text-primary);">{{ auth()->user()->full_name }}</div>
                                <div style="font-size:12px;color:var(--text-muted);">{{ auth()->user()->email ?? auth()->user()->username }}</div>
                            </div>
                            <a href="{{ route('password.change') }}" class="dropdown-item">
                                <i class="fa-solid fa-key"></i> Đổi mật khẩu
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item danger">
                                    <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- CONTENT AREA --}}
            <div class="content-area">
                {{-- Toast Messages --}}
                @if(session('success'))
                <div class="toast-container">
                    <div class="toast success" id="flashToast">
                        <span style="font-size:18px;">✅</span>
                        <div>
                            <div style="font-weight:600;font-size:14px;color:var(--text-primary);">Thành công</div>
                            <div style="font-size:13px;color:var(--text-secondary);">{{ session('success') }}</div>
                        </div>
                    </div>
                </div>
                @endif
                @if(session('error'))
                <div class="toast-container">
                    <div class="toast error" id="flashToast">
                        <span style="font-size:18px;">❌</span>
                        <div>
                            <div style="font-weight:600;font-size:14px;color:var(--text-primary);">Lỗi</div>
                            <div style="font-size:13px;color:var(--text-secondary);">{{ session('error') }}</div>
                        </div>
                    </div>
                </div>
                @endif
                @if(session('warning'))
                <div class="toast-container">
                    <div class="toast error" id="flashToast">
                        <span style="font-size:18px;">⚠️</span>
                        <div>
                            <div style="font-weight:600;font-size:14px;color:var(--text-primary);">Cảnh báo</div>
                            <div style="font-size:13px;color:var(--text-secondary);">{{ session('warning') }}</div>
                        </div>
                    </div>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- JAVASCRIPT --}}
    {{-- ============================================================ --}}
    <script>
        // ---- Notification Panel ----
        function toggleNotifPanel() {
            event.stopPropagation();
            const panel = document.getElementById('notifPanel');
            panel.classList.toggle('open');
            if (panel.classList.contains('open')) loadNotifications();
        }

        async function loadNotifications() {
            try {
                const res = await fetch('{{ route("notifications.api.recent") }}');
                const items = await res.json();
                const list = document.getElementById('notifList');

                if (items.length === 0) {
                    list.innerHTML = '<div style="padding:40px;text-align:center;color:var(--text-muted);font-size:13px;">Không có thông báo mới</div>';
                    return;
                }

                list.innerHTML = items.map(n => {
                    const iconMap = { action: '⚡', update: '🔄', warning: '⚠️', info: 'ℹ️' };
                    return `
                        <div class="notif-item ${n.read_at ? '' : 'unread'}" onclick="readNotif('${n.id}', '${n.link || '#'}')">
                            <div class="notif-icon">${iconMap[n.type] || 'ℹ️'}</div>
                            <div class="notif-content">
                                <div class="notif-title">${n.title}</div>
                                <div class="notif-body">${n.body}</div>
                                <div class="notif-time">🕐 ${n.created_at}</div>
                            </div>
                        </div>
                    `;
                }).join('');
            } catch (e) { console.error('Load notifications failed:', e); }
        }

        async function readNotif(id, link) {
            await fetch(`/thong-bao/api/${id}/read`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            });
            updateBadge();
            if (link && link !== '#') window.location.href = link;
        }

        async function markAllRead() {
            event.stopPropagation();
            await fetch('{{ route("notifications.api.read-all") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            });
            updateBadge();
            loadNotifications();
        }

        async function updateBadge() {
            try {
                const res = await fetch('{{ route("notifications.api.count") }}');
                const data = await res.json();
                const badge = document.getElementById('notifBadge');
                if (data.count > 0) {
                    badge.textContent = data.count > 99 ? '99+' : data.count;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            } catch (e) {}
        }

        updateBadge();
        setInterval(updateBadge, 30000);

        // ---- Dark Mode ----
        function toggleTheme() {
            const html = document.documentElement;
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            document.getElementById('themeIcon').innerHTML = next === 'dark'
                ? '<i class="fa-regular fa-sun"></i>'
                : '<i class="fa-regular fa-moon"></i>';
            localStorage.setItem('theme', next);
        }

        // Restore theme
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme) {
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.getElementById('themeIcon').innerHTML = savedTheme === 'dark'
                ? '<i class="fa-regular fa-sun"></i>'
                : '<i class="fa-regular fa-moon"></i>';
        }

        // ---- Toast auto-dismiss ----
        const toast = document.getElementById('flashToast');
        if (toast) setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.parentElement?.remove(), 500); }, 5000);

        // ---- Close panels on outside click ----
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#notifBell') && !e.target.closest('#notifPanel')) {
                document.getElementById('notifPanel')?.classList.remove('open');
            }
            if (!e.target.closest('.user-dropdown')) {
                document.getElementById('userDropdown')?.classList.remove('open');
            }
        });
        // ---- Coming Soon toast for modules under development ----
        function showComingSoon(name) {
            // Remove existing coming-soon toast if any
            document.querySelectorAll('.coming-soon-toast').forEach(el => el.remove());
            
            const toast = document.createElement('div');
            toast.className = 'coming-soon-toast';
            toast.innerHTML = `<i class="fa-solid fa-wrench"></i> <strong>${name}</strong> — Chức năng đang phát triển`;
            toast.style.cssText = `
                position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%);
                background: var(--sidebar-bg, #2c3e50); color: #fff; padding: 12px 24px;
                border-radius: 8px; font-size: 14px; z-index: 9999; box-shadow: 0 4px 20px rgba(0,0,0,0.3);
                display: flex; align-items: center; gap: 8px; animation: slideUp 0.3s ease;
            `;
            document.body.appendChild(toast);
            setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity 0.5s'; setTimeout(() => toast.remove(), 500); }, 3000);
        }
    </script>
    @stack('scripts')
</body>
</html>

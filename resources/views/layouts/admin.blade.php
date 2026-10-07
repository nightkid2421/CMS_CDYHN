<!DOCTYPE html>
<html lang="vi" data-theme="{{ auth()->user()->settings['theme'] ?? 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CMS Quản trị nội bộ - Trường Cao đẳng Y Hà Nội">
    <title>@yield('title', 'Dashboard') — CMS CĐYHN</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}">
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

                                // === MODULE TCHC (Hành chính) ===
                                if ($module->code === 'TCHC') {
                                    switch ($group->code) {
                                        case 'CONG_VAN':
                                            $groupUrl = route('tchc-hssv.congvan.incoming.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/cong-van*');
                                            break;
                                        case 'CO_CAU':
                                            $groupUrl = route('tchc-hssv.tchc.organizations.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/to-chuc/co-cau*');
                                            break;
                                        case 'CAN_BO':
                                            $groupUrl = route('tchc-hssv.tchc.staff.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/to-chuc/can-bo*') || request()->is('tchc-hssv/to-chuc/qua-trinh*');
                                            break;
                                        case 'HOP_DONG':
                                            $groupUrl = route('tchc-hssv.tchc.contracts.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/to-chuc/hop-dong*');
                                            break;
                                        case 'BAO_CAO_TCHC':
                                        case 'BAO_CAO':
                                            $groupUrl = route('tchc-hssv.tchc.reports.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/to-chuc/bao-cao*');
                                            break;
                                        case 'DANH_GIA':
                                            $groupUrl = route('tchc-hssv.tchc.evaluations.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/to-chuc/danh-gia*');
                                            break;
                                        case 'CSVC':
                                            $groupUrl = route('tchc-hssv.tchc.facilities.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/to-chuc/csvc*');
                                            break;
                                    }
                                }

                                // === MODULE TCHC_HSSV (legacy combined module) ===
                                if ($module->code === 'TCHC_HSSV') {
                                    switch ($group->code) {
                                        case 'TCHC':
                                            $groupUrl = route('tchc-hssv.tchc.organizations.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/to-chuc*');
                                            break;
                                        case 'HSSV':
                                        case 'HSSV_QLSV':
                                            $groupUrl = route('tchc-hssv.hssv.dashboard');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv*');
                                            break;
                                        case 'CONG_VAN':
                                            $groupUrl = route('tchc-hssv.congvan.incoming.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/cong-van*');
                                            break;
                                    }
                                }

                                // === MODULE HSSV (Học sinh - Sinh viên) ===
                                if ($module->code === 'HSSV') {
                                    switch ($group->code) {
                                        case 'HSSV_QLSV':
                                        case 'SINH_VIEN':
                                        case 'DASHBOARD':
                                        case 'TONG_QUAN':
                                            $groupUrl = route('tchc-hssv.hssv.students.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/sinh-vien*') || request()->is('tchc-hssv/hssv/dashboard*') || request()->is('tchc-hssv/hssv/khoa-hoc*') || request()->is('tchc-hssv/hssv/lop-hoc*');
                                            break;
                                        case 'HSSV_HOCVU':
                                        case 'HOC_VU':
                                            $groupUrl = route('tchc-hssv.hssv.conduct.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/ren-luyen*') || request()->is('tchc-hssv/hssv/khen-thuong*') || request()->is('tchc-hssv/hssv/ky-luat*') || request()->is('tchc-hssv/hssv/quyet-dinh*') || request()->is('tchc-hssv/hssv/yeu-cau*') || request()->is('tchc-hssv/hssv/chinh-sach*');
                                            break;
                                        case 'LOP_HOC':
                                            $groupUrl = route('tchc-hssv.hssv.classes.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/lop-hoc*');
                                            break;
                                        case 'KHOA_HOC':
                                            $groupUrl = route('tchc-hssv.hssv.batches.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/khoa-hoc*');
                                            break;
                                        case 'REN_LUYEN':
                                            $groupUrl = route('tchc-hssv.hssv.conduct.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/ren-luyen*');
                                            break;
                                        case 'KHEN_THUONG':
                                            $groupUrl = route('tchc-hssv.hssv.rewards.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/khen-thuong*');
                                            break;
                                        case 'KY_LUAT':
                                            $groupUrl = route('tchc-hssv.hssv.discipline.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/ky-luat*');
                                            break;
                                        case 'QUYET_DINH':
                                            $groupUrl = route('tchc-hssv.hssv.decisions.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/quyet-dinh*');
                                            break;
                                        case 'YEU_CAU':
                                            $groupUrl = route('tchc-hssv.hssv.requests.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/yeu-cau*');
                                            break;
                                        case 'CHINH_SACH':
                                            $groupUrl = route('tchc-hssv.hssv.policy.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/chinh-sach*');
                                            break;
                                        case 'BAO_CAO_HSSV':
                                        case 'BAO_CAO':
                                            $groupUrl = route('tchc-hssv.hssv.reports.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tchc-hssv/hssv/bao-cao*');
                                            break;
                                    }
                                }

                                // === MODULE DAO_TAO ===
                                if ($module->code === 'DAO_TAO') {
                                    switch ($group->code) {
                                        case 'DAO_TAO_CHINH':
                                            $groupUrl = route('dao-tao.dt.programs.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('dao-tao/dao-tao*') && !request()->is('dao-tao/dao-tao/hoc-lai-thi-lai*');
                                            break;
                                        case 'HOC_LAI_THI_LAI':
                                            $groupUrl = route('dao-tao.retakes.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('dao-tao/hoc-lai-thi-lai*');
                                            break;
                                        case 'TOT_NGHIEP':
                                            $groupUrl = route('dao-tao.tn.batches.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('dao-tao/tot-nghiep*');
                                            break;
                                    }
                                }

                                // === MODULE TUYEN_SINH ===
                                if ($module->code === 'TUYEN_SINH') {
                                    switch ($group->code) {
                                        case 'DU_TUYEN':
                                            $groupUrl = route('tuyen-sinh.candidates.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tuyen-sinh/candidates*');
                                            break;
                                        case 'LE_PHI':
                                            $groupUrl = route('tuyen-sinh.application-fees.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tuyen-sinh/application-fees*');
                                            break;
                                        case 'HO_SO':
                                            $groupUrl = route('tuyen-sinh.profiles.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tuyen-sinh/admission-profiles*');
                                            break;
                                        case 'GIAY_BAO':
                                            $groupUrl = route('tuyen-sinh.notices.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tuyen-sinh/admission-notices*');
                                            break;
                                        case 'BAO_CAO':
                                            $groupUrl = route('tuyen-sinh.reports.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('tuyen-sinh/reports*');
                                            break;
                                    }
                                }

                                // === MODULE KT_TC (Kế toán - Tài chính) ===
                                if ($module->code === 'KT_TC') {
                                    switch ($group->code) {
                                        case 'THU_NHAP_HOC':
                                            $groupUrl = route('ke-toan.enrollment-fees.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/nhap-hoc*');
                                            break;
                                        case 'THU_SINH_VIEN':
                                            $groupUrl = route('ke-toan.semester-fees.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/hoc-phi-ky*');
                                            break;
                                        case 'THU_HOC_LAI_THI_LAI':
                                            $groupUrl = route('ke-toan.retake-fees.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/hoc-lai-thi-lai*');
                                            break;
                                        case 'CONG_NO':
                                            $groupUrl = route('ke-toan.debts.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/cong-no*');
                                            break;
                                        case 'PHIEU_THU':
                                            $groupUrl = route('ke-toan.receipts.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/phieu-thu*');
                                            break;
                                        case 'BIEU_PHI':
                                            $groupUrl = route('ke-toan.catalogs.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/bieu-phi*');
                                            break;
                                        case 'NHAC_NO':
                                            $groupUrl = route('ke-toan.notifications.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/nhac-no*');
                                            break;
                                        case 'THU_DICH_VU':
                                            $groupUrl = route('ke-toan.service-fees.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/thu-dich-vu*');
                                            break;
                                        case 'DOI_SOAT_NGAN_HANG':
                                            $groupUrl = route('ke-toan.reconciliation.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/doi-soat-ngan-hang*');
                                            break;
                                        case 'IMPORT_KHOA_CU':
                                            $groupUrl = route('ke-toan.historical-import.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/import-khoa-cu*');
                                            break;
                                        case 'KY_KE_TOAN':
                                            $groupUrl = route('ke-toan.periods.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/ky-ke-toan*');
                                            break;
                                        case 'BAO_CAO_TAI_CHINH':
                                            $groupUrl = route('ke-toan.reports.index');
                                            $groupOnclick = '';
                                            $isGroupActive = request()->is('ke-toan/bao-cao*');
                                            break;
                                    }
                                }
                            @endphp
                            <a href="{{ $groupUrl }}" class="menu-item {{ $isGroupActive ? 'active' : '' }} {{ $groupOnclick ? 'menu-coming-soon' : '' }}" title="{{ $group->name }}" @if($groupOnclick) onclick="{{ $groupOnclick }}" @endif>
                                <span class="menu-icon">
                                    @php
                                        $cleanIcon = preg_replace('/^(fa[srbld]?\s+fa-|fa-)/', '', trim($group->icon ?? ''));
                                        $iconClass = match($cleanIcon) {
                                            'sitemap' => 'fa-sitemap',
                                            'users' => 'fa-users',
                                            'user-tie' => 'fa-user-tie',
                                            'file-signature' => 'fa-file-signature',
                                            'clipboard-check' => 'fa-clipboard-check',
                                            'clipboard-list' => 'fa-clipboard-list',
                                            'building' => 'fa-building',
                                            'graduation-cap', 'user-graduate' => 'fa-graduation-cap',
                                            'file-text', 'file-lines' => 'fa-file-lines',
                                            'book-open' => 'fa-book-open',
                                            'award' => 'fa-award',
                                            'list-check' => 'fa-list-check',
                                            'folder-open' => 'fa-folder-open',
                                            'certificate' => 'fa-certificate',
                                            'chart-pie', 'chart-line', 'chart-bar' => 'fa-chart-pie',
                                            'cash-register' => 'fa-cash-register',
                                            'users-rectangle' => 'fa-users-rectangle',
                                            'file-invoice-dollar' => 'fa-file-invoice-dollar',
                                            'receipt' => 'fa-receipt',
                                            'bell' => 'fa-bell',
                                            'chalkboard-user' => 'fa-chalkboard-user',
                                            'star' => 'fa-star',
                                            'gavel' => 'fa-gavel',
                                            'file-contract' => 'fa-file-contract',
                                            'envelope-open-text', 'envelope' => 'fa-envelope-open-text',
                                            'hand-holding-heart' => 'fa-hand-holding-heart',
                                            'wrench', 'cog', 'cogs' => 'fa-wrench',
                                            default => $cleanIcon ? "fa-{$cleanIcon}" : 'fa-folder'
                                        };
                                    @endphp
                                    <i class="fa-solid {{ $iconClass }}"></i>
                                </span>
                                <span>{{ $group->name }}</span>
                            </a>
                            {{-- Sub-menu cho nhóm HSSV --}}
                            @if(($module->code === 'TCHC_HSSV' || $module->code === 'HSSV') && in_array($group->code, ['HSSV', 'HSSV_QLSV', 'SINH_VIEN', 'DASHBOARD']) && $isGroupActive)
                            <a href="{{ route('tchc-hssv.hssv.dashboard') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/dashboard*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-chart-pie"></i></span><span>Tổng quan HSSV</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.students.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/sinh-vien*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-user-graduate"></i></span><span>Hồ sơ Sinh viên</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.batches.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/khoa-hoc*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-calendar-days"></i></span><span>Khóa học</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.classes.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/lop-hoc*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-users-rectangle"></i></span><span>Lớp học</span>
                            </a>
                            @endif
                            {{-- Sub-menu cho nhóm Học vụ --}}
                            @if(($module->code === 'HSSV') && in_array($group->code, ['HSSV_HOCVU', 'HOC_VU']) && $isGroupActive)
                            <a href="{{ route('tchc-hssv.hssv.conduct.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/ren-luyen*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-star"></i></span><span>Điểm rèn luyện</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.rewards.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/khen-thuong*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-award"></i></span><span>Khen thưởng</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.discipline.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/ky-luat*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-gavel"></i></span><span>Kỷ luật SV</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.decisions.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/quyet-dinh*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-file-contract"></i></span><span>Quyết định SV</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.requests.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/yeu-cau*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-envelope-open-text"></i></span><span>Đơn / Yêu cầu</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.policy.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/chinh-sach*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-hand-holding-heart"></i></span><span>Chính sách SV</span>
                            </a>
                            <a href="{{ route('tchc-hssv.hssv.reports.index') }}" class="menu-item menu-sub {{ request()->is('tchc-hssv/hssv/bao-cao*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-chart-line"></i></span><span>Báo cáo HSSV</span>
                            </a>
                            @endif
                            {{-- Sub-menu: Đào tạo chính --}}
                            @if($module->code === 'DAO_TAO' && $group->code === 'DAO_TAO_CHINH' && $isGroupActive)
                            <a href="{{ route('dao-tao.dt.programs.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/chuong-trinh*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-list-ol"></i></span><span>CTĐT</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.subjects.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/mon-hoc*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-book"></i></span><span>Môn học</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.semesters.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/hoc-ky*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-calendar"></i></span><span>Học kỳ</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.class-subjects.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/phan-cong*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-chalkboard-user"></i></span><span>Phân công GD</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.grades.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/diem*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-marker"></i></span><span>Điểm</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.reports.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/bao-cao*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
                                <span class="menu-icon"><i class="fa-solid fa-chart-bar"></i></span><span>Báo cáo ĐT</span>
                            </a>
                            <a href="{{ route('dao-tao.dt.timetable.index') }}" class="menu-item menu-sub {{ request()->is('dao-tao/dao-tao/thoi-khoa-bieu*') ? 'active' : '' }}" style="padding-left:40px;font-size:13px;">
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
                        {{-- Module không có groups → link trực tiếp đến trang chính của module --}}
                        @php
                            $moduleUrl = 'javascript:void(0)';
                            $moduleOnclick = "showComingSoon('{$module->name}')";
                            $isModuleActive = false;

                            switch ($module->code) {
                                case 'KT_TC':
                                    $moduleUrl = route('ke-toan.index');
                                    $moduleOnclick = '';
                                    $isModuleActive = request()->is('ke-toan*');
                                    break;
                                case 'TUYEN_SINH':
                                    $moduleUrl = route('tuyen-sinh.index');
                                    $moduleOnclick = '';
                                    $isModuleActive = request()->is('tuyen-sinh*');
                                    break;
                            }
                        @endphp
                        <a href="{{ $moduleUrl }}" class="menu-item {{ $isModuleActive ? 'active' : '' }} {{ $moduleOnclick ? 'menu-coming-soon' : '' }}" @if($moduleOnclick) onclick="{{ $moduleOnclick }}" @endif>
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

                    @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('google-drive.status') }}" class="menu-item {{ request()->routeIs('google-drive.*') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-brands fa-google-drive"></i></span>
                        <span>Google Drive</span>
                    </a>
                    @endif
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

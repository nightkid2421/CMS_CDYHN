<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\ModuleGroup;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CoreSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. TẠO MODULES & GROUPS
        // ============================================================
        $modules = [
            [
                'code' => 'TCHC',
                'name' => 'Hành chính',
                'description' => 'Tổ chức Hành chính - Công văn Văn thư',
                'icon' => 'building',
                'color' => '#5856D6',
                'route_prefix' => 'tchc-hssv',
                'sort_order' => 1,
                'groups' => [
                    ['code' => 'TCHC', 'name' => 'Tổ chức Hành chính', 'icon' => 'building', 'sort_order' => 1],
                    ['code' => 'CONG_VAN', 'name' => 'Công văn - Văn thư', 'icon' => 'file-text', 'sort_order' => 2],
                ],
            ],
            [
                'code' => 'HSSV',
                'name' => 'Học sinh - Sinh viên',
                'description' => 'Quản lý Học sinh Sinh viên',
                'icon' => 'graduation-cap',
                'color' => '#AF52DE',
                'route_prefix' => 'tchc-hssv/hssv/sinh-vien',
                'sort_order' => 2,
                'groups' => [
                    ['code' => 'HSSV_QLSV', 'name' => 'Quản lý Sinh viên', 'icon' => 'graduation-cap', 'sort_order' => 1],
                    ['code' => 'HSSV_HOCVU', 'name' => 'Học vụ', 'icon' => 'clipboard-list', 'sort_order' => 2],
                ],
            ],
            [
                'code' => 'DAO_TAO',
                'name' => 'Đào tạo',
                'description' => 'Đào tạo - Tốt nghiệp & Văn bằng',
                'icon' => 'book-open',
                'color' => '#007AFF',
                'route_prefix' => 'dao-tao',
                'sort_order' => 3,
                'groups' => [
                    ['code' => 'DAO_TAO_CHINH', 'name' => 'Đào tạo', 'icon' => 'book-open', 'sort_order' => 1],
                    ['code' => 'TOT_NGHIEP', 'name' => 'Tốt nghiệp & Văn bằng', 'icon' => 'award', 'sort_order' => 2],
                ],
            ],
            [
                'code' => 'KT_TC',
                'name' => 'Kế toán - Tài chính',
                'description' => 'Kế toán - Tài chính',
                'icon' => 'dollar-sign',
                'color' => '#34C759',
                'route_prefix' => 'kt-tc',
                'sort_order' => 4,
                'groups' => [],
            ],
            [
                'code' => 'TUYEN_SINH',
                'name' => 'Tuyển sinh',
                'description' => 'Quản lý tuyển sinh',
                'icon' => 'user-plus',
                'color' => '#FF9500',
                'route_prefix' => 'tuyen-sinh',
                'sort_order' => 5,
                'groups' => [],
            ],
        ];

        foreach ($modules as $moduleData) {
            $groups = $moduleData['groups'];
            unset($moduleData['groups']);
            $module = Module::updateOrCreate(
                ['code' => $moduleData['code']],
                $moduleData
            );

            foreach ($groups as $group) {
                $module->groups()->updateOrCreate(
                    ['code' => $group['code']],
                    $group
                );
            }
        }

        // ============================================================
        // 2. TẠO ROLES (Spatie)
        // ============================================================
        $roles = [
            ['name' => 'super_admin', 'guard_name' => 'web'],
            ['name' => 'admin_tchc_hssv', 'guard_name' => 'web'],
            ['name' => 'admin_dao_tao', 'guard_name' => 'web'],
            ['name' => 'admin_kt_tc', 'guard_name' => 'web'],
            ['name' => 'admin_tuyen_sinh', 'guard_name' => 'web'],
            ['name' => 'truong_phong', 'guard_name' => 'web'],
            ['name' => 'pho_phong', 'guard_name' => 'web'],
            ['name' => 'chuyen_vien', 'guard_name' => 'web'],
            ['name' => 'giang_vien', 'guard_name' => 'web'],
            ['name' => 'chi_xem', 'guard_name' => 'web'],
            ['name' => 'kiem_tra', 'guard_name' => 'web'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name'], 'guard_name' => $role['guard_name']]);
        }

        // ============================================================
        // 3. TẠO PERMISSIONS CƠ BẢN
        // ============================================================
        $permissionGroups = [
            'users' => ['view', 'create', 'edit', 'delete', 'lock', 'reset_password', 'assign_modules'],
            'roles' => ['view', 'create', 'edit', 'delete', 'assign'],
            'settings' => ['view', 'edit'],
            'audit_logs' => ['view', 'export'],
            'catalogs' => ['view', 'create', 'edit', 'delete'],
            'menus' => ['view', 'manage'],
            'notifications' => ['view', 'manage_routing', 'manage_templates'],
            'academic_years' => ['view', 'create', 'edit', 'set_current'],
            'campuses' => ['view', 'create', 'edit'],
            'import' => ['execute'],
            'export' => ['execute'],
            'reports' => ['view_all'],
        ];

        foreach ($permissionGroups as $group => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$group}.{$action}",
                    'guard_name' => 'web',
                ]);
            }
        }

        // Gán toàn quyền cho super_admin
        $superAdmin = Role::findByName('super_admin');
        $superAdmin->givePermissionTo(Permission::all());

        // ============================================================
        // 4. TẠO TÀI KHOẢN ADMIN TỔNG
        // ============================================================
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@cdyhn.edu.vn',
                'password' => Hash::make('CdYhn@2024!'),
                'full_name' => 'Quản trị viên hệ thống',
                'status' => 'active',
                'must_change_password' => true,
            ]
        );
        if (!$admin->hasRole('super_admin')) {
            $admin->assignRole('super_admin');
        }

        // Gán tất cả module cho admin
        $allModules = Module::all();
        foreach ($allModules as $module) {
            if (!$admin->modules()->where('module_id', $module->id)->exists()) {
                $admin->modules()->attach($module->id, ['granted_by' => $admin->id]);
            }
        }

        // ============================================================
        // 5. CẤU HÌNH HỆ THỐNG MẶC ĐỊNH
        // ============================================================
        $settings = [
            ['group' => 'general', 'key' => 'school_name', 'value' => 'Trường Cao đẳng Y Hà Nội', 'type' => 'string', 'label' => 'Tên trường', 'is_public' => true],
            ['group' => 'general', 'key' => 'school_code', 'value' => 'CDYHN', 'type' => 'string', 'label' => 'Mã trường', 'is_public' => true],
            ['group' => 'general', 'key' => 'school_address', 'value' => '', 'type' => 'string', 'label' => 'Địa chỉ', 'is_public' => true],
            ['group' => 'general', 'key' => 'school_phone', 'value' => '', 'type' => 'string', 'label' => 'Điện thoại', 'is_public' => true],
            ['group' => 'general', 'key' => 'school_email', 'value' => '', 'type' => 'string', 'label' => 'Email', 'is_public' => true],
            ['group' => 'general', 'key' => 'school_logo', 'value' => '', 'type' => 'string', 'label' => 'Logo', 'is_public' => true],
            ['group' => 'security', 'key' => 'max_login_attempts', 'value' => '5', 'type' => 'integer', 'label' => 'Số lần đăng nhập sai tối đa', 'is_public' => false],
            ['group' => 'security', 'key' => 'lockout_duration_minutes', 'value' => '30', 'type' => 'integer', 'label' => 'Thời gian khóa tạm (phút)', 'is_public' => false],
            ['group' => 'security', 'key' => 'session_timeout_minutes', 'value' => '120', 'type' => 'integer', 'label' => 'Timeout phiên (phút)', 'is_public' => false],
            ['group' => 'format', 'key' => 'student_code_format', 'value' => 'SV{YEAR}{SEQ:4}', 'type' => 'string', 'label' => 'Định dạng mã sinh viên', 'is_public' => false],
            ['group' => 'format', 'key' => 'staff_code_format', 'value' => 'CB{SEQ:4}', 'type' => 'string', 'label' => 'Định dạng mã cán bộ', 'is_public' => false],
            ['group' => 'format', 'key' => 'document_outgoing_format', 'value' => '{SEQ}/LĐXH-CVĐI-{YEAR}', 'type' => 'string', 'label' => 'Định dạng số CV đi', 'is_public' => false],
        ];
        foreach ($settings as $s) {
            DB::table('system_settings')->updateOrInsert(
                ['key' => $s['key']],
                array_merge($s, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // ============================================================
        // 6. NOTIFICATION TEMPLATES MẪU
        // ============================================================
        $templates = [
            ['event_type' => 'student_suspend_request', 'title_template' => 'SV {student_name} nộp đơn bảo lưu', 'body_template' => 'Sinh viên {student_name} ({student_code}) lớp {class_name} nộp đơn bảo lưu. Cần kiểm tra điều kiện học vụ.', 'notification_type' => 'action', 'channels' => '["in_app","email"]', 'deadline_hours' => 48, 'escalation_enabled' => true, 'groupable' => false, 'is_active' => true],
            ['event_type' => 'payment_received', 'title_template' => 'Ghi nhận thanh toán HP', 'body_template' => 'KT-TC đã ghi nhận thanh toán {amount}đ cho SV {student_name} ({student_code}) - Lớp {class_name}. Số dư công nợ: {balance}đ.', 'notification_type' => 'update', 'channels' => '["in_app"]', 'deadline_hours' => null, 'escalation_enabled' => false, 'groupable' => true, 'is_active' => true],
            ['event_type' => 'grade_deadline_warning', 'title_template' => 'Còn {days} ngày để nhập điểm', 'body_template' => 'Lớp {class_name} - Môn {course_name}: còn {days} ngày để nhập điểm. Sau thời hạn hệ thống tự khóa điểm.', 'notification_type' => 'warning', 'channels' => '["in_app","email"]', 'deadline_hours' => null, 'escalation_enabled' => false, 'groupable' => false, 'is_active' => true],
            ['event_type' => 'debt_overdue', 'title_template' => 'Cảnh báo SV nợ HP quá hạn', 'body_template' => '{count} SV nợ học phí quá hạn {period}. Danh sách chi tiết xem tại module KT-TC.', 'notification_type' => 'warning', 'channels' => '["in_app","email"]', 'deadline_hours' => null, 'escalation_enabled' => false, 'groupable' => true, 'is_active' => true],
            ['event_type' => 'admission_handover', 'title_template' => 'Bàn giao danh sách nhập học đợt {batch}', 'body_template' => 'Phòng Tuyển sinh bàn giao {count} thí sinh xác nhận nhập học đợt {batch}. Vui lòng tiếp nhận và hoàn thiện hồ sơ.', 'notification_type' => 'action', 'channels' => '["in_app","email"]', 'deadline_hours' => 72, 'escalation_enabled' => true, 'groupable' => false, 'is_active' => true],
        ];
        foreach ($templates as $t) {
            DB::table('notification_templates')->updateOrInsert(
                ['event_type' => $t['event_type']],
                array_merge($t, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $this->command->info('✅ Core seeder hoàn thành!');
        $this->command->info('   TK Admin: admin / CdYhn@2024!');
        $this->command->info('   ⚠️  Yêu cầu đổi mật khẩu lần đầu đăng nhập');
    }
}

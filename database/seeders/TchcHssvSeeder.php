<?php

namespace Database\Seeders;

use App\Models\Catalog;
use App\Models\Organization;
use App\Models\Position;
use App\Models\Staff;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class TchcHssvSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. PERMISSIONS — Quyền cho module TCHC-HSSV
        // ============================================================
        $permissions = [
            // Nhóm A: Tổ chức HC
            'tchc.organizations.view', 'tchc.organizations.create', 'tchc.organizations.edit', 'tchc.organizations.delete',
            'tchc.staff.view', 'tchc.staff.create', 'tchc.staff.edit', 'tchc.staff.delete',
            'tchc.contracts.view', 'tchc.contracts.create', 'tchc.contracts.edit',
            'tchc.assignments.view', 'tchc.assignments.create',
            'tchc.documents.view', 'tchc.documents.create', 'tchc.documents.edit',
            'tchc.reports.view', 'tchc.reports.export',

            // Nhóm B: Học sinh SV
            'hssv.students.view', 'hssv.students.create', 'hssv.students.edit', 'hssv.students.delete',
            'hssv.documents.view', 'hssv.documents.create', 'hssv.documents.edit',
            'hssv.decisions.view', 'hssv.decisions.create', 'hssv.decisions.approve',
            'hssv.requests.view', 'hssv.requests.create', 'hssv.requests.process',
            'hssv.conduct.view', 'hssv.conduct.create', 'hssv.conduct.edit',
            'hssv.policy.view', 'hssv.policy.assign',
            'hssv.reports.view', 'hssv.reports.export',

            // Nhóm C: Công văn VT
            'congvan.incoming.view', 'congvan.incoming.create', 'congvan.incoming.edit', 'congvan.incoming.assign',
            'congvan.outgoing.view', 'congvan.outgoing.create', 'congvan.outgoing.edit', 'congvan.outgoing.approve',
            'congvan.reports.view', 'congvan.reports.export',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ============================================================
        // 2. DANH MỤC MẪU — Catalog seed data
        // ============================================================
        $catalogs = [
            ['type' => 'ethnicity', 'items' => [
                ['code' => 'KINH', 'name' => 'Kinh'],
                ['code' => 'TAY', 'name' => 'Tày'],
                ['code' => 'THAI', 'name' => 'Thái'],
                ['code' => 'MUONG', 'name' => 'Mường'],
                ['code' => 'HMONG', 'name' => 'H\'Mông'],
                ['code' => 'DAO', 'name' => 'Dao'],
                ['code' => 'NUNG', 'name' => 'Nùng'],
                ['code' => 'HOA', 'name' => 'Hoa'],
                ['code' => 'KHAC', 'name' => 'Khác'],
            ]],
            ['type' => 'religion', 'items' => [
                ['code' => 'KHONG', 'name' => 'Không'],
                ['code' => 'PHAT_GIAO', 'name' => 'Phật giáo'],
                ['code' => 'CONG_GIAO', 'name' => 'Công giáo'],
                ['code' => 'TIN_LANH', 'name' => 'Tin Lành'],
                ['code' => 'CAO_DAI', 'name' => 'Cao Đài'],
                ['code' => 'HOA_HAO', 'name' => 'Hòa Hảo'],
                ['code' => 'KHAC', 'name' => 'Khác'],
            ]],
            ['type' => 'education_level', 'items' => [
                ['code' => 'TSKH', 'name' => 'Tiến sĩ Khoa học', 'sort_order' => 1],
                ['code' => 'TS', 'name' => 'Tiến sĩ', 'sort_order' => 2],
                ['code' => 'THS', 'name' => 'Thạc sĩ', 'sort_order' => 3],
                ['code' => 'BSCK2', 'name' => 'Bác sĩ CK2', 'sort_order' => 4],
                ['code' => 'BSCK1', 'name' => 'Bác sĩ CK1', 'sort_order' => 5],
                ['code' => 'BS', 'name' => 'Bác sĩ', 'sort_order' => 6],
                ['code' => 'CN', 'name' => 'Cử nhân / Kỹ sư', 'sort_order' => 7],
                ['code' => 'CD', 'name' => 'Cao đẳng', 'sort_order' => 8],
                ['code' => 'TC', 'name' => 'Trung cấp', 'sort_order' => 9],
            ]],
            ['type' => 'document_type', 'items' => [
                ['code' => 'CCCD', 'name' => 'Căn cước công dân'],
                ['code' => 'SO_HO_KHAU', 'name' => 'Sổ hộ khẩu (bản sao)'],
                ['code' => 'BANG_TN_THPT', 'name' => 'Bằng tốt nghiệp THPT'],
                ['code' => 'HOC_BA', 'name' => 'Học bạ THPT'],
                ['code' => 'GIAY_KS', 'name' => 'Giấy khai sinh (bản sao)'],
                ['code' => 'ANH_3X4', 'name' => 'Ảnh 3x4 (6 tấm)'],
                ['code' => 'GIAY_SK', 'name' => 'Giấy khám sức khỏe'],
                ['code' => 'DON_NHAP_HOC', 'name' => 'Đơn nhập học'],
                ['code' => 'GIAY_BAO_TRUNG', 'name' => 'Giấy báo trúng tuyển'],
            ]],
            ['type' => 'decision_type', 'items' => [
                ['code' => 'BAO_LUU', 'name' => 'Bảo lưu kết quả'],
                ['code' => 'THOI_HOC', 'name' => 'Buộc thôi học'],
                ['code' => 'DINH_CHI', 'name' => 'Đình chỉ học tập'],
                ['code' => 'CHUYEN_LOP', 'name' => 'Chuyển lớp'],
                ['code' => 'KHEN_THUONG', 'name' => 'Khen thưởng'],
                ['code' => 'KY_LUAT', 'name' => 'Kỷ luật'],
                ['code' => 'XAC_NHAN', 'name' => 'Xác nhận sinh viên'],
            ]],
            ['type' => 'policy_object', 'items' => [
                ['code' => 'CON_TBLS', 'name' => 'Con thương binh, liệt sĩ', 'metadata' => ['exemption_rate' => 100]],
                ['code' => 'HO_NGHEO', 'name' => 'Hộ nghèo', 'metadata' => ['exemption_rate' => 70]],
                ['code' => 'HO_CAN_NGHEO', 'name' => 'Hộ cận nghèo', 'metadata' => ['exemption_rate' => 50]],
                ['code' => 'DAN_TOC_TS', 'name' => 'Dân tộc thiểu số', 'metadata' => ['exemption_rate' => 70]],
                ['code' => 'MO_COI', 'name' => 'Mồ côi cả cha lẫn mẹ', 'metadata' => ['exemption_rate' => 100]],
                ['code' => 'KHUYET_TAT', 'name' => 'Người khuyết tật', 'metadata' => ['exemption_rate' => 70]],
            ]],
            ['type' => 'contract_type', 'items' => [
                ['code' => 'THU_VIEC', 'name' => 'Thử việc'],
                ['code' => 'CO_THOI_HAN', 'name' => 'Có thời hạn'],
                ['code' => 'KHONG_THOI_HAN', 'name' => 'Không thời hạn'],
            ]],
        ];

        foreach ($catalogs as $group) {
            foreach ($group['items'] as $index => $item) {
                Catalog::firstOrCreate(
                    ['type' => $group['type'], 'code' => $item['code']],
                    [
                        'name' => $item['name'],
                        'sort_order' => $item['sort_order'] ?? $index,
                        'is_active' => true,
                        'metadata' => $item['metadata'] ?? null,
                    ]
                );
            }
        }

        // ============================================================
        // 3. CƠ CẤU TỔ CHỨC MẪU
        // ============================================================
        $truong = Organization::firstOrCreate(
            ['code' => 'TRUONG'],
            ['name' => 'Trường Cao đẳng Y Hà Nội', 'type' => 'truong', 'sort_order' => 0]
        );

        $departments = [
            ['code' => 'P_TCHC', 'name' => 'Phòng Tổ chức - Hành chính', 'type' => 'phong', 'sort_order' => 1],
            ['code' => 'P_DT', 'name' => 'Phòng Đào tạo', 'type' => 'phong', 'sort_order' => 2],
            ['code' => 'P_CTSV', 'name' => 'Phòng Công tác Sinh viên', 'type' => 'phong', 'sort_order' => 3],
            ['code' => 'P_KHTC', 'name' => 'Phòng Kế hoạch - Tài chính', 'type' => 'phong', 'sort_order' => 4],
            ['code' => 'K_DUOC', 'name' => 'Khoa Dược', 'type' => 'khoa', 'sort_order' => 6],
            ['code' => 'K_Y', 'name' => 'Khoa Y', 'type' => 'khoa', 'sort_order' => 7],
            ['code' => 'K_CSSD', 'name' => 'Khoa Chăm sóc sắc đẹp', 'type' => 'khoa', 'sort_order' => 8],
        ];

        foreach ($departments as $dept) {
            Organization::firstOrCreate(
                ['code' => $dept['code']],
                array_merge($dept, ['parent_id' => $truong->id])
            );
        }

        // ============================================================
        // 4. CHỨC VỤ MẪU
        // ============================================================
        $positions = [
            ['code' => 'HIEU_TRUONG', 'name' => 'Hiệu trưởng', 'group' => 'quan_ly', 'sort_order' => 1],
            ['code' => 'PHO_HT', 'name' => 'Phó Hiệu trưởng', 'group' => 'quan_ly', 'sort_order' => 2],
            ['code' => 'TRUONG_KHOA', 'name' => 'Trưởng Khoa', 'group' => 'quan_ly', 'sort_order' => 3],
            ['code' => 'PHO_KHOA', 'name' => 'Phó Khoa', 'group' => 'quan_ly', 'sort_order' => 4],
            ['code' => 'TRUONG_PHONG', 'name' => 'Trưởng Phòng', 'group' => 'quan_ly', 'sort_order' => 5],
            ['code' => 'PHO_PHONG', 'name' => 'Phó Phòng', 'group' => 'quan_ly', 'sort_order' => 6],
            ['code' => 'TRUONG_BM', 'name' => 'Trưởng Bộ môn', 'group' => 'quan_ly', 'sort_order' => 7],
            ['code' => 'GIANG_VIEN', 'name' => 'Giảng viên', 'group' => 'giang_vien', 'sort_order' => 10],
            ['code' => 'TRO_GIANG', 'name' => 'Trợ giảng', 'group' => 'giang_vien', 'sort_order' => 11],
            ['code' => 'CHUYEN_VIEN', 'name' => 'Chuyên viên', 'group' => 'nhan_vien', 'sort_order' => 20],
            ['code' => 'KE_TOAN', 'name' => 'Kế toán', 'group' => 'nhan_vien', 'sort_order' => 21],
            ['code' => 'THU_KY', 'name' => 'Thư ký', 'group' => 'nhan_vien', 'sort_order' => 22],
            ['code' => 'BAO_VE', 'name' => 'Bảo vệ', 'group' => 'nhan_vien', 'sort_order' => 23],
        ];

        foreach ($positions as $pos) {
            Position::firstOrCreate(['code' => $pos['code']], $pos);
        }

        $this->command->info('✅ TCHC-HSSV Seeder: Permissions, Catalogs, Organizations, Positions đã được tạo.');
    }
}

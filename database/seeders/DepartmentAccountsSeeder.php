<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DepartmentAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $defaultPassword = 'CdYhn@2026!';
        $admin = User::where('username', 'admin')->first();
        $grantedBy = $admin?->id;

        $modulesByCode = Module::all()->keyBy('code');

        $accounts = [
            // 1. Phòng Tổ chức - Hành chính (TCHC)
            [
                'username'   => 'tchc.tp',
                'email'      => 'tchc.tp@cdyhn.edu.vn',
                'full_name'  => 'Trưởng phòng Tổ chức - Hành chính',
                'roles'      => ['truong_phong', 'admin_tchc_hssv'],
                'modules'    => ['TCHC'],
            ],
            [
                'username'   => 'tchc.nv1',
                'email'      => 'tchc.nv1@cdyhn.edu.vn',
                'full_name'  => 'Chuyên viên Tổ chức - Hành chính 1',
                'roles'      => ['chuyen_vien'],
                'modules'    => ['TCHC'],
            ],

            // 2. Phòng Công tác Sinh viên (HSSV)
            [
                'username'   => 'hssv.tp',
                'email'      => 'hssv.tp@cdyhn.edu.vn',
                'full_name'  => 'Trưởng phòng Công tác Sinh viên',
                'roles'      => ['truong_phong', 'admin_tchc_hssv'],
                'modules'    => ['HSSV'],
            ],
            [
                'username'   => 'hssv.nv1',
                'email'      => 'hssv.nv1@cdyhn.edu.vn',
                'full_name'  => 'Chuyên viên Công tác Sinh viên 1',
                'roles'      => ['chuyen_vien'],
                'modules'    => ['HSSV'],
            ],

            // 3. Phòng Đào tạo (DAO_TAO)
            [
                'username'   => 'daotao.tp',
                'email'      => 'daotao.tp@cdyhn.edu.vn',
                'full_name'  => 'Trưởng phòng Đào tạo',
                'roles'      => ['truong_phong', 'admin_dao_tao'],
                'modules'    => ['DAO_TAO'],
            ],
            [
                'username'   => 'daotao.nv1',
                'email'      => 'daotao.nv1@cdyhn.edu.vn',
                'full_name'  => 'Chuyên viên Đào tạo 1',
                'roles'      => ['chuyen_vien'],
                'modules'    => ['DAO_TAO'],
            ],

            // 4. Phòng Kế hoạch - Tài chính (KT_TC)
            [
                'username'   => 'ketoan.tp',
                'email'      => 'ketoan.tp@cdyhn.edu.vn',
                'full_name'  => 'Trưởng phòng Kế hoạch - Tài chính',
                'roles'      => ['truong_phong', 'admin_kt_tc'],
                'modules'    => ['KT_TC'],
            ],
            [
                'username'   => 'ketoan.nv1',
                'email'      => 'ketoan.nv1@cdyhn.edu.vn',
                'full_name'  => 'Nhân viên Kế toán 1',
                'roles'      => ['chuyen_vien'],
                'modules'    => ['KT_TC'],
            ],

            // 5. Phòng Tuyển sinh (TUYEN_SINH)
            [
                'username'   => 'tuyensinh.tp',
                'email'      => 'tuyensinh.tp@cdyhn.edu.vn',
                'full_name'  => 'Trưởng phòng Tuyển sinh',
                'roles'      => ['truong_phong', 'admin_tuyen_sinh'],
                'modules'    => ['TUYEN_SINH'],
            ],
            [
                'username'   => 'tv01',
                'email'      => 'tv01@cdyhn.edu.vn',
                'full_name'  => 'Tư vấn viên Tuyển sinh 01',
                'roles'      => ['chuyen_vien'],
                'modules'    => ['TUYEN_SINH'],
            ],
            [
                'username'   => 'tv02',
                'email'      => 'tv02@cdyhn.edu.vn',
                'full_name'  => 'Tư vấn viên Tuyển sinh 02',
                'roles'      => ['chuyen_vien'],
                'modules'    => ['TUYEN_SINH'],
            ],
        ];

        foreach ($accounts as $data) {
            $user = User::withTrashed()->updateOrCreate(
                ['username' => $data['username']],
                [
                    'email'                => $data['email'],
                    'full_name'            => $data['full_name'],
                    'password'             => Hash::make($defaultPassword),
                    'status'               => 'active',
                    'must_change_password' => false,
                    'failed_login_count'   => 0,
                    'locked_until'         => null,
                    'deleted_at'           => null,
                ]
            );

            $user->syncRoles($data['roles']);

            $syncModules = [];
            foreach ($data['modules'] as $code) {
                if (isset($modulesByCode[$code])) {
                    $syncModules[$modulesByCode[$code]->id] = ['granted_by' => $grantedBy];
                }
            }
            $user->modules()->sync($syncModules);
        }

        $this->command?->info('✅ Đã tạo/cập nhật ' . count($accounts) . ' tài khoản phòng ban (mật khẩu mặc định: ' . $defaultPassword . ').');
    }
}

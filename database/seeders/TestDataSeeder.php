<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organization;
use App\Models\Position;
use App\Models\Staff;
use App\Models\Contract;
use App\Models\Batch;
use App\Models\StudentClass;
use App\Models\Student;
use App\Models\TrainingProgram;
use App\Models\Subject;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('>> Tạo dữ liệu test...');

        // ============================================================
        // 1. ĐƠN VỊ
        // ============================================================
        $orgData = [
            ['code' => 'BGH', 'name' => 'Ban Giám hiệu', 'type' => 'truong', 'sort_order' => 1],
            ['code' => 'P_TCHC', 'name' => 'Phòng Tổ chức - Hành chính', 'type' => 'phong', 'sort_order' => 2],
            ['code' => 'P_DT', 'name' => 'Phòng Đào tạo', 'type' => 'phong', 'sort_order' => 3],
            ['code' => 'P_CTSV', 'name' => 'Phòng Công tác Sinh viên', 'type' => 'phong', 'sort_order' => 4],
            ['code' => 'P_KHTC', 'name' => 'Phòng Kế hoạch - Tài chính', 'type' => 'phong', 'sort_order' => 5],
            ['code' => 'K_DUOC', 'name' => 'Khoa Dược', 'type' => 'khoa', 'sort_order' => 6],
            ['code' => 'K_Y', 'name' => 'Khoa Y', 'type' => 'khoa', 'sort_order' => 7],
            ['code' => 'K_CSSD', 'name' => 'Khoa Chăm sóc sắc đẹp', 'type' => 'khoa', 'sort_order' => 8],
        ];
        $orgs = [];
        foreach ($orgData as $o) {
            $orgs[$o['code']] = Organization::firstOrCreate(['code' => $o['code']], array_merge($o, [
                'status' => 'active', 'effective_from' => '2020-01-01',
            ]));
        }
        // Xóa TẤT CẢ các khoa cũ, chỉ giữ 3 khoa chính
        $keepCodes = ['K_DUOC', 'K_Y', 'K_CSSD'];
        $deleted = Organization::where('type', 'khoa')->whereNotIn('code', $keepCodes)->count();
        Organization::where('type', 'khoa')->whereNotIn('code', $keepCodes)->delete();

        // Xóa phòng trùng (code cũ từ TchcHssvSeeder)
        $oldPhongCodes = ['PHONG_HC', 'PHONG_DT', 'PHONG_CTSV', 'PHONG_KTTC', 'PHONG_TS'];
        $deleted2 = Organization::whereIn('code', $oldPhongCodes)->count();
        Organization::whereIn('code', $oldPhongCodes)->delete();
        $this->command->info('   ✅ ' . count($orgs) . ' đơn vị (xóa ' . $deleted . ' khoa + ' . $deleted2 . ' phòng cũ)');

        // ============================================================
        // 2. CHỨC VỤ
        // ============================================================
        $posData = [
            ['code' => 'HIEU_TRUONG', 'name' => 'Hiệu trưởng', 'group' => 'ban_giam_hieu', 'sort_order' => 1],
            ['code' => 'PHO_HT', 'name' => 'Phó Hiệu trưởng', 'group' => 'ban_giam_hieu', 'sort_order' => 2],
            ['code' => 'TRUONG_PHONG', 'name' => 'Trưởng phòng', 'group' => 'quan_ly', 'sort_order' => 3],
            ['code' => 'TRUONG_KHOA', 'name' => 'Trưởng khoa', 'group' => 'quan_ly', 'sort_order' => 5],
            ['code' => 'GIANG_VIEN', 'name' => 'Giảng viên', 'group' => 'giang_vien', 'sort_order' => 6],
            ['code' => 'CHUYEN_VIEN', 'name' => 'Chuyên viên', 'group' => 'nhan_vien', 'sort_order' => 7],
            ['code' => 'KE_TOAN', 'name' => 'Kế toán', 'group' => 'nhan_vien', 'sort_order' => 8],
            ['code' => 'VAN_THU', 'name' => 'Văn thư', 'group' => 'nhan_vien', 'sort_order' => 9],
        ];
        $positions = [];
        foreach ($posData as $p) {
            $positions[$p['code']] = Position::firstOrCreate(['code' => $p['code']], array_merge($p, ['status' => 'active']));
        }
        $this->command->info('   ✅ ' . count($positions) . ' chức vụ');

        // ============================================================
        // 3. 20 NHÂN VIÊN
        // ============================================================
        $staffData = [
            ['CB001','Lê Đức Mạnh','male','1971-03-24','0901234567','manh.ld@cdyhn.edu.vn','co_huu','Tiến sĩ','Quản lý Y tế','BGH','HIEU_TRUONG'],
            ['CB002','Lê Trung Hải','male','1957-01-16','0901234568','hai.lt@cdyhn.edu.vn','co_huu','Tiến sĩ','Y khoa','BGH','PHO_HT'],
            ['CB003','Lê Ngọc Biên','male','1977-09-10','0903456789','bien.ln@cdyhn.edu.vn','nhan_vien','Thạc sĩ','Quản trị nhân sự','P_TCHC','TRUONG_PHONG'],
            ['CB004','Phạm Thị Dung','female','1988-05-22','0903456790','dung.pt@cdyhn.edu.vn','nhan_vien','Đại học','Hành chính','P_TCHC','CHUYEN_VIEN'],
            ['CB005','Hoàng Văn Em','male','1992-09-14','0903456791','em.hv@cdyhn.edu.vn','nhan_vien','Đại học','Văn thư lưu trữ','P_TCHC','VAN_THU'],
            ['CB006','Vũ Thị Phương','female','1978-11-30','0905678901','phuong.vt@cdyhn.edu.vn','nhan_vien','Thạc sĩ','Giáo dục học','P_DT','TRUONG_PHONG'],
            ['CB007','Đỗ Minh Giang','female','1990-04-08','0905678902','giang.dm@cdyhn.edu.vn','nhan_vien','Đại học','Quản lý GD','P_DT','CHUYEN_VIEN'],
            ['CB008','Ngô Văn Hải','male','1985-02-17','0907890123','hai.nv@cdyhn.edu.vn','nhan_vien','Thạc sĩ','Tâm lý học','P_CTSV','TRUONG_PHONG'],
            ['CB009','Bùi Thị Lan','female','1993-06-25','0907890124','lan.bt@cdyhn.edu.vn','nhan_vien','Đại học','Công tác XH','P_CTSV','CHUYEN_VIEN'],
            ['CB010','Vũ Thị Minh Ngọc','female','1986-06-18','0909012345','ngoc.vtm@cdyhn.edu.vn','nhan_vien','Thạc sĩ','Tài chính','P_KHTC','TRUONG_PHONG'],
            ['CB011','Mai Thị Linh','female','1991-12-03','0909012346','linh.mt@cdyhn.edu.vn','nhan_vien','Đại học','Kế toán','P_KHTC','KE_TOAN'],
            ['GV001','Trần Đức Thu','male','1969-03-10','0912345678','thu.td@cdyhn.edu.vn','co_huu','Tiến sĩ','Dược lý','K_DUOC','TRUONG_KHOA'],
            ['GV002','Nguyễn Thị Loan','female','2002-08-01','0912345679','loan.nt@cdyhn.edu.vn','co_huu','Cao đẳng','Dược','K_DUOC','GIANG_VIEN'],
            ['GV003','Đỗ Ngọc Nam','male','2003-02-21','0912345680','nam.dn@cdyhn.edu.vn','co_huu','Đại học','Dược học','K_DUOC','GIANG_VIEN'],
            ['GV004','Trần Thị Thảo','female','1989-07-22','0911234567','thao.tt@cdyhn.edu.vn','co_huu','Thạc sĩ','Hóa sinh','K_Y','TRUONG_KHOA'],
            ['GV005','Phạm Xuân Sơn','male','1985-10-01','0911234568','son.px@cdyhn.edu.vn','co_huu','Thạc sĩ','Điều dưỡng','K_Y','GIANG_VIEN'],
            ['GV006','Hoàng Thị Trang','female','2002-02-22','0911234569','trang.ht@cdyhn.edu.vn','co_huu','Đại học','Điều dưỡng','K_Y','GIANG_VIEN'],
            ['GV007','Nguyễn Thiên Tùng','male','1993-04-22','0911234570','tung.nt@cdyhn.edu.vn','thinh_giang','Thạc sĩ','Y học cổ truyền','K_Y','GIANG_VIEN'],
            ['GV008','Phạm Thị Thuấn','female','1980-05-10','0913456789','thuan.pt@cdyhn.edu.vn','co_huu','Thạc sĩ','Thẩm mỹ','K_CSSD','TRUONG_KHOA'],
            ['GV009','Trịnh Thị Ngọc Oanh','female','2000-02-24','0913456790','oanh.ttn@cdyhn.edu.vn','co_huu','Đại học','Chăm sóc da','K_CSSD','GIANG_VIEN'],
        ];
        $staffIds = [];
        foreach ($staffData as $s) {
            $staff = Staff::firstOrCreate(['staff_code' => $s[0]], [
                'full_name'=>$s[1], 'first_name'=>explode(' ',$s[1])[count(explode(' ',$s[1]))-1],
                'last_name'=>implode(' ',array_slice(explode(' ',$s[1]),0,-1)),
                'gender'=>$s[2],'birth_date'=>$s[3],'phone'=>$s[4],'email'=>$s[5],
                'staff_type'=>$s[6],'education_level'=>$s[7],'specialization'=>$s[8],
                'organization_id'=>$orgs[$s[9]]->id,'position_id'=>$positions[$s[10]]->id,
                'status'=>'dang_lam','joined_date'=>'20'.rand(18,23).'-0'.rand(1,9).'-'.str_pad(rand(1,28),2,'0',STR_PAD_LEFT),
                'created_by'=>1,
            ]);
            $staffIds[] = $staff->id;
        }
        $this->command->info('   ✅ '.count($staffIds).' nhân viên');

        // ============================================================
        // 4. HỢP ĐỒNG
        // ============================================================
        foreach ($staffIds as $i => $sid) {
            if (!Contract::where('staff_id', $sid)->exists()) {
                Contract::create([
                    'staff_id'=>$sid,'contract_type'=>$i<2?'khong_thoi_han':'co_thoi_han',
                    'contract_number'=>'HD-'.str_pad($i+1,3,'0',STR_PAD_LEFT).'/2024',
                    'start_date'=>'2024-01-01',
                    'end_date'=>$i<3?now()->addDays(rand(5,25))->format('Y-m-d'):'2026-12-31',
                    'status'=>'active','created_by'=>1,
                ]);
            }
        }
        $this->command->info('   ✅ Hợp đồng');

        // ============================================================
        // 5. KHÓA HỌC
        // ============================================================
        $k24 = Batch::firstOrCreate(['code'=>'K24'],['name'=>'Khóa 24 (2024-2027)','start_year'=>2024,'end_year'=>2027,'duration_years'=>3,'status'=>'dang_hoc','created_by'=>1]);
        $k25 = Batch::firstOrCreate(['code'=>'K25'],['name'=>'Khóa 25 (2025-2028)','start_year'=>2025,'end_year'=>2028,'duration_years'=>3,'status'=>'dang_tuyen','created_by'=>1]);
        $this->command->info('   ✅ 2 khóa');

        // ============================================================
        // 6. LỚP HỌC
        // ============================================================
        $classData = [
            ['K24Y1','CĐ Điều dưỡng 1 - K24',$k24->id,'K_Y',45],['K24Y2','CĐ Điều dưỡng 2 - K24',$k24->id,'K_Y',45],
            ['K24D1','CĐ Dược 1 - K24',$k24->id,'K_DUOC',40],['K24CS1','CĐ CSSD 1 - K24',$k24->id,'K_CSSD',35],
            ['K25Y1','CĐ Điều dưỡng 1 - K25',$k25->id,'K_Y',50],['K25Y2','CĐ Điều dưỡng 2 - K25',$k25->id,'K_Y',50],
            ['K25D1','CĐ Dược 1 - K25',$k25->id,'K_DUOC',45],['K25CS1','CĐ CSSD 1 - K25',$k25->id,'K_CSSD',40],
        ];
        $classes = [];
        foreach ($classData as $c) {
            $classes[$c[0]] = StudentClass::firstOrCreate(['code'=>$c[0]],['name'=>$c[1],'batch_id'=>$c[2],'organization_id'=>$orgs[$c[3]]->id,'capacity'=>$c[4],'status'=>'active','created_by'=>1]);
        }
        $this->command->info('   ✅ '.count($classes).' lớp');

        // ============================================================
        // 7. SINH VIÊN (10/lớp)
        // ============================================================
        $ho=['Nguyễn','Trần','Lê','Phạm','Hoàng','Vũ','Đỗ','Bùi','Phan','Đặng'];
        $tN=['Hùng','Tuấn','Dũng','Hải','Long','Minh','Đức','Thành','Quang','Tùng'];
        $tF=['Hà','Mai','Hương','Linh','Thảo','Ngọc','Trang','Hạnh','Yến','Lan'];
        $dN=['Văn','Minh','Đức','Quốc']; $dF=['Thị','Ngọc','Thanh','Kim'];
        $svCount=0;
        foreach ($classes as $code=>$cls) {
            $yr=str_starts_with($code,'K24')?'24':'25'; $bId=str_starts_with($code,'K24')?$k24->id:$k25->id;
            $enr=str_starts_with($code,'K24')?'2024-09-01':'2025-09-01';
            for ($i=1;$i<=10;$i++) {
                $g=$i<=4?'male':'female';
                $fn=$ho[array_rand($ho)].' '.($g==='male'?$dN[array_rand($dN)]:$dF[array_rand($dF)]).' '.($g==='male'?$tN[array_rand($tN)]:$tF[array_rand($tF)]);
                $sc="SV{$yr}".strtoupper(substr($code,3)).str_pad($i,2,'0',STR_PAD_LEFT);
                Student::firstOrCreate(['student_code'=>$sc],['full_name'=>$fn,'first_name'=>explode(' ',$fn)[count(explode(' ',$fn))-1],'last_name'=>implode(' ',array_slice(explode(' ',$fn),0,-1)),'gender'=>$g,'birth_date'=>'200'.rand(3,6).'-'.str_pad(rand(1,12),2,'0',STR_PAD_LEFT).'-'.str_pad(rand(1,28),2,'0',STR_PAD_LEFT),'phone'=>'09'.rand(10000000,99999999),'class_id'=>$cls->id,'batch_id'=>$bId,'enrollment_date'=>$enr,'status'=>'dang_hoc','created_by'=>1]);
                $svCount++;
            }
        }
        $this->command->info("   ✅ {$svCount} sinh viên");

        // ============================================================
        // 8. CTĐT + MÔN HỌC (nhiều-nhiều)
        // ============================================================
        $ctdtDD = TrainingProgram::firstOrCreate(['code'=>'CTDT_DD'],['name'=>'Cao đẳng Điều dưỡng','level'=>'cao_dang','duration_months'=>36,'total_credits'=>95,'organization_id'=>$orgs['K_Y']->id,'status'=>'active','description'=>'CTĐT CĐ Điều dưỡng 3 năm','created_by'=>1]);
        $ctdtDuoc = TrainingProgram::firstOrCreate(['code'=>'CTDT_DUOC'],['name'=>'Cao đẳng Dược','level'=>'cao_dang','duration_months'=>36,'total_credits'=>92,'organization_id'=>$orgs['K_DUOC']->id,'status'=>'active','description'=>'CTĐT CĐ Dược 3 năm','created_by'=>1]);
        $this->command->info('   ✅ 2 CTĐT');

        // Môn chung (cả 2 ngành)
        $gpslSubject = Subject::firstOrCreate(['code'=>'CB01'],['name'=>'Giải phẫu sinh lý','credits'=>3,'theory_hours'=>30,'practice_hours'=>15,'subject_type'=>'bat_buoc','semester_order'=>1,'sort_order'=>1,'status'=>'active','created_by'=>1]);
        $shSubject = Subject::firstOrCreate(['code'=>'CB02'],['name'=>'Sinh hóa','credits'=>2,'theory_hours'=>20,'practice_hours'=>10,'subject_type'=>'bat_buoc','semester_order'=>1,'sort_order'=>2,'status'=>'active','created_by'=>1]);
        $dlSubject = Subject::firstOrCreate(['code'=>'CB03'],['name'=>'Dược lý','credits'=>3,'theory_hours'=>30,'practice_hours'=>15,'subject_type'=>'bat_buoc','semester_order'=>2,'sort_order'=>3,'status'=>'active','created_by'=>1]);

        // Môn riêng Điều dưỡng
        $ddcb = Subject::firstOrCreate(['code'=>'DD01'],['name'=>'Điều dưỡng cơ bản','credits'=>4,'theory_hours'=>30,'practice_hours'=>30,'subject_type'=>'bat_buoc','semester_order'=>1,'sort_order'=>1,'status'=>'active','created_by'=>1]);
        $ddnoi = Subject::firstOrCreate(['code'=>'DD02'],['name'=>'Điều dưỡng Nội','credits'=>4,'theory_hours'=>30,'practice_hours'=>30,'subject_type'=>'bat_buoc','semester_order'=>2,'sort_order'=>2,'status'=>'active','created_by'=>1]);
        $ddngs = Subject::firstOrCreate(['code'=>'DD03'],['name'=>'Điều dưỡng Ngoại - Sản','credits'=>4,'theory_hours'=>30,'practice_hours'=>30,'subject_type'=>'bat_buoc','semester_order'=>2,'sort_order'=>3,'status'=>'active','created_by'=>1]);

        // Môn riêng Dược
        $hdc = Subject::firstOrCreate(['code'=>'DC01'],['name'=>'Hóa đại cương','credits'=>3,'theory_hours'=>30,'practice_hours'=>15,'subject_type'=>'bat_buoc','semester_order'=>1,'sort_order'=>1,'status'=>'active','created_by'=>1]);
        $tvd = Subject::firstOrCreate(['code'=>'DC02'],['name'=>'Thực vật dược','credits'=>2,'theory_hours'=>20,'practice_hours'=>10,'subject_type'=>'bat_buoc','semester_order'=>1,'sort_order'=>2,'status'=>'active','created_by'=>1]);
        $bc = Subject::firstOrCreate(['code'=>'DC03'],['name'=>'Bào chế học','credits'=>4,'theory_hours'=>30,'practice_hours'=>30,'subject_type'=>'bat_buoc','semester_order'=>2,'sort_order'=>3,'status'=>'active','created_by'=>1]);

        // Gắn nhiều-nhiều (pivot)
        $ddPrograms = [
            $gpslSubject->id => ['semester_order' => 1],
            $shSubject->id => ['semester_order' => 1],
            $dlSubject->id => ['semester_order' => 2],
            $ddcb->id => ['semester_order' => 1],
            $ddnoi->id => ['semester_order' => 2],
            $ddngs->id => ['semester_order' => 2],
        ];
        $ctdtDD->subjects()->syncWithoutDetaching($ddPrograms);

        $duocPrograms = [
            $gpslSubject->id => ['semester_order' => 1],
            $shSubject->id => ['semester_order' => 1],
            $dlSubject->id => ['semester_order' => 2],
            $hdc->id => ['semester_order' => 1],
            $tvd->id => ['semester_order' => 1],
            $bc->id => ['semester_order' => 2],
        ];
        $ctdtDuoc->subjects()->syncWithoutDetaching($duocPrograms);

        $this->command->info('   ✅ 9 môn học (3 chung + 3 ĐD + 3 Dược)');
        $this->command->info('>> HOÀN THÀNH!');
    }
}

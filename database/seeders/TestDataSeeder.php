<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🔄 Bắt đầu tạo dữ liệu test...');

        // Disable FK checks & clean up previous test data
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('class_subjects')->truncate();
        DB::table('students')->truncate();
        DB::table('student_classes')->truncate();
        DB::table('subject_training_program')->truncate();
        DB::table('subjects')->truncate();
        DB::table('training_programs')->truncate();
        DB::table('semesters')->truncate();
        DB::table('academic_years')->truncate();
        DB::table('staff')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        $this->command->info('✅ Xóa dữ liệu test cũ');

        // ============================================================
        // 1. TẠO THÊM KHOA ĐIỀU DƯỠNG, Y SĨ ĐA KHOA & Y HỌC CỔ TRUYỀN
        // ============================================================
        $kDieuDuong = DB::table('organizations')->where('code', 'K_DD')->value('id');
        if (!$kDieuDuong) {
            $kDieuDuong = DB::table('organizations')->insertGetId([
                'code' => 'K_DD', 'name' => 'Khoa Điều dưỡng', 'parent_id' => 1,
                'type' => 'khoa', 'status' => 'active', 'sort_order' => 9,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $kYsiDK = DB::table('organizations')->where('code', 'K_YSDK')->value('id');
        if (!$kYsiDK) {
            $kYsiDK = DB::table('organizations')->insertGetId([
                'code' => 'K_YSDK', 'name' => 'Khoa Y sĩ đa khoa', 'parent_id' => 1,
                'type' => 'khoa', 'status' => 'active', 'sort_order' => 10,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $kYHCT = DB::table('organizations')->where('code', 'K_YHCT')->value('id');
        if (!$kYHCT) {
            $kYHCT = DB::table('organizations')->insertGetId([
                'code' => 'K_YHCT', 'name' => 'Khoa Y học cổ truyền', 'parent_id' => 1,
                'type' => 'khoa', 'status' => 'active', 'sort_order' => 11,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        // Map khoa cho 5 ngành
        $khoaMap = [
            'DUOC'  => 6,           // K_DUOC đã có
            'DD'    => $kDieuDuong,  // K_DD mới
            'CSSD'  => 8,           // K_CSSD đã có
            'YSDK'  => $kYsiDK,     // K_YSDK mới
            'YHCT'  => $kYHCT,      // K_YHCT mới
        ];

        $this->command->info('✅ Tạo thêm 3 khoa');

        // ============================================================
        // 2. TẠO CHỨC VỤ (nếu chưa có)
        // ============================================================
        $posGV = DB::table('positions')->where('code', 'GV')->first();
        if (!$posGV) {
            $posGVId = DB::table('positions')->insertGetId([
                'code' => 'GV', 'name' => 'Giảng viên', 'group' => 'giang_vien',
                'status' => 'active', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        } else {
            $posGVId = $posGV->id;
        }

        $posTG = DB::table('positions')->where('code', 'TG')->first();
        if (!$posTG) {
            $posTGId = DB::table('positions')->insertGetId([
                'code' => 'TG', 'name' => 'Giảng viên thỉnh giảng', 'group' => 'thinh_giang',
                'status' => 'active', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now(),
            ]);
        } else {
            $posTGId = $posTG->id;
        }

        // ============================================================
        // 3. TẠO 30 NHÂN SỰ (10 cơ hữu + 20 thỉnh giảng)
        // ============================================================
        $staffData = [
            // --- 10 Giảng viên cơ hữu ---
            ['GV001','Nguyễn','Văn Hùng','male','co_huu','thac_si','Dược lý','DUOC'],
            ['GV002','Trần','Thị Mai','female','co_huu','thac_si','Hóa dược','DUOC'],
            ['GV003','Lê','Hoàng Nam','male','co_huu','tien_si','Điều dưỡng nội','DD'],
            ['GV004','Phạm','Thị Lan','female','co_huu','thac_si','Điều dưỡng sản','DD'],
            ['GV005','Hoàng','Minh Đức','male','co_huu','thac_si','Thẩm mỹ da','CSSD'],
            ['GV006','Vũ','Thị Hương','female','co_huu','thac_si','Chăm sóc sắc đẹp','CSSD'],
            ['GV007','Đỗ','Quang Trung','male','co_huu','tien_si','Nội khoa','YSDK'],
            ['GV008','Bùi','Thị Thanh','female','co_huu','thac_si','Ngoại khoa','YSDK'],
            ['GV009','Ngô','Xuân Bách','male','co_huu','tien_si','Châm cứu','YHCT'],
            ['GV010','Dương','Thị Ngọc','female','co_huu','thac_si','Dược liệu YHCT','YHCT'],
            // --- 20 Giảng viên thỉnh giảng ---
            ['TG001','Đinh','Công Minh','male','thinh_giang','thac_si','Hóa đại cương','DUOC'],
            ['TG002','Lý','Thị Phượng','female','thinh_giang','thac_si','Bào chế','DUOC'],
            ['TG003','Phan','Đình Toàn','male','thinh_giang','thac_si','Giải phẫu','DD'],
            ['TG004','Mai','Thị Hà','female','thinh_giang','dai_hoc','Vi sinh','DD'],
            ['TG005','Tạ','Quốc Hưng','male','thinh_giang','thac_si','Massage','CSSD'],
            ['TG006','Chu','Thị Yến','female','thinh_giang','dai_hoc','Trang điểm','CSSD'],
            ['TG007','Lương','Đức Anh','male','thinh_giang','tien_si','Sinh lý học','YSDK'],
            ['TG008','Hà','Thị Bích','female','thinh_giang','thac_si','Sản phụ khoa','YSDK'],
            ['TG009','Trương','Minh Khôi','male','thinh_giang','thac_si','Phương tễ','YHCT'],
            ['TG010','Đặng','Thị Thảo','female','thinh_giang','thac_si','Dưỡng sinh','YHCT'],
            ['TG011','Cao','Văn Long','male','thinh_giang','thac_si','Hóa phân tích','DUOC'],
            ['TG012','Tô','Thị Kim','female','thinh_giang','dai_hoc','Dinh dưỡng','DD'],
            ['TG013','Lâm','Quốc Bảo','male','thinh_giang','thac_si','Tạo mẫu tóc','CSSD'],
            ['TG014','Thái','Thị Vân','female','thinh_giang','thac_si','Cấp cứu','YSDK'],
            ['TG015','Khổng','Minh Tuấn','male','thinh_giang','thac_si','Xoa bóp bấm huyệt','YHCT'],
            ['TG016','Quách','Thị Dung','female','thinh_giang','dai_hoc','Dược lâm sàng','DUOC'],
            ['TG017','Triệu','Đình Phong','male','thinh_giang','thac_si','Sức khỏe cộng đồng','DD'],
            ['TG018','La','Thị Nhung','female','thinh_giang','dai_hoc','Marketing spa','CSSD'],
            ['TG019','Mạc','Hồng Quân','male','thinh_giang','tien_si','Y học dự phòng','YSDK'],
            ['TG020','Kiều','Thị Oanh','female','thinh_giang','thac_si','Nhi khoa YHCT','YHCT'],
        ];

        $staffIds = [];
        foreach ($staffData as $i => $s) {
            $staffIds[$s[0]] = DB::table('staff')->insertGetId([
                'staff_code'     => $s[0],
                'first_name'     => $s[1],
                'last_name'      => $s[2],
                'full_name'      => $s[1] . ' ' . $s[2],
                'gender'         => $s[3],
                'birth_date'     => Carbon::create(rand(1970, 1990), rand(1,12), rand(1,28)),
                'birth_place'    => 'Hà Nội',
                'id_number'      => '001' . str_pad($i + 100, 9, '0', STR_PAD_LEFT),
                'phone'          => '09' . rand(10000000, 99999999),
                'email'          => strtolower(str_replace(' ', '', $this->removeAccents($s[1]))) . '.' . strtolower(str_replace(' ', '', $this->removeAccents($s[2]))) . '@cdyhn.edu.vn',
                'address'        => 'Hà Nội',
                'staff_type'     => $s[4],
                'education_level'=> $s[5],
                'specialization' => $s[6],
                'organization_id'=> $khoaMap[$s[7]],
                'position_id'    => $s[4] === 'co_huu' ? $posGVId : $posTGId,
                'status'         => 'dang_lam',
                'joined_date'    => $s[4] === 'co_huu' ? '2020-09-01' : '2025-09-01',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
        $this->command->info('✅ Tạo 30 nhân sự (10 cơ hữu + 20 thỉnh giảng)');

        // ============================================================
        // 4. TẠO NĂM HỌC & HỌC KỲ
        // ============================================================
        $ayId = DB::table('academic_years')->insertGetId([
            'code' => '2026-2027', 'name' => 'Năm học 2026 - 2027',
            'start_date' => '2026-09-01', 'end_date' => '2027-06-30',
            'is_current' => true, 'status' => 'active',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $sem1Id = DB::table('semesters')->insertGetId([
            'academic_year_id' => $ayId, 'code' => 'HK1-2627',
            'name' => 'Học kỳ 1 (2026-2027)',
            'start_date' => '2026-09-01', 'end_date' => '2027-01-15',
            'is_current' => true, 'status' => 'active',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $sem2Id = DB::table('semesters')->insertGetId([
            'academic_year_id' => $ayId, 'code' => 'HK2-2627',
            'name' => 'Học kỳ 2 (2026-2027)',
            'start_date' => '2027-02-01', 'end_date' => '2027-06-30',
            'is_current' => false, 'status' => 'active',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $batchId = DB::table('batches')->where('code', 'K26')->value('id');
        if (!$batchId) {
            $batchId = DB::table('batches')->insertGetId([
                'code' => 'K26',
                'name' => 'Khóa 26 (2024 - 2027)',
                'start_year' => 2024,
                'end_year' => 2027,
                'duration_years' => 3,
                'status' => 'dang_hoc',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $this->command->info('✅ Tạo năm học 2026-2027 + 2 học kỳ + Khóa K26');

        // ============================================================
        // 5. TẠO 5 CHƯƠNG TRÌNH ĐÀO TẠO
        // ============================================================
        $programs = [
            ['CD_DUOC', 'Cao đẳng Dược',              'cao_dang', 36, 95,  'DUOC'],
            ['CD_DD',   'Cao đẳng Điều dưỡng',         'cao_dang', 36, 100, 'DD'],
            ['CD_CSSD', 'Cao đẳng Chăm sóc sắc đẹp',  'cao_dang', 24, 70,  'CSSD'],
            ['CD_YSDK', 'Cao đẳng Y sĩ đa khoa',       'cao_dang', 36, 105, 'YSDK'],
            ['CD_YHCT', 'Cao đẳng Y học cổ truyền',     'cao_dang', 36, 100, 'YHCT'],
        ];

        $programIds = [];
        foreach ($programs as $p) {
            $programIds[$p[5]] = DB::table('training_programs')->insertGetId([
                'code' => $p[0], 'name' => $p[1], 'level' => $p[2],
                'duration_months' => $p[3], 'total_credits' => $p[4],
                'organization_id' => $khoaMap[$p[5]],
                'status' => 'active',
                'description' => "Chương trình đào tạo {$p[1]} tại Trường Cao đẳng Y Hà Nội",
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $this->command->info('✅ Tạo 5 chương trình đào tạo');

        // ============================================================
        // 6. TẠO 50 MÔN HỌC (10 môn × 5 ngành)
        // ============================================================
        $subjectsMap = [
            'DUOC' => [
                ['DUOC01','Hóa đại cương',3,30,15],
                ['DUOC02','Hóa hữu cơ',3,30,15],
                ['DUOC03','Dược lý học',4,45,15],
                ['DUOC04','Bào chế học',3,15,30],
                ['DUOC05','Hóa phân tích',3,30,15],
                ['DUOC06','Dược liệu học',3,30,15],
                ['DUOC07','Kiểm nghiệm thuốc',3,15,30],
                ['DUOC08','Quản lý dược',2,30,0],
                ['DUOC09','Thực hành bào chế',2,0,60],
                ['DUOC10','Dược lâm sàng',3,30,15],
            ],
            'DD' => [
                ['DD01','Giải phẫu sinh lý',4,45,15],
                ['DD02','Vi sinh ký sinh trùng',2,20,10],
                ['DD03','Điều dưỡng cơ bản',4,30,30],
                ['DD04','Nội khoa điều dưỡng',3,30,15],
                ['DD05','Ngoại khoa điều dưỡng',3,30,15],
                ['DD06','Sản phụ khoa điều dưỡng',3,30,15],
                ['DD07','Nhi khoa điều dưỡng',3,30,15],
                ['DD08','Dinh dưỡng tiết chế',2,20,10],
                ['DD09','Chăm sóc sức khỏe cộng đồng',2,20,10],
                ['DD10','Thực hành lâm sàng',4,0,120],
            ],
            'CSSD' => [
                ['CSSD01','Giải phẫu da',2,20,10],
                ['CSSD02','Hóa mỹ phẩm',2,20,10],
                ['CSSD03','Chăm sóc da mặt',3,15,30],
                ['CSSD04','Trang điểm cơ bản',3,15,30],
                ['CSSD05','Chăm sóc body',2,10,20],
                ['CSSD06','Phun xăm thẩm mỹ',3,15,30],
                ['CSSD07','Massage cơ bản',2,10,20],
                ['CSSD08','Thẩm mỹ móng',2,10,20],
                ['CSSD09','Tạo mẫu tóc',3,15,30],
                ['CSSD10','Marketing spa & Quản lý',2,20,10],
            ],
            'YSDK' => [
                ['YSDK01','Giải phẫu người',4,45,15],
                ['YSDK02','Sinh lý học',3,30,15],
                ['YSDK03','Bệnh học nội khoa',4,45,15],
                ['YSDK04','Bệnh học ngoại khoa',3,30,15],
                ['YSDK05','Sản phụ khoa',3,30,15],
                ['YSDK06','Nhi khoa',3,30,15],
                ['YSDK07','Y học dự phòng',2,20,10],
                ['YSDK08','Dược lý lâm sàng',3,30,15],
                ['YSDK09','Chẩn đoán hình ảnh',2,15,15],
                ['YSDK10','Cấp cứu ban đầu',3,15,30],
            ],
            'YHCT' => [
                ['YHCT01','Lý luận Y học cổ truyền',3,30,15],
                ['YHCT02','Châm cứu học',4,30,30],
                ['YHCT03','Dược liệu Y học cổ truyền',3,30,15],
                ['YHCT04','Phương tễ học',3,30,15],
                ['YHCT05','Xoa bóp bấm huyệt',3,15,30],
                ['YHCT06','Nội khoa Y học cổ truyền',3,30,15],
                ['YHCT07','Ngoại khoa Y học cổ truyền',2,15,15],
                ['YHCT08','Nhi khoa Y học cổ truyền',2,15,15],
                ['YHCT09','Dưỡng sinh',2,15,15],
                ['YHCT10','Thực hành lâm sàng YHCT',3,0,90],
            ],
        ];

        $subjectIds = [];
        foreach ($subjectsMap as $major => $subjects) {
            foreach ($subjects as $order => $sub) {
                $subjectIds[$sub[0]] = DB::table('subjects')->insertGetId([
                    'code' => $sub[0], 'name' => $sub[1], 'credits' => $sub[2],
                    'theory_hours' => $sub[3], 'practice_hours' => $sub[4],
                    'subject_type' => $sub[4] > $sub[3] ? 'thuc_tap' : 'bat_buoc',
                    'training_program_id' => $programIds[$major],
                    'semester_order' => $order < 5 ? 1 : 2,
                    'sort_order' => $order + 1,
                    'status' => 'active',
                    'created_at' => now(), 'updated_at' => now(),
                ]);

                // Pivot table
                DB::table('subject_training_program')->insert([
                    'subject_id' => $subjectIds[$sub[0]],
                    'training_program_id' => $programIds[$major],
                    'subject_code_in_program' => $sub[0],
                    'semester_order' => $order < 5 ? 1 : 2,
                    'sort_order' => $order + 1,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
        $this->command->info('✅ Tạo 50 môn học (10 môn × 5 ngành)');

        // ============================================================
        // 7. TẠO 10 LỚP HỌC (2 lớp × 5 ngành)
        // ============================================================
        $classNames = [
            'DUOC' => [['K26-D1', 'Cao đẳng Dược 1 - K26'], ['K26-D2', 'Cao đẳng Dược 2 - K26']],
            'DD'   => [['K26-DD1', 'Cao đẳng Điều dưỡng 1 - K26'], ['K26-DD2', 'Cao đẳng Điều dưỡng 2 - K26']],
            'CSSD' => [['K26-CS1', 'Cao đẳng CSSD 1 - K26'], ['K26-CS2', 'Cao đẳng CSSD 2 - K26']],
            'YSDK' => [['K26-YS1', 'Cao đẳng Y sĩ ĐK 1 - K26'], ['K26-YS2', 'Cao đẳng Y sĩ ĐK 2 - K26']],
            'YHCT' => [['K26-YC1', 'Cao đẳng YHCT 1 - K26'], ['K26-YC2', 'Cao đẳng YHCT 2 - K26']],
        ];

        // Chọn GV chủ nhiệm cho mỗi lớp (lấy GV cơ hữu của khoa)
        $coHuuByMajor = [
            'DUOC' => ['GV001','GV002'], 'DD' => ['GV003','GV004'],
            'CSSD' => ['GV005','GV006'], 'YSDK' => ['GV007','GV008'],
            'YHCT' => ['GV009','GV010'],
        ];

        $classIds = [];
        foreach ($classNames as $major => $classes) {
            foreach ($classes as $ci => $cls) {
                $classIds[$cls[0]] = DB::table('student_classes')->insertGetId([
                    'code' => $cls[0], 'name' => $cls[1],
                    'batch_id' => $batchId, // K26
                    'organization_id' => $khoaMap[$major],
                    'training_program_id' => $programIds[$major],
                    'homeroom_teacher_id' => $staffIds[$coHuuByMajor[$major][$ci]],
                    'capacity' => 30,
                    'status' => 'active',
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
        $this->command->info('✅ Tạo 10 lớp học (2 lớp × 5 ngành)');

        // ============================================================
        // 8. TẠO 150 SINH VIÊN (15 SV × 10 lớp)
        // ============================================================
        $hoList = ['Nguyễn','Trần','Lê','Phạm','Hoàng','Vũ','Đỗ','Bùi','Ngô','Dương','Đinh','Phan','Mai','Tạ','Lý'];
        $tenNamList = ['An','Bình','Cường','Dũng','Đức','Hải','Hoàng','Hùng','Khánh','Lâm','Long','Minh','Nam','Phong','Quân','Sơn','Thắng','Toàn','Trung','Tuấn','Việt'];
        $tenNuList = ['Anh','Chi','Diệu','Hà','Hằng','Hương','Lan','Linh','Mai','Ngọc','Nhung','Oanh','Phương','Thảo','Thu','Trang','Trinh','Vân','Yến','Hạnh','Huyền'];
        $demList = ['Văn','Thị','Đức','Thị','Minh','Thị','Quang','Thị','Xuân','Thị'];

        $svIndex = 0;
        $allClassCodes = [];
        foreach ($classNames as $major => $classes) {
            foreach ($classes as $cls) {
                $allClassCodes[] = $cls[0];
            }
        }

        foreach ($classIds as $classCode => $classId) {
            // Tìm major dựa trên class code
            $major = '';
            foreach ($classNames as $m => $classes) {
                foreach ($classes as $cls) {
                    if ($cls[0] === $classCode) { $major = $m; break 2; }
                }
            }

            for ($j = 1; $j <= 15; $j++) {
                $svIndex++;
                $gender = $j % 3 === 0 ? 'female' : 'male';
                $ho = $hoList[array_rand($hoList)];
                $dem = $gender === 'male' ? $demList[array_rand([0,2,4,6,8])] : $demList[array_rand([1,3,5,7,9])];
                $ten = $gender === 'male' ? $tenNamList[array_rand($tenNamList)] : $tenNuList[array_rand($tenNuList)];
                $fullName = "$ho $dem $ten";
                $studentCode = 'SV26' . str_pad($svIndex, 4, '0', STR_PAD_LEFT);

                DB::table('students')->insert([
                    'student_code' => $studentCode,
                    'first_name'   => $ho,
                    'last_name'    => "$dem $ten",
                    'full_name'    => $fullName,
                    'gender'       => $gender,
                    'birth_date'   => Carbon::create(rand(2004, 2008), rand(1,12), rand(1,28)),
                    'birth_place'  => collect(['Hà Nội','Hải Phòng','Hải Dương','Bắc Ninh','Hưng Yên','Nam Định','Thái Bình','Ninh Bình','Vĩnh Phúc','Phú Thọ'])->random(),
                    'phone'        => '03' . rand(10000000, 99999999),
                    'email'        => strtolower($studentCode) . '@sv.cdyhn.edu.vn',
                    'address'      => 'Hà Nội',
                    'class_id'     => $classId,
                    'batch_id'     => 1, // K26
                    'enrollment_date' => '2026-09-01',
                    'status'       => 'dang_hoc',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }
        }
        $this->command->info('✅ Tạo 150 sinh viên (15 SV × 10 lớp)');

        // ============================================================
        // 9. PHÂN CÔNG MÔN HỌC CHO CÁC LỚP (HK1)
        // ============================================================
        // Gán GV cho các môn — mỗi ngành gán GV cơ hữu + thỉnh giảng
        $teacherAssign = [
            'DUOC' => ['GV001','GV002','TG001','TG002','TG011','TG016'],
            'DD'   => ['GV003','GV004','TG003','TG004','TG012','TG017'],
            'CSSD' => ['GV005','GV006','TG005','TG006','TG013','TG018'],
            'YSDK' => ['GV007','GV008','TG007','TG008','TG014','TG019'],
            'YHCT' => ['GV009','GV010','TG009','TG010','TG015','TG020'],
        ];

        $rooms = ['A101','A102','A103','A201','A202','A203','B101','B102','B201','B202'];

        foreach ($classNames as $major => $classes) {
            $majorSubjects = $subjectsMap[$major];
            $majorTeachers = $teacherAssign[$major];

            // Chỉ lấy 5 môn HK1 (semester_order = 1)
            $hk1Subjects = array_slice($majorSubjects, 0, 5);

            foreach ($classes as $cls) {
                $classId = $classIds[$cls[0]];
                foreach ($hk1Subjects as $si => $sub) {
                    $teacherCode = $majorTeachers[$si % count($majorTeachers)];
                    DB::table('class_subjects')->insert([
                        'student_class_id' => $classId,
                        'subject_id' => $subjectIds[$sub[0]],
                        'semester_id' => $sem1Id,
                        'teacher_id' => $staffIds[$teacherCode],
                        'room' => $rooms[array_rand($rooms)],
                        'status' => 'active',
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        }
        $this->command->info('✅ Phân công 50 lượt môn học cho 10 lớp (HK1)');

        $this->command->info('');
        $this->command->info('🎉 HOÀN TẤT TẠO DỮ LIỆU TEST!');
        $this->command->info('   📌 30 Nhân sự (10 cơ hữu + 20 thỉnh giảng)');
        $this->command->info('   📌 5 Chương trình đào tạo');
        $this->command->info('   📌 50 Môn học (10 × 5 ngành)');
        $this->command->info('   📌 10 Lớp học (2 × 5 ngành)');
        $this->command->info('   📌 150 Sinh viên (15 × 10 lớp)');
        $this->command->info('   📌 1 Năm học + 2 Học kỳ');
        $this->command->info('   📌 50 Phân công giảng dạy HK1');
    }

    /**
     * Loại bỏ dấu tiếng Việt
     */
    private function removeAccents(string $str): string
    {
        $str = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $str);
        $str = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $str);
        $str = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $str);
        $str = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $str);
        $str = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $str);
        $str = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $str);
        $str = preg_replace("/(đ)/", 'd', $str);
        $str = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $str);
        $str = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $str);
        $str = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $str);
        $str = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $str);
        $str = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $str);
        $str = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $str);
        $str = preg_replace("/(Đ)/", 'D', $str);
        return $str;
    }
}

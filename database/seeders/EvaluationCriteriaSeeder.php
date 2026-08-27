<?php

namespace Database\Seeders;

use App\Models\EvaluationCriteriaSet;
use App\Models\EvaluationCriteria;
use Illuminate\Database\Seeder;

class EvaluationCriteriaSeeder extends Seeder
{
    public function run(): void
    {
        // Kiểm tra đã có chưa
        if (EvaluationCriteriaSet::exists()) {
            $this->command?->info('Bộ tiêu chí đã tồn tại, bỏ qua.');
            return;
        }

        $set = EvaluationCriteriaSet::create([
            'name' => 'Tiêu chí đánh giá CB hàng tháng',
            'year' => date('Y'),
            'month' => null, // áp dụng cả năm
            'total_max_score' => 100,
            'is_active' => true,
        ]);

        $criteria = [
            [
                'title' => 'Chấp hành nội quy, kỷ luật lao động',
                'description' => 'Đi làm đúng giờ, chấp hành quy định của trường, trang phục gọn gàng, tác phong chuyên nghiệp',
                'max_score' => 20,
                'category' => 'Ý thức',
                'sort_order' => 0,
            ],
            [
                'title' => 'Hoàn thành nhiệm vụ được giao',
                'description' => 'Thực hiện đầy đủ, đúng hạn các nhiệm vụ chuyên môn và công việc được phân công',
                'max_score' => 35,
                'category' => 'Công việc',
                'sort_order' => 1,
            ],
            [
                'title' => 'Phối hợp và tinh thần đồng đội',
                'description' => 'Hỗ trợ đồng nghiệp, tham gia hoạt động tập thể, đóng góp ý kiến xây dựng',
                'max_score' => 25,
                'category' => 'Phối hợp',
                'sort_order' => 2,
            ],
            [
                'title' => 'Sáng tạo, cải tiến trong công việc',
                'description' => 'Đề xuất giải pháp mới, cải tiến quy trình, nâng cao chất lượng công việc',
                'max_score' => 20,
                'category' => 'Phát triển',
                'sort_order' => 3,
            ],
        ];

        foreach ($criteria as $c) {
            EvaluationCriteria::create(array_merge($c, [
                'criteria_set_id' => $set->id,
            ]));
        }

        $this->command?->info("Da tao bo tieu chi \"{$set->name}\" (100 diem, 4 tieu chi)");
    }
}

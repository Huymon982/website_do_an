<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('student')->index();
        });

        Schema::create('admin_contents', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40)->index();
            $table->string('title', 190);
            $table->text('description')->nullable();
            $table->json('data')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['type', 'sort_order']);
        });

        $groups = [
            ['Nhóm 1 · Sở thích và lĩnh vực nghề nghiệp', [
                ['Bạn yêu thích lĩnh vực nghề nghiệp nào nhất?', ['Công nghệ thông tin','Kinh tế – tài chính – kế toán','Marketing – truyền thông','Quản trị kinh doanh – nhân sự','Du lịch – khách sạn','Thiết kế – sáng tạo','Giáo dục – nghiên cứu','Chưa xác định']],
                ['Bạn thích thực hiện công việc nào nhất?', ['Phân tích số liệu và xử lý thông tin','Sáng tạo ý tưởng và thiết kế','Giao tiếp, tư vấn và thuyết phục','Lập trình và giải quyết vấn đề kỹ thuật','Tổ chức và quản lý công việc','Nghiên cứu và khám phá kiến thức mới']],
                ['Bạn mong muốn công việc tương lai có đặc điểm nào?', ['Chủ yếu làm việc với máy tính và công nghệ','Thường xuyên giao tiếp với mọi người','Có tính sáng tạo và đổi mới','Có tính tổ chức và quản lý','Có tính chuyên môn và nghiên cứu']],
            ]],
            ['Nhóm 2 · Đánh giá năng lực cá nhân', [
                ['Bạn đánh giá khả năng tư duy logic của mình như thế nào?', 'scale'],
                ['Khả năng phân tích và giải quyết vấn đề của bạn ở mức độ nào?', 'scale'],
                ['Bạn có khả năng tiếp thu và vận dụng kiến thức mới không?', 'scale'],
                ['Bạn đánh giá khả năng sáng tạo và đưa ra ý tưởng mới của mình như thế nào?', 'scale'],
                ['Bạn có khả năng làm việc độc lập và chủ động hoàn thành nhiệm vụ không?', 'scale'],
            ]],
            ['Nhóm 3 · Đánh giá kỹ năng và tính cách làm việc', [
                ['Bạn đánh giá kỹ năng giao tiếp và trình bày ý kiến của mình như thế nào?', ['Rất tốt','Tốt','Trung bình','Cần cải thiện']],
                ['Bạn có thích làm việc nhóm và phối hợp với người khác không?', ['Rất thích','Khá thích','Bình thường','Không thích']],
                ['Khi gặp một vấn đề khó khăn trong công việc, bạn thường làm gì?', ['Chủ động tìm cách giải quyết','Tìm kiếm tài liệu và thông tin hỗ trợ','Trao đổi với người có kinh nghiệm','Chờ hướng dẫn từ người khác']],
                ['Bạn thích môi trường làm việc nào?', ['Năng động, sáng tạo và thường xuyên thay đổi','Ổn định, có quy trình rõ ràng','Cạnh tranh, có nhiều cơ hội thăng tiến','Linh hoạt về thời gian và địa điểm','Chuyên môn sâu, tập trung nghiên cứu']],
                ['Bạn có sẵn sàng học hỏi kiến thức và kỹ năng mới để đáp ứng yêu cầu công việc không?', ['Rất sẵn sàng','Sẵn sàng','Cân nhắc','Không chắc chắn']],
            ]],
            ['Nhóm 4 · Mong muốn và giá trị nghề nghiệp', [
                ['Yếu tố nào quan trọng nhất khi bạn lựa chọn nghề nghiệp?', ['Thu nhập','Đam mê và sở thích','Cơ hội phát triển và thăng tiến','Sự ổn định','Phù hợp với năng lực bản thân','Giá trị đóng góp cho xã hội']],
                ['Bạn mong muốn đạt được điều gì trong sự nghiệp tương lai?', ['Trở thành chuyên gia trong lĩnh vực chuyên môn','Trở thành nhà quản lý hoặc lãnh đạo','Tự kinh doanh khởi nghiệp','Có công việc ổn định và lâu dài','Có cơ hội làm việc trong môi trường quốc tế']],
                ['Bạn mong muốn làm việc trong môi trường nào?', ['Doanh nghiệp tư nhân','Doanh nghiệp nhà nước','Công ty nước ngoài','Tổ chức giáo dục hoặc nghiên cứu','Tự kinh doanh','Chưa xác định']],
            ]],
            ['Nhóm 5 · Thông tin cá nhân và định hướng tương lai', [
                ['Bạn hiện đang theo học ngành nào?', 'text'],
                ['Bạn đã có kinh nghiệm thực tập, làm thêm hoặc tham gia dự án thực tế chưa?', ['Đã có kinh nghiệm thực tập','Đã từng làm thêm','Đã tham gia dự án thực tế','Chưa có kinh nghiệm']],
                ['Bạn mong muốn làm công việc gì sau khi tốt nghiệp?', 'text'],
                ['Theo bạn, bản thân đang thiếu những kỹ năng hoặc kiến thức nào để đạt được công việc mong muốn?', 'text'],
            ]],
        ];

        $rows = [];
        $order = 0;
        foreach ($groups as [$section, $questions]) {
            foreach ($questions as [$prompt, $definition]) {
                $kind = is_array($definition) ? 'choice' : $definition;
                $rows[] = ['type' => 'questions', 'title' => $prompt, 'description' => null,
                    'data' => json_encode(['section' => $section, 'kind' => $kind, 'options' => is_array($definition) ? $definition : []], JSON_UNESCAPED_UNICODE),
                    'is_active' => true, 'sort_order' => ++$order, 'created_at' => now(), 'updated_at' => now()];
            }
        }
        DB::table('admin_contents')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_contents');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};

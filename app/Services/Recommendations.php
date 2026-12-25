<?php

namespace App\Services;

use App\Models\AdminContent;
use App\Models\User;
use Illuminate\Support\Str;

class Recommendations
{
    public const TYPES = ['assessments', 'competencies', 'careers', 'skills', 'courses', 'roadmaps'];

    // Stable keys also identify saved resources when rankings change.
    private const TRACKS = [
        'web' => ['Lập trình web', 'công nghệ thông tin phần mềm lập trình code website máy tính html css javascript kỹ thuật ứng dụng developer cntt', 'Thiết kế giao diện', 'Tạo trang giới thiệu', 'Trang hoạt động trên điện thoại và máy tính, có điều hướng bằng bàn phím.', 'MDN Learn Web Development', 'https://developer.mozilla.org/en-US/docs/Learn_web_development'],
        'data' => ['Phân tích dữ liệu', 'toán dữ liệu thống kê phân tích số liệu logic excel python data tài chính báo cáo nghiên cứu', 'Trực quan hóa dữ liệu', 'Phân tích chi tiêu mẫu', 'Chọn đúng biểu đồ, giải thích xu hướng và chỉ ra một giới hạn của dữ liệu.', 'Kaggle Learn', 'https://www.kaggle.com/learn'],
        'design' => ['Thiết kế đồ họa', 'sáng tạo hình ảnh mỹ thuật thiết kế vẽ nghệ thuật màu sắc design đồ họa video', 'Bố cục và màu sắc', 'Thiết kế áp phích sự kiện', 'Thông điệp chính dễ đọc, bố cục rõ ràng và màu chữ đủ tương phản.', 'Canva Design School', 'https://www.canva.com/designschool/'],
        'marketing' => ['Marketing nội dung', 'marketing truyền thông kinh doanh quảng cáo viết nội dung bán hàng khách hàng mạng xã hội thương mại', 'Viết theo đối tượng', 'Lập kế hoạch truyền thông', 'Xác định đối tượng, thông điệp và cách đo phản hồi cho ba bài viết.', 'HubSpot Academy', 'https://academy.hubspot.com/'],
        'education' => ['Giáo dục và đào tạo', 'giáo dục sư phạm giảng dạy chia sẻ hướng dẫn giúp đỡ con người giao tiếp thuyết trình đào tạo', 'Giải thích và phản hồi', 'Dạy thử một chủ đề trong năm phút', 'Đưa ra ví dụ dễ hiểu và kiểm tra người học bằng hai câu hỏi.', 'Khan Academy', 'https://www.khanacademy.org/'],
        'project' => ['Điều phối dự án', 'quản trị quản lý tổ chức lãnh đạo nhóm kế hoạch dự án sự kiện điều phối hợp tác thời gian', 'Phân công và theo dõi tiến độ', 'Tổ chức một dự án nhóm nhỏ', 'Mỗi nhiệm vụ có người phụ trách, thời hạn và kết quả cần đạt.', 'Atlassian Team Playbook', 'https://www.atlassian.com/team-playbook'],
    ];

    private function terms(string $text): array
    {
        $words = str_word_count(strtolower(Str::ascii($text, 'vi')), 1);
        $terms = [];
        foreach ($words as $i => $word) {
            if (strlen($word) >= 3) $terms[$word] = 1;
            if ($i) $terms[$words[$i-1].' '.$word] = 3;
        }
        return $terms;
    }

    // Cosine similarity over words and adjacent word pairs, weighted by document frequency.
    private function rank(User $student): array
    {
        $docs = $df = $scores = [];
        foreach (self::TRACKS as $key => $track) {
            $docs[$key] = $this->terms($track[1]);
            foreach ($docs[$key] as $term => $_) $df[$term] = ($df[$term] ?? 0) + 1;
        }
        $query = [];
        foreach ([[$student->major, 2], [$student->interests, 2], [$student->learning_goal, 3],
                  [implode(' ', $student->assessment_answers ?? []), 1]] as [$text, $weight]) {
            foreach ($this->terms((string) $text) as $term => $value) {
                if (isset($df[$term])) $query[$term] = ($query[$term] ?? 0) + $weight * $value;
            }
        }
        foreach ($docs as $key => $doc) {
            $dot = $norm = 0;
            foreach ($doc as $term => $value) {
                $idf = 1 + log(count($docs) / $df[$term]);
                $dot += ($query[$term] ?? 0) * $value * $idf ** 2;
                $norm += ($value * $idf) ** 2;
            }
            // The query norm is constant across tracks.
            $scores[$key] = $dot / sqrt($norm);
        }
        arsort($scores);
        return array_keys(array_filter($scores));
    }

    public function forStudent(User $student, bool $allowAi = true): array
    {
        $matches = $this->rank($student);
        $ranked = null;
        if ($allowAi && ($matches || $student->assessment_answers) && config('services.recommendations.endpoint')) {
            // Restrict free text to the career vocabulary.
            $vocabulary = [];
            foreach (self::TRACKS as $track) {
                $vocabulary += $this->terms($track[1]);
            }
            $signals = [];
            foreach (['major', 'interests', 'learning_goal', 'assessment_answers'] as $field) {
                $text = implode(' ', (array) $student->$field);
                $signals[$field] = array_keys(array_intersect_key($this->terms($text), $vocabulary));
            }
            // Rebuild the same group/question indices used by the survey.
            if ($student->assessment_answers) {
                $groups = AdminContent::where('type', 'questions')->where('is_active', true)
                    ->orderBy('sort_order')->get()
                    ->groupBy(fn ($q) => $q->data['section'] ?? 'Khảo sát')->values();
                foreach ($groups as $gi => $questions) {
                    foreach ($questions as $qi => $question) {
                        $answer = $student->assessment_answers["q{$gi}_{$qi}"] ?? null;
                        $kind = $question->data['kind'] ?? '';
                        if (($kind === 'scale' && in_array((string) $answer, ['1','2','3','4','5'], true))
                            || ($kind === 'choice' && is_string($answer) && in_array($answer, $question->data['options'] ?? [], true))) {
                            $signals['survey'][] = [mb_substr($question->title, 0, 150), mb_substr((string) $answer, 0, 120)];
                        }
                        if (count($signals['survey'] ?? []) >= 30) break 2;
                    }
                }
            }
            if ($matches || !empty($signals['survey'])) {
                $ranked = app(AiRanker::class)->rank($signals, array_map(fn ($track) => $track[0], self::TRACKS));
            }
        }
        $keys = array_slice($ranked['ids'] ?? $matches, 0, 3);
        $result = ['analysis' => $ranked['analysis'] ?? null, 'personalized' => (bool) ($matches || $ranked), 'source' => $ranked ? 'ai' : 'local'];
        foreach (self::TYPES as $type) {
            $result[$type] = array_map(fn ($key) => $this->item($key, $type), $keys);
        }
        return $result;
    }

    public function resourcesFor(string $topic): array
    {
        $student = new User(['interests' => $topic]);
        return array_map(fn ($key) => $this->item($key, 'courses'), array_slice($this->rank($student), 0, 2));
    }

    public function catalog(string $type): array
    {
        $counts = [];
        foreach (\Illuminate\Support\Facades\DB::table('assessment_reports')->whereNotNull('result')->select('result')->cursor() as $report) {
            $result = json_decode($report->result, true);
            foreach ($result[$type] ?? [] as $row) {
                // Keep student answers and personalized analysis out of the admin lists.
                $label = match ($type) {
                    'assessments' => 'Bài khảo sát đã phân tích',
                    'skills' => 'Kỹ năng cần rèn',
                    'competencies' => 'Tiêu chí thực hành',
                    'roadmaps' => 'Kế hoạch 4 tuần',
                    default => $row['title'],
                };
                $counts[$label] = ($counts[$label] ?? 0) + 1;
            }
        }
        arsort($counts);
        $rows = [];
        foreach ($counts as $label => $count) {
            $rows[] = ['title'=>(string) $label, 'description'=>"$count lượt", 'track'=>'Báo cáo đã lưu'];
        }
        return $rows;
    }

    private function item(string $key, string $type): array
    {
        [$career, , $skill, $task, $criteria, $course, $url] = self::TRACKS[$key];
        [$title, $description] = match ($type) {
            'assessments' => [$task, "Tự đánh giá sản phẩm theo tiêu chí sau. $criteria"],
            'competencies' => [$skill, $criteria],
            'careers' => [$career, "Thử sức với bài tập “{$task}” để khám phá mức độ phù hợp."],
            'skills' => [$skill, "Thực hành qua bài tập “{$task}”."],
            'courses' => [$course, "Tìm hiểu và luyện tập kỹ năng “{$skill}”."],
            'roadmaps' => [$career, "Tuần 1 tìm hiểu {$skill} qua $course. Tuần 2 thực hành “{$task}”. Tuần 3 xin phản hồi và cải thiện sản phẩm."],
        };
        return ['id' => $key, 'title' => $title, 'description' => $description, 'track' => $career,
            'data' => $type === 'courses' ? ['url' => $url] : ['tags' => [$skill]]];
    }
}

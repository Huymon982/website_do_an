<?php

namespace App\Services;

use App\Models\AdminContent;
use Illuminate\Validation\ValidationException;

class Survey
{
    public static function questions(): array
    {
        $items = AdminContent::where('type', 'questions')->where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->get()
            ->groupBy(fn ($item) => $item->data['section'] ?? 'Khảo sát')->values();
        $out = [];
        foreach ($items as $gi => $group) {
            foreach ($group as $qi => $item) {
                $out["q{$gi}_{$qi}"] = $item;
            }
        }
        return $out;
    }

    public static function version(array $questions): string
    {
        return hash('sha256', json_encode(array_map(fn ($q) => [$q->id, $q->title, $q->data], $questions)));
    }

    public static function validate(array $questions, array $answers, bool $complete): array
    {
        if (!$questions || array_diff_key($answers, $questions)) {
            throw ValidationException::withMessages(['answers'=>'Bộ câu hỏi đã thay đổi. Hãy tải lại trang.']);
        }
        $clean = [];
        foreach ($questions as $key => $q) {
            $value = trim((string) ($answers[$key] ?? ''));
            if ($value === '' && !$complete) continue;
            $options = $q->data['options'] ?? [];
            $kind = $q->data['kind'] ?? '';
            if ($kind === 'choice' && !in_array($value, $options, true)) {
                $index = array_search($value, $q->data['options_en'] ?? [], true);
                if ($index !== false) $value = $options[$index] ?? '';
            }
            if ($value === '' || ($kind === 'choice' && !in_array($value, $options, true))
                || ($kind === 'scale' && !in_array($value, ['1','2','3','4','5'], true))) {
                throw ValidationException::withMessages(['answers'=>"Cần kiểm tra câu hỏi “{$q->title}”."]);
            }
            $clean[$key] = $value;
        }
        return $clean;
    }
}
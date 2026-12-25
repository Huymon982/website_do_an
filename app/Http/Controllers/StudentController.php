<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\Survey;
use App\Services\SurveyAnalysis;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.unique' => 'Email này đã được đăng ký.',
            'password.min' => 'Mật khẩu cần có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận chưa khớp.',
        ]);

        $user = \App\Models\User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return response()->json(['message' => 'Tạo tài khoản thành công.', 'student' => $this->studentData($user)], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email hoặc mật khẩu chưa chính xác.']);
        }

        $request->session()->regenerate();
        return response()->json(['message' => 'Đăng nhập thành công.', 'student' => $this->studentData($request->user())]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Bạn đã đăng xuất.']);
    }

    public function data(Request $request): JsonResponse
    {
        return response()->json(['student' => $this->studentData($request->user())]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email,'.$request->user()->id],
            'school' => ['nullable', 'string', 'max:190'],
            'major' => ['nullable', 'string', 'max:190'],
            'study_year' => ['nullable', 'string', 'max:40'],
            'interests' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->user()->fill($data)->save();
        return response()->json(['message' => 'Đã cập nhật hồ sơ.', 'recommendations' => app(\App\Services\Recommendations::class)->forStudent($request->user()), 'student' => $this->studentData($request->user()->fresh())]);
    }

    public static function reports(int $userId)
    {
        return DB::table('assessment_reports')->where('user_id', $userId)->latest('id')->get()
            ->map(function ($row) {
                $row->snapshot = json_decode($row->snapshot, true);
                $row->result = json_decode($row->result ?? 'null', true);
                $row->created_at = \Illuminate\Support\Carbon::parse($row->created_at)->toISOString();
                return $row;
            });
    }

    public function saveAssessment(Request $request): JsonResponse
    {
        $data = $request->validate([
            'answers' => ['present', 'array', 'max:100'],
            'answers.*' => ['nullable', 'string', 'max:2000'],
            'completed' => ['required', 'boolean'],
            'revision' => ['required', 'integer', 'min:0'],
            'version' => ['required', 'string'],
        ]);
        $questions = Survey::questions();
        $version = Survey::version($questions);
        abort_if($version !== $data['version'], 409, 'Bộ câu hỏi đã thay đổi. Hãy tải lại trang.');
        $answers = Survey::validate($questions, $data['answers'], $data['completed']);
        $user = $request->user();
        $revision = (int) $data['revision'] + 1;
        $id = DB::transaction(function () use ($user, $data, $version, $answers, $revision, $questions) {
            $updated = DB::table('users')->where('id', $user->id)->where('survey_revision', $data['revision'])
                ->update(['survey_revision'=>$revision, 'survey_version'=>$version,
                    'assessment_answers'=>json_encode($answers, JSON_THROW_ON_ERROR),
                    'assessment_completed_at'=>$data['completed'] ? now() : null, 'updated_at'=>now()]);
            abort_unless($updated, 409, 'Bài đã được lưu ở phiên khác. Hãy tải lại trang để tránh ghi đè.');
            if (!$data['completed']) return null;
            $items = [];
            foreach ($questions as $key => $q) {
                $items[] = ['question'=>$q->title, 'kind'=>$q->data['kind'], 'answer'=>$answers[$key]];
            }
            $snapshot = ['items'=>$items, 'major'=>$user->major, 'interests'=>$user->interests, 'goal'=>$user->learning_goal];
            return DB::table('assessment_reports')->insertGetId([
                'user_id'=>$user->id, 'revision'=>$revision, 'snapshot'=>json_encode($snapshot, JSON_THROW_ON_ERROR),
                'created_at'=>now(), 'updated_at'=>now(),
            ]);
        });
        return response()->json(['student'=>$this->studentData($user->refresh()),
            'report'=>$id ? self::reports($user->id)->firstWhere('id', $id) : null]);
    }

    public function analyze(Request $request, int $id, SurveyAnalysis $service): JsonResponse
    {
        $query = DB::table('assessment_reports')->where('user_id', $request->user()->id)->where('id', $id);
        $report = $query->first();
        abort_unless($report, 404);
        if (!$report->result) {
            $result = $service->generate(json_decode($report->snapshot, true));
            if (!$result) {
                return response()->json(['message'=>'Đã lưu bài. AI chưa trả về phân tích đầy đủ. Bạn có thể thử lại trong Lịch sử.'], 503);
            }
            (clone $query)->whereNull('result')->update(['result'=>json_encode($result, JSON_THROW_ON_ERROR),
                'model'=>config('services.recommendations.model'), 'updated_at'=>now()]);
        }
        return response()->json(['recommendations'=>json_decode($query->value('result'), true)]);
    }

    public function saveGoal(Request $request): JsonResponse
    {
        $data = $request->validate(['goal' => ['nullable', 'string', 'max:2000']]);
        $request->user()->update(['learning_goal' => $data['goal']]);
        return response()->json(['message' => 'Đã lưu mục tiêu học tập.', 'recommendations' => app(\App\Services\Recommendations::class)->forStudent($request->user())]);
    }

    private function studentData(\App\Models\User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'school' => $user->school,
            'major' => $user->major,
            'study_year' => $user->study_year,
            'interests' => $user->interests,
            'revision' => (int) $user->survey_revision,
            'answers' => $user->assessment_answers ?? [],
            'completed_at' => $user->assessment_completed_at?->toISOString(),
            'goal' => $user->learning_goal,
        ];
    }
}

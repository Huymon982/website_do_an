<?php

namespace App\Http\Controllers;

use App\Models\AdminContent;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\Recommendations;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private const TYPES = ['questions', 'system'];

    private function guard(Request $request): void
    {
        abort_unless($request->user()?->role === 'admin', 403, 'Bạn không có quyền quản trị.');
    }

    public function dashboard(Request $request)
    {
        $this->guard($request);
        return view('admin-dashboard', [
            'stats' => [
                'students' => User::where('role', 'student')->count(),
                'admins' => User::where('role', 'admin')->count(),
                'assessments' => DB::table('assessment_reports')->count(),
                'content' => AdminContent::whereIn('type', self::TYPES)->where('is_active', true)->count(),
            ],
            'admin' => $request->user(),
        ]);
    }

    public function backup(Request $request)
    {
        $this->guard($request);
        $backup = [
            'application' => 'chạm',
            'created_at' => now()->toIso8601String(),
            'students' => User::query()->get(['id', 'name', 'email', 'role', 'school', 'major', 'study_year', 'interests', 'assessment_answers', 'assessment_completed_at', 'learning_goal', 'created_at'])->toArray(),
            'content' => AdminContent::where('type', '!=', 'ai')->orderBy('type')->orderBy('sort_order')->get()->toArray(),
        ];
        return response()->streamDownload(function () use ($backup) {
            echo json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        }, 'cham-backup-'.now()->format('Y-m-d-His').'.json', ['Content-Type' => 'application/json; charset=UTF-8']);
    }

    public function index(Request $request, string $type): JsonResponse
    {
        $this->guard($request);
        if (in_array($type, Recommendations::TYPES, true)) {
            $search = trim((string) $request->query('search', ''));
            $rows = collect(app(Recommendations::class)->catalog($type))
                ->filter(fn ($row) => $search === '' || mb_stripos(implode(' ', [
                    $row['title'], $row['description'], $row['track'],
                ]), $search) !== false)->values();

            return response()->json(['data' => $rows, 'total' => $rows->count(),
                'current_page' => 1, 'last_page' => 1]);
        }
        abort_unless(in_array($type, [...self::TYPES, 'students', 'admins', 'reports'], true), 404);
        $search = trim((string) $request->query('search', ''));

        if (in_array($type, ['students', 'admins'], true)) {
            $role = $type === 'admins' ? 'admin' : 'student';
            $rows = User::where('role', $role)
                ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
                ->orderBy('name')->paginate(30);
            return response()->json($rows->through(fn (User $user) => [
                'id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role,
                'school' => $user->school, 'major' => $user->major, 'study_year' => $user->study_year,
                'completed' => (bool) $user->assessment_completed_at, 'created_at' => $user->created_at?->toDateString(),
            ]));
        }

        if ($type === 'reports') {
            $postgres = DB::getDriverName() === 'pgsql';
            $major = $postgres ? "snapshot->>'major'" : "json_extract(snapshot, '$.major')";
            $month = $postgres ? "to_char(created_at, 'YYYY-MM')" : "strftime('%Y-%m', created_at)";
            return response()->json([
                'completed' => DB::table('assessment_reports')->count(),
                'by_major' => DB::table('assessment_reports')->selectRaw("COALESCE(NULLIF($major, ''), 'Chưa cập nhật') as label, COUNT(*) as total")->groupBy('major')->orderByDesc('total')->limit(12)->get(),
                'monthly' => DB::table('assessment_reports')->selectRaw("$month as label, COUNT(*) as total")->groupBy('label')->orderBy('label')->limit(12)->get(),
                'career_content' => count(app(Recommendations::class)->catalog('careers')),
            ]);
        }

        $rows = AdminContent::where('type', $type)
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")))
            ->orderBy('sort_order')->orderByDesc('id')->paginate(50);

        $rows->getCollection()->transform(fn (AdminContent $item) => $this->safeItem($item));
        return response()->json($rows);
    }

    public function store(Request $request, string $type): JsonResponse
    {
        $this->guard($request);
        abort_unless(in_array($type, [...self::TYPES, 'students', 'admins'], true), 404);

        if (in_array($type, ['students', 'admins'], true)) {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:190', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8'],
                'role' => ['required', Rule::in([$type === 'admins' ? 'admin' : 'student'])],
            ]);
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
            $user->role = $data['role'];
            $user->save();
            return response()->json(['message' => 'Đã tạo tài khoản.', 'item' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role]], 201);
        }

        $data = $this->validateContent($request, $type);
        $item = AdminContent::create(['type' => $type, ...$data]);
        $item->save();
        return response()->json(['message' => 'Đã tạo nội dung.', 'item' => $this->safeItem($item)], 201);
    }

    public function update(Request $request, string $type, int $id): JsonResponse
    {
        $this->guard($request);
        if (in_array($type, ['students', 'admins'], true)) {
            $user = User::where('role', $type === 'admins' ? 'admin' : 'student')->findOrFail($id);
            $data = $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
                'password' => ['nullable', 'string', 'min:8'],
            ]);
            $user->name = $data['name'];
            $user->email = $data['email'];
            if (filled($data['password'] ?? null)) $user->password = $data['password'];
            $user->save();
            return response()->json(['message' => 'Đã cập nhật tài khoản.']);
        }

        abort_unless(in_array($type, self::TYPES, true), 404);
        $item = AdminContent::where('type', $type)->findOrFail($id);
        $item->fill($this->validateContent($request, $type));
        $item->save();
        return response()->json(['message' => 'Đã cập nhật nội dung.', 'item' => $this->safeItem($item)]);
    }

    public function destroy(Request $request, string $type, int $id): JsonResponse
    {
        $this->guard($request);
        if (in_array($type, ['students', 'admins'], true)) {
            $user = User::where('role', $type === 'admins' ? 'admin' : 'student')->findOrFail($id);
            abort_if($user->is($request->user()), 422, 'Không thể xóa tài khoản đang đăng nhập.');
            if ($type === 'admins') {
                abort_if(User::where('role', 'admin')->count() <= 1, 422, 'Cần giữ lại ít nhất một tài khoản quản trị.');
            }
            $user->delete();
        } else {
            abort_unless(in_array($type, self::TYPES, true), 404);
            AdminContent::where('type', $type)->findOrFail($id)->delete();
        }
        return response()->json(['message' => 'Đã xóa mục đã chọn.']);
    }

    private function validateContent(Request $request, string $type): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:10000'],
            'data' => ['nullable', 'array'],
            'data.*' => ['nullable'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
        if ($type === 'questions') {
            $rules['data.section'] = ['required', 'string', 'max:190'];
            $rules['data.kind'] = ['required', Rule::in(['choice', 'scale', 'text'])];
            $rules['data.options'] = ['nullable', 'array', 'max:20'];
            $rules['data.options.*'] = ['string', 'max:500'];
        }
        $data = $request->validate($rules);
        return [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'data' => $data['data'] ?? [],
            'is_active' => (bool) $data['is_active'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ];
    }

    private function safeItem(AdminContent $item): array
    {
        $data = $item->data ?? [];

        return ['id' => $item->id, 'type' => $item->type, 'title' => $item->title, 'description' => $item->description,
            'data' => $data, 'is_active' => $item->is_active, 'sort_order' => $item->sort_order,
            'created_at' => $item->created_at?->toDateString()];
    }
}

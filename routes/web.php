<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Models\AdminContent;

Route::get('/login', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin' ? redirect()->route('admin.dashboard') : redirect('/');
    }
    return view('student-auth');
})->name('login');
Route::get('/student/login', fn () => redirect()->route('login'));

Route::get('/', function () {
    if (auth()->user()?->role === 'admin') return redirect()->route('admin.dashboard');
    $questionGroups = AdminContent::where('type', 'questions')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
        ->groupBy(fn ($item) => $item->data['section'] ?? 'Khảo sát')
        ->map(fn ($items, $section) => [
            'title' => $section,
            'title_en' => $items->first()?->data['section_en'] ?? null,
            'hint' => 'Chọn câu trả lời phù hợp nhất với bạn.',
            'hint_en' => $items->first()?->data['hint_en'] ?? null,
            'qs' => $items->map(fn ($item) => [
                'q' => $item->title,
                'q_en' => $item->data['question_en'] ?? $item->data['title_en'] ?? null,
                'o' => ($item->data['kind'] ?? '') === 'choice' ? ($item->data['options'] ?? []) : null,
                'o_en' => $item->data['options_en'] ?? null,
                'scale' => ($item->data['kind'] ?? '') === 'scale',
                'text' => ($item->data['kind'] ?? '') === 'text',
                'placeholder' => 'Nhập câu trả lời...',
                'placeholder_en' => $item->data['placeholder_en'] ?? 'Type your answer...',
            ])->values()->all(),
        ])->values()->all();
    $questions = \App\Services\Survey::questions();
    $version = \App\Services\Survey::version($questions);
    $student = auth()->user();
    if ($student->survey_version && $student->survey_version !== $version) {
        $student->assessment_answers = [];
        $student->assessment_completed_at = null;
    }
    $publicContent = app(\App\Services\Recommendations::class)->forStudent($student, false);
    $reports = \App\Http\Controllers\StudentController::reports($student->id);
    if ($student->assessment_completed_at && isset($reports[0]) && $reports[0]->revision == $student->survey_revision && $reports[0]->result) {
        $publicContent = $reports[0]->result;
    }
    return view('welcome', ['student' => auth()->user(), 'adminQuestionGroups' => $questionGroups, 'publicContent' => $publicContent, 'surveyVersion' => $version, 'reports' => $reports]);
})->middleware('auth');

Route::get('/admin', function () {
    if (! auth()->check()) return redirect()->route('login', ['admin' => 1]);
    return app(AdminController::class)->dashboard(request());
})->name('admin.dashboard');
Route::get('/admin/data/{type}', [AdminController::class, 'index'])->name('admin.data');
Route::get('/admin/backup', [AdminController::class, 'backup'])->name('admin.backup');
Route::post('/admin/data/{type}', [AdminController::class, 'store'])->name('admin.store');
Route::put('/admin/data/{type}/{id}', [AdminController::class, 'update'])->name('admin.update');
Route::delete('/admin/data/{type}/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');

Route::post('/student/register', [StudentController::class, 'register'])->middleware('guest')->name('student.register');
Route::post('/student/login', [StudentController::class, 'login'])->middleware('guest')->name('student.login');
Route::post('/student/logout', [StudentController::class, 'logout'])->middleware('auth')->name('student.logout');
Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::post('/advice', \App\Http\Controllers\AdviceController::class)->middleware('throttle:15,1')->name('advice');
    Route::get('/data', [StudentController::class, 'data'])->name('data');
    Route::put('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
    Route::post('/reports/{id}/analyze', [StudentController::class, 'analyze'])->middleware('throttle:8,1')->name('analyze');
    Route::put('/assessment', [StudentController::class, 'saveAssessment'])->name('assessment.save');
    Route::put('/goal', [StudentController::class, 'saveGoal'])->name('goal.save');
});

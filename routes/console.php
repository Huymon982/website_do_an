<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('cham:make-admin {email}', function (string $email) {
    $user = \App\Models\User::where('email', $email)->first();
    if (! $user) {
        $this->error('Không tìm thấy tài khoản. Hãy đăng ký tài khoản trước.');
        return 1;
    }
    $user->role = 'admin';
    $user->save();
    $this->info("Đã cấp quyền quản trị cho {$user->email}.");
    return 0;
})->purpose('Cấp quyền quản trị cho tài khoản sinh viên đã đăng ký');

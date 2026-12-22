<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * Ganti password admin langsung dari server (tanpa email reset).
 * Password diketik di prompt tersembunyi, tidak lewat argumen, agar tidak
 * tersimpan di riwayat shell. Semua sesi lain akun itu ikut dikeluarkan.
 */
class AdminPasswordCommand extends Command
{
    protected $signature = 'antaraya:admin-password {username : Username atau email akun admin}';

    protected $description = 'Ganti password akun admin (minimal 12 karakter)';

    public function handle(ActivityLogService $activityLog): int
    {
        $login = (string) $this->argument('username');
        $user = User::query()->where('username', $login)->orWhere('email', $login)->first();

        if (! $user) {
            $this->error("Akun \"{$login}\" tidak ditemukan.");

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password baru (minimal 12 karakter)');
        $confirmation = (string) $this->secret('Ulangi password baru');

        $validator = Validator::make(
            ['password' => $password, 'password_confirmation' => $confirmation],
            ['password' => ['required', 'confirmed', Password::min(12)]],
            [],
            ['password' => 'password'],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();

        // Sesi database akun ini dihapus agar login lama tidak berlaku lagi.
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }

        $activityLog->record('admin.password_changed_cli', causer: $user);

        $this->info("Password untuk \"{$user->username}\" berhasil diganti.");

        return self::SUCCESS;
    }
}

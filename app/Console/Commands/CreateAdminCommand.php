<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Membuat akun admin pertama di server (pengganti AdminUserSeeder di production).
 * Semua data diminta lewat prompt; password diketik tersembunyi agar tidak
 * tersimpan di riwayat shell.
 */
class CreateAdminCommand extends Command
{
    protected $signature = 'antaraya:create-admin';

    protected $description = 'Buat akun admin baru secara interaktif (password minimal 12 karakter)';

    public function handle(ActivityLogService $activityLog): int
    {
        $data = [
            'name' => trim((string) $this->ask('Nama lengkap')),
            'username' => trim((string) $this->ask('Username (huruf, angka, - atau _)')),
            'email' => mb_strtolower(trim((string) $this->ask('Email'))),
            'password' => (string) $this->secret('Password (minimal 12 karakter)'),
            'password_confirmation' => (string) $this->secret('Ulangi password'),
        ];

        // Aturan sama dengan form Profil admin, ditambah password minimal 12 karakter.
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', Rule::unique('users', 'username')],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::min(12)],
        ], [], [
            'name' => 'nama', 'username' => 'username', 'email' => 'email', 'password' => 'password',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $user = new User();
        $user->forceFill([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'admin',
            'is_active' => true,
        ])->save();

        $activityLog->record('admin.created_cli', causer: $user);

        $this->info("Akun admin \"{$user->username}\" berhasil dibuat. Login di ".route('admin.login'));

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:create')]
#[Description('Buat akun administrator pertama untuk dashboard undangan.')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        if (! app()->isLocal()) {
            $this->error('Perintah ini hanya dapat dijalankan di environment lokal.');

            return self::FAILURE;
        }

        if (User::query()->where('is_admin', true)->exists()) {
            $this->error('Akun administrator sudah tersedia.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nama administrator'));
        $email = strtolower(trim((string) $this->ask('Email administrator')));

        if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Nama dan alamat email yang valid wajib diisi.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('Email tersebut sudah digunakan oleh akun lain.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password administrator (minimal 12 karakter)');
        $passwordConfirmation = (string) $this->secret('Ulangi password administrator');

        if (strlen($password) < 12 || ! hash_equals($password, $passwordConfirmation)) {
            $this->error('Password harus minimal 12 karakter dan kedua input harus sama.');

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'is_admin' => true,
        ]);

        $this->info('Akun administrator berhasil dibuat.');

        return self::SUCCESS;
    }
}

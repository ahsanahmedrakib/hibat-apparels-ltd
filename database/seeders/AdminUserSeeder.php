<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use InvalidArgumentException;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (blank($email) && blank($password)) {
            $this->command?->warn('Admin account not seeded; set ADMIN_EMAIL and ADMIN_PASSWORD to enable it.');

            return;
        }

        if (! is_string($email) || ! is_string($password) || blank($email) || blank($password)) {
            throw new RuntimeException('Both ADMIN_EMAIL and ADMIN_PASSWORD must be configured to seed an admin account.');
        }

        $email = Str::lower(trim($email));

        $validator = Validator::make([
            'email' => $email,
            'password' => $password,
        ], [
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', Password::min(12)],
        ]);

        if ($validator->fails()) {
            throw new InvalidArgumentException('Invalid admin seed configuration: '.$validator->errors()->first());
        }

        $admin = User::query()->firstOrNew(['email' => $email]);
        $admin->name = 'Site Administrator';
        $admin->password = $password;
        $admin->is_admin = true;
        $admin->save();

        $this->command?->info('Administrator account seeded.');
    }
}

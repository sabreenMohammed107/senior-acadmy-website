<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/* Admin panel account. Credentials come from ADMIN_NAME, ADMIN_EMAIL and ADMIN_PASSWORD in .env (config/app.php). */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('app.admin.email');
        $password = config('app.admin.password');

        if (! $email || ! $password) {
            $this->command?->warn('AdminUserSeeder skipped: set ADMIN_EMAIL and ADMIN_PASSWORD in .env.');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => config('app.admin.name'),
            'is_admin' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ]);
        if (! $user->exists) {
            $user->password = $password; // hashed by the model cast; an existing password is never overwritten
        }
        $user->save();
    }
}

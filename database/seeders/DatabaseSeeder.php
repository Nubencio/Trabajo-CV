<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['key' => 'sebastian', 'name' => 'Sebastian Adriazola', 'email' => 'sebastian@example.test'],
            ['key' => 'diego', 'name' => 'Diego Garcia', 'email' => 'diego@example.test'],
        ];

        foreach ($members as $member) {
            $password = config('demo.member_passwords.'.$member['key']);
            if (! is_string($password) || mb_strlen($password) < 12) {
                throw new \RuntimeException('Set the local demo password for '.$member['key'].' in .env (minimum 12 characters).');
            }

            $user = User::updateOrCreate(
                ['email' => $member['email']],
                ['name' => $member['name'], 'password' => $password],
            );

            $user->profile()->firstOrCreate([], [
                'full_name' => $member['name'],
                'headline' => null,
                'photo_url' => null,
                'bio' => null,
                'education' => null,
            ]);
        }
    }
}

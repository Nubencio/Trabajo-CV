<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'key' => 'sebastian',
                'name' => 'Sebastian Israel Adriazola Libano',
                'email' => 'sebastian@example.test',
                'profile' => [
                    'full_name' => 'Sebastian Israel Adriazola Libano',
                    'headline' => 'Estudiante de Ingeniería Civil Informática',
                    'photo_url' => null,
                    'bio' => 'Programador con ambiciones.',
                    'education' => 'Ingeniería Civil Informática — Universidad de Playa Ancha. En curso; ingreso 2024.',
                ],
                'courses' => [
                    ['title' => 'Ecuaciones Diferenciales', 'institution' => 'Universidad de Playa Ancha', 'completed_at' => null],
                    ['title' => 'Modelo y Sistemas de Datos', 'institution' => 'Universidad de Playa Ancha', 'completed_at' => null],
                    ['title' => 'Programación Avanzada y Estructura de Datos', 'institution' => 'Universidad de Playa Ancha', 'completed_at' => null],
                ],
                'skills' => [
                    ['name' => 'Inglés', 'level' => 'Comprende textos y puede mantener una conversación; ampliando vocabulario.'],
                    ['name' => 'Python', 'level' => 'Intermedio'],
                    ['name' => 'C', 'level' => 'Intermedio'],
                    ['name' => 'C++', 'level' => 'Intermedio'],
                    ['name' => 'HTML', 'level' => 'Intermedio'],
                    ['name' => 'CSS', 'level' => 'Intermedio'],
                    ['name' => 'JavaScript', 'level' => 'Intermedio'],
                    ['name' => 'MySQL', 'level' => 'Intermedio'],
                    ['name' => 'PHP', 'level' => 'Intermedio'],
                    ['name' => 'Java', 'level' => 'Intermedio'],
                ],
            ],
            [
                'key' => 'diego',
                'name' => 'Diego Iván Garcia Delgado',
                'email' => 'diego@example.test',
                'profile' => [
                    'full_name' => 'Diego Iván Garcia Delgado',
                    'headline' => 'Estudiante de Ingeniería Civil Informática, tercer año',
                    'photo_url' => null,
                    'bio' => 'Soy estudiante de la Universidad de Playa Ancha y curso el tercer año. Manejo programación en C y C++, además de tener una sólida base en matemáticas universitarias aplicadas.',
                    'education' => 'Ingeniería Civil Informática — Universidad de Playa Ancha. En curso; tercer año.',
                ],
                'courses' => [
                    ['title' => 'Ecuaciones Diferenciales', 'institution' => 'Universidad de Playa Ancha', 'completed_at' => null],
                    ['title' => 'Programación Estructurada', 'institution' => 'Universidad de Playa Ancha', 'completed_at' => null],
                    ['title' => 'Programación Avanzada', 'institution' => 'Universidad de Playa Ancha', 'completed_at' => null],
                    ['title' => 'Estructura de Datos', 'institution' => 'Universidad de Playa Ancha', 'completed_at' => null],
                    ['title' => 'Electromagnetismo', 'institution' => 'Universidad de Playa Ancha', 'completed_at' => null],
                    ['title' => 'Física General Mecánica', 'institution' => 'Universidad de Playa Ancha', 'completed_at' => null],
                ],
                'skills' => [
                    ['name' => 'Inglés', 'level' => 'Inicial'],
                    ['name' => 'C', 'level' => 'Intermedio'],
                    ['name' => 'C++', 'level' => 'Intermedio'],
                    ['name' => 'HTML', 'level' => 'Intermedio'],
                    ['name' => 'Python', 'level' => 'Intermedio'],
                    ['name' => 'CSS', 'level' => 'Intermedio'],
                    ['name' => 'JavaScript', 'level' => 'Intermedio'],
                    ['name' => 'MySQL', 'level' => 'Intermedio'],
                    ['name' => 'PHP', 'level' => 'Intermedio'],
                    ['name' => 'Java', 'level' => 'Intermedio'],
                ],
            ],
        ];

        foreach ($members as $member) {
            $password = config('demo.member_passwords.'.$member['key']);
            if (! is_string($password) || mb_strlen($password) < 5) {
                throw new \RuntimeException('Set the local demo password for '.$member['key'].' in .env (minimum 5 characters).');
            }

            $user = User::updateOrCreate(
                ['email' => $member['email']],
                ['name' => $member['name'], 'password' => $password],
            );

            $profile = $user->profile()->firstOrCreate([], [
                'full_name' => $member['name'],
                'headline' => null,
                'photo_url' => null,
                'bio' => null,
                'education' => null,
            ]);

            if ($member['profile'] !== null && $profile->headline === null && $profile->bio === null && $profile->education === null) {
                $profile->update($member['profile']);
            }

            if ($member['courses'] !== [] && ! $profile->courses()->exists()) {
                foreach ($member['courses'] as $course) {
                    $profile->courses()->create($course);
                }
            }

            if ($member['skills'] !== []) {
                foreach ($member['skills'] as $skill) {
                    $profile->skills()->firstOrCreate(
                        ['name' => $skill['name']],
                        ['level' => $skill['level']],
                    );
                }
            }
        }
    }
}

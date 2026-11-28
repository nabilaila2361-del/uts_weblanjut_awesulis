<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            User::factory()->raw([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]),
        );

        TeamMember::query()->updateOrCreate(
            ['is_master' => true],
            [
                'name' => 'Anda',
                'nim' => null,
                'description' => 'Saya bertanggung jawab sebagai master dan pengelola proyek kelompok.',
                'photo_path' => 'images/master.jpeg',
            ],
        );

        TeamMember::query()->firstOrCreate(
            ['is_master' => false, 'name' => 'Anggota 1'],
            [
                'description' => 'Berkontribusi dalam pengembangan fitur dan tampilan aplikasi.',
            ],
        );
    }
}

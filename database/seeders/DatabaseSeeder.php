<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Client Demo', 'email' => 'client@example.com', 'password' => 'password', 'role' => 'client']);

        foreach ([['Rani Video Editor', 'rani@example.com'], ['Bayu Motion', 'bayu@example.com']] as [$name, $email]) {
            $e = User::create(['name' => $name, 'email' => $email, 'password' => 'password', 'role' => 'editor',
                'bio' => 'Editor video untuk konten sosmed, YouTube, dan wedding.']);
            $e->services()->create(['title' => 'Edit Reels/TikTok (maks 60 detik)', 'description' => 'Cut, subtitle, musik, color grading dasar.', 'price' => 75000, 'delivery_days' => 2]);
            $e->services()->create(['title' => 'Edit YouTube (5-10 menit)', 'description' => 'Cut, transisi, subtitle, thumbnail opsional.', 'price' => 250000, 'delivery_days' => 4]);
            $e->samples()->create(['title' => 'Contoh hasil edit', 'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ']);
        }
    }
}

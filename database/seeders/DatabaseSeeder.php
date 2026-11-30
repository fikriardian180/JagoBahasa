<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (diambil dari .env / Render Environment Variables)
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if ($adminEmail && $adminPassword) {
            User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => env('ADMIN_NAME', 'Administrator JagoBahasa'),
                    'password' => Hash::make($adminPassword),
                    'role' => 'admin',
                ]
            );
        }

        // 2. Akun Demo Guru (Teacher)
        $teacher = User::updateOrCreate(
            ['email' => 'guru@jagobahasa.test'],
            [
                'name' => 'Ustadz Malik Adnan (Demo Teacher)',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
            ]
        );

        // 3. Akun Demo Murid (Student)
        $student = User::updateOrCreate(
            ['email' => 'murid@jagobahasa.test'],
            [
                'name' => 'Fikri Ardian (Demo Student)',
                'password' => Hash::make('password123'),
                'role' => 'student',
            ]
        );

        // 4. Contoh Kelas Bahasa Arab & Bahasa Inggris (sesuai kolom language & class_code)
        $arabicCourse = Course::updateOrCreate(
            ['class_code' => 'AR-102'],
            [
                'teacher_id' => $teacher->id,
                'title' => 'Bahasa Arab: Maharah Kalam',
                'language' => 'arabic',
                'description' => 'Program pembelajaran percakapan bahasa Arab terstruktur untuk pemula hingga menengah.',
            ]
        );

        $englishCourse = Course::updateOrCreate(
            ['class_code' => 'EN-101'],
            [
                'teacher_id' => $teacher->id,
                'title' => 'Academic English & Speaking',
                'language' => 'english',
                'description' => 'Penguasaan tata bahasa akademik dan kelancaran berbicara bahasa Inggris.',
            ]
        );

        // 5. Contoh Materi Bab (Lessons)
        Lesson::updateOrCreate(
            [
                'course_id' => $arabicCourse->id,
                'order_number' => 1,
            ],
            [
                'title' => 'Bab 1: At-Ta’aruf (Perkenalan Diri)',
                'content' => 'Materi dasar kosakata dan dialog perkenalan diri dalam bahasa Arab fusha sehari-hari.',
                'duration' => '25 Menit',
                'media_url' => null,
            ]
        );

        Lesson::updateOrCreate(
            [
                'course_id' => $englishCourse->id,
                'order_number' => 1,
            ],
            [
                'title' => 'Unit 1: Structuring Academic Presentations',
                'content' => 'Panduan menyusun pembukaan, argumen utama, dan penutup presentasi akademik dalam bahasa Inggris.',
                'duration' => '30 Menit',
                'media_url' => null,
            ]
        );
    }
}
<?php

namespace App\Console\Commands;

use App\Models\Lesson;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class PurgeExpiredLessons extends Command
{
    protected $signature = 'lessons:purge-expired';
    protected $description = 'Hapus permanen bab materi yang sudah melewati batas waktu tayang beserta file di storage';

    public function handle(): int
    {
        $expiredLessons = Lesson::whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();

        if ($expiredLessons->isEmpty()) {
            return self::SUCCESS;
        }

        $count = 0;
        foreach ($expiredLessons as $lesson) {
            $title = $lesson->title;
            $lesson->deleteWithMedia();
            $count++;

            Log::info("Materi kedaluwarsa dihapus otomatis dari database & storage: {$title}");
        }

        $this->info("Berhasil menghapus {$count} materi kedaluwarsa beserta file lampirannya.");

        return self::SUCCESS;
    }
}
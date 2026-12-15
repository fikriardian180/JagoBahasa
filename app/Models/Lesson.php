<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Lesson extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'content',
        'duration',
        'media_url',
        'attachment_url',
        'order_number',
        'order',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    // Materi yang belum memiliki batas waktu atau waktunya belum lewat
    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    // Cek apakah materi sudah melewati batas waktu
    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    // Hapus file fisik di storage (Lokal atau Cloudflare R2) beserta record database
    public function deleteWithMedia(): void
    {
        $urls = array_filter([$this->media_url, $this->attachment_url]);

        foreach ($urls as $url) {
            if (str_starts_with($url, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $url));
            } elseif (str_contains($url, '.r2.dev/')) {
                $r2Path = ltrim((string) parse_url($url, PHP_URL_PATH), '/');
                if ($r2Path !== '') {
                    Storage::disk('r2')->delete($r2Path);
                }
            }
        }

        $this->delete();
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function usersCompleted()
    {
        return $this->belongsToMany(User::class, 'lesson_user');
    }
}
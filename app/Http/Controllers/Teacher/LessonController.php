<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function store(Request $request, Course $course)
    {
        abort_if($course->teacher_id !== Auth::id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:20000'],
            'media_file' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,mp3,wav,m4a,jpg,jpeg,png',
                'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,audio/mpeg,audio/wav,audio/x-wav,audio/mp4,audio/x-m4a,image/jpeg,image/png',
                'max:10240', // Maks 10MB
            ],
            'media_url' => ['nullable', 'url:http,https', 'max:500'],
            'order_number' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $mediaPath = $validated['media_url'] ?? null;

        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $originalName = strtolower($file->getClientOriginalName());

            // Tolak file dengan pola ekstensi ganda berbahaya (misal: materi.php.pdf)
            if (preg_match('/\.(php|phtml|phar|exe|sh|bat)\./i', $originalName)) {
                return back()->withInput()->withErrors([
                    'media_file' => 'Nama atau format file tidak diizinkan demi keamanan sistem.',
                ]);
            }

            try {
                $disk = config('filesystems.default') === 'r2' ? 'r2' : 'public';
                $path = $file->store('lessons', $disk);

                if (! $path) {
                    return back()->withInput()->withErrors([
                        'media_file' => 'Gagal menyimpan file materi. Silakan coba beberapa saat lagi.',
                    ]);
                }

                $mediaPath = Storage::disk($disk)->url($path);
            } catch (\Throwable $e) {
                Log::error('Gagal mengunggah media_file pada LessonController', [
                    'teacher_id' => Auth::id(),
                    'course_id' => $course->id,
                    'error' => $e->getMessage(),
                ]);

                return back()->withInput()->withErrors([
                    'media_file' => 'Terjadi gangguan saat mengunggah file materi. Silakan coba kembali.',
                ]);
            }
        }

        $nextOrder = $validated['order_number'] ?? ($course->lessons()->max('order_number') + 1);

        $course->lessons()->create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'media_url' => $mediaPath,
            'order_number' => $nextOrder,
        ]);

        return back()->with('success', 'Bab materi baru berhasil ditambahkan ke kelas.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        abort_if($course->teacher_id !== Auth::id() || $lesson->course_id !== $course->id, 403);

        if ($lesson->media_url) {
            if (str_starts_with($lesson->media_url, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $lesson->media_url));
            } elseif (str_contains($lesson->media_url, '.r2.dev/')) {
                $r2Path = ltrim((string) parse_url($lesson->media_url, PHP_URL_PATH), '/');
                if ($r2Path !== '') {
                    Storage::disk('r2')->delete($r2Path);
                }
            }
        }

        $lesson->delete();

        return back()->with('success', 'Bab materi berhasil dihapus.');
    }
}
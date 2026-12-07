<?php

namespace Database\Seeders;

use App\Models\LessonActivity;
use App\Models\QuizQuestion;
use App\Models\Unit;
use App\Models\Vocabulary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlaceholderDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $units = Unit::with(['lessons', 'quiz'])->orderBy('order_number')->get();

            foreach ($units as $unit) {
                $unit->update([
                    'title' => "Bagian {$unit->order_number} (Judul Placeholder)",
                    'description' => "Deskripsi sementara untuk Bagian {$unit->order_number}. Konten kurikulum belum diisi.",
                ]);

                foreach ($unit->lessons as $lesson) {
                    $lesson->update([
                        'title' => "Pelajaran {$unit->order_number}.{$lesson->order_number} (Judul Placeholder)",
                        'description' => "Deskripsi sementara untuk Pelajaran {$unit->order_number}.{$lesson->order_number}.",
                        'objective' => "Tujuan belajar sementara untuk Pelajaran {$unit->order_number}.{$lesson->order_number}.",
                    ]);
                }

                if ($unit->quiz) {
                    $unit->quiz->update([
                        'title' => "Kuis Bagian {$unit->order_number} (Placeholder)",
                        'description' => "Evaluasi sementara untuk Bagian {$unit->order_number}.",
                    ]);
                }
            }

            LessonActivity::query()->delete();
            Vocabulary::query()->delete();
            QuizQuestion::query()->delete();
        });
    }
}

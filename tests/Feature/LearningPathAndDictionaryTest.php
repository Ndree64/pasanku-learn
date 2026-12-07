<?php

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Profile;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vocabulary;
use Database\Seeders\InitialCurriculumSeeder;
use Database\Seeders\SectionOneContentSeeder;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('learning path renders published units with unlocked unit 1 and hides draft units', function () {
    $this->seed([InitialCurriculumSeeder::class, SectionOneContentSeeder::class]);

    Unit::create([
        'title' => 'Unit Draf Rahasia',
        'order_number' => 99,
        'status' => ContentStatus::Draft,
    ]);

    $this->post('/register', [
        'full_name' => 'Pelajar Jalur',
        'email' => 'jalur@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/learner');

    $this->get('/learner')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/LearningPath')
        ->has('units', 5)
        ->where('units.0.is_unlocked', true)
        ->where('units.0.lessons.0.node_status', 'active')
        ->where('units.0.lessons.1.node_status', 'locked')
        ->where('units.1.is_unlocked', false)
        ->where('summary.total_lessons', 5)
    );
});

test('dictionary only exposes published standalone vocabularies and supports search and letter filters', function () {
    $this->seed([InitialCurriculumSeeder::class, SectionOneContentSeeder::class]);

    $unit1 = Unit::where('order_number', 1)->firstOrFail();

    Vocabulary::create([
        'unit_id' => $unit1->id,
        'pasan_word' => 'Bale',
        'indonesian_meaning' => 'Rumah',
        'validation_status' => ContentStatus::Published,
    ]);
    Vocabulary::create([
        'unit_id' => $unit1->id,
        'pasan_word' => 'Mange',
        'indonesian_meaning' => 'Pergi',
        'validation_status' => ContentStatus::Published,
    ]);
    Vocabulary::create([
        'unit_id' => $unit1->id,
        'pasan_word' => 'KataDrafRahasia',
        'indonesian_meaning' => 'Belum tervalidasi',
        'validation_status' => ContentStatus::Draft,
    ]);

    $user = User::create(['email' => 'kamus@example.com', 'password' => Hash::make('password123')]);
    Profile::create(['id' => $user->id, 'full_name' => 'Pembaca Kamus', 'role' => UserRole::Learner, 'is_active' => true]);

    $this->actingAs($user);

    // Kosakata milik lesson (first_lesson_id != null) & entri Draft tidak muncul di Kamus
    $this->get('/learner/kamus')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/Dictionary')
        ->has('vocabularies', 2)
        ->where('vocabularies.0.pasan_word', 'Bale')
        ->where('vocabularies.1.pasan_word', 'Mange')
    );

    $this->get('/learner/kamus?q=rumah')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->has('vocabularies', 1)
        ->where('vocabularies.0.pasan_word', 'Bale')
    );

    $this->get('/learner/kamus?letter=M')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->has('vocabularies', 1)
        ->where('vocabularies.0.pasan_word', 'Mange')
    );
});

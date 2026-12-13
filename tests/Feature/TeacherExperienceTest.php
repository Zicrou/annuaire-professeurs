<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_save_and_display_prior_teaching_experience(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('teachers.store'), [
            'first_name' => 'Awa',
            'last_name' => 'Diallo',
            'domain' => 'Mathématiques',
            'has_taught_before' => '1',
            'diplomas' => 'Master',
        ]);

        $teacher = Teacher::query()->sole();

        $response->assertRedirect(route('teachers.show', $teacher));
        $this->assertTrue($teacher->has_taught_before);
        $this->get(route('teachers.show', $teacher))->assertSee('A déjà enseigné dans un établissement')->assertSee('Oui');
    }

    public function test_unchecked_prior_teaching_experience_is_saved_and_displayed_as_no(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('teachers.store'), [
            'first_name' => 'Awa',
            'last_name' => 'Diallo',
            'domain' => 'Mathématiques',
            'has_taught_before' => '0',
            'diplomas' => 'Master',
        ])->assertSessionHasNoErrors();

        $teacher = Teacher::query()->sole();

        $this->assertFalse($teacher->has_taught_before);
        $this->get(route('teachers.show', $teacher))->assertSee('A déjà enseigné dans un établissement')->assertSee('Non');
    }

    public function test_teacher_can_update_prior_teaching_experience(): void
    {
        $user = User::factory()->create();
        $teacher = Teacher::query()->create([
            'user_id' => $user->id,
            'first_name' => 'Awa',
            'last_name' => 'Diallo',
            'domain' => 'Mathématiques',
            'has_taught_before' => false,
            'diplomas' => 'Master',
        ]);

        $this->actingAs($user)->put(route('teachers.update', $teacher), [
            'first_name' => $teacher->first_name,
            'last_name' => $teacher->last_name,
            'domain' => $teacher->domain,
            'has_taught_before' => '1',
            'diplomas' => $teacher->diplomas,
        ])->assertSessionHasNoErrors();

        $this->assertTrue($teacher->refresh()->has_taught_before);
    }
}

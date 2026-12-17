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

    public function test_teacher_can_save_and_display_experience_range(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('teachers.store'), [
            'first_name' => 'Awa',
            'last_name' => 'Diallo',
            'domain' => 'Mathématiques',
            'has_taught_before' => '1',
            'annee_experience' => 'less_than_1',
            'diplomas' => 'Master',
        ]);

        $teacher = Teacher::query()->sole();

        $response->assertRedirect(route('teachers.show', $teacher));
        $this->assertDatabaseHas('teachers', [
            'id' => $teacher->id,
            'annee_experience' => 'less_than_1',
        ]);
        $this->get(route('teachers.show', $teacher))
            ->assertOk()
            ->assertSee("Moins d'un an");
    }

    public function test_teacher_can_update_experience_range_and_edit_form_shows_saved_value(): void
    {
        $user = User::factory()->create();
        $teacher = Teacher::query()->create([
            'user_id' => $user->id,
            'first_name' => 'Awa',
            'last_name' => 'Diallo',
            'domain' => 'Mathématiques',
            'has_taught_before' => false,
            'annee_experience' => '1_to_3',
            'diplomas' => 'Master',
        ]);

        $this->actingAs($user)
            ->get(route('teachers.edit', $teacher))
            ->assertOk()
            ->assertSee('value="1_to_3" selected', false);

        $response = $this->put(route('teachers.update', $teacher), [
            'first_name' => $teacher->first_name,
            'last_name' => $teacher->last_name,
            'domain' => $teacher->domain,
            'has_taught_before' => '0',
            'annee_experience' => '8_plus',
            'diplomas' => $teacher->diplomas,
        ]);

        $response->assertRedirect(route('teachers.show', $teacher));
        $this->assertDatabaseHas('teachers', [
            'id' => $teacher->id,
            'annee_experience' => '8_plus',
        ]);
    }

    public function test_teacher_cannot_save_an_invalid_experience_range(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('teachers.store'), [
            'first_name' => 'Awa',
            'last_name' => 'Diallo',
            'domain' => 'Mathématiques',
            'has_taught_before' => '1',
            'annee_experience' => '10_years',
            'diplomas' => 'Master',
        ])->assertSessionHasErrors('annee_experience');

        $this->assertDatabaseCount('teachers', 0);
    }
}

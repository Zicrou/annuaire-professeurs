<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'first_name', 'last_name', 'email', 'phone', 'domain', 'institution', 'has_taught_before', 'annee_experience', 'diplomas', 'bio'])]
class Teacher extends Model
{
    public const EXPERIENCE_OPTIONS = [
        'less_than_1' => "Moins d'un an",
        '1_to_3' => '1 à 3 ans',
        '3_to_5' => '3 à 5 ans',
        '5_to_8' => '5 à 8 ans',
        '8_plus' => '8 ans et plus',
    ];

    protected function casts(): array
    {
        return [
            'has_taught_before' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name.' '.$this->last_name;
    }

    public function getAnneeExperienceLabelAttribute(): ?string
    {
        return self::EXPERIENCE_OPTIONS[$this->annee_experience] ?? null;
    }
}

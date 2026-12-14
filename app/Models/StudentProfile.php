<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    use HasFactory;

    protected $table = 'student_profiles';

    protected $primaryKey = 'profile_id';

    protected $fillable = [
        'user_id',
        'target_country',
        'expected_intake',
        'budget',
        'intended_major',
        'funding_interest',
        'latest_degree',
        'institution_name',
        'ssc_gpa',
        'hsc_gpa',
        'cgpa',
        'graduation_year',
        'english_test_type',
        'ielts_score',
        'moi_status',
        'study_gap',
        'current_occupation',
        'passport_status',
        'current_city',
        'additional_notes',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'integer',
            'ssc_gpa' => 'decimal:2',
            'hsc_gpa' => 'decimal:2',
            'cgpa' => 'decimal:2',
            'graduation_year' => 'integer',
            'ielts_score' => 'decimal:1',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    protected function completionPercentage(): Attribute
    {
        return Attribute::get(function (): int {
            $requiredFields = [
                'target_country',
                'expected_intake',
                'budget',
                'intended_major',
                'funding_interest',
                'latest_degree',
                'institution_name',
                'ssc_gpa',
                'hsc_gpa',
                'english_test_type',
                'moi_status',
                'study_gap',
                'current_occupation',
                'passport_status',
                'current_city',
            ];

            $filled = 0;
            foreach ($requiredFields as $field) {
                $value = $this->{$field};
                if ($value !== null && $value !== '') {
                    $filled++;
                }
            }

            return (int) round(($filled / count($requiredFields)) * 100);
        });
    }

    public function isReadyForConsultation(): bool
    {
        return filled($this->target_country)
            && filled($this->latest_degree)
            && filled($this->passport_status)
            && filled($this->current_city);
    }

    public function toLeadSnapshot(): array
    {
        return [
            'type' => 'STUDENT',
            'full_name' => $this->user?->full_name,
            'phone' => $this->user?->phone,
            'email' => $this->user?->email,
            'target_country' => $this->target_country,
            'expected_intake' => $this->expected_intake,
            'budget' => $this->budget,
            'intended_major' => $this->intended_major,
            'funding_interest' => $this->funding_interest,
            'latest_degree' => $this->latest_degree,
            'institution_name' => $this->institution_name,
            'ssc_gpa' => $this->ssc_gpa,
            'hsc_gpa' => $this->hsc_gpa,
            'cgpa' => $this->cgpa,
            'graduation_year' => $this->graduation_year,
            'english_test_type' => $this->english_test_type,
            'ielts_score' => $this->ielts_score,
            'moi_status' => $this->moi_status,
            'study_gap' => $this->study_gap,
            'current_occupation' => $this->current_occupation,
            'passport_status' => $this->passport_status,
            'current_city' => $this->current_city,
            'additional_notes' => $this->additional_notes,
        ];
    }
}

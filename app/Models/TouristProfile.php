<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TouristProfile extends Model
{
    use HasFactory;

    protected $table = 'tourist_profiles';

    protected $primaryKey = 'tourist_id';

    protected $fillable = [
        'user_id',
        'preferred_country',
        'travel_month',
        'trip_purpose',
        'budget',
        'passport_status',
        'additional_notes',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    protected function completionPercentage(): Attribute
    {
        return Attribute::get(function (): int {
            $checks = [
                filled($this->user?->full_name),
                filled($this->user?->phone),
                filled($this->preferred_country),
                filled($this->travel_month),
                filled($this->trip_purpose),
                filled($this->budget),
                filled($this->passport_status),
            ];

            $filled = count(array_filter($checks));

            return (int) round(($filled / count($checks)) * 100);
        });
    }

    public function isReadyForConsultation(): bool
    {
        return filled($this->preferred_country)
            && filled($this->travel_month)
            && filled($this->trip_purpose)
            && filled($this->passport_status);
    }

    public function toLeadSnapshot(): array
    {
        return [
            'type' => 'TOURIST',
            'full_name' => $this->user?->full_name,
            'phone' => $this->user?->phone,
            'email' => $this->user?->email,
            'preferred_country' => $this->preferred_country,
            'travel_month' => $this->travel_month,
            'trip_purpose' => $this->trip_purpose,
            'budget' => $this->budget,
            'passport_status' => $this->passport_status,
            'additional_notes' => $this->additional_notes,
        ];
    }
}

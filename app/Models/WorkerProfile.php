<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkerProfile extends Model
{
    use HasFactory;

    protected $table = 'worker_profiles';

    protected $primaryKey = 'worker_id';

    protected $fillable = [
        'user_id',
        'preferred_country',
        'job_skill',
        'experience',
        'passport_status',
    ];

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
                filled($this->job_skill),
                filled($this->experience),
                filled($this->passport_status),
            ];

            $filled = count(array_filter($checks));

            return (int) round(($filled / count($checks)) * 100);
        });
    }

    public function isReadyForConsultation(): bool
    {
        return filled($this->preferred_country)
            && filled($this->job_skill)
            && filled($this->experience)
            && filled($this->passport_status);
    }

    public function toLeadSnapshot(): array
    {
        return [
            'type' => 'WORKER',
            'full_name' => $this->user?->full_name,
            'phone' => $this->user?->phone,
            'email' => $this->user?->email,
            'preferred_country' => $this->preferred_country,
            'job_skill' => $this->job_skill,
            'experience' => $this->experience,
            'passport_status' => $this->passport_status,
        ];
    }
}

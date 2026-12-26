<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'full_name',
        'email',
        'password_hash',
        'phone',
        'avatar_path',
        'role',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password_hash' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword(): string
    {
        return (string) $this->password_hash;
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            return $this->avatar_path ? asset('storage/' . ltrim($this->avatar_path, '/')) : null;
        });
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class, 'user_id', 'user_id');
    }

    public function workerProfile(): HasOne
    {
        return $this->hasOne(WorkerProfile::class, 'user_id', 'user_id');
    }

    public function touristProfile(): HasOne
    {
        return $this->hasOne(TouristProfile::class, 'user_id', 'user_id');
    }

    public function agency(): HasOne
    {
        return $this->hasOne(Agency::class, 'user_id', 'user_id');
    }

    public function consultationLeads(): HasMany
    {
        return $this->hasMany(ConsultationLead::class, 'client_user_id', 'user_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'client_user_id', 'user_id');
    }

    public function scamReports(): HasMany
    {
        return $this->hasMany(ScamReport::class, 'reporter_user_id', 'user_id');
    }

    public function savedAgencies(): BelongsToMany
    {
        return $this->belongsToMany(Agency::class, 'saved_agencies', 'user_id', 'agency_id')
            ->withTimestamps();
    }

    public function emailVerificationOtps(): HasMany
    {
        return $this->hasMany(EmailVerificationOtp::class, 'user_id', 'user_id');
    }

    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function dashboardRouteName(): string
    {
        if ($this->isAdmin()) {
            return 'admin.dashboard';
        }

        if ($this->isAgency()) {
            return 'agency.dashboard';
        }

        return 'client.dashboard';
    }

    public function isStudent(): bool
    {
        return $this->role === UserRole::STUDENT;
    }

    public function isWorker(): bool
    {
        return $this->role === UserRole::WORKER;
    }

    public function isTourist(): bool
    {
        return $this->role === UserRole::TOURIST;
    }

    public function isClient(): bool
    {
        return $this->role?->isClient() ?? false;
    }

    public function isAgency(): bool
    {
        return $this->role === UserRole::AGENCY;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    public function activeProfileCompletion(): int
    {
        if ($this->isStudent()) {
            return $this->studentProfile?->completion_percentage ?? 0;
        }

        if ($this->isWorker()) {
            return $this->workerProfile?->completion_percentage ?? 0;
        }

        if ($this->isTourist()) {
            return $this->touristProfile?->completion_percentage ?? 0;
        }

        return 0;
    }
}

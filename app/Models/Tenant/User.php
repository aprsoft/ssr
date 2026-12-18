<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected string $guard_name = 'tenant';

    public function getConnectionName()
    {
        return 'tenant';
    }

    public function sendPasswordResetNotification($token): void
    {
        abort_unless(tenant() !== null, 403);

        $this->notify(new \App\Notifications\UserResetPassword($token, 'tenant.password.reset'));
    }

    protected $fillable = [
        'email',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function initials(): string
    {
        return Str::of($this->employee?->name ?? $this->email ?? '')
            ->explode(' ')
            ->filter()
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }
}
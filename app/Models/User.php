<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\TicketStatus;
use App\Enums\UserPositions;
use App\Policies\UserPolicy;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[UsePolicy(UserPolicy::class)]
#[Fillable(['name', 'email', 'password', 'position'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = [
        'position' => UserPositions::Usuario,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'position' => UserPositions::class,
            'status' => TicketStatus::class,
        ];
    }

    public function isTechnician(): bool
    {
        return in_array(
            $this->position,
            UserPositions::technicianRoles(),
            true
        );
    }

    public function initial(): string
    {
        return mb_substr($this->name, 0, 1);
    }

    #[Scope]
    protected function technicians(Builder $query): void
    {
        $query->whereIn('position', UserPositions::technicianRoles());
    }
}

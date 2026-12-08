<?php

namespace App\Models;

use App\Support\Access;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

/**
 * A person who can log in.
 *
 * `HasRoles` (from spatie/laravel-permission) is what adds the role & permission
 * features to this model: assignRole(), syncRoles(), hasRole(), can(), getAllPermissions() ...
 */
class User extends Authenticatable
{
    use HasRoles, Notifiable;

    /** Columns that may be filled with User::create([...]). */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /** Columns that are never included when the model is turned into an array / JSON. */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // 'hashed' => the password is automatically hashed (bcrypt) when it is assigned.
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(Access::SUPER_ADMIN);
    }

    /** "Aarav Mehta" => "AM" (used for the round avatar in the UI). */
    public function initials(): string
    {
        return Str::upper(
            Str::of($this->name)
                ->squish()
                ->explode(' ')
                ->take(2)
                ->map(fn (string $word) => Str::substr($word, 0, 1))
                ->implode('')
        );
    }
}

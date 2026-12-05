<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


use App\Enums\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;




#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
        'role' => Role::class,
    ];
}

    public function isAdmin(): bool
{
    return $this->role === Role::Admin;
}

    public function isTeacher(): bool
{
    return $this->role === Role::Teacher;
}

    public function isModerator(): bool
{
    return $this->isTeacher() || $this->isAdmin();
}

    public function threads(): HasMany
{
    return $this->hasMany(Thread::class);
}

    public function followedThreads(): BelongsToMany
{
    return $this->belongsToMany(Thread::class, 'thread_follows')->withTimestamps();
}
}

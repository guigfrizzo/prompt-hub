<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
        ];
    }
    
    /**
     * Get the prompts for the user.
     */
    public function prompts(): HasMany
    {
        return $this->hasMany(Prompt::class);
    }
    
    /**
     * Get the favorite prompts for the user.
     */
    public function favoritePrompts()
    {
        return $this->prompts()->where('is_favorite', true);
    }
    
    /**
     * Count user stats
     */
    public function getStats(): array
    {
        return [
            'total_prompts' => $this->prompts()->count(),
            'favorite_prompts' => $this->favoritePrompts()->count(),
        ];
    }
}

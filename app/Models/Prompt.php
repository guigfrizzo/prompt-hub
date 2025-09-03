<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Prompt extends Model
{
    protected $fillable = [
        'title',
        'content',
        'category',
        'description',
        'is_favorite',
        'is_public',
        'user_id'
    ];
    
    protected $casts = [
        'is_favorite' => 'boolean',
        'is_public' => 'boolean',
    ];

    /**
     * Get the user that owns the prompt.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

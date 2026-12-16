<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // User roles
    public const ROLE_STUDENT = 'student';
    public const ROLE_ADMIN = 'admin';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if the user is a student.
     */
    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }


// Documents uploaded by this user
public function uploadedDocuments(): HasMany
{
    return $this->hasMany(Document::class, 'uploaded_by');
}

// Knowledge entries created by this user
public function createdKnowledgeEntries(): HasMany
{
    return $this->hasMany(KnowledgeEntry::class, 'created_by');
}

// Knowledge entries updated by this user
public function updatedKnowledgeEntries(): HasMany
{
    return $this->hasMany(KnowledgeEntry::class, 'updated_by');
}

}

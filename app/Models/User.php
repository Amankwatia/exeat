<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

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
        'phone',
        'password',
        'role',
        'house_id',
        'profile_picture',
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
     * Get the house that this user is assigned to.
     */
    public function house()
    {
        return $this->belongsTo(House::class);
    }

    /**
     * Get the exeat requests made by this user.
     */
    public function exeatRequests()
    {
        return $this->hasMany(ExeatRequest::class, 'student_id');
    }

    /**
     * Get the exeat requests approved by this user.
     */
    public function approvedExeats()
    {
        return $this->hasMany(ExeatRequest::class, 'approved_by');
    }

    /**
     * Check if user has the given role.
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Check if user can approve exeat requests.
     */
    public function canApproveExeats()
    {
        return in_array($this->role, ['administrator', 'head', 'assistant_head', 'senior_housemaster', 'housemaster']);
    }

    /**
     * Check if user can override other's decisions.
     */
    public function canOverrideDecisions()
    {
        return in_array($this->role, ['administrator', 'head']);
    }

    /**
     * Get the profile picture URL or return null if not set.
     */
    public function getProfilePictureUrl()
    {
        if (!$this->profile_picture) {
            return null;
        }

        // Check if file exists in storage
        if (Storage::disk('public')->exists($this->profile_picture)) {
            return asset('storage/' . $this->profile_picture);
        }

        return null;
    }

    /**
     * Get the user's initials for avatar fallback.
     */
    public function getInitials()
    {
        $words = explode(' ', $this->name);
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($this->name, 0, 1));
    }
}

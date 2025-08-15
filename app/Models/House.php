<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'description',
        'housemaster_id',
        'capacity',
    ];

    /**
     * Get the housemaster for this house.
     */
    public function housemaster()
    {
        return $this->belongsTo(User::class, 'housemaster_id');
    }

    /**
     * Get all students in this house.
     */
    public function students()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all exeat requests from this house.
     */
    public function exeatRequests()
    {
        return $this->hasMany(ExeatRequest::class);
    }

    /**
     * Set the housemaster for this house.
     *
     * @param \App\Models\User|int|null $user
     * @return bool
     * @throws \InvalidArgumentException If the user does not have the housemaster role
     */
    public function setHousemasterAttribute($user)
    {
        if (!$user) {
            $this->attributes['housemaster_id'] = null;
            return true;
        }

        $user = $user instanceof User ? $user : User::findOrFail($user);

        if (!$user->hasRole('housemaster')) {
            throw new \InvalidArgumentException('User must have housemaster role');
        }

        $this->attributes['housemaster_id'] = $user->id;
        return true;
    }
}

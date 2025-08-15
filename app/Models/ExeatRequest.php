<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExeatRequest extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    /**
     * Possible status values for an exeat request
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_DEPARTED = 'departed';
    public const STATUS_RETURNED = 'returned';

    /**
     * Possible security status values
     */
    public const SECURITY_STATUS_ONTIME = 'ontime';
    public const SECURITY_STATUS_OVERSTAY = 'overstay';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'student_id',
        'house_id',
        'reason',
        'details',
        'departure_date',
        'return_date',
        'destination',
        'guardian_name',
        'guardian_phone',
        'guardian_email',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'security_status',
        'security_remarks',
        'security_officer_id',
        'security_updated_at',
    ];

    protected $casts = [
        'departure_date' => 'datetime',
        'return_date' => 'datetime',
        'approved_at' => 'datetime',
        'security_updated_at' => 'datetime',
    ];

    /**
     * Get the student who made this request.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the house this request belongs to.
     */
    public function house()
    {
        return $this->belongsTo(House::class);
    }

    /**
     * Get the user who approved this request.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the security officer who made remarks on this request.
     */
    public function securityOfficer()
    {
        return $this->belongsTo(User::class, 'security_officer_id');
    }

    /**
     * Get all logs for this exeat request.
     */
    public function logs()
    {
        return $this->hasMany(ExeatLog::class);
    }

    /**
     * Scope a query to only include pending requests.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include approved requests.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include rejected requests.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope a query to only include active exeats (approved or departed).
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['approved', 'departed']);
    }

    /**
     * Check if the exeat request is overdue.
     */
    public function isOverdue()
    {
        return $this->status === self::STATUS_DEPARTED && now()->greaterThan($this->return_date);
    }

    /**
     * Check if security has marked this as an overstay.
     */
    public function isOverstay()
    {
        return $this->security_status === self::SECURITY_STATUS_OVERSTAY;
    }

    /**
     * Check if security has marked this as returned on time.
     */
    public function isOnTime()
    {
        return $this->security_status === self::SECURITY_STATUS_ONTIME;
    }

    /**
     * Get available security status options.
     */
    public static function getSecurityStatusOptions()
    {
        return [
            self::SECURITY_STATUS_ONTIME => 'On Time',
            self::SECURITY_STATUS_OVERSTAY => 'Overstay',
        ];
    }
}

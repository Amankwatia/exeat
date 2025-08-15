<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExeatLog extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    /**
     * Valid actions that can be logged
     */
    public const ACTION_CREATED = 'created';
    public const ACTION_APPROVED = 'approved';
    public const ACTION_REJECTED = 'rejected';
    public const ACTION_DEPARTED = 'departed';
    public const ACTION_RETURNED = 'returned';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'exeat_request_id',
        'user_id',
        'action',
        'notes',
    ];

    /**
     * Get the exeat request that this log belongs to.
     */
    public function exeatRequest()
    {
        return $this->belongsTo(ExeatRequest::class);
    }

    /**
     * Get the user who performed the action.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Create a log entry for an exeat request.
     *
     * @param \App\Models\ExeatRequest $exeatRequest The exeat request to log
     * @param string $action The action being logged (use ExeatLog::ACTION_* constants)
     * @param \App\Models\User $user The user performing the action
     * @param string|null $notes Optional notes about the action
     * @return \App\Models\ExeatLog
     * @throws \InvalidArgumentException If the action is not valid
     */
    public static function log($exeatRequest, $action, $user, $notes = null)
    {
        $validActions = [
            self::ACTION_CREATED,
            self::ACTION_APPROVED,
            self::ACTION_REJECTED,
            self::ACTION_DEPARTED,
            self::ACTION_RETURNED,
        ];

        if (!in_array($action, $validActions)) {
            throw new \InvalidArgumentException("Invalid action: {$action}");
        }

        return static::create([
            'exeat_request_id' => $exeatRequest->id,
            'user_id' => $user->id,
            'action' => $action,
            'notes' => $notes,
        ]);
    }
}

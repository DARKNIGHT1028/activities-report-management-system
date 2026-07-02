<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model: Achievement
 * Represents an achievement earned by a student for an activity.
 *
 * Relationships:
 * - activity(): Belongs to AdminActivity
 */
class Achievement extends Model
{
    use HasFactory;

    // Mass assignable attributes for the Achievement model
    protected $fillable = [
        'student_id',
        'activity_id',
        'achieved_at',
    ];

    /**
     * Relationship: activity
     * Get the activity associated with this achievement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function activity()
    {
        return $this->belongsTo(AdminActivity::class, 'activity_id');
    }
} 
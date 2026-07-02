<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model: AdminActivity
 * Represents an activity created by an admin.
 *
 * Relationships:
 * - students(): Many-to-many with User (students participating in the activity)
 * - admin(): Belongs to Admin
 */
class AdminActivity extends Model
{
    use HasFactory;

    // Mass assignable attributes for the AdminActivity model
    protected $fillable = [
        'admin_name',
        'activity_name',
        'activity_date',
        'number_of_participants',
        'current_participants',
        'description',
        'status',
    ];

    // Attribute casting for date and integer fields
    protected $casts = [
        'activity_date' => 'date',
        'number_of_participants' => 'integer',
        'current_participants' => 'integer',
    ];

    /**
     * Relationship: students
     * Get all students participating in this activity.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'activity_student', 'admin_activity_id', 'student_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    /**
     * Relationship: admin
     * Get the admin who created this activity.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}

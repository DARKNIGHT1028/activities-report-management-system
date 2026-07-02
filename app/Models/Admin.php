<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Model: Admin
 * Represents an admin user in the system.
 */
class Admin extends Authenticatable
{
    // Mass assignable attributes for the Admin model
    protected $fillable = [
        'name',
        'email',
        'password',
        // add other fields as needed
    ];
}

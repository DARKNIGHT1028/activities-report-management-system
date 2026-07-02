<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model: DocumentationEntry
 * Stores documentation metadata for controllers/models.
 */
class DocumentationEntry extends Model
{
    use HasFactory;

    // Mass assignable attributes for the DocumentationEntry model
    protected $fillable = [
        'class_name',
        'source_path',
        'metadata',
        'documentation'
    ];

    // Attribute casting for metadata (JSON to array)
    protected $casts = [
        'metadata' => 'array', // Converts JSON to array and vice versa
    ];
}

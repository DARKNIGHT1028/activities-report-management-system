<?php
// =====================================
// console.php
// Artisan command route definitions (custom CLI commands)
// =====================================

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// Register a custom Artisan command to display an inspiring quote
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

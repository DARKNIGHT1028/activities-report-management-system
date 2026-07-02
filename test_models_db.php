<?php
/**
 * Test script for Models and Database Documentation
 */

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Models and Database Test ===\n\n";

try {
    // Test 1: Check Models Directory
    echo "1. Checking Models Directory...\n";
    $modelsPath = app_path('Models');
    if (is_dir($modelsPath)) {
        $modelFiles = glob($modelsPath . '/*.php');
        echo "   ✅ Models directory exists\n";
        echo "   📁 Found " . count($modelFiles) . " model files:\n";
        foreach ($modelFiles as $file) {
            echo "      - " . basename($file) . "\n";
        }
    } else {
        echo "   ❌ Models directory not found\n";
    }
    echo "\n";

    // Test 2: Check Database Tables
    echo "2. Checking Database Tables...\n";
    $tables = DB::select('SHOW TABLES');
    $tableNames = [];
    foreach ($tables as $table) {
        $tableNames[] = array_values((array)$table)[0];
    }
    
    // Filter out system tables
    $appTables = array_filter($tableNames, function($table) {
        return !in_array($table, ['migrations', 'failed_jobs', 'password_reset_tokens', 'personal_access_tokens', 'cache', 'cache_locks', 'job_batches', 'jobs', 'sessions']);
    });
    
    echo "   ✅ Database connection working\n";
    echo "   📊 Found " . count($appTables) . " application tables:\n";
    foreach ($appTables as $table) {
        echo "      - " . $table . "\n";
    }
    echo "\n";

    // Test 3: Test Model Loading
    echo "3. Testing Model Loading...\n";
    $models = ['User', 'Admin', 'Student', 'AdminActivity', 'Achievement', 'DocumentationEntry'];
    foreach ($models as $modelName) {
        $className = "App\\Models\\{$modelName}";
        if (class_exists($className)) {
            echo "   ✅ {$modelName} model exists\n";
        } else {
            echo "   ❌ {$modelName} model not found\n";
        }
    }
    echo "\n";

    // Test 4: Test DocumentationController Methods
    echo "4. Testing DocumentationController...\n";
    if (class_exists('App\Http\Controllers\DocumentationController')) {
        $controller = new App\Http\Controllers\DocumentationController();
        
        // Test getModelsInfo method
        try {
            $modelsInfo = $controller->getModelsInfo();
            echo "   ✅ getModelsInfo() method working\n";
            echo "   📋 Found " . $modelsInfo->count() . " models with info\n";
        } catch (Exception $e) {
            echo "   ❌ getModelsInfo() method error: " . $e->getMessage() . "\n";
        }
        
        // Test getDatabaseInfo method
        try {
            $dbInfo = $controller->getDatabaseInfo();
            echo "   ✅ getDatabaseInfo() method working\n";
            if (isset($dbInfo['tables'])) {
                echo "   📊 Found " . count($dbInfo['tables']) . " tables in database info\n";
            }
        } catch (Exception $e) {
            echo "   ❌ getDatabaseInfo() method error: " . $e->getMessage() . "\n";
        }
    } else {
        echo "   ❌ DocumentationController not found\n";
    }
    echo "\n";

    // Summary
    echo "=== Test Summary ===\n";
    echo "The models and database documentation should now be working.\n";
    echo "Visit /docs and click on the 'Models' and 'Database' tabs to see the information.\n";
    echo "\n";

} catch (Exception $e) {
    echo "❌ Error during testing: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
} 
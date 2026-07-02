<?php
/**
 * Model Analysis Script
 * Analyzes all models for relationships and usage to identify unused models
 */

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\File;

echo "=== Model Analysis Report ===\n\n";

// Get all model files
$modelsPath = app_path('Models');
$modelFiles = File::allFiles($modelsPath);

$modelAnalysis = [];

// Analyze each model
foreach ($modelFiles as $file) {
    $className = 'App\\Models\\' . pathinfo($file->getFilename(), PATHINFO_FILENAME);
    $modelName = pathinfo($file->getFilename(), PATHINFO_FILENAME);
    
    echo "📋 Analyzing: {$modelName}\n";
    
    try {
        if (class_exists($className)) {
            $reflection = new \ReflectionClass($className);
            
            // Get table name
            $tableName = null;
            if (method_exists($className, 'getTable')) {
                $instance = new $className();
                $tableName = $instance->getTable();
            }
            
            // Get fillable fields
            $fillable = [];
            if (property_exists($className, 'fillable')) {
                $fillable = $reflection->getProperty('fillable')->getValue(new $className()) ?? [];
            }
            
            // Get relationships by analyzing method content
            $relationships = [];
            $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);
            foreach ($methods as $method) {
                if ($method->getDeclaringClass()->getName() === $className) {
                    $methodName = $method->getName();
                    
                    // Skip magic methods and common Laravel methods
                    if (str_starts_with($methodName, '__') || 
                        in_array($methodName, ['getTable', 'getConnection', 'getKeyName', 'getIncrementing'])) {
                        continue;
                    }
                    
                    // Check if method returns a relationship
                    try {
                        $instance = new $className();
                        $result = $instance->$methodName();
                        
                        // Check if it's a relationship
                        if (is_object($result) && method_exists($result, 'getRelated')) {
                            $relationships[] = $methodName;
                        }
                    } catch (Exception $e) {
                        // Method might require parameters, skip
                    }
                }
            }
            
            // Check if model has factory
            $hasFactory = File::exists(database_path('factories/' . $modelName . 'Factory.php'));
            
            // Check if model has migration
            $hasMigration = false;
            $migrationFiles = File::allFiles(database_path('migrations'));
            foreach ($migrationFiles as $migrationFile) {
                $content = File::get($migrationFile->getRealPath());
                if (str_contains($content, "'{$tableName}'") || str_contains($content, "\"{$tableName}\"")) {
                    $hasMigration = true;
                    break;
                }
            }
            
            $modelAnalysis[$modelName] = [
                'class_name' => $className,
                'table_name' => $tableName,
                'fillable' => $fillable,
                'relationships' => $relationships,
                'has_factory' => $hasFactory,
                'has_migration' => $hasMigration,
                'file_path' => str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getRealPath()),
                'is_used' => false,
                'usage_locations' => []
            ];
            
            echo "   ✅ Table: {$tableName}\n";
            echo "   📋 Fillable: " . count($fillable) . " fields\n";
            echo "   🔗 Relationships: " . count($relationships) . "\n";
            if (count($relationships) > 0) {
                echo "      - " . implode(', ', $relationships) . "\n";
            }
            echo "   🏭 Factory: " . ($hasFactory ? 'Yes' : 'No') . "\n";
            echo "   📊 Migration: " . ($hasMigration ? 'Yes' : 'No') . "\n";
            
        } else {
            echo "   ❌ Class not found\n";
        }
    } catch (Exception $e) {
        echo "   ❌ Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

// Search for model usage in the codebase
echo "🔍 Searching for model usage in codebase...\n\n";

$searchPaths = [
    app_path('Http/Controllers'),
    app_path('Http/Middleware'),
    app_path('Console/Commands'),
    app_path('Providers'),
    resource_path('views'),
    database_path('seeders'),
    base_path('routes')
];

foreach ($modelAnalysis as $modelName => &$model) {
    $className = $model['class_name'];
    $shortName = class_basename($className);
    
    foreach ($searchPaths as $searchPath) {
        if (File::exists($searchPath)) {
            $files = File::allFiles($searchPath);
            foreach ($files as $file) {
                if ($file->getExtension() === 'php' || $file->getExtension() === 'blade.php') {
                    $content = File::get($file->getRealPath());
                    
                    // Check for various usage patterns
                    $usagePatterns = [
                        "use {$className}",
                        "use App\\Models\\{$shortName}",
                        "{$shortName}::",
                        "new {$shortName}",
                        "\\App\\Models\\{$shortName}",
                        "App\\Models\\{$shortName}"
                    ];
                    
                    foreach ($usagePatterns as $pattern) {
                        if (str_contains($content, $pattern)) {
                            $model['is_used'] = true;
                            $model['usage_locations'][] = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getRealPath());
                            break 2; // Found usage, no need to check other patterns
                        }
                    }
                }
            }
        }
    }
}

// Check for relationships that reference other models
echo "🔗 Analyzing model relationships...\n\n";

foreach ($modelAnalysis as $modelName => &$model) {
    if (count($model['relationships']) > 0) {
        echo "📋 {$modelName} relationships:\n";
        foreach ($model['relationships'] as $relationship) {
            echo "   - {$relationship}\n";
            
            // Check if this relationship references another model
            try {
                $className = $model['class_name'];
                $instance = new $className();
                $relationshipMethod = $instance->$relationship();
                
                // Get the related model class
                $relatedModel = get_class($relationshipMethod->getRelated());
                $relatedModelName = class_basename($relatedModel);
                
                if (isset($modelAnalysis[$relatedModelName])) {
                    $modelAnalysis[$relatedModelName]['is_used'] = true;
                    $modelAnalysis[$relatedModelName]['usage_locations'][] = "Referenced by {$modelName}::{$relationship}()";
                    echo "     → References: {$relatedModelName}\n";
                }
            } catch (Exception $e) {
                echo "     → Error analyzing relationship: " . $e->getMessage() . "\n";
            }
        }
        echo "\n";
    }
}

// Generate report
echo "=== Model Usage Report ===\n\n";

$usedModels = [];
$unusedModels = [];
$modelsWithRelationships = [];

foreach ($modelAnalysis as $modelName => $model) {
    if ($model['is_used']) {
        $usedModels[$modelName] = $model;
    } else {
        $unusedModels[$modelName] = $model;
    }
    
    if (count($model['relationships']) > 0) {
        $modelsWithRelationships[$modelName] = $model;
    }
}

echo "✅ USED MODELS (" . count($usedModels) . "):\n";
foreach ($usedModels as $modelName => $model) {
    echo "   - {$modelName} (Table: {$model['table_name']})\n";
    if (count($model['usage_locations']) > 0) {
        echo "     Used in: " . implode(', ', array_unique($model['usage_locations'])) . "\n";
    }
}
echo "\n";

echo "❌ POTENTIALLY UNUSED MODELS (" . count($unusedModels) . "):\n";
foreach ($unusedModels as $modelName => $model) {
    echo "   - {$modelName} (Table: {$model['table_name']})\n";
    echo "     File: {$model['file_path']}\n";
    if (count($model['relationships']) > 0) {
        echo "     ⚠️  Has relationships: " . implode(', ', $model['relationships']) . "\n";
    }
    if ($model['has_migration']) {
        echo "     ⚠️  Has migration\n";
    }
    if ($model['has_factory']) {
        echo "     ⚠️  Has factory\n";
    }
    echo "\n";
}

echo "🔗 MODELS WITH RELATIONSHIPS (" . count($modelsWithRelationships) . "):\n";
foreach ($modelsWithRelationships as $modelName => $model) {
    echo "   - {$modelName}:\n";
    foreach ($model['relationships'] as $relationship) {
        echo "     * {$relationship}\n";
    }
}
echo "\n";

// Recommendations
echo "=== RECOMMENDATIONS ===\n\n";

if (count($unusedModels) > 0) {
    echo "🗑️  MODELS THAT CAN BE SAFELY DELETED:\n";
    foreach ($unusedModels as $modelName => $model) {
        if (count($model['relationships']) === 0 && !$model['has_migration']) {
            echo "   ✅ {$modelName} - No relationships, no migration\n";
        } else {
            echo "   ⚠️  {$modelName} - Has relationships or migration, review carefully\n";
        }
    }
    echo "\n";
} else {
    echo "✅ All models appear to be in use!\n\n";
}

echo "📊 SUMMARY:\n";
echo "   - Total models: " . count($modelAnalysis) . "\n";
echo "   - Used models: " . count($usedModels) . "\n";
echo "   - Potentially unused: " . count($unusedModels) . "\n";
echo "   - Models with relationships: " . count($modelsWithRelationships) . "\n";
echo "\n";

echo "💡 TIPS:\n";
echo "   - Always backup before deleting models\n";
echo "   - Check for database tables before deleting migrations\n";
echo "   - Review relationships carefully as they may indicate dependencies\n";
echo "   - Consider if models might be used in future features\n"; 
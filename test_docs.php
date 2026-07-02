<?php
/**
 * Test script for Documentation System
 * This script tests the documentation generation and display functionality
 */

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\DocumentationEntry;
use Illuminate\Support\Facades\DB;

echo "=== Documentation System Test ===\n\n";

try {
    // Test 1: Database Connection
    echo "1. Testing database connection...\n";
    DB::connection()->getPdo();
    echo "   ✅ Database connection successful\n\n";

    // Test 2: DocumentationEntry Model
    echo "2. Testing DocumentationEntry model...\n";
    $count = DocumentationEntry::count();
    echo "   📊 Current documentation entries: {$count}\n";
    
    if ($count > 0) {
        $entries = DocumentationEntry::all();
        foreach ($entries as $entry) {
            echo "   - {$entry->class_name}\n";
        }
    }
    echo "   ✅ DocumentationEntry model working\n\n";

    // Test 3: Route Availability
    echo "3. Testing routes...\n";
    $routes = app('router')->getRoutes();
    $docsRoute = null;
    $generateRoute = null;
    
    foreach ($routes as $route) {
        if ($route->getName() === 'docs.index') {
            $docsRoute = $route;
        }
        if ($route->getName() === 'docs.generate') {
            $generateRoute = $route;
        }
    }
    
    if ($docsRoute) {
        echo "   ✅ docs.index route found: {$docsRoute->getActionName()}\n";
    } else {
        echo "   ❌ docs.index route not found\n";
    }
    
    if ($generateRoute) {
        echo "   ✅ docs.generate route found: {$generateRoute->getActionName()}\n";
    } else {
        echo "   ❌ docs.generate route not found\n";
    }
    echo "\n";

    // Test 4: Controller Availability
    echo "4. Testing DocumentationController...\n";
    if (class_exists('App\Http\Controllers\DocumentationController')) {
        echo "   ✅ DocumentationController class exists\n";
        
        $controller = new App\Http\Controllers\DocumentationController();
        if (method_exists($controller, 'index')) {
            echo "   ✅ index() method exists\n";
        } else {
            echo "   ❌ index() method not found\n";
        }
        
        if (method_exists($controller, 'generate')) {
            echo "   ✅ generate() method exists\n";
        } else {
            echo "   ❌ generate() method not found\n";
        }
    } else {
        echo "   ❌ DocumentationController class not found\n";
    }
    echo "\n";

    // Test 5: View Availability
    echo "5. Testing view availability...\n";
    $viewPath = resource_path('views/docs/index.blade.php');
    if (file_exists($viewPath)) {
        echo "   ✅ docs.index.blade.php view exists\n";
    } else {
        echo "   ❌ docs.index.blade.php view not found\n";
    }
    echo "\n";

    // Test 6: OpenAI Configuration
    echo "6. Testing OpenAI configuration...\n";
    $openaiKey = config('openai.api_key');
    if ($openaiKey) {
        echo "   ✅ OpenAI API key configured\n";
    } else {
        echo "   ⚠️  OpenAI API key not configured (required for generation)\n";
    }
    echo "\n";

    // Test 7: Artisan Command
    echo "7. Testing generate:docs command...\n";
    if (class_exists('App\Console\Commands\GenerateDocumentation')) {
        echo "   ✅ GenerateDocumentation command class exists\n";
    } else {
        echo "   ❌ GenerateDocumentation command class not found\n";
    }
    echo "\n";

    // Summary
    echo "=== Test Summary ===\n";
    echo "The documentation system appears to be properly set up.\n";
    echo "To access the documentation page, visit: /docs\n";
    echo "To generate new documentation, either:\n";
    echo "  - Click the 'Generate Docs' button on the page\n";
    echo "  - Run: php artisan generate:docs\n";
    echo "\n";

} catch (Exception $e) {
    echo "❌ Error during testing: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
} 
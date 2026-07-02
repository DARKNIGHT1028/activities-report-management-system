<?php
// =============================
// DocumentationController.php
// Controller for API and model documentation generation and viewing
// =============================
// Sections:
// - index(): Main documentation page
// - generate(): Generate docs using OpenAI
// - getModelsInfo(): Gather model info
// - getDatabaseInfo(): Gather DB schema info
// - hasMigration(): Check migration for table
// - downloadPdf(): Download docs as PDF
// =============================

namespace App\Http\Controllers;

use App\Models\DocumentationEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Untuk Markdown parser
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use ReflectionClass;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Controller for handling documentation display and generation.
 * Includes methods for viewing docs, generating docs, exporting PDF, and gathering model/database info.
 */
class DocumentationController extends Controller
{
    /**
     * Show the documentation index page with all controller and model docs.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Get all documentation entries, ordered by class name
            $docs = DocumentationEntry::orderBy('class_name')->get();
            // Log access for debugging
            Log::info('Documentation page accessed', ['count' => $docs->count()]);
            // Convert Markdown to HTML for each doc entry
            $docs->transform(function ($doc) {
                try {
                    // Convert Markdown to HTML and style code blocks
                    $doc->documentation_html = Str::markdown($doc->documentation);
                    $doc->documentation_html = preg_replace_callback(
                        '/<pre><code(?: class="language-(.*?)")?>(.*?)<\/code><\/pre>/s',
                        function ($matches) {
                            $language = $matches[1] ?? 'plaintext';
                            $code = htmlspecialchars_decode($matches[2]);
                            return '<div class="code-block language-'.e($language).'"><pre><code>'.e($code).'</code></pre></div>';
                        },
                        $doc->documentation_html
                    );
                } catch (\Exception $e) {
                    // Log and show error if Markdown conversion fails
                    Log::error('Error processing documentation entry', [
                        'class_name' => $doc->class_name,
                        'error' => $e->getMessage()
                    ]);
                    $doc->documentation_html = '<p>Error processing documentation: ' . e($e->getMessage()) . '</p>';
                }
                return $doc;
            });
            // Get models and database info for docs
            $models = $this->getModelsInfo();
            $databaseInfo = $this->getDatabaseInfo();
            return view('docs.index', [
                'docs' => $docs,
                'models' => $models,
                'databaseInfo' => $databaseInfo
            ]);
        } catch (\Exception $e) {
            // Log and show error if docs cannot be loaded
            Log::error('Error in documentation index', ['error' => $e->getMessage()]);
            return view('docs.index', [
                'docs' => collect([]),
                'models' => collect([]),
                'databaseInfo' => []
            ])->withErrors(['error' => 'Error loading documentation: ' . $e->getMessage()]);
        }
    }

    /**
     * Generate documentation using OpenAI and Artisan command.
     * Checks DB and OpenAI config before running.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function generate()
    {
        try {
            // Check if database is available
            try {
                \DB::connection()->getPdo();
            } catch (\Exception $e) {
                Log::error('Database connection failed during docs generation', ['error' => $e->getMessage()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Database connection required. Please start your database server first.'
                ], 503);
            }
            // Check if OpenAI is configured
            if (!config('openai.api_key')) {
                Log::warning('OpenAI API key not configured for docs generation');
                return response()->json([
                    'success' => false,
                    'message' => 'OpenAI API key not configured. Documentation generation requires OpenAI integration.'
                ], 503);
            }
            // Run Artisan command to generate docs
            Log::info('Starting documentation generation via Artisan command');
            \Artisan::call('generate:docs');
            Log::info('Documentation generation completed successfully');
            return response()->json([
                'success' => true,
                'message' => 'Documentation generated successfully!'
            ]);
        } catch (\Exception $e) {
            // Log and return error if generation fails
            Log::error('Error generating documentation', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error generating documentation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gather information about all Eloquent models in app/Models.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getModelsInfo()
    {
        $models = collect();
        $modelsPath = app_path('Models');
        if (File::exists($modelsPath)) {
            $modelFiles = File::allFiles($modelsPath);
            foreach ($modelFiles as $file) {
                $className = 'App\\Models\\' . pathinfo($file->getFilename(), PATHINFO_FILENAME);
                try {
                    if (class_exists($className)) {
                        $reflection = new ReflectionClass($className);
                        // Get table name, fillable fields, and relationships
                        $tableName = null;
                        if (method_exists($className, 'getTable')) {
                            $instance = new $className();
                            $tableName = $instance->getTable();
                        }
                        $fillable = [];
                        if (property_exists($className, 'fillable')) {
                            $fillable = $reflection->getProperty('fillable')->getValue(new $className()) ?? [];
                        }
                        $relationships = [];
                        $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);
                        foreach ($methods as $method) {
                            if ($method->getDeclaringClass()->getName() === $className) {
                                $returnType = $method->getReturnType();
                                if ($returnType && (
                                    str_contains($returnType->getName(), 'HasOne') ||
                                    str_contains($returnType->getName(), 'HasMany') ||
                                    str_contains($returnType->getName(), 'BelongsTo') ||
                                    str_contains($returnType->getName(), 'BelongsToMany')
                                )) {
                                    $relationships[] = $method->getName();
                                }
                            }
                        }
                        $models->push([
                            'name' => $className,
                            'file_path' => str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getRealPath()),
                            'table_name' => $tableName,
                            'fillable' => $fillable,
                            'relationships' => $relationships,
                            'has_factory' => File::exists(database_path('factories/' . class_basename($className) . 'Factory.php')),
                            'has_migration' => $this->hasMigration($tableName)
                        ]);
                    }
                } catch (\Exception $e) {
                    // Log warning if model info cannot be processed
                    Log::warning("Error processing model {$className}", ['error' => $e->getMessage()]);
                }
            }
        }
        return $models;
    }

    /**
     * Gather information about all database tables and columns.
     *
     * @return array
     */
    public function getDatabaseInfo()
    {
        $info = [];
        try {
            // Get all tables (MySQL version)
            $tablesRaw = \DB::select('SHOW TABLES');
            $tableNames = [];
            if (count($tablesRaw) > 0) {
                $firstKey = array_keys((array)$tablesRaw[0])[0];
                foreach ($tablesRaw as $row) {
                    $tableNames[] = $row->$firstKey;
                }
            }
            $tableInfo = [];
            $databaseName = \DB::getDatabaseName();
            foreach ($tableNames as $tableName) {
                // Skip system tables
                if (in_array($tableName, ['migrations', 'failed_jobs', 'password_reset_tokens', 'personal_access_tokens', 'cache', 'cache_locks', 'job_batches', 'jobs', 'sessions'])) {
                    continue;
                }
                $columns = Schema::getColumnListing($tableName);
                $columnDetails = [];
                // Get column nullability from information_schema
                $nullInfo = [];
                $nullRows = \DB::select("SELECT COLUMN_NAME, IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?", [$databaseName, $tableName]);
                foreach ($nullRows as $row) {
                    $nullInfo[$row->COLUMN_NAME] = ($row->IS_NULLABLE === 'YES');
                }
                foreach ($columns as $column) {
                    $columnDetails[] = [
                        'name' => $column,
                        'type' => Schema::getColumnType($tableName, $column),
                        'nullable' => $nullInfo[$column] ?? false,
                    ];
                }
                $tableInfo[] = [
                    'name' => $tableName,
                    'columns' => $columnDetails,
                    'row_count' => \DB::table($tableName)->count()
                ];
            }
            $info['tables'] = $tableInfo;
            $info['total_tables'] = count($tableInfo);
        } catch (\Exception $e) {
            // Log error if DB info cannot be retrieved
            Log::error('Error getting database info', ['error' => $e->getMessage()]);
            $info['error'] = $e->getMessage();
        }
        return $info;
    }

    /**
     * Check if a migration exists for a given table name.
     *
     * @param string|null $tableName
     * @return bool
     */
    public function hasMigration($tableName)
    {
        $migrationFiles = File::allFiles(database_path('migrations'));
        foreach ($migrationFiles as $file) {
            $content = File::get($file->getRealPath());
            if (str_contains($content, "'{$tableName}'") || str_contains($content, "\"{$tableName}\"")) {
                return true;
            }
        }
        return false;
    }

    /**
     * Download the documentation as a PDF file.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadPdf()
    {
        try {
            // Get all the data needed for the PDF
            $docs = DocumentationEntry::orderBy('class_name')->get();
            
            // Process documentation HTML
            $docs->transform(function ($doc) {
                try {
                    $doc->documentation_html = Str::markdown($doc->documentation);
                    $doc->documentation_html = preg_replace_callback(
                        '/<pre><code(?: class="language-(.*?)")?>(.*?)<\/code><\/pre>/s',
                        function ($matches) {
                            $language = $matches[1] ?? 'plaintext';
                            $code = htmlspecialchars_decode($matches[2]);
                            return '<div class="code-block language-'.e($language).'"><pre><code>'.e($code).'</code></pre></div>';
                        },
                        $doc->documentation_html
                    );
                } catch (\Exception $e) {
                    Log::error('Error processing documentation entry for PDF', [
                        'class_name' => $doc->class_name,
                        'error' => $e->getMessage()
                    ]);
                    $doc->documentation_html = '<p>Error processing documentation: ' . e($e->getMessage()) . '</p>';
                }
                return $doc;
            });

            // Get models and database info
            $models = $this->getModelsInfo();
            $databaseInfo = $this->getDatabaseInfo();

            // Generate PDF content
            $pdfContent = view('docs.pdf', [
                'docs' => $docs,
                'models' => $models,
                'databaseInfo' => $databaseInfo,
                'generatedAt' => now()->format('Y-m-d H:i:s')
            ])->render();

            // Generate PDF
            $pdf = Pdf::loadHTML($pdfContent);
            $pdf->setPaper('A4', 'portrait');
            
            // Set PDF options for better rendering
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'Arial'
            ]);

            // Download the PDF
            return $pdf->download('documentation-' . date('Y-m-d') . '.pdf');

        } catch (\Exception $e) {
            Log::error('Error generating PDF', ['error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Error generating PDF: ' . $e->getMessage()]);
        }
    }
}
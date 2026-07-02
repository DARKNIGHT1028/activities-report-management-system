<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>API Documentation - Activities Report Management</title>
    <link rel="stylesheet" href="/css/docs.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>API Documentation</h1>
            <p>Activities Report Management System</p>
            <p style="font-size: 1rem; margin-top: 10px;">Version: {{ config('app.version') }}</p>
        </div>
        <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
            <a href="{{ route('docs.pdf') }}" class="download-btn">📄 Download PDF</a>
            <button class="print-btn" onclick="window.print()">🖨️ Print / Save as PDF</button>
        </div>

        <div class="nav-tabs">
            <div class="nav-tab active" data-tab="controllers">Controllers</div>
            <div class="nav-tab" data-tab="api">API Endpoints</div>
            <div class="nav-tab" data-tab="models">Models</div>
            <div class="nav-tab" data-tab="database">Database</div>
        </div>

        <div class="content-section active" id="controllers">
            @if($errors->any())
                <div style="background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px; padding: 15px; margin-bottom: 20px; color: #721c24;">
                    <h4 style="margin-bottom: 10px;">⚠️ Error</h4>
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>Controller Documentation</h2>
                <button class="generate-btn" onclick="generateDocs()">🔄 Generate Docs</button>
            </div>
            
            <input type="text" class="search-box" placeholder="Search documentation..." onkeyup="filterDocs(this.value)">
            
            @if($docs->count() > 0)
                @foreach($docs as $doc)
                    <div class="doc-item" data-search="{{ strtolower($doc->class_name) }}">
                        <div class="doc-header" onclick="toggleDoc(this)">
                            <h3>{{ $doc->class_name }}</h3>
                            <div class="file-path">{{ $doc->source_path }}</div>
                        </div>
                        <div class="doc-content">
                            {!! $doc->documentation_html !!}
                        </div>
                    </div>
                @endforeach
            @else
                <div class="setup-guide">
                    <h4>🚀 Getting Started with Documentation</h4>
                    <p>To generate comprehensive documentation for your controllers, follow these steps:</p>
                    <ol>
                        <li><strong>Set up OpenAI API Key:</strong> Add your OpenAI API key to your <code>.env</code> file:
                            <br><code>OPENAI_API_KEY=your_api_key_here</code></li>
                        <li><strong>Generate Documentation:</strong> Click the "Generate Docs" button above, or run this command in your terminal:
                            <br><code>php artisan generate:docs</code></li>
                        <li><strong>View Results:</strong> Once generated, your controller documentation will appear here automatically.</li>
                    </ol>
                </div>

                <div class="sample-docs">
                    <h4>📋 Sample Documentation Structure</h4>
                    <p>When documentation is generated, you'll see detailed information for each controller including:</p>
                    <ul style="color: #0c5460; padding-left: 20px;">
                        <li>Class name and file path</li>
                        <li>Method descriptions and parameters</li>
                        <li>Associated models and views</li>
                        <li>Test files and factory files</li>
                        <li>Return value types and purposes</li>
                    </ul>
                </div>

                <div class="no-docs">
                    <h3>📝 No Documentation Found</h3>
                    <p>Click the "Generate Docs" button to create comprehensive documentation for your controllers.</p>
                    <p style="margin-top: 10px; font-size: 0.9rem; opacity: 0.8;">
                        This will analyze your controllers and generate detailed documentation using AI assistance.
                    </p>
                </div>
            @endif
        </div>

        <div class="content-section" id="api">
            <h2>API Endpoints</h2>
            
            <div class="api-endpoint">
                <span class="endpoint-method method-post">POST</span>
                <span class="endpoint-url">/api/login</span>
                <div class="endpoint-description">Authenticate user and get access token</div>
            </div>

            <div class="api-endpoint">
                <span class="endpoint-method method-post">POST</span>
                <span class="endpoint-url">/api/register</span>
                <div class="endpoint-description">Register a new user account</div>
            </div>

            <div class="api-endpoint">
                <span class="endpoint-method method-get">GET</span>
                <span class="endpoint-url">/api/student/activities</span>
                <div class="endpoint-description">Get list of available activities for students</div>
            </div>

            <div class="api-endpoint">
                <span class="endpoint-method method-get">GET</span>
                <span class="endpoint-url">/api/student/profile</span>
                <div class="endpoint-description">Get student profile information</div>
            </div>

            <div class="api-endpoint">
                <span class="endpoint-method method-post">POST</span>
                <span class="endpoint-url">/api/student/join-activity/{id}</span>
                <div class="endpoint-description">Join an activity as a student</div>
            </div>

            <div class="api-endpoint">
                <span class="endpoint-method method-get">GET</span>
                <span class="endpoint-url">/api/student/achievements</span>
                <div class="endpoint-description">Get student achievements</div>
            </div>

            <div class="api-endpoint">
                <span class="endpoint-method method-get">GET</span>
                <span class="endpoint-url">/api/admin/activities</span>
                <div class="endpoint-description">Get all activities (admin only)</div>
            </div>

            <div class="api-endpoint">
                <span class="endpoint-method method-post">POST</span>
                <span class="endpoint-url">/api/admin/activities</span>
                <div class="endpoint-description">Create a new activity (admin only)</div>
            </div>

            <div class="api-endpoint">
                <span class="endpoint-method method-get">GET</span>
                <span class="endpoint-url">/api/admin/activities/{id}/participants</span>
                <div class="endpoint-description">Get participants for a specific activity (admin only)</div>
            </div>

            <div class="api-endpoint">
                <span class="endpoint-method method-post">POST</span>
                <span class="endpoint-url">/api/admin/activities/{id}/complete</span>
                <div class="endpoint-description">Mark an activity as completed (admin only)</div>
            </div>

            <hr style="margin: 30px 0;">
            <h3 style="margin-bottom: 10px;">Eloquent Model Relationships</h3>
            <table style="width:100%; border-collapse:collapse; margin-bottom: 20px; font-size: 0.98em;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="border:1px solid #e9ecef; padding:6px;">Model</th>
                        <th style="border:1px solid #e9ecef; padding:6px;">Relationship</th>
                        <th style="border:1px solid #e9ecef; padding:6px;">Related Model</th>
                        <th style="border:1px solid #e9ecef; padding:6px;">Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="border:1px solid #e9ecef; padding:6px;">AdminActivity</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">students()</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">User</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">belongsToMany</td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #e9ecef; padding:6px;">AdminActivity</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">admin()</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">Admin</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">belongsTo</td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #e9ecef; padding:6px;">User</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">activities()</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">AdminActivity</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">belongsToMany</td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #e9ecef; padding:6px;">Achievement</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">activity()</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">AdminActivity</td>
                        <td style="border:1px solid #e9ecef; padding:6px;">belongsTo</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="content-section" id="models">
            <h2>Database Models</h2>
            
            @if($models->count() > 0)
                <div class="models-grid">
                    @foreach($models as $model)
                        <div class="model-card">
                            <div class="model-header" onclick="toggleModel(this)">
                                <h3>{{ class_basename($model['name']) }}</h3>
                                <div class="model-meta">
                                    <span class="table-name">{{ $model['table_name'] ?? 'N/A' }}</span>
                                    <span class="file-path">{{ $model['file_path'] }}</span>
                                </div>
                            </div>
                            <div class="model-content">
                                <div class="model-section">
                                    <h4>📋 Fillable Fields</h4>
                                    @if(count($model['fillable']) > 0)
                                        <div class="field-list">
                                            @foreach($model['fillable'] as $field)
                                                <span class="field-tag">{{ $field }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="no-data">No fillable fields defined</p>
                                    @endif
                                </div>
                                
                                <div class="model-section">
                                    <h4>🔗 Relationships</h4>
                                    @if(count($model['relationships']) > 0)
                                        <div class="relationship-list">
                                            @foreach($model['relationships'] as $relationship)
                                                <span class="relationship-tag">{{ $relationship }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="no-data">No relationships defined</p>
                                    @endif
                                </div>
                                
                                <div class="model-section">
                                    <h4>📁 Associated Files</h4>
                                    <div class="file-status">
                                        <span class="status-item {{ $model['has_factory'] ? 'status-yes' : 'status-no' }}">
                                            🏭 Factory: {{ $model['has_factory'] ? 'Yes' : 'No' }}
                                        </span>
                                        <span class="status-item {{ $model['has_migration'] ? 'status-yes' : 'status-no' }}">
                                            📊 Migration: {{ $model['has_migration'] ? 'Yes' : 'No' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-data-message">
                    <h3>📝 No Models Found</h3>
                    <p>No Eloquent models were found in the app/Models directory.</p>
                </div>
            @endif
        </div>

        <div class="content-section" id="database">
            <h2>Database Schema</h2>
            
            @if(isset($databaseInfo['error']))
                <div class="error-message">
                    <h4>⚠️ Database Error</h4>
                    <p>{{ $databaseInfo['error'] }}</p>
                </div>
            @elseif(isset($databaseInfo['tables']) && count($databaseInfo['tables']) > 0)
                <div class="database-summary">
                    <p><strong>Total Tables:</strong> {{ $databaseInfo['total_tables'] }}</p>
                </div>
                
                <div class="tables-grid">
                    @foreach($databaseInfo['tables'] as $table)
                        <div class="table-card">
                            <div class="table-header" onclick="toggleTable(this)">
                                <h3>{{ $table['name'] }}</h3>
                                <div class="table-meta">
                                    <span class="row-count">{{ $table['row_count'] }} rows</span>
                                    <span class="column-count">{{ count($table['columns']) }} columns</span>
                                </div>
                            </div>
                            <div class="table-content">
                                <div class="columns-list">
                                    @foreach($table['columns'] as $column)
                                        <div class="column-item">
                                            <span class="column-name">{{ $column['name'] }}</span>
                                            <span class="column-type">{{ $column['type'] }}</span>
                                            @if($column['nullable'])
                                                <span class="column-nullable">nullable</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-data-message">
                    <h3>📝 No Database Tables Found</h3>
                    <p>No database tables were found or accessible.</p>
                </div>
            @endif
        </div>
    </div>

    <script src="/js/docs.js"></script>
</body>
</html> 
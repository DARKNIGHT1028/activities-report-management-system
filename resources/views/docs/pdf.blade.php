<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation - Activities Report Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px 0;
            border-bottom: 2px solid #333;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #333;
        }

        .header p {
            font-size: 14px;
            color: #666;
        }

        .generated-at {
            text-align: right;
            font-size: 10px;
            color: #666;
            margin-bottom: 20px;
        }

        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }

        .section h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        .doc-item {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .doc-header {
            background: #f8f9fa;
            padding: 10px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
        }

        .doc-header h3 {
            font-size: 14px;
            color: #333;
            margin-bottom: 5px;
        }

        .doc-header .file-path {
            font-size: 10px;
            color: #666;
            font-family: 'Courier New', monospace;
        }

        .doc-content {
            padding: 10px;
            border: 1px solid #eee;
            background: #fff;
        }

        .code-block {
            background: #f8f9fa;
            border: 1px solid #ddd;
            padding: 10px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
            font-size: 10px;
            overflow-x: auto;
        }

        .api-endpoint {
            background: #f8f9fa;
            border-left: 3px solid #2196f3;
            padding: 10px;
            margin: 10px 0;
        }

        .endpoint-method {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 10px;
            margin-right: 8px;
        }

        .method-get { background: #4caf50; color: white; }
        .method-post { background: #ff9800; color: white; }
        .method-put { background: #2196f3; color: white; }
        .method-delete { background: #f44336; color: white; }

        .endpoint-url {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #333;
        }

        .endpoint-description {
            margin-top: 5px;
            color: #666;
        }

        .model-card {
            border: 1px solid #ddd;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }

        .model-header {
            background: #f8f9fa;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .model-header h3 {
            font-size: 14px;
            color: #333;
            margin-bottom: 5px;
        }

        .model-meta {
            font-size: 10px;
            color: #666;
        }

        .model-content {
            padding: 10px;
        }

        .model-section {
            margin-bottom: 15px;
        }

        .model-section h4 {
            font-size: 12px;
            color: #333;
            margin-bottom: 8px;
        }

        .field-tag, .relationship-tag {
            background: #e3f2fd;
            color: #1976d2;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-family: 'Courier New', monospace;
            margin-right: 5px;
            margin-bottom: 3px;
            display: inline-block;
        }

        .table-card {
            border: 1px solid #ddd;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }

        .table-header {
            background: #f8f9fa;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .table-header h3 {
            font-size: 14px;
            color: #333;
            margin-bottom: 5px;
        }

        .table-meta {
            font-size: 10px;
            color: #666;
        }

        .table-content {
            padding: 10px;
        }

        .column-item {
            display: flex;
            align-items: center;
            padding: 5px 8px;
            background: #f8f9fa;
            margin-bottom: 3px;
            border-radius: 3px;
        }

        .column-name {
            font-weight: bold;
            color: #333;
            font-family: 'Courier New', monospace;
            min-width: 100px;
            font-size: 10px;
        }

        .column-type {
            color: #666;
            font-family: 'Courier New', monospace;
            font-size: 10px;
            margin-left: 10px;
        }

        .column-nullable {
            background: #fff3cd;
            color: #856404;
            padding: 1px 4px;
            border-radius: 2px;
            font-size: 9px;
            margin-left: 10px;
        }

        .page-break {
            page-break-before: always;
        }

        .no-data {
            color: #666;
            font-style: italic;
            text-align: center;
            padding: 20px;
        }

        .database-summary {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            padding: 10px;
            margin-bottom: 15px;
        }

        /* API Documentation Styles */
        .api-intro {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .api-intro h3 {
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
            margin-top: 15px;
        }

        .api-intro h3:first-child {
            margin-top: 0;
        }

        .api-intro p {
            margin-bottom: 10px;
            font-size: 11px;
        }

        .api-intro code {
            background: #e9ecef;
            padding: 2px 4px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 10px;
        }

        .endpoint-details {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-left: 3px solid #2196f3;
        }

        .endpoint-details h4 {
            font-size: 11px;
            color: #333;
            margin-bottom: 5px;
            margin-top: 10px;
        }

        .endpoint-details h4:first-child {
            margin-top: 0;
        }

        .error-examples {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .error-examples h3 {
            font-size: 14px;
            color: #856404;
            margin-bottom: 15px;
        }

        .error-examples h4 {
            font-size: 11px;
            color: #856404;
            margin-bottom: 5px;
            margin-top: 15px;
        }

        .error-examples h4:first-child {
            margin-top: 0;
        }

        .curl-examples {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .curl-examples h3 {
            font-size: 14px;
            color: #1976d2;
            margin-bottom: 15px;
        }

        .curl-examples h4 {
            font-size: 11px;
            color: #1976d2;
            margin-bottom: 5px;
            margin-top: 15px;
        }

        .curl-examples h4:first-child {
            margin-top: 0;
        }

        /* Enhanced Documentation Styles */
        .architecture-section {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .architecture-section h3 {
            font-size: 14px;
            color: #333;
            margin-bottom: 10px;
        }

        .architecture-diagram {
            background: #fff;
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px 0;
            text-align: center;
        }

        .security-guidelines {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .security-guidelines h3 {
            font-size: 14px;
            color: #856404;
            margin-bottom: 10px;
        }

        .deployment-guide {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .deployment-guide h3 {
            font-size: 14px;
            color: #0c5460;
            margin-bottom: 10px;
        }

        .troubleshooting {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .troubleshooting h3 {
            font-size: 14px;
            color: #721c24;
            margin-bottom: 10px;
        }

        .code-example {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 10px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
            font-size: 10px;
            border-radius: 3px;
        }

        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 10px;
            margin: 10px 0;
        }

        .info-box {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            padding: 10px;
            margin: 10px 0;
        }

        .success-box {
            background: #d4edda;
            border-left: 4px solid #28a745;
            padding: 10px;
            margin: 10px 0;
        }

        .endpoint-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 10px;
        }

        .endpoint-table th,
        .endpoint-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .endpoint-table th {
            background: #f8f9fa;
            font-weight: bold;
        }

        .method-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 9px;
            color: white;
        }

        .method-get-badge { background: #4caf50; }
        .method-post-badge { background: #ff9800; }
        .method-put-badge { background: #2196f3; }
        .method-delete-badge { background: #f44336; }

        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            color: white;
        }

        .status-200 { background: #28a745; }
        .status-201 { background: #28a745; }
        .status-400 { background: #ffc107; }
        .status-401 { background: #dc3545; }
        .status-403 { background: #dc3545; }
        .status-404 { background: #6c757d; }
        .status-422 { background: #ffc107; }
        .status-500 { background: #dc3545; }

        .detailed-endpoint {
            border: 1px solid #ddd;
            margin: 15px 0;
            border-radius: 5px;
            overflow: hidden;
        }

        .detailed-endpoint-header {
            background: #f8f9fa;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .detailed-endpoint-content {
            padding: 15px;
        }

        .parameter-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 9px;
        }

        .parameter-table th,
        .parameter-table td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: left;
        }

        .parameter-table th {
            background: #f8f9fa;
            font-weight: bold;
        }

        .required-tag {
            background: #dc3545;
            color: white;
            padding: 1px 4px;
            border-radius: 2px;
            font-size: 8px;
        }

        .optional-tag {
            background: #6c757d;
            color: white;
            padding: 1px 4px;
            border-radius: 2px;
            font-size: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 API Documentation</h1>
        <p>Activities Report Management System</p>
        @if($docs->count() > 0 && isset($docs[0]->metadata['version']))
            <p style="font-size: 12px; margin-top: 8px;">Version: {{ $docs[0]->metadata['version'] }}</p>
        @endif
    </div>

    <div class="generated-at">
        Generated on: {{ $generatedAt }}
    </div>

    <!-- Controllers Section -->
    <div class="section">
        <h2>Controllers Documentation</h2>
        @if($docs->count() > 0)
            @foreach($docs as $doc)
                <div class="doc-item">
                    <div class="doc-header">
                        <h3>{{ $doc->class_name }}</h3>
                        <div class="file-path">{{ $doc->source_path }}</div>
                    </div>
                    <div class="doc-content">
                        {!! $doc->documentation_html !!}
                    </div>
                </div>
            @endforeach
        @else
            <div class="no-data">
                <p>No controller documentation found.</p>
            </div>
        @endif
    </div>

    <!-- API Endpoints Section -->
    <div class="section page-break">
        <h2>API Endpoints</h2>
        
        <div class="api-intro">
            <h3>Base URL</h3>
            <p><code>http://localhost:8000/api</code></p>
            
            <h3>Authentication</h3>
            <p>Most endpoints require authentication using Laravel Sanctum tokens. Include the token in the Authorization header:</p>
            <div class="code-block">
                Authorization: Bearer {your-token}
            </div>
            
            <h3>Response Format</h3>
            <p>All API responses are returned in JSON format with the following structure:</p>
            <div class="code-block">
{
    "success": true/false,
    "message": "Response message",
    "data": {...}
}
            </div>
        </div>

        <h3>Public Endpoints (No Authentication Required)</h3>
        
        <div class="api-endpoint">
            <span class="endpoint-method method-post">POST</span>
            <span class="endpoint-url">/api/login</span>
            <div class="endpoint-description">Authenticate user and get access token</div>
            <div class="endpoint-details">
                <h4>Request Body:</h4>
                <div class="code-block">
{
    "email": "user@example.com",
    "password": "password123"
}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "role": "student"
    },
    "token": "1|abc123..."
}
                </div>
            </div>
        </div>

        <div class="api-endpoint">
            <span class="endpoint-method method-post">POST</span>
            <span class="endpoint-url">/api/register</span>
            <div class="endpoint-description">Register a new user account</div>
            <div class="endpoint-details">
                <h4>Request Body:</h4>
                <div class="code-block">
{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "student"
}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "message": "Registration successful",
    "user": {
        "name": "John Doe",
        "email": "user@example.com",
        "role": "student"
    },
    "token": "1|abc123..."
}
                </div>
            </div>
        </div>

        <h3>Student Endpoints (Requires Authentication)</h3>
        
        <div class="api-endpoint">
            <span class="endpoint-method method-get">GET</span>
            <span class="endpoint-url">/api/student/activities</span>
            <div class="endpoint-description">Get list of available activities for students</div>
            <div class="endpoint-details">
                <h4>Headers:</h4>
                <div class="code-block">
Authorization: Bearer {token}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "data": [
        {
            "id": 1,
            "activity_name": "Coding Workshop",
            "description": "Learn programming basics",
            "activity_date": "2024-01-15",
            "number_of_participants": 25,
            "current_participants": 15,
            "status": "active"
        }
    ]
}
                </div>
            </div>
        </div>

        <div class="api-endpoint">
            <span class="endpoint-method method-get">GET</span>
            <span class="endpoint-url">/api/student/profile</span>
            <div class="endpoint-description">Get student profile information</div>
            <div class="endpoint-details">
                <h4>Headers:</h4>
                <div class="code-block">
Authorization: Bearer {token}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "student",
        "joined_activities": 5,
        "completed_activities": 3
    }
}
                </div>
            </div>
        </div>

        <div class="api-endpoint">
            <span class="endpoint-method method-post">POST</span>
            <span class="endpoint-url">/api/student/join-activity/{id}</span>
            <div class="endpoint-description">Join an activity as a student</div>
            <div class="endpoint-details">
                <h4>Headers:</h4>
                <div class="code-block">
Authorization: Bearer {token}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "message": "Successfully joined activity",
    "data": {
        "activity_id": 1,
        "activity_name": "Coding Workshop"
    }
}
                </div>
            </div>
        </div>

        <div class="api-endpoint">
            <span class="endpoint-method method-get">GET</span>
            <span class="endpoint-url">/api/student/achievements</span>
            <div class="endpoint-description">Get student achievements</div>
            <div class="endpoint-details">
                <h4>Headers:</h4>
                <div class="code-block">
Authorization: Bearer {token}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "data": [
        {
            "id": 1,
            "achievement_name": "First Activity",
            "description": "Completed your first activity",
            "earned_date": "2024-01-10",
            "activity_name": "Coding Workshop"
        }
    ]
}
                </div>
            </div>
        </div>

        <h3>Admin Endpoints (Requires Admin Authentication)</h3>
        
        <div class="api-endpoint">
            <span class="endpoint-method method-get">GET</span>
            <span class="endpoint-url">/api/admin/activities</span>
            <div class="endpoint-description">Get all activities (admin only)</div>
            <div class="endpoint-details">
                <h4>Headers:</h4>
                <div class="code-block">
Authorization: Bearer {token}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "data": [
        {
            "id": 1,
            "admin_name": "Admin User",
            "activity_name": "Coding Workshop",
            "description": "Learn programming basics",
            "activity_date": "2024-01-15",
            "number_of_participants": 25,
            "current_participants": 15,
            "status": "active",
            "created_at": "2024-01-01T10:00:00Z"
        }
    ]
}
                </div>
            </div>
        </div>

        <div class="api-endpoint">
            <span class="endpoint-method method-post">POST</span>
            <span class="endpoint-url">/api/admin/activities</span>
            <div class="endpoint-description">Create a new activity (admin only)</div>
            <div class="endpoint-details">
                <h4>Headers:</h4>
                <div class="code-block">
Authorization: Bearer {token}
Content-Type: application/json
                </div>
                <h4>Request Body:</h4>
                <div class="code-block">
{
    "admin_name": "Admin User",
    "activity_name": "New Workshop",
    "activity_date": "2024-02-01",
    "number_of_participants": 30,
    "description": "Workshop description"
}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "message": "Activity created successfully",
    "data": {
        "id": 2,
        "activity_name": "New Workshop",
        "status": "active"
    }
}
                </div>
            </div>
        </div>

        <div class="api-endpoint">
            <span class="endpoint-method method-get">GET</span>
            <span class="endpoint-url">/api/admin/activities/{id}/participants</span>
            <div class="endpoint-description">Get participants for a specific activity (admin only)</div>
            <div class="endpoint-details">
                <h4>Headers:</h4>
                <div class="code-block">
Authorization: Bearer {token}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "data": {
        "activity": {
            "id": 1,
            "activity_name": "Coding Workshop"
        },
        "participants": [
            {
                "id": 1,
                "name": "John Doe",
                "email": "john@example.com",
                "joined_at": "2024-01-05T10:00:00Z"
            }
        ],
        "total_participants": 15
    }
}
                </div>
            </div>
        </div>

        <div class="api-endpoint">
            <span class="endpoint-method method-post">POST</span>
            <span class="endpoint-url">/api/admin/activities/{id}/complete</span>
            <div class="endpoint-description">Mark an activity as completed (admin only)</div>
            <div class="endpoint-details">
                <h4>Headers:</h4>
                <div class="code-block">
Authorization: Bearer {token}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "message": "Activity marked as completed",
    "data": {
        "activity_id": 1,
        "status": "completed",
        "completion_date": "2024-01-15T18:00:00Z"
    }
}
                </div>
            </div>
        </div>

        <div class="api-endpoint">
            <span class="endpoint-method method-get">GET</span>
            <span class="endpoint-url">/api/admin/dashboard-stats</span>
            <div class="endpoint-description">Get dashboard statistics (admin only)</div>
            <div class="endpoint-details">
                <h4>Headers:</h4>
                <div class="code-block">
Authorization: Bearer {token}
                </div>
                <h4>Response:</h4>
                <div class="code-block">
{
    "success": true,
    "data": {
        "total_activities": 10,
        "active_activities": 5,
        "completed_activities": 3,
        "total_participants": 150,
        "upcoming_activities": 2
    }
}
                </div>
            </div>
        </div>

        <h3>Error Responses</h3>
        
        <div class="error-examples">
            <h4>Authentication Error (401):</h4>
            <div class="code-block">
{
    "success": false,
    "message": "Unauthenticated"
}
            </div>
            
            <h4>Validation Error (422):</h4>
            <div class="code-block">
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password must be at least 8 characters."]
    }
}
            </div>
            
            <h4>Not Found Error (404):</h4>
            <div class="code-block">
{
    "success": false,
    "message": "Activity not found"
}
            </div>
            
            <h4>Forbidden Error (403):</h4>
            <div class="code-block">
{
    "success": false,
    "message": "Access denied. Admin privileges required."
}
            </div>
        </div>

        <h3>Testing with cURL</h3>
        
        <div class="curl-examples">
            <h4>Login Example:</h4>
            <div class="code-block">
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password123"
  }'
            </div>
            
            <h4>Get Activities Example:</h4>
            <div class="code-block">
curl -X GET http://localhost:8000/api/student/activities \
  -H "Authorization: Bearer {your-token}" \
  -H "Accept: application/json"
            </div>
            
            <h4>Create Activity Example:</h4>
            <div class="code-block">
curl -X POST http://localhost:8000/api/admin/activities \
  -H "Authorization: Bearer {your-token}" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "admin_name": "Admin User",
    "activity_name": "New Workshop",
    "activity_date": "2024-02-01",
    "number_of_participants": 30,
    "description": "Workshop description"
  }'
            </div>
        </div>
    </div>

    <!-- System Architecture Section -->
    <div class="section page-break">
        <h2>System Architecture</h2>
        
        <div class="architecture-section">
            <h3>🏗️ Application Structure</h3>
            <p>The Activities Report Management System is built using Laravel 10 with the following architecture:</p>
            
            <div class="architecture-diagram">
                <strong>Frontend Layer</strong><br>
                Blade Templates + CSS/JS → Web Interface<br>
                ↓<br>
                <strong>Controller Layer</strong><br>
                AuthController, StudentController, AdminController<br>
                ↓<br>
                <strong>Service Layer</strong><br>
                Business Logic & Validation<br>
                ↓<br>
                <strong>Model Layer</strong><br>
                Eloquent Models (User, AdminActivity, Achievement)<br>
                ↓<br>
                <strong>Database Layer</strong><br>
                MySQL/PostgreSQL Database
            </div>
        </div>

        <div class="architecture-section">
            <h3>🔐 Authentication & Authorization</h3>
            <p>The system implements a multi-role authentication system:</p>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Students:</strong> Can view activities, join activities, view achievements</li>
                <li><strong>Admins:</strong> Can create/manage activities, view participants, generate reports</li>
                <li><strong>Authentication:</strong> Laravel Sanctum for API token management</li>
                <li><strong>Middleware:</strong> AdminMiddleware for role-based access control</li>
            </ul>
        </div>

        <div class="architecture-section">
            <h3>📊 Database Design</h3>
            <p>Key database relationships and design patterns:</p>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Users Table:</strong> Central user management with role-based access</li>
                <li><strong>Admin Activities Table:</strong> Activity management with participant tracking</li>
                <li><strong>Activity Student Pivot:</strong> Many-to-many relationship for participation</li>
                <li><strong>Achievements Table:</strong> Student achievement tracking system</li>
            </ul>
        </div>

        <div class="architecture-section">
            <h3>🔄 API Design Patterns</h3>
            <p>The API follows RESTful conventions with consistent response formats:</p>
            <div class="code-example">
{
    "success": boolean,
    "message": "string",
    "data": object|array,
    "errors": object (optional)
}
            </div>
            <p style="font-size: 11px;">All endpoints return JSON responses with standardized structure for easy client integration.</p>
        </div>
    </div>

    <!-- Security Guidelines Section -->
    <div class="section page-break">
        <h2>Security Guidelines</h2>
        
        <div class="security-guidelines">
            <h3>🔒 Authentication Security</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Token Management:</strong> Use Laravel Sanctum for secure API token generation</li>
                <li><strong>Password Hashing:</strong> All passwords are hashed using bcrypt</li>
                <li><strong>Session Security:</strong> CSRF protection enabled for web routes</li>
                <li><strong>Rate Limiting:</strong> Implement rate limiting on authentication endpoints</li>
            </ul>
        </div>

        <div class="security-guidelines">
            <h3>🛡️ Authorization Best Practices</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Role-Based Access:</strong> Always verify user roles before sensitive operations</li>
                <li><strong>Resource Ownership:</strong> Verify resource ownership for user-specific data</li>
                <li><strong>Input Validation:</strong> Validate all user inputs using Laravel's validation system</li>
                <li><strong>SQL Injection Prevention:</strong> Use Eloquent ORM to prevent SQL injection</li>
            </ul>
        </div>

        <div class="security-guidelines">
            <h3>⚠️ Security Considerations</h3>
            <div class="warning-box">
                <strong>Important:</strong> Always use HTTPS in production environments
            </div>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Environment Variables:</strong> Store sensitive data in .env files</li>
                <li><strong>API Keys:</strong> Rotate API keys regularly</li>
                <li><strong>Logging:</strong> Log security events for monitoring</li>
                <li><strong>Updates:</strong> Keep Laravel and dependencies updated</li>
            </ul>
        </div>
    </div>

    <!-- Deployment Guide Section -->
    <div class="section page-break">
        <h2>Deployment Guide</h2>
        
        <div class="deployment-guide">
            <h3>🚀 Production Deployment</h3>
            <p><strong>Prerequisites:</strong></p>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li>PHP 8.1+ with required extensions</li>
                <li>Composer for dependency management</li>
                <li>MySQL/PostgreSQL database</li>
                <li>Web server (Apache/Nginx)</li>
            </ul>
        </div>

        <div class="deployment-guide">
            <h3>📋 Deployment Steps</h3>
            <div class="code-example">
# 1. Clone the repository
git clone [repository-url]
cd activities-report-management

# 2. Install dependencies
composer install --optimize-autoloader --no-dev

# 3. Set up environment
cp .env.example .env
php artisan key:generate

# 4. Configure database
# Edit .env file with database credentials

# 5. Run migrations
php artisan migrate --force

# 6. Set up storage links
php artisan storage:link

# 7. Configure web server
# Point document root to public/ directory

# 8. Set proper permissions
chmod -R 755 storage bootstrap/cache
            </div>
        </div>

        <div class="deployment-guide">
            <h3>⚙️ Environment Configuration</h3>
            <p>Essential environment variables for production:</p>
            <div class="code-example">
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

# For API documentation
OPENAI_API_KEY=your_openai_key
            </div>
        </div>

        <div class="deployment-guide">
            <h3>🔧 Performance Optimization</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Route Caching:</strong> <code>php artisan route:cache</code></li>
                <li><strong>Config Caching:</strong> <code>php artisan config:cache</code></li>
                <li><strong>View Caching:</strong> <code>php artisan view:cache</code></li>
                <li><strong>Composer Optimization:</strong> <code>composer install --optimize-autoloader</code></li>
            </ul>
        </div>
    </div>

    <!-- Troubleshooting Section -->
    <div class="section page-break">
        <h2>Troubleshooting Guide</h2>
        
        <div class="troubleshooting">
            <h3>🔧 Common Issues & Solutions</h3>
            
            <div class="info-box">
                <strong>Issue:</strong> API returns 401 Unauthorized<br>
                <strong>Solution:</strong> Check if Authorization header is properly set with Bearer token
            </div>

            <div class="info-box">
                <strong>Issue:</strong> Database connection errors<br>
                <strong>Solution:</strong> Verify database credentials in .env file and ensure database server is running
            </div>

            <div class="info-box">
                <strong>Issue:</strong> 500 Internal Server Error<br>
                <strong>Solution:</strong> Check Laravel logs in storage/logs/laravel.log for detailed error information
            </div>

            <div class="info-box">
                <strong>Issue:</strong> Documentation not generating<br>
                <strong>Solution:</strong> Ensure OpenAI API key is configured and valid
            </div>
        </div>

        <div class="troubleshooting">
            <h3>📝 Debugging Commands</h3>
            <div class="code-example">
# Check application status
php artisan about

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Check database connection
php artisan tinker
DB::connection()->getPdo();

# Generate fresh documentation
php artisan generate:docs

# Check scheduled tasks
php artisan schedule:list
            </div>
        </div>

        <div class="troubleshooting">
            <h3>📊 Monitoring & Logs</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Application Logs:</strong> storage/logs/laravel.log</li>
                <li><strong>Error Logs:</strong> Check web server error logs</li>
                <li><strong>Database Logs:</strong> MySQL/PostgreSQL server logs</li>
                <li><strong>Performance:</strong> Use Laravel Telescope for debugging (development)</li>
            </ul>
        </div>
    </div>

    <!-- Detailed API Reference Section -->
    <div class="section page-break">
        <h2>Detailed API Reference</h2>
        
        <div class="api-intro">
            <h3>📋 Complete Endpoint Reference</h3>
            <p>This section provides detailed information about all available API endpoints with request/response examples.</p>
        </div>

        <table class="endpoint-table">
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Endpoint</th>
                    <th>Description</th>
                    <th>Auth Required</th>
                    <th>Status Codes</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="method-badge method-post-badge">POST</span></td>
                    <td>/api/login</td>
                    <td>User authentication</td>
                    <td>No</td>
                    <td><span class="status-badge status-200">200</span> <span class="status-badge status-401">401</span></td>
                </tr>
                <tr>
                    <td><span class="method-badge method-post-badge">POST</span></td>
                    <td>/api/register</td>
                    <td>User registration</td>
                    <td>No</td>
                    <td><span class="status-badge status-201">201</span> <span class="status-badge status-422">422</span></td>
                </tr>
                <tr>
                    <td><span class="method-badge method-get-badge">GET</span></td>
                    <td>/api/student/activities</td>
                    <td>Get available activities</td>
                    <td>Yes</td>
                    <td><span class="status-badge status-200">200</span> <span class="status-badge status-401">401</span></td>
                </tr>
                <tr>
                    <td><span class="method-badge method-get-badge">GET</span></td>
                    <td>/api/student/profile</td>
                    <td>Get student profile</td>
                    <td>Yes</td>
                    <td><span class="status-badge status-200">200</span> <span class="status-badge status-401">401</span></td>
                </tr>
                <tr>
                    <td><span class="method-badge method-post-badge">POST</span></td>
                    <td>/api/student/join-activity/{id}</td>
                    <td>Join an activity</td>
                    <td>Yes</td>
                    <td><span class="status-badge status-200">200</span> <span class="status-badge status-404">404</span></td>
                </tr>
                <tr>
                    <td><span class="method-badge method-get-badge">GET</span></td>
                    <td>/api/admin/activities</td>
                    <td>Get all activities (admin)</td>
                    <td>Yes (Admin)</td>
                    <td><span class="status-badge status-200">200</span> <span class="status-badge status-403">403</span></td>
                </tr>
                <tr>
                    <td><span class="method-badge method-post-badge">POST</span></td>
                    <td>/api/admin/activities</td>
                    <td>Create new activity</td>
                    <td>Yes (Admin)</td>
                    <td><span class="status-badge status-201">201</span> <span class="status-badge status-422">422</span></td>
                </tr>
            </tbody>
        </table>

        <h3>Detailed Endpoint Examples</h3>
        
        <div class="detailed-endpoint">
            <div class="detailed-endpoint-header">
                <span class="method-badge method-post-badge">POST</span>
                <strong>/api/login</strong> - User Authentication
            </div>
            <div class="detailed-endpoint-content">
                <h4>Request Parameters:</h4>
                <table class="parameter-table">
                    <thead>
                        <tr>
                            <th>Parameter</th>
                            <th>Type</th>
                            <th>Required</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>email</td>
                            <td>string</td>
                            <td><span class="required-tag">Required</span></td>
                            <td>User's email address</td>
                        </tr>
                        <tr>
                            <td>password</td>
                            <td>string</td>
                            <td><span class="required-tag">Required</span></td>
                            <td>User's password (min 8 characters)</td>
                        </tr>
                    </tbody>
                </table>
                
                <h4>Success Response (200):</h4>
                <div class="code-example">
{
    "success": true,
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "student"
    },
    "token": "1|abc123def456..."
}
                </div>
                
                <h4>Error Response (401):</h4>
                <div class="code-example">
{
    "success": false,
    "message": "Invalid credentials"
}
                </div>
            </div>
        </div>

        <div class="detailed-endpoint">
            <div class="detailed-endpoint-header">
                <span class="method-badge method-post-badge">POST</span>
                <strong>/api/admin/activities</strong> - Create Activity (Admin Only)
            </div>
            <div class="detailed-endpoint-content">
                <h4>Request Parameters:</h4>
                <table class="parameter-table">
                    <thead>
                        <tr>
                            <th>Parameter</th>
                            <th>Type</th>
                            <th>Required</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>admin_name</td>
                            <td>string</td>
                            <td><span class="required-tag">Required</span></td>
                            <td>Name of the admin creating the activity</td>
                        </tr>
                        <tr>
                            <td>activity_name</td>
                            <td>string</td>
                            <td><span class="required-tag">Required</span></td>
                            <td>Name of the activity</td>
                        </tr>
                        <tr>
                            <td>activity_date</td>
                            <td>date</td>
                            <td><span class="required-tag">Required</span></td>
                            <td>Date of the activity (YYYY-MM-DD)</td>
                        </tr>
                        <tr>
                            <td>number_of_participants</td>
                            <td>integer</td>
                            <td><span class="required-tag">Required</span></td>
                            <td>Maximum number of participants</td>
                        </tr>
                        <tr>
                            <td>description</td>
                            <td>string</td>
                            <td><span class="optional-tag">Optional</span></td>
                            <td>Activity description</td>
                        </tr>
                    </tbody>
                </table>
                
                <h4>Success Response (201):</h4>
                <div class="code-example">
{
    "success": true,
    "message": "Activity created successfully",
    "data": {
        "id": 2,
        "activity_name": "New Workshop",
        "status": "active",
        "created_at": "2024-01-15T10:00:00Z"
    }
}
                </div>
                
                <h4>Error Response (422):</h4>
                <div class="code-example">
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "activity_name": ["The activity name field is required."],
        "activity_date": ["The activity date must be a valid date."]
    }
}
                </div>
            </div>
        </div>
    </div>

    <!-- Business Logic & Data Flow Section -->
    <div class="section page-break">
        <h2>Business Logic & Data Flow</h2>
        
        <div class="architecture-section">
            <h3>🔄 Activity Management Flow</h3>
            <div class="architecture-diagram">
                <strong>1. Activity Creation (Admin)</strong><br>
                Admin creates activity → Validation → Database storage → Status: "active"<br>
                ↓<br>
                <strong>2. Activity Discovery (Student)</strong><br>
                Student views available activities → Filter by status and capacity<br>
                ↓<br>
                <strong>3. Activity Participation (Student)</strong><br>
                Student joins activity → Check capacity → Update participant count<br>
                ↓<br>
                <strong>4. Activity Completion (Admin)</strong><br>
                Admin marks activity complete → Generate achievements → Update status<br>
                ↓<br>
                <strong>5. Achievement Tracking (System)</strong><br>
                System checks completion criteria → Award achievements → Store records
            </div>
        </div>

        <div class="architecture-section">
            <h3>📊 Data Validation Rules</h3>
            <table class="endpoint-table">
                <thead>
                    <tr>
                        <th>Field</th>
                        <th>Validation Rules</th>
                        <th>Business Logic</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>User Registration</td>
                        <td>name: required, email: unique, password: min:8</td>
                        <td>Role-based access control, password hashing</td>
                    </tr>
                    <tr>
                        <td>Activity Creation</td>
                        <td>activity_name: required, date: future, participants: numeric</td>
                        <td>Admin-only access, capacity management</td>
                    </tr>
                    <tr>
                        <td>Activity Joining</td>
                        <td>activity_id: exists, user: authenticated</td>
                        <td>Capacity check, duplicate prevention</td>
                    </tr>
                    <tr>
                        <td>Achievement Awarding</td>
                        <td>user: exists, activity: completed</td>
                        <td>Automatic triggering, duplicate prevention</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="architecture-section">
            <h3>🎯 Achievement System Logic</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>First Activity:</strong> Awarded when student joins their first activity</li>
                <li><strong>Participation Milestone:</strong> Awarded after joining 5, 10, 25 activities</li>
                <li><strong>Completion Rate:</strong> Awarded for maintaining high completion percentage</li>
                <li><strong>Diversity Badge:</strong> Awarded for participating in different activity types</li>
            </ul>
        </div>

        <div class="architecture-section">
            <h3>📈 Reporting & Analytics</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Admin Dashboard:</strong> Total activities, participation rates, completion stats</li>
                <li><strong>Student Progress:</strong> Personal activity history, achievement tracking</li>
                <li><strong>Activity Analytics:</strong> Popular activities, capacity utilization</li>
                <li><strong>System Health:</strong> User engagement metrics, error tracking</li>
            </ul>
        </div>
    </div>

    <!-- Eloquent Model Relationships Section -->
    <div class="section page-break">
        <h2>Eloquent Model Relationships</h2>
        <table style="width:100%; border-collapse:collapse; margin-bottom: 20px; font-size: 10px;">
            <thead>
                <tr style="background:#f8f9fa;">
                    <th style="border:1px solid #ddd; padding:6px;">Model</th>
                    <th style="border:1px solid #ddd; padding:6px;">Relationship</th>
                    <th style="border:1px solid #ddd; padding:6px;">Related Model</th>
                    <th style="border:1px solid #ddd; padding:6px;">Type</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="border:1px solid #ddd; padding:6px;">AdminActivity</td>
                    <td style="border:1px solid #ddd; padding:6px;">students()</td>
                    <td style="border:1px solid #ddd; padding:6px;">User</td>
                    <td style="border:1px solid #ddd; padding:6px;">belongsToMany</td>
                </tr>
                <tr>
                    <td style="border:1px solid #ddd; padding:6px;">AdminActivity</td>
                    <td style="border:1px solid #ddd; padding:6px;">admin()</td>
                    <td style="border:1px solid #ddd; padding:6px;">Admin</td>
                    <td style="border:1px solid #ddd; padding:6px;">belongsTo</td>
                </tr>
                <tr>
                    <td style="border:1px solid #ddd; padding:6px;">User</td>
                    <td style="border:1px solid #ddd; padding:6px;">activities()</td>
                    <td style="border:1px solid #ddd; padding:6px;">AdminActivity</td>
                    <td style="border:1px solid #ddd; padding:6px;">belongsToMany</td>
                </tr>
                <tr>
                    <td style="border:1px solid #ddd; padding:6px;">Achievement</td>
                    <td style="border:1px solid #ddd; padding:6px;">activity()</td>
                    <td style="border:1px solid #ddd; padding:6px;">AdminActivity</td>
                    <td style="border:1px solid #ddd; padding:6px;">belongsTo</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Models Section -->
    <div class="section page-break">
        <h2>Database Models</h2>
        @if($models->count() > 0)
            @foreach($models as $model)
                <div class="model-card">
                    <div class="model-header">
                        <h3>{{ class_basename($model['name']) }}</h3>
                        <div class="model-meta">
                            Table: {{ $model['table_name'] ?? 'N/A' }} | File: {{ $model['file_path'] }}
                        </div>
                    </div>
                    <div class="model-content">
                        <div class="model-section">
                            <h4>📋 Fillable Fields</h4>
                            @if(count($model['fillable']) > 0)
                                @foreach($model['fillable'] as $field)
                                    <span class="field-tag">{{ $field }}</span>
                                @endforeach
                            @else
                                <p class="no-data">No fillable fields defined</p>
                            @endif
                        </div>
                        
                        <div class="model-section">
                            <h4>🔗 Relationships</h4>
                            @if(count($model['relationships']) > 0)
                                @foreach($model['relationships'] as $relationship)
                                    <span class="relationship-tag">{{ $relationship }}</span>
                                @endforeach
                            @else
                                <p class="no-data">No relationships defined</p>
                            @endif
                        </div>
                        
                        <div class="model-section">
                            <h4>📁 Associated Files</h4>
                            <p>Factory: {{ $model['has_factory'] ? 'Yes' : 'No' }} | Migration: {{ $model['has_migration'] ? 'Yes' : 'No' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="no-data">
                <p>No models found.</p>
            </div>
        @endif
    </div>

    <!-- Database Section -->
    <div class="section page-break">
        <h2>Database Schema</h2>
        @if(isset($databaseInfo['error']))
            <div class="no-data">
                <p>Database Error: {{ $databaseInfo['error'] }}</p>
            </div>
        @elseif(isset($databaseInfo['tables']) && count($databaseInfo['tables']) > 0)
            <div class="database-summary">
                <p><strong>Total Tables:</strong> {{ $databaseInfo['total_tables'] }}</p>
            </div>
            
            @foreach($databaseInfo['tables'] as $table)
                <div class="table-card">
                    <div class="table-header">
                        <h3>{{ $table['name'] }}</h3>
                        <div class="table-meta">
                            {{ $table['row_count'] }} rows | {{ count($table['columns']) }} columns
                        </div>
                    </div>
                    <div class="table-content">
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
            @endforeach
        @else
            <div class="no-data">
                <p>No database tables found.</p>
            </div>
        @endif
    </div>

    <!-- Testing & Quality Assurance Section -->
    <div class="section page-break">
        <h2>Testing & Quality Assurance</h2>
        
        <div class="architecture-section">
            <h3>🧪 Testing Strategy</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Unit Tests:</strong> Test individual methods and classes in isolation</li>
                <li><strong>Feature Tests:</strong> Test complete user workflows and API endpoints</li>
                <li><strong>Integration Tests:</strong> Test database interactions and model relationships</li>
                <li><strong>Browser Tests:</strong> Test user interface interactions using Laravel Dusk</li>
            </ul>
        </div>

        <div class="architecture-section">
            <h3>📋 Test Coverage Areas</h3>
            <table class="endpoint-table">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th>Test Type</th>
                        <th>Coverage Focus</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Authentication</td>
                        <td>Feature Tests</td>
                        <td>Login/logout, registration, role validation</td>
                    </tr>
                    <tr>
                        <td>Activity Management</td>
                        <td>Feature Tests</td>
                        <td>CRUD operations, capacity management</td>
                    </tr>
                    <tr>
                        <td>API Endpoints</td>
                        <td>Feature Tests</td>
                        <td>Request/response validation, error handling</td>
                    </tr>
                    <tr>
                        <td>Models</td>
                        <td>Unit Tests</td>
                        <td>Relationships, scopes, accessors/mutators</td>
                    </tr>
                    <tr>
                        <td>Middleware</td>
                        <td>Unit Tests</td>
                        <td>Role-based access control</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="architecture-section">
            <h3>🔍 Code Quality Standards</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>PSR-12 Coding Standards:</strong> Follow PHP-FIG coding standards</li>
                <li><strong>Laravel Best Practices:</strong> Follow Laravel conventions and patterns</li>
                <li><strong>Documentation:</strong> Maintain comprehensive inline documentation</li>
                <li><strong>Error Handling:</strong> Implement proper exception handling and logging</li>
                <li><strong>Security:</strong> Regular security audits and vulnerability assessments</li>
            </ul>
        </div>

        <div class="architecture-section">
            <h3>🚀 Performance Monitoring</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Database Performance:</strong> Monitor query execution times and optimization</li>
                <li><strong>API Response Times:</strong> Track endpoint performance and bottlenecks</li>
                <li><strong>Memory Usage:</strong> Monitor application memory consumption</li>
                <li><strong>Error Rates:</strong> Track application errors and exceptions</li>
                <li><strong>User Experience:</strong> Monitor page load times and user interactions</li>
            </ul>
        </div>

        <div class="architecture-section">
            <h3>📊 Continuous Integration</h3>
            <div class="code-example">
# Example CI/CD Pipeline Steps
1. Code Quality Check (PHPStan, PHP CS Fixer)
2. Unit Tests Execution (PHPUnit)
3. Feature Tests Execution
4. Security Scan (Dependabot, Snyk)
5. Performance Tests
6. Documentation Generation
7. Deployment to Staging
8. User Acceptance Testing
9. Production Deployment
            </div>
        </div>
    </div>

    <!-- Maintenance & Support Section -->
    <div class="section page-break">
        <h2>Maintenance & Support</h2>
        
        <div class="architecture-section">
            <h3>🔧 Regular Maintenance Tasks</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Daily:</strong> Monitor application logs and error reports</li>
                <li><strong>Weekly:</strong> Review performance metrics and user feedback</li>
                <li><strong>Monthly:</strong> Update dependencies and security patches</li>
                <li><strong>Quarterly:</strong> Comprehensive security audit and performance review</li>
                <li><strong>Annually:</strong> Major version updates and architecture review</li>
            </ul>
        </div>

        <div class="architecture-section">
            <h3>📞 Support Channels</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Technical Support:</strong> Email support for technical issues</li>
                <li><strong>Bug Reports:</strong> GitHub issues for bug tracking</li>
                <li><strong>Feature Requests:</strong> GitHub discussions for new features</li>
                <li><strong>Documentation:</strong> Self-service documentation and guides</li>
                <li><strong>Community:</strong> Developer community forums</li>
            </ul>
        </div>

        <div class="architecture-section">
            <h3>📈 System Evolution</h3>
            <ul style="margin-left: 20px; font-size: 11px;">
                <li><strong>Feature Roadmap:</strong> Planned features and improvements</li>
                <li><strong>Technology Updates:</strong> Framework and dependency updates</li>
                <li><strong>Scalability Planning:</strong> Infrastructure and performance improvements</li>
                <li><strong>Security Enhancements:</strong> Ongoing security improvements</li>
                <li><strong>User Experience:</strong> UI/UX improvements based on feedback</li>
            </ul>
        </div>
    </div>
</body>
</html> 
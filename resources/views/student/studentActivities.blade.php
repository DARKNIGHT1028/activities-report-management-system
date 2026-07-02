@extends('layouts.studentApp')

@section('content')
<div class="container">
    <div class="student-activities-container">
        <div class="activities-header-flex">
            <h1>Your Activities</h1>
            <button class="achieved-btn" id="toggleAchieveMode"><span class="achieved-icon-box"><span class="achieved-icon">&#x2714;</span></span> Achieved</button>
        </div>
        
        <!-- Achievement History Section -->
        <div class="achievement-history" id="achievementHistory" style="display: none;">
            <div class="history-header">
                <h2>🏆 Achievement History</h2>
                <button class="toggle-history-btn" id="toggleHistory">Show/Hide History</button>
            </div>
            <div class="history-content" id="historyContent">
                <table class="history-table" id="historyTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Admin Name</th>
                            <th>Activity Name</th>
                            <th>Date</th>
                            <th>Final Participants</th>
                            <th>Description</th>
                            <th>Achieved Date</th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody">
                        <!-- Achieved activities will be moved here -->
                    </tbody>
                </table>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Search and Filter Section -->
        <div class="search-filter-container">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search activities by name, admin, or description..." class="search-input">
                <button type="button" id="searchBtn" class="search-btn">
                    <span class="search-icon">🔍</span>
                    Search
                </button>
                <button type="button" id="clearSearch" class="clear-search-btn">Clear</button>
            </div>
            <div class="filter-options">
                <select id="statusFilter" class="filter-select">
                    <option value="">All Status</option>
                    <option value="upcoming">Upcoming</option>
                    <option value="completed">Completed</option>
                </select>
                <select id="responseFilter" class="filter-select">
                    <option value="">All Responses</option>
                    <option value="accept">Accepted</option>
                    <option value="reject">Rejected</option>
                    <option value="none">No Response</option>
                </select>
                <select id="availabilityFilter" class="filter-select">
                    <option value="">All Availability</option>
                    <option value="available">Available</option>
                    <option value="full">Full</option>
                </select>
                <button type="button" id="clearFilters" class="clear-filters-btn">Clear Filters</button>
                <button type="button" id="clearSort" class="clear-sort-btn">Clear Sort</button>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="activities-table" id="activitiesTable">
            <thead>
                <tr>
                    <th class="sortable" data-sort="id">
                        ID <span class="sort-icon">↕</span>
                    </th>
                    <th class="sortable" data-sort="admin">
                        Admin Name <span class="sort-icon">↕</span>
                    </th>
                    <th class="sortable" data-sort="activity">
                        Activity Name <span class="sort-icon">↕</span>
                    </th>
                    <th class="sortable" data-sort="date">
                        Date <span class="sort-icon">↕</span>
                    </th>
                    <th class="sortable" data-sort="participants">
                        Current/Max Participants <span class="sort-icon">↕</span>
                    </th>
                    <th>Description</th>
                    <th class="sortable" data-sort="created">
                        Created At <span class="sort-icon">↕</span>
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activities as $activity)
                @php 
                    $isFull = $activity->current_participants >= $activity->number_of_participants;
                    $status = $responses[$activity->id] ?? null;
                @endphp
                <tr class="{{ $isFull ? 'activity-full' : '' }} activity-row" data-activity-id="{{ $activity->id }}" data-status="{{ $activity->status }}">
                    <td>{{ $activity->id }}</td>
                    <td>{{ $activity->admin_name }}</td>
                    <td>{{ $activity->activity_name }}</td>
                    <td>{{ $activity->activity_date->format('M d, Y') }}</td>
                    <td class="{{ $isFull ? 'full-participants' : '' }}">{{ $activity->current_participants }}/{{ $activity->number_of_participants }}</td>
                    <td>
                        <button type="button" class="activity-btn view-description" 
                                data-id="{{ $activity->id }}"
                                data-admin-name="{{ $activity->admin_name }}"
                                data-activity-name="{{ $activity->activity_name }}"
                                data-activity-date="{{ $activity->activity_date->format('F d, Y') }}"
                                data-participants="{{ $activity->number_of_participants }}"
                                data-description="{{ $activity->description }}"
                                data-created="{{ $activity->created_at->format('F d, Y \a\t g:i A') }}"
                                data-updated="{{ $activity->updated_at->format('F d, Y \a\t g:i A') }}">
                            View Full
                        </button>
                    </td>
                    <td>{{ $activity->created_at->format('M d, Y H:i') }}</td>
                    <td class="actions-cell">
                        @if($activity->status === 'completed')
                            <span class="badge badge-completed">Completed</span>
                        @else
                            @if($status)
                                <span class="badge badge-{{ $status == 'accept' ? 'success' : 'danger' }}">{{ ucfirst($status) }}</span>
                            @else
                                <form method="POST" action="{{ route('student.activities.respond', $activity->id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" name="status" value="accept" class="activity-btn accept {{ $isFull ? 'disabled' : '' }}" {{ $isFull ? 'disabled' : '' }}>Accept</button>
                                    <button type="submit" name="status" value="reject" class="activity-btn reject">Reject</button>
                                </form>
                            @endif
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>

<!-- Modal for Full Description -->
<div id="descriptionModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalActivityTitle"></h2>
            <span class="close" id="closeDescriptionModal">&times;</span>
        </div>
        <div class="modal-body">
            <div class="description-container">
                <div id="modalDescriptionText" class="description-text"></div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="closeModalBtn">Close</button>
        </div>
    </div>
</div>

@push('styles')
<style>
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    align-items: center;
    justify-content: center;
}

.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 0;
    border-radius: 8px;
    width: 90%;
    max-width: 600px;
    max-height: 80vh;
    overflow-y: auto;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    background-color: #f8fafc;
    border-radius: 8px 8px 0 0;
}

.modal-header h2 {
    margin: 0;
    color: #1e293b;
    font-size: 1.5rem;
    font-weight: 600;
}

.close {
    color: #64748b;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    line-height: 1;
}

.close:hover,
.close:focus {
    color: #1e293b;
}

.modal-body {
    padding: 24px;
}

.description-container {
    max-height: 400px;
    overflow-y: auto;
}

.description-text {
    background-color: #f9fafb;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #3b82f6;
    white-space: pre-line;
    line-height: 1.8;
    font-size: 16px;
    color: #1f2937;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    background-color: #f8fafc;
    border-radius: 0 0 8px 8px;
}

.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-secondary {
    background-color: #6b7280;
    color: white;
}

.btn-secondary:hover {
    background-color: #4b5563;
}

/* Search and Filter Styles */
.search-filter-container {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.search-box {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.search-input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.2s ease;
}

.search-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-btn {
    padding: 12px 16px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s ease;
    display: flex;
    align-items: center;
    gap: 6px;
}

.search-btn:hover {
    background: #2563eb;
}

.search-btn:disabled {
    background: #6b7280;
    cursor: not-allowed;
    opacity: 0.7;
}

.search-btn:disabled:hover {
    background: #6b7280;
}

.search-icon {
    font-size: 16px;
}

.clear-search-btn {
    padding: 12px 16px;
    background: #6b7280;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.clear-search-btn:hover {
    background: #4b5563;
}

.filter-options {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: center;
}

.filter-select {
    padding: 10px 12px;
    border: 2px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    background: white;
    cursor: pointer;
    transition: border-color 0.2s ease;
    min-width: 140px;
}

.filter-select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.clear-filters-btn {
    padding: 10px 16px;
    background: #ef4444;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.clear-filters-btn:hover {
    background: #dc2626;
}

.clear-sort-btn {
    padding: 10px 16px;
    background: #8b5cf6;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.clear-sort-btn:hover {
    background: #7c3aed;
}

/* Sorting Styles */
.sortable {
    cursor: pointer;
    user-select: none;
    position: relative;
    transition: background-color 0.2s ease;
}

.sortable:hover {
    background-color: #f1f5f9;
}

.sort-icon {
    font-size: 12px;
    margin-left: 4px;
    opacity: 0.6;
    transition: opacity 0.2s ease;
}

.sortable:hover .sort-icon {
    opacity: 1;
}

.sortable.sort-asc .sort-icon::after {
    content: " ↑";
    color: #3b82f6;
    font-weight: bold;
}

.sortable.sort-desc .sort-icon::after {
    content: " ↓";
    color: #3b82f6;
    font-weight: bold;
}

.sortable.sort-asc,
.sortable.sort-desc {
    background-color: #eff6ff;
    color: #1e40af;
}

/* Responsive design for refined table */
@media (min-width: 1600px) {
    .student-activities-container {
        max-width: 1600px !important;
    }
    
    .activities-table th:nth-child(2), /* Admin Name */
    .activities-table td:nth-child(2) {
        width: 180px;
    }
    
    .activities-table th:nth-child(3), /* Activity Name */
    .activities-table td:nth-child(3) {
        width: 300px;
    }
    
    .activities-table th:nth-child(5), /* Participants */
    .activities-table td:nth-child(5) {
        width: 160px;
    }
    
    .activities-table th:nth-child(7), /* Created At */
    .activities-table td:nth-child(7) {
        width: 160px;
    }
    
    .activities-table th:nth-child(8), /* Actions */
    .activities-table td:nth-child(8) {
        width: 160px;
    }
}
@media (max-width: 1200px) {
    .student-activities-container {
        max-width: 95% !important;
        padding: 1.5rem 1rem;
    }
    
    .activities-table th:nth-child(2), /* Admin Name */
    .activities-table td:nth-child(2) {
        width: 140px;
    }
    
    .activities-table th:nth-child(3), /* Activity Name */
    .activities-table td:nth-child(3) {
        width: 200px;
    }
    
    .activities-table th:nth-child(5), /* Participants */
    .activities-table td:nth-child(5) {
        width: 130px;
    }
}

@media (max-width: 1024px) {
    .activities-table {
        font-size: 12px;
    }
    
    .activities-table thead th,
    .activities-table tbody td {
        padding: 8px 6px;
    }
    
    .activities-table th:nth-child(2), /* Admin Name */
    .activities-table td:nth-child(2) {
        width: 120px;
    }
    
    .activities-table th:nth-child(3), /* Activity Name */
    .activities-table td:nth-child(3) {
        width: 160px;
    }
    
    .activities-table th:nth-child(5), /* Participants */
    .activities-table td:nth-child(5) {
        width: 120px;
    }
    
    .activities-table th:nth-child(7), /* Created At */
    .activities-table td:nth-child(7) {
        width: 120px;
    }
}

@media (max-width: 768px) {
    .student-activities-container {
        padding: 1rem 0.5rem;
    }
    
    .activities-table {
        font-size: 11px;
    }
    
    .activities-table thead th,
    .activities-table tbody td {
        padding: 6px 4px;
    }
    
    .activities-table th:nth-child(1), /* ID */
    .activities-table td:nth-child(1) {
        width: 50px;
    }
    
    .activities-table th:nth-child(2), /* Admin Name */
    .activities-table td:nth-child(2) {
        width: 90px;
    }
    
    .activities-table th:nth-child(3), /* Activity Name */
    .activities-table td:nth-child(3) {
        width: 120px;
    }
    
    .activities-table th:nth-child(4), /* Date */
    .activities-table td:nth-child(4) {
        width: 90px;
    }
    
    .activities-table th:nth-child(5), /* Participants */
    .activities-table td:nth-child(5) {
        width: 100px;
    }
    
    .activities-table th:nth-child(6), /* Description */
    .activities-table td:nth-child(6) {
        width: 80px;
    }
    
    .activities-table th:nth-child(7), /* Created At */
    .activities-table td:nth-child(7) {
        width: 90px;
    }
    
    .activities-table th:nth-child(8), /* Actions */
    .activities-table td:nth-child(8) {
        width: 100px;
    }
}

/* Responsive design for search and filter */
@media (max-width: 768px) {
    .search-filter-container {
        padding: 15px;
    }
    
    .search-box {
        flex-direction: column;
        gap: 8px;
    }
    
    .search-box .search-btn,
    .search-box .clear-search-btn {
        width: 100%;
        justify-content: center;
    }
    
    .filter-options {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-select {
        min-width: auto;
    }
}

/* Container Width Override */
.student-activities-container {
    max-width: 1400px !important;
    width: 95% !important;
}

/* Table Wrapper */
.table-wrapper {
    overflow-x: auto;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

/* Table Refinements */
.activities-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.activities-table thead th {
    background: #f8fafc;
    color: #374151;
    font-weight: 600;
    padding: 12px 8px;
    text-align: left;
    border-bottom: 2px solid #e5e7eb;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.activities-table tbody td {
    padding: 10px 8px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
    line-height: 1.4;
}

.activities-table tbody tr:hover {
    background-color: #f9fafb;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    transition: all 0.2s ease;
}

.activities-table tbody tr:last-child td {
    border-bottom: none;
}

/* Column Widths */
.activities-table th:nth-child(1), /* ID */
.activities-table td:nth-child(1) {
    width: 80px;
    text-align: center;
}

.activities-table th:nth-child(2), /* Admin Name */
.activities-table td:nth-child(2) {
    width: 160px;
}

.activities-table th:nth-child(3), /* Activity Name */
.activities-table td:nth-child(3) {
    width: 250px;
}

.activities-table th:nth-child(4), /* Date */
.activities-table td:nth-child(4) {
    width: 120px;
    text-align: center;
}

.activities-table th:nth-child(5), /* Participants */
.activities-table td:nth-child(5) {
    width: 150px;
    text-align: center;
}

.activities-table th:nth-child(6), /* Description */
.activities-table td:nth-child(6) {
    width: 120px;
    text-align: center;
}

.activities-table th:nth-child(7), /* Created At */
.activities-table td:nth-child(7) {
    width: 140px;
    text-align: center;
}

.activities-table th:nth-child(8), /* Actions */
.activities-table td:nth-child(8) {
    width: 140px;
    text-align: center;
}

/* Text truncation for long content */
.activities-table td {
    max-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.activities-table td:nth-child(2), /* Admin Name */
.activities-table td:nth-child(3) { /* Activity Name */
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Compact button styles for refined table */
.activities-table .activity-btn {
    padding: 4px 8px !important;
    font-size: 11px !important;
    border-radius: 4px !important;
    margin: 1px !important;
    min-width: 50px !important;
    font-weight: 500 !important;
}

.activities-table .badge {
    padding: 3px 8px !important;
    font-size: 10px !important;
    border-radius: 12px !important;
    font-weight: 500 !important;
}

.activities-table .view-description {
    padding: 3px 6px !important;
    font-size: 10px !important;
    min-width: 60px !important;
}

/* Alert styles */
.alert {
    padding: 12px 16px;
    margin-bottom: 16px;
    border-radius: 6px;
    font-weight: 500;
}

.alert-success {
    background-color: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

/* Activity status styles */
.activity-full {
    background-color: #fef2f2;
    opacity: 0.8;
}

.full-participants {
    color: #dc2626;
    font-weight: bold;
}

.activity-btn.disabled {
    background: #9ca3af !important;
    color: #6b7280 !important;
    cursor: not-allowed !important;
    opacity: 0.6;
}

.activity-btn.disabled:hover {
    background: #9ca3af !important;
    transform: none !important;
}

.badge-completed {
    background: #d1fae5;
    color: #059669;
    padding: 0.35em 1em;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.95em;
    letter-spacing: 0.04em;
    display: inline-block;
}



.activities-header-flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
}
.achieved-btn {
    background: #10b981;
    color: #fff;
    border: none;
    border-radius: 999px;
    padding: 0.5rem 1.5rem;
    font-weight: 600;
    font-size: 1rem;
    box-shadow: 0 2px 8px rgba(16,185,129,0.08);
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.achieved-btn:hover {
    background: #059669;
    color: #fff;
}
.achieved-icon-box {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2em;
    height: 2em;
    background: #059669;
    border-radius: 0.5em;
    margin-right: 0.5em;
}
.achieved-icon {
    color: #fff;
    font-size: 1.2em;
    display: inline-block;
    margin: 0;
}
@media (max-width: 600px) {
    .activities-header-flex {
        flex-direction: column;
        align-items: stretch;
        gap: 0.7rem;
    }
    .achieved-btn {
        width: 100%;
        text-align: center;
        justify-content: center;
    }
}
.achieve-checkbox {
    width: 1.2em;
    height: 1.2em;
    accent-color: #10b981;
    cursor: pointer;
    vertical-align: middle;
}
.achieve-checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.3em;
    font-weight: 500;
    color: #059669;
    cursor: pointer;
    transition: all 0.2s ease;
}

.achieve-checkbox-label:hover {
    color: #047857;
    transform: scale(1.02);
}

.achieve-checkbox:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

/* Achievement mode active state */
.achieved-btn.active {
    background: #059669;
    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
}

/* Animation for row removal */
.activity-row.removing {
    opacity: 0;
    transform: translateX(-100%);
    transition: opacity 0.4s ease, transform 0.4s ease;
}

/* Achievement History Styles */
.achievement-history {
    background: #f0fdf4;
    border: 2px solid #bbf7d0;
    border-radius: 12px;
    margin: 20px 0;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(34, 197, 94, 0.1);
}

.history-header {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.history-header h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
}

.toggle-history-btn {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.toggle-history-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-1px);
}

.history-content {
    padding: 20px;
    max-height: 400px;
    overflow-y: auto;
}

.history-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.history-table th {
    background: #f8fafc;
    padding: 12px 16px;
    text-align: left;
    font-weight: 600;
    color: #374151;
    border-bottom: 2px solid #e5e7eb;
    font-size: 14px;
}

.history-table td {
    padding: 12px 16px;
    border-bottom: 1px solid #f3f4f6;
    font-size: 14px;
    color: #374151;
}

.history-table tbody tr {
    transition: background-color 0.2s ease;
}

.history-table tbody tr:hover {
    background-color: #f9fafb;
}

.history-table tbody tr:last-child td {
    border-bottom: none;
}

/* Empty history state */
.history-empty {
    text-align: center;
    padding: 40px 20px;
    color: #6b7280;
    font-style: italic;
}

.history-empty .empty-icon {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.5;
}

.history-empty .empty-text {
    font-size: 16px;
    margin-bottom: 8px;
}

.history-empty .empty-subtext {
    font-size: 14px;
    opacity: 0.7;
}

/* Animation for history rows */
@keyframes slideInFromRight {
    0% {
        opacity: 0;
        transform: translateX(100%);
    }
    100% {
        opacity: 1;
        transform: translateX(0);
    }
}

.history-row {
    animation: slideInFromRight 0.5s ease;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const descriptionModal = document.getElementById('descriptionModal');
    const closeDescriptionModal = document.getElementById('closeDescriptionModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalDescriptionText = document.getElementById('modalDescriptionText');
    const modalActivityTitle = document.getElementById('modalActivityTitle');
    let achieveMode = false;
    const achieveBtn = document.getElementById('toggleAchieveMode');
    const table = document.getElementById('activitiesTable');
    const achievementHistory = document.getElementById('achievementHistory');
    const historyTableBody = document.getElementById('historyTableBody');
    const toggleHistoryBtn = document.getElementById('toggleHistory');
    const historyContent = document.getElementById('historyContent');

    // Search and Filter Elements
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    const clearSearchBtn = document.getElementById('clearSearch');
    const statusFilter = document.getElementById('statusFilter');
    const responseFilter = document.getElementById('responseFilter');
    const availabilityFilter = document.getElementById('availabilityFilter');
    const clearFiltersBtn = document.getElementById('clearFilters');
    const clearSortBtn = document.getElementById('clearSort');

    // Sorting variables
    let currentSort = { column: null, direction: 'asc' };
    const sortableHeaders = document.querySelectorAll('.sortable');

    function openModal(button) {
        console.log('Opening modal with button:', button);
        // Get activity data from button attributes
        const activityName = button.getAttribute('data-activity-name');
        const description = button.getAttribute('data-description');
        
        console.log('Activity name:', activityName);
        console.log('Description:', description);
        
        // Populate modal with activity details
        modalActivityTitle.textContent = activityName;
        modalDescriptionText.textContent = description;
        
        // Show modal
        console.log('Setting modal display to flex');
        descriptionModal.style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
        console.log('Modal display style:', descriptionModal.style.display);
    }

    function closeModal() {
        descriptionModal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restore scrolling
    }

    // Event listeners for opening modal
    document.body.addEventListener('click', function(e) {
        if (e.target.classList.contains('view-description')) {
            e.preventDefault();
            console.log('View description button clicked');
            openModal(e.target);
        }
    });

    // Event listeners for closing modal
    closeDescriptionModal.addEventListener('click', closeModal);
    closeModalBtn.addEventListener('click', closeModal);
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === descriptionModal) {
            closeModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && descriptionModal.style.display === 'flex') {
            closeModal();
        }
    });

    // Search and Filter Functions
    function filterActivities() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        const responseValue = responseFilter.value;
        const availabilityValue = availabilityFilter.value;

        const rows = table.querySelectorAll('tbody tr.activity-row');
        
        rows.forEach(row => {
            let showRow = true;
            
            // Search filter
            if (searchTerm) {
                const activityName = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                const adminName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const description = row.querySelector('.view-description').getAttribute('data-description').toLowerCase();
                
                if (!activityName.includes(searchTerm) && 
                    !adminName.includes(searchTerm) && 
                    !description.includes(searchTerm)) {
                    showRow = false;
                }
            }
            
            // Status filter
            if (statusValue && showRow) {
                const status = row.getAttribute('data-status');
                if (status !== statusValue) {
                    showRow = false;
                }
            }
            
            // Response filter
            if (responseValue && showRow) {
                const actionsCell = row.querySelector('.actions-cell');
                const hasResponse = actionsCell.querySelector('.badge-success, .badge-danger');
                
                if (responseValue === 'none' && hasResponse) {
                    showRow = false;
                } else if (responseValue === 'accept' && (!hasResponse || !actionsCell.querySelector('.badge-success'))) {
                    showRow = false;
                } else if (responseValue === 'reject' && (!hasResponse || !actionsCell.querySelector('.badge-danger'))) {
                    showRow = false;
                }
            }
            
            // Availability filter
            if (availabilityValue && showRow) {
                const participantsCell = row.querySelector('td:nth-child(5)');
                const isFull = participantsCell.classList.contains('full-participants');
                
                if (availabilityValue === 'available' && isFull) {
                    showRow = false;
                } else if (availabilityValue === 'full' && !isFull) {
                    showRow = false;
                }
            }
            
            // Show/hide row
            row.style.display = showRow ? '' : 'none';
        });
        
        // Update table styling for empty results
        const visibleRows = table.querySelectorAll('tbody tr.activity-row:not([style*="display: none"])');
        if (visibleRows.length === 0) {
            showNoResultsMessage();
        } else {
            hideNoResultsMessage();
        }
        // Hide the table if there are no visible activity rows
        const tableWrapper = document.querySelector('.table-wrapper');
        if (tableWrapper) {
            tableWrapper.style.display = visibleRows.length === 0 ? 'none' : '';
        }
        
        // Re-apply current sort if any
        if (currentSort.column) {
            sortTable(currentSort.column);
        }
    }

    function showNoResultsMessage() {
        let noResultsRow = table.querySelector('.no-results-row');
        if (!noResultsRow) {
            noResultsRow = document.createElement('tr');
            noResultsRow.className = 'no-results-row';
            noResultsRow.innerHTML = `
                <td colspan="8" style="text-align: center; padding: 40px; color: #6b7280; font-style: italic;">
                    <div style="font-size: 16px; margin-bottom: 8px;">🔍 No activities found</div>
                    <div style="font-size: 14px;">Try adjusting your search terms or filters</div>
                </td>
            `;
            table.querySelector('tbody').appendChild(noResultsRow);
        }
        noResultsRow.style.display = '';
    }

    function hideNoResultsMessage() {
        const noResultsRow = table.querySelector('.no-results-row');
        if (noResultsRow) {
            noResultsRow.style.display = 'none';
        }
    }

    function clearSearch() {
        searchInput.value = '';
        filterActivities();
    }

    function clearAllFilters() {
        searchInput.value = '';
        statusFilter.value = '';
        responseFilter.value = '';
        availabilityFilter.value = '';
        filterActivities();
    }

    // Sorting Functions
    function sortTable(column) {
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr.activity-row'));
        
        // Determine sort direction
        if (currentSort.column === column) {
            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort.column = column;
            currentSort.direction = 'asc';
        }
        
        // Update sort indicators
        updateSortIndicators(column, currentSort.direction);
        
        // Sort rows
        rows.sort((a, b) => {
            let aValue, bValue;
            
            switch(column) {
                case 'id':
                    aValue = parseInt(a.querySelector('td:nth-child(1)').textContent);
                    bValue = parseInt(b.querySelector('td:nth-child(1)').textContent);
                    break;
                case 'admin':
                    aValue = a.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    bValue = b.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    break;
                case 'activity':
                    aValue = a.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    bValue = b.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    break;
                case 'date':
                    aValue = new Date(a.querySelector('td:nth-child(4)').textContent);
                    bValue = new Date(b.querySelector('td:nth-child(4)').textContent);
                    break;
                case 'participants':
                    const aText = a.querySelector('td:nth-child(5)').textContent;
                    const bText = b.querySelector('td:nth-child(5)').textContent;
                    aValue = parseInt(aText.split('/')[0]);
                    bValue = parseInt(bText.split('/')[0]);
                    break;
                case 'created':
                    aValue = new Date(a.querySelector('td:nth-child(7)').textContent);
                    bValue = new Date(b.querySelector('td:nth-child(7)').textContent);
                    break;
                default:
                    return 0;
            }
            
            if (currentSort.direction === 'asc') {
                return aValue > bValue ? 1 : -1;
            } else {
                return aValue < bValue ? 1 : -1;
            }
        });
        
        // Re-append sorted rows
        rows.forEach(row => tbody.appendChild(row));
    }

    function updateSortIndicators(activeColumn, direction) {
        // Remove all sort indicators
        sortableHeaders.forEach(header => {
            header.classList.remove('sort-asc', 'sort-desc');
        });
        
        // Add indicator to active column
        const activeHeader = document.querySelector(`[data-sort="${activeColumn}"]`);
        if (activeHeader) {
            activeHeader.classList.add(direction === 'asc' ? 'sort-asc' : 'sort-desc');
        }
    }

    function clearSort() {
        currentSort = { column: null, direction: 'asc' };
        updateSortIndicators(null, null);
    }

    // Search Helper Functions
    function showSearchingIndicator() {
        const searchBtn = document.getElementById('searchBtn');
        const originalText = searchBtn.innerHTML;
        
        if (!searchBtn.getAttribute('data-original-text')) {
            searchBtn.setAttribute('data-original-text', originalText);
        }
        
        searchBtn.innerHTML = '<span class="search-icon">⏳</span> Searching...';
        searchBtn.disabled = true;
        searchBtn.style.opacity = '0.7';
    }

    function hideSearchingIndicator() {
        const searchBtn = document.getElementById('searchBtn');
        const originalText = searchBtn.getAttribute('data-original-text') || '<span class="search-icon">🔍</span> Search';
        
        searchBtn.innerHTML = originalText;
        searchBtn.disabled = false;
        searchBtn.style.opacity = '1';
    }

    function showSearchCompleteMessage() {
        const searchTerm = searchInput.value.trim();
        const visibleRows = table.querySelectorAll('tbody tr.activity-row:not([style*="display: none"])');
        
        if (searchTerm) {
            if (visibleRows.length === 0) {
                showNotification(`No activities found for "${searchTerm}"`, 'info');
            } else if (visibleRows.length === 1) {
                showNotification(`Found 1 activity for "${searchTerm}"`, 'success');
            } else {
                showNotification(`Found ${visibleRows.length} activities for "${searchTerm}"`, 'success');
            }
        }
    }

    // Search and Filter Event Listeners
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Show searching indicator
        showSearchingIndicator();
        
        // Debounce search to avoid too many calls
        searchTimeout = setTimeout(() => {
            filterActivities();
            hideSearchingIndicator();
        }, 300);
    });
    
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            clearTimeout(searchTimeout);
            hideSearchingIndicator();
            
            // Confirm search if search term is long
            const searchTerm = searchInput.value.trim();
            if (searchTerm.length > 20) {
                if (confirm(`Are you sure you want to search for "${searchTerm}"?`)) {
                    filterActivities();
                    showSearchCompleteMessage();
                }
            } else {
                filterActivities();
                showSearchCompleteMessage();
            }
        }
    });
    
    searchBtn.addEventListener('click', function() {
        clearTimeout(searchTimeout);
        hideSearchingIndicator();
        
        const searchTerm = searchInput.value.trim();
        if (searchTerm.length > 20) {
            if (confirm(`Are you sure you want to search for "${searchTerm}"?`)) {
                filterActivities();
                showSearchCompleteMessage();
            }
        } else {
            filterActivities();
            showSearchCompleteMessage();
        }
    });
    
    clearSearchBtn.addEventListener('click', function() {
        if (searchInput.value.trim()) {
            if (confirm('Are you sure you want to clear the search?')) {
                clearSearch();
                showNotification('Search cleared', 'info');
            }
        } else {
            clearSearch();
        }
    });
    
    // Filter change confirmations
    statusFilter.addEventListener('change', function() {
        const status = this.value;
        if (status) {
            showNotification(`Filtering by status: ${status}`, 'info');
        }
        filterActivities();
    });
    
    responseFilter.addEventListener('change', function() {
        const response = this.value;
        if (response) {
            showNotification(`Filtering by response: ${response}`, 'info');
        }
        filterActivities();
    });
    
    availabilityFilter.addEventListener('change', function() {
        const availability = this.value;
        if (availability) {
            showNotification(`Filtering by availability: ${availability}`, 'info');
        }
        filterActivities();
    });
    
    clearFiltersBtn.addEventListener('click', function() {
        if (statusFilter.value || responseFilter.value || availabilityFilter.value) {
            if (confirm('Are you sure you want to clear all filters?')) {
                clearAllFilters();
                showNotification('All filters cleared', 'info');
            }
        } else {
            clearAllFilters();
        }
    });
    clearSortBtn.addEventListener('click', function() {
        if (currentSort.column) {
            if (confirm('Are you sure you want to clear the current sort order?')) {
                clearSort();
                showNotification('Sort order cleared', 'info');
            }
        } else {
            clearSort();
        }
    });

    // Sorting Event Listeners
    sortableHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const column = this.getAttribute('data-sort');
            sortTable(column);
        });
    });

    // Real-time activity updates
    let lastUpdateTime = new Date().getTime();
    let isUpdating = false;

    function checkForActivityUpdates() {
        if (isUpdating) return;
        
        isUpdating = true;
        
        fetch('/student/activities/check-updates?last_update=' + lastUpdateTime, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.hasUpdates) {
                console.log('Activity updates detected:', data.updatedActivities);
                showNotification('Activity information has been updated!', 'info');
                
                // Update specific activity rows if possible
                if (data.updatedActivities && data.updatedActivities.length > 0) {
                    data.updatedActivities.forEach(activity => {
                        updateActivityRow(activity);
                    });
                } else {
                    // Fallback to page reload if specific updates fail
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                }
            }
            // Update the last update time
            lastUpdateTime = data.timestamp || new Date().getTime();
        })
        .catch(error => {
            console.error('Error checking for updates:', error);
        })
        .finally(() => {
            isUpdating = false;
        });
    }

    // Check for updates every 10 seconds
    setInterval(checkForActivityUpdates, 10000);
    
    // Initialize empty history state
    showEmptyHistory();

    // Function to update specific activity row
    function updateActivityRow(activityData) {
        const row = document.querySelector(`tr[data-activity-id="${activityData.id}"]`);
        if (!row) {
            console.log('Activity row not found, will reload page');
            setTimeout(() => {
                window.location.reload();
            }, 1000);
            return;
        }

        // Update activity name
        const nameCell = row.querySelector('td:nth-child(3)');
        if (nameCell) nameCell.textContent = activityData.activity_name;

        // Update activity date
        const dateCell = row.querySelector('td:nth-child(4)');
        if (dateCell) dateCell.textContent = activityData.activity_date;

        // Update participants count
        const participantsCell = row.querySelector('td:nth-child(5)');
        if (participantsCell) {
            participantsCell.textContent = `${activityData.current_participants}/${activityData.number_of_participants}`;
            participantsCell.className = activityData.is_full ? 'full-participants' : '';
        }

        // Update description button
        const descButton = row.querySelector('.view-description');
        if (descButton) {
            descButton.setAttribute('data-description', activityData.description);
            descButton.setAttribute('data-activity-name', activityData.activity_name);
        }

        // Update row styling for full activities
        if (activityData.is_full) {
            row.classList.add('activity-full');
        } else {
            row.classList.remove('activity-full');
        }

        // Update status if activity is completed
        const actionsCell = row.querySelector('td:nth-child(8)');
        if (actionsCell && activityData.status === 'completed') {
            actionsCell.innerHTML = '<span class="badge badge-completed">Completed</span>';
        }

        // Add visual feedback
        row.style.transition = 'background-color 0.3s ease';
        row.style.backgroundColor = '#e0f2fe';
        setTimeout(() => {
            row.style.backgroundColor = '';
        }, 2000);

        // Re-apply filters after updating the row
        filterActivities();
        
        // Re-apply current sort if any
        if (currentSort.column) {
            sortTable(currentSort.column);
        }
    }

    // Notification function
    function showNotification(message, type) {
        let notif = document.createElement('div');
        notif.className = 'notification notification-' + type;
        notif.innerText = message;
        notif.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            border-radius: 6px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            background-color: ${type === 'info' ? '#3b82f6' : '#10b981'};
        `;
        document.body.appendChild(notif);
        setTimeout(() => {
            notif.style.transform = 'translateX(0)';
        }, 10);
        setTimeout(() => {
            notif.style.transform = 'translateX(100%)';
            setTimeout(() => notif.remove(), 300);
        }, 3000);
    }

    achieveBtn.addEventListener('click', function() {
        achieveMode = !achieveMode;
        console.log('Achieve mode:', achieveMode);
        
        // Update button appearance
        if (achieveMode) {
            achieveBtn.style.backgroundColor = '#059669';
            achieveBtn.innerHTML = '<span class="achieved-icon-box"><span class="achieved-icon">✓</span></span> Achievement Mode Active';
        } else {
            achieveBtn.style.backgroundColor = '#10b981';
            achieveBtn.innerHTML = '<span class="achieved-icon-box"><span class="achieved-icon">&#x2714;</span></span> Achieved';
        }
        
        document.querySelectorAll('.activity-row').forEach(function(row) {
            const actionsCell = row.querySelector('.actions-cell');
            // Look for completed badge with multiple possible selectors
            const completedBadge = actionsCell.querySelector('.badge-completed, .badge.badge-completed, span[class*="completed"]');
            // Also check if the text content contains "Completed"
            const hasCompletedText = actionsCell.textContent.trim() === 'Completed';
            // Check if this is a completed activity (has completed badge or "Completed" text)
            if (completedBadge || hasCompletedText) {
                if (achieveMode) {
                    // Add checkbox if not already present
                    if (!actionsCell.querySelector('.achieve-checkbox')) {
                        actionsCell.innerHTML = `<label class='achieve-checkbox-label'><input type='checkbox' class='achieve-checkbox'> Mark as Achieved</label>`;
                    }
                } else {
                    // Restore to just the Completed badge and remove any achieve checkbox
                    actionsCell.innerHTML = `<span class='badge badge-completed'>Completed</span>`;
                }
            }
        });
        
        // If no completed activities found, show a message
        const completedBadges = document.querySelectorAll('.badge-completed, .badge.badge-completed, span[class*="completed"]');
        if (completedBadges.length > 0 && achieveMode) {
            showNotification('Activities completed existed', 'success');
        }
        if (completedBadges.length === 0 && achieveMode) {
            // Custom red notification for no completed activities
            let notif = document.createElement('div');
            notif.className = 'notification notification-error';
            notif.innerText = 'No completed activities found. Only completed activities can be marked as achieved.';
            notif.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 12px 20px;
                border-radius: 6px;
                color: white;
                font-weight: 500;
                z-index: 10000;
                transform: translateX(100%);
                transition: transform 0.3s ease;
                background-color: #ef4444;
            `;
            document.body.appendChild(notif);
            setTimeout(() => {
                notif.style.transform = 'translateX(0)';
            }, 10);
            setTimeout(() => {
                notif.style.transform = 'translateX(100%)';
                setTimeout(() => notif.remove(), 300);
            }, 3000);
        }
    });

// History toggle functionality
toggleHistoryBtn.addEventListener('click', function() {
    const isVisible = historyContent.style.display !== 'none';
    if (isVisible) {
        historyContent.style.display = 'none';
        toggleHistoryBtn.textContent = 'Show History';
    } else {
        historyContent.style.display = 'block';
        toggleHistoryBtn.textContent = 'Hide History';
    }
});

// Function to move activity to history
function moveToHistory(row) {
    const activityId = row.querySelector('td:nth-child(1)').textContent;
    const adminName = row.querySelector('td:nth-child(2)').textContent;
    const activityName = row.querySelector('td:nth-child(3)').textContent;
    const activityDate = row.querySelector('td:nth-child(4)').textContent;
    const participants = row.querySelector('td:nth-child(5)').textContent;
    const description = row.querySelector('.view-description').getAttribute('data-description');
    const achievedDate = new Date().toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    // Create history row
    const historyRow = document.createElement('tr');
    historyRow.className = 'history-row';
    historyRow.innerHTML = `
        <td>${activityId}</td>
        <td>${adminName}</td>
        <td>${activityName}</td>
        <td>${activityDate}</td>
        <td>${participants}</td>
        <td>
            <button type="button" class="activity-btn view-description" 
                    data-description="${description}" 
                    data-activity-name="${activityName}">
                View Full
            </button>
        </td>
        <td>${achievedDate}</td>
    `;
    
    // Add to history table
    historyTableBody.appendChild(historyRow);
    
    // Show history section if hidden
    if (achievementHistory.style.display === 'none') {
        achievementHistory.style.display = 'block';
        historyContent.style.display = 'block';
        toggleHistoryBtn.textContent = 'Hide History';
    }
    
    // Remove empty state if exists
    const emptyState = historyTableBody.querySelector('.history-empty');
    if (emptyState) {
        emptyState.remove();
    }
    
    // Add visual feedback
    historyRow.style.animation = 'slideInFromRight 0.5s ease';
}

// Function to show empty history state
function showEmptyHistory() {
    if (historyTableBody.children.length === 0) {
        historyTableBody.innerHTML = `
            <tr class="history-empty">
                <td colspan="7">
                    <div class="empty-icon">🏆</div>
                    <div class="empty-text">No achievements yet</div>
                    <div class="empty-subtext">Complete activities and mark them as achieved to see them here</div>
                </td>
            </tr>
        `;
    }
}

    // Delegate checkbox click
    table.addEventListener('change', function(e) {
        if (e.target.classList.contains('achieve-checkbox')) {
            const row = e.target.closest('.activity-row');
            const activityId = row.getAttribute('data-activity-id');
            const activityName = row.querySelector('td:nth-child(3)').textContent;
            
            console.log('Checkbox clicked for activity:', activityId, activityName);
            
            if (e.target.checked) {
                // Show confirmation dialog
                if (confirm(`Are you sure you want to mark "${activityName}" as achieved?`)) {
                    // Remove the row immediately
                    row.remove();
                    // Optionally, show a loading notification
                    showNotification(`Marking "${activityName}" as achieved...`, 'info');

                    // Send AJAX POST to mark as achieved
                    fetch("{{ route('student.activities.achieve') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ activity_id: activityId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            moveToHistory(row);
                            showNotification(`"${activityName}" moved to achievement history!`, 'success');
                        } else {
                            showNotification(data.message || 'Already achieved.', 'error');
                        }
                    })
                    .catch((error) => {
                        showNotification('Failed to mark as achieved. Please try again.', 'error');
                    });
                } else {
                    // User cancelled, uncheck the checkbox
                    e.target.checked = false;
                }
            }
        }
    });
});
</script>
@endpush
@endsection




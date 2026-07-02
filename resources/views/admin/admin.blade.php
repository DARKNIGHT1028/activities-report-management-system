@extends('layouts.adminApp')

@section('content')
<div class="admin-dashboard">
    <div class="welcome-card">
        <h1>Welcome{{ Auth::guard('admin')->check() ? ', ' . Auth::guard('admin')->user()->name : ', Admin!' }}</h1>
        <p>Manage your activities and monitor participation.</p>
    </div>
    <div class="dashboard-flex">
        <!-- Upcoming Activities Table -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2>Upcoming Activities</h2>
                <a href="{{ route('admin.activities.index') }}" class="view-all-link">View All</a>
            </div>
            @if($upcomingActivities->count() > 0)
                <div class="table-box">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Activity Name</th>
                            <th>Activity Date</th>
                            <th>Participants</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingActivities as $activity)
                            @php $isFull = $activity->current_participants >= $activity->number_of_participants; @endphp
                            <tr class="{{ $isFull ? 'activity-full' : '' }}">
                                <td>{{ $activity->activity_name }}</td>
                                <td>{{ $activity->activity_date->format('M d, Y') }}</td>
                                <td class="{{ $isFull ? 'full-participants' : '' }}">
                                    {{ $activity->current_participants }}/{{ $activity->number_of_participants }}
                                </td>
                                <td>
                                    @if($isFull)
                                        <span class="status-badge status-full">Full</span>
                                    @else
                                        <span class="status-badge status-upcoming">Upcoming</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            @else
                <div class="no-data">
                    <p>No upcoming activities found.</p>
                </div>
            @endif
        </div>
        <!-- Completed Activities Table -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2>Recently Completed</h2>
                <a href="{{ route('admin.activities.index') }}" class="view-all-link">View All</a>
            </div>
            @if($completedActivities->count() > 0)
                <div class="table-box">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Activity Name</th>
                            <th>Activity Date</th>
                            <th>Final Participants</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($completedActivities as $activity)
                            <tr class="activity-completed">
                                <td>{{ $activity->activity_name }}</td>
                                <td>{{ $activity->activity_date->format('M d, Y') }}</td>
                                <td>{{ $activity->current_participants }}/{{ $activity->number_of_participants }}</td>
                                <td>
                                    <span class="status-badge status-completed">Completed</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            @else
                <div class="no-data">
                    <p>No completed activities found.</p>
                </div>
            @endif
        </div>
    </div>
    <!-- Quick Actions -->
    <div class="quick-actions">
        <h2>Quick Actions</h2>
        <div class="action-buttons">
            <a href="{{ route('admin.activities.index') }}" class="action-btn primary">
                <i class="fas fa-plus"></i>
                <span>Manage Activities</span>
            </a>
            <a href="{{ route('admin.profile') }}" class="action-btn secondary">
                <i class="fas fa-user"></i>
                <span>View Profile</span>
            </a>
        </div>
    </div>
</div>



@push('styles')
<style>
.admin-dashboard {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
    background: #f7fafd;
}

.welcome-card {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    padding: 2rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    text-align: center;
}

.welcome-card h1 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.welcome-card p {
    font-size: 1.1rem;
    opacity: 0.9;
}

/* Dashboard Cards */
.dashboard-flex {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 2.5rem;
    margin-bottom: 2rem;
    width: 100%;
}

.dashboard-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(44, 62, 80, 0.07);
    padding: 1.5rem 1.5rem 1rem 1.5rem;
    border: none;
    max-width: 420px;
    min-width: 340px;
    width: 100%;
    min-height: 320px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e5eaf2;
}

.card-header h2 {
    color: #222b45;
    font-size: 1.35rem;
    font-weight: 700;
    margin: 0;
}

.view-all-link {
    color: #6366f1;
    text-decoration: none;
    font-size: 1rem;
    font-weight: 600;
    transition: color 0.2s;
}

.view-all-link:hover {
    color: #3730a3;
    text-decoration: underline;
}

.table-box {
    width: 100%;
    overflow-x: auto;
    border-radius: 12px;
    background: #fff;
    box-shadow: none;
    margin-top: 0.5rem;
}

.dashboard-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #fff;
    border-radius: 0;
    overflow: hidden;
    box-shadow: none;
    margin: 0;
}

.dashboard-table thead th {
    background: #f1f5f9;
    color: #222b45;
    font-weight: 700;
    font-size: 1rem;
    padding: 0.75rem 0.75rem;
    border-bottom: 1px solid #e5eaf2;
    letter-spacing: 0.03em;
}

.dashboard-table tbody td {
    color: #222b45;
    font-size: 1rem;
    padding: 0.7rem 0.75rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.dashboard-table tbody tr:last-child td {
    border-bottom: none;
}

/* Status Badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.25rem 1rem;
    border-radius: 999px;
    font-size: 0.95em;
    font-weight: 600;
    background: #e0e7ff;
    color: #6366f1;
    letter-spacing: 0.04em;
    border: none;
    min-width: 80px;
    text-align: center;
}

.status-upcoming {
    background: #e0e7ff;
    color: #6366f1;
}

.status-completed {
    background: #d1fae5;
    color: #059669;
}

.status-full {
    background: #fee2e2;
    color: #dc2626;
}

/* Activity Status Styles */
.activity-full {
    background: #fef2f2;
}

.activity-completed {
    background-color: #f0fdf4;
}

.full-participants {
    color: #dc2626;
    font-weight: bold;
}

/* No Data */
.no-data {
    text-align: center;
    padding: 2rem 0;
    color: #64748b;
    font-style: italic;
    font-size: 1.05rem;
}

/* Quick Actions */
.quick-actions {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid #e2e8f0;
}

.quick-actions h2 {
    color: #1e293b;
    font-size: 1.3rem;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e2e8f0;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
}

.action-btn.primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.action-btn.primary:hover {
    background: linear-gradient(135deg, #1d4ed8, #3b82f6);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.action-btn.secondary {
    background: linear-gradient(135deg, #6b7280, #4b5563);
    color: white;
}

.action-btn.secondary:hover {
    background: linear-gradient(135deg, #4b5563, #6b7280);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
}


</style>
@endpush

@endsection


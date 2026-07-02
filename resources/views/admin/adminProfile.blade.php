@extends('layouts.adminApp')

@section('content')
<div class="admin-profile-container">
    <div class="profile-header">
        <h1>Admin Profile</h1>
        <p>Welcome back, {{ Auth::guard('admin')->user()->name }}!</p>
    </div>

    <div class="profile-content">
        <div class="profile-card">
            <div class="profile-info">
                <div class="info-group">
                    <label>Name:</label>
                    <span>{{ Auth::guard('admin')->user()->name }}</span>
                </div>
                <div class="info-group">
                    <label>Email:</label>
                    <span>{{ Auth::guard('admin')->user()->email }}</span>
                </div>
                <div class="info-group">
                    <label>Role:</label>
                    <span>Administrator</span>
                </div>
                <div class="info-group">
                    <label>Member Since:</label>
                    <span>{{ Auth::guard('admin')->user()->created_at->format('F d, Y') }}</span>
                </div>
            </div>
        </div>

        <div class="quick-stats">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-content">
                    <h3>Total Activities</h3>
                    <p class="stat-number">{{ \App\Models\AdminActivity::count() }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3>Total Students</h3>
                    <p class="stat-number">{{ \App\Models\User::where('role', 'student')->count() }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-content">
                    <h3>Active Activities</h3>
                    <p class="stat-number">{{ \App\Models\AdminActivity::where('activity_date', '>=', now())->count() }}</p>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ route('admin.activities.index') }}" class="btn btn-primary">
                <i class="fas fa-list"></i> Manage Activities
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </div>
    </div>
</div>

@push('styles')
<style>
.admin-profile-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.profile-header {
    text-align: center;
    margin-bottom: 3rem;
}

.profile-header h1 {
    color: #1e293b;
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
}

.profile-header p {
    color: #64748b;
    font-size: 1.1rem;
}

.profile-content {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.profile-card {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid #e2e8f0;
}

.profile-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.info-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.info-group label {
    font-weight: 600;
    color: #374151;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.info-group span {
    color: #1f2937;
    font-size: 1.1rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f3f4f6;
}

.quick-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
}

.stat-icon {
    font-size: 2rem;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    border-radius: 12px;
}

.stat-content h3 {
    color: #374151;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.stat-number {
    color: #1f2937;
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    display: inline-flex;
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

.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #1d4ed8, #3b82f6);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn-secondary {
    background: linear-gradient(135deg, #6b7280, #4b5563);
    color: white;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #4b5563, #6b7280);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
}

@media (max-width: 768px) {
    .admin-profile-container {
        padding: 1rem;
    }
    
    .profile-header h1 {
        font-size: 2rem;
    }
    
    .quick-stats {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        justify-content: center;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('editActivityForm');
    var actionTemplate = form.getAttribute('data-action-template');

    document.querySelectorAll('.edit-activity-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            // ... set form fields ...
            form.setAttribute('action', actionTemplate.replace('__ID__', this.dataset.id));
            document.getElementById('editActivityModal').style.display = 'flex';
        });
    });
    // ... rest of modal code ...
});
</script>
@endpush
@endsection

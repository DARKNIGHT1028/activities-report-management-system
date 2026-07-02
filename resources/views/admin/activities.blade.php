@extends('layouts.adminApp')

@section('content')
<div class="activities-dashboard">
    <div class="activities-card">
        <h1>Admin Activities Management</h1>
        
        <!-- Success Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        
        <!-- Activity Creation Form -->
        <div class="activity-form">
            <h2>Create New Activity</h2>
            <form method="POST" action="{{ route('admin.activities.store') }}">
                @csrf
                <div class="form-group">
                    <label for="admin_name">Admin Name</label>
                    <input type="text" id="admin_name" name="admin_name" value="{{ auth()->guard('admin')->user()->name ?? '' }}" readonly style="background-color: #f3f4f6; cursor: not-allowed;">
                    <small style="color: #6b7280; font-size: 0.875rem;">This field is automatically filled with your name</small>
                </div>
                <div class="form-group">
                    <label for="activity_name">Activity Name</label>
                    <input type="text" id="activity_name" name="activity_name" value="{{ old('activity_name') }}" required>
                    @error('activity_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="activity_date">Activity Date</label>
                    <input type="date" id="activity_date" name="activity_date" value="{{ old('activity_date') }}" required>
                    @error('activity_date')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="number_of_participants">Number of Participants</label>
                    <input type="number" id="number_of_participants" name="number_of_participants" min="0" value="{{ old('number_of_participants', 0) }}" required>
                    @error('number_of_participants')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                    @error('description')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create Activity</button>
                </div>
            </form>
        </div>

        <!-- Upcoming Activities Table -->
        <div class="activities-table">
            <h2>Upcoming Activities</h2>
            @if(isset($upcomingActivities) && $upcomingActivities->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Admin Name</th>
                            <th>Activity Name</th>
                            <th>Date</th>
                            <th>Current/Max Participants</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingActivities as $activity)
                            @php $isFull = $activity->current_participants >= $activity->number_of_participants; @endphp
                            <tr class="{{ $isFull ? 'activity-full' : '' }}">
                                <td>{{ $activity->id }}</td>
                                <td>{{ $activity->admin_name }}</td>
                                <td>{{ $activity->activity_name }}</td>
                                <td>{{ $activity->activity_date->format('M d, Y') }}</td>
                                <td class="participant-count {{ $isFull ? 'full' : '' }}" data-activity-id="{{ $activity->id }}">
                                    {{ $activity->current_participants }}/{{ $activity->number_of_participants }}
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info view-description" 
                                            data-description="{{ $activity->description }}" 
                                            data-activity="{{ $activity->activity_name }}">
                                        View Full
                                    </button>
                                </td>
                                <td>{{ $activity->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="btn btn-sm btn-warning edit-activity-btn"
                                            data-id="{{ $activity->id }}"
                                            data-admin-name="{{ $activity->admin_name }}"
                                            data-activity-name="{{ $activity->activity_name }}"
                                            data-activity-date="{{ $activity->activity_date->format('Y-m-d') }}"
                                            data-participants="{{ $activity->number_of_participants }}"
                                            data-description="{{ $activity->description }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.activities.complete', $activity->id) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success complete-activity" 
                                                    data-activity-id="{{ $activity->id }}"
                                                    data-activity-name="{{ $activity->activity_name }}">
                                                <i class="fas fa-check"></i> Complete
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.activities.destroy', $activity->id) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger delete-activity" 
                                                    data-activity-id="{{ $activity->id }}"
                                                    data-activity-name="{{ $activity->activity_name }}">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No upcoming activities found.</p>
            @endif
        </div>

        <!-- Completed Activities Table -->
        <div class="activities-table">
            <h2>Completed Activities</h2>
            @if(isset($completedActivities) && $completedActivities->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Admin Name</th>
                            <th>Activity Name</th>
                            <th>Date</th>
                            <th>Final Participants</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($completedActivities as $activity)
                            <tr class="activity-completed">
                                <td>{{ $activity->id }}</td>
                                <td>{{ $activity->admin_name }}</td>
                                <td>{{ $activity->activity_name }}</td>
                                <td>{{ $activity->activity_date->format('M d, Y') }}</td>
                                <td>{{ $activity->current_participants }}/{{ $activity->number_of_participants }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info view-description" 
                                            data-description="{{ $activity->description }}" 
                                            data-activity="{{ $activity->activity_name }}">
                                        View Full
                                    </button>
                                </td>
                                <td>{{ $activity->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <form method="POST" action="{{ route('admin.activities.destroy', $activity->id) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger delete-activity" 
                                                    data-activity-id="{{ $activity->id }}"
                                                    data-activity-name="{{ $activity->activity_name }}">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No completed activities found.</p>
            @endif
        </div>
    </div>
</div>

<!-- Modal for Full Description -->
<div id="descriptionModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close" id="closeDescriptionModal">&times;</span>
        <h3 id="modalActivityTitle" style="margin-bottom: 1rem;"></h3>
        <div id="modalDescriptionText" style="white-space: pre-line;"></div>
    </div>
</div>

<!-- Edit Activity Modal -->
<div id="editActivityModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Edit Activity</h2>
            <span class="close" id="closeEditModal">&times;</span>
        </div>
        <form id="editActivityForm" onsubmit="return false;">
            <input type="hidden" id="edit_activity_id" name="activity_id">
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit_admin_name">Admin Name</label>
                    <input type="text" id="edit_admin_name" name="admin_name" disabled>
                </div>
                <div class="form-group">
                    <label for="edit_activity_name">Activity Name</label>
                    <input type="text" id="edit_activity_name" name="activity_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_activity_date">Activity Date</label>
                    <input type="date" id="edit_activity_date" name="activity_date" required>
                </div>
                <div class="form-group">
                    <label for="edit_number_of_participants">Number of Participants</label>
                    <input type="number" id="edit_number_of_participants" name="number_of_participants" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" rows="4" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="updateActivityBtn">Update Activity</button>
                <button type="button" class="btn btn-secondary" id="cancelEditBtn">Cancel</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-activities.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
.participant-count {
    font-weight: 600;
    color: #1f2937;
}

.participant-count.full {
    color: #dc2626;
    font-weight: bold;
}

.participant-count.updating {
    opacity: 0.6;
    transition: opacity 0.3s ease;
}

.notification {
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
}

.notification.show {
    transform: translateX(0);
}

.notification-success {
    background-color: #10b981;
}

.notification-error {
    background-color: #ef4444;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Activity status styles */
.activity-full {
    background-color: #fef2f2;
    opacity: 0.9;
}

.activity-full:hover {
    background-color: #fee2e2;
}

.activity-completed {
    background-color: #f0fdf4;
    opacity: 0.9;
}

.activity-completed:hover {
    background-color: #dcfce7;
}

.activities-table {
    margin-top: 2rem;
}

.activities-table h2 {
    color: #1e293b;
    font-size: 1.5rem;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e2e8f0;
}

.activities-table:first-of-type h2 {
    border-bottom-color: #3b82f6;
}

.activities-table:last-of-type h2 {
    border-bottom-color: #10b981;
}

.btn-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
}

.btn-success:hover {
    background: linear-gradient(135deg, #059669, #10b981);
    transform: translateY(-1px);
}

/* Alert Styles */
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

.edit-activity-btn {
    background: #fbbf24;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 6px 16px;
    font-size: 0.95em;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.edit-activity-btn:hover {
    background: #f59e42;
}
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
.form-group {
    margin-bottom: 18px;
}
.form-group label {
    display: block;
    margin-bottom: 6px;
    color: #374151;
    font-weight: 500;
}
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 1em;
    color: #1e293b;
    background: #f9fafb;
}
.form-group input:disabled {
    background: #e5e7eb;
    color: #6b7280;
}
.modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    background-color: #f8fafc;
    border-radius: 0 0 8px 8px;
    gap: 10px;
}
.btn-primary {
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 8px 18px;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-primary:hover {
    background: #1d4ed8;
}
.btn-secondary {
    background-color: #6b7280;
    color: white;
}
.btn-secondary:hover {
    background-color: #4b5563;
}
@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        margin: 20px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add is-invalid class to fields with errors
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach(function(error) {
        const field = error.previousElementSibling;
        if (field && (field.tagName === 'INPUT' || field.tagName === 'TEXTAREA')) {
            field.classList.add('is-invalid');
        }
    });
    
    // Remove is-invalid class when user starts typing
    const formFields = document.querySelectorAll('.activity-form input, .activity-form textarea');
    formFields.forEach(function(field) {
        field.addEventListener('input', function() {
            this.classList.remove('is-invalid');
            const errorMessage = this.parentNode.querySelector('.error-message');
            if (errorMessage) {
                errorMessage.style.display = 'none';
            }
        });
    });

    // AJAX delete for activity rows
    document.querySelectorAll('.delete-activity').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const row = this.closest('tr');
            const activityName = this.getAttribute('data-activity-name');
            if (!confirm(`Are you sure you want to delete the activity "${activityName}"?\n\nThis action cannot be undone.`)) {
                return false;
            }
            this.disabled = true;
            this.innerHTML = '<span style="display:inline-block;width:16px;height:16px;border:2px solid #fff;border-top:2px solid #3b82f6;border-radius:50%;animation:spin 1s linear infinite;"></span> Deleting...';
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new URLSearchParams(new FormData(form))
            })
            .then(response => {
                if (response.ok) {
                    // Remove the row
                    row.style.transition = 'opacity 0.4s';
                    row.style.opacity = 0;
                    setTimeout(() => row.remove(), 400);
                    // Show a success message
                    showNotification('Activity deleted successfully.', 'success');
                } else {
                    return response.json().then(data => { throw data; });
                }
            })
            .catch(err => {
                showNotification('Failed to delete activity.', 'error');
                this.disabled = false;
                this.innerHTML = '<i class="fas fa-trash"></i> Delete';
            });
        });
    });

    // AJAX complete for activity rows
    document.querySelectorAll('.complete-activity').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const row = this.closest('tr');
            const activityName = this.getAttribute('data-activity-name');
            if (!confirm(`Are you sure you want to mark the activity "${activityName}" as completed?\n\nThis action cannot be undone.`)) {
                return false;
            }
            this.disabled = true;
            this.innerHTML = '<span style="display:inline-block;width:16px;height:16px;border:2px solid #fff;border-top:2px solid #10b981;border-radius:50%;animation:spin 1s linear infinite;"></span> Completing...';
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new URLSearchParams(new FormData(form))
            })
            .then(response => {
                if (response.ok) {
                    // Remove the row from upcoming and add to completed
                    row.style.transition = 'opacity 0.4s';
                    row.style.opacity = 0;
                    setTimeout(() => {
                        row.remove();
                        // Reload the page to update both sections
                        window.location.reload();
                    }, 400);
                    // Show a success message
                    showNotification('Activity marked as completed!', 'success');
                } else {
                    return response.json().then(data => { throw data; });
                }
            })
            .catch(err => {
                showNotification('Failed to mark activity as completed.', 'error');
                this.disabled = false;
                this.innerHTML = '<i class="fas fa-check"></i> Complete';
            });
        });
    });

    // Real-time participant count updates
    function updateParticipantCounts() {
        const participantCells = document.querySelectorAll('.participant-count');
        participantCells.forEach(function(cell) {
            const activityId = cell.getAttribute('data-activity-id');
            const currentText = cell.textContent.trim();
            
            // Fetch updated count from server
            fetch(`/admin/activities/${activityId}/participant-count`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const newText = `${data.current_participants}/${data.max_participants}`;
                        if (newText !== currentText) {
                            cell.classList.add('updating');
                            setTimeout(() => {
                                cell.textContent = newText;
                                cell.classList.remove('updating');
                                
                                // Add full class if activity is full
                                if (data.current_participants >= data.max_participants) {
                                    cell.classList.add('full');
                                } else {
                                    cell.classList.remove('full');
                                }
                            }, 300);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error updating participant count:', error);
                });
        });
    }

    // Update participant counts every 5 seconds
    setInterval(updateParticipantCounts, 5000);

    // Notification function
    function showNotification(message, type) {
        let notif = document.createElement('div');
        notif.className = 'notification notification-' + type;
        notif.innerText = message;
        document.body.appendChild(notif);
        setTimeout(() => {
            notif.classList.add('show');
        }, 10);
        setTimeout(() => {
            notif.classList.remove('show');
            setTimeout(() => notif.remove(), 300);
        }, 2000);
    }

    // Modal for full description (event delegation)
    const descriptionModal = document.getElementById('descriptionModal');
    const closeDescriptionModal = document.getElementById('closeDescriptionModal');
    const modalDescriptionText = document.getElementById('modalDescriptionText');
    const modalActivityTitle = document.getElementById('modalActivityTitle');

    document.body.addEventListener('click', function(e) {
        if (e.target.classList.contains('view-description')) {
            e.preventDefault();
            const description = e.target.getAttribute('data-description');
            const activity = e.target.getAttribute('data-activity');
            modalDescriptionText.textContent = description;
            modalActivityTitle.textContent = activity;
            descriptionModal.style.display = 'flex';
        }
    });
    closeDescriptionModal.addEventListener('click', function() {
        descriptionModal.style.display = 'none';
    });
    window.addEventListener('click', function(event) {
        if (event.target === descriptionModal) {
            descriptionModal.style.display = 'none';
        }
    });

    document.querySelectorAll('.edit-activity-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('edit_activity_id').value = this.dataset.id;
            document.getElementById('edit_admin_name').value = this.dataset.adminName;
            document.getElementById('edit_activity_name').value = this.dataset.activityName;
            document.getElementById('edit_activity_date').value = this.dataset.activityDate;
            document.getElementById('edit_number_of_participants').value = this.dataset.participants;
            document.getElementById('edit_description').value = this.dataset.description;
            document.getElementById('editActivityModal').style.display = 'flex';
        });
    });
    // Close modal
    document.getElementById('closeEditModal').onclick = function() {
        document.getElementById('editActivityModal').style.display = 'none';
    };
    document.getElementById('cancelEditBtn').onclick = function() {
        document.getElementById('editActivityModal').style.display = 'none';
    };
    // Close modal on outside click
    window.onclick = function(event) {
        var modal = document.getElementById('editActivityModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    };

    // AJAX update logic
    document.getElementById('updateActivityBtn').onclick = function() {
        var id = document.getElementById('edit_activity_id').value;
        var formData = new FormData();
        formData.append('activity_name', document.getElementById('edit_activity_name').value);
        formData.append('activity_date', document.getElementById('edit_activity_date').value);
        formData.append('number_of_participants', document.getElementById('edit_number_of_participants').value);
        formData.append('description', document.getElementById('edit_description').value);
        formData.append('admin_name', document.getElementById('edit_admin_name').value);
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'PUT');
        
        fetch('/admin/activities/' + id, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json().catch(() => ({}));
        })
        .then(result => {
            document.getElementById('editActivityModal').style.display = 'none';
            showNotification('Activity updated successfully!', 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to update activity.', 'error');
        });
    };
});
</script>
@endpush

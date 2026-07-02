@extends('layouts.studentApp')

@section('content')
<div class="student-dashboard-bg">
    <div class="student-dashboard-container">
        <h1>Student Dashboard</h1>
        <p>Welcome, {{ Auth::user()->name }}!</p>
        <p>Here's an overview of your activities.</p>
    </div>
    <div class="student-cards-row">
        <div class="student-card upcoming-event">
            <div class="event-header">
                <span class="event-icon">&#128197;</span>
                <h2>Upcoming Activities</h2>
            </div>
            <div class="event-list" id="upcoming-activities">
                @if($upcomingActivities->count() > 0)
                    @foreach($upcomingActivities as $activity)
                        @php 
                            $isFull = $activity->current_participants >= $activity->number_of_participants;
                            $userResponse = $responses[$activity->id] ?? null;
                        @endphp
                        <div class="event-row" data-activity-id="{{ $activity->id }}">
                            <div class="event-info">
                                <span class="event-title">{{ $activity->activity_name }}</span>
                                <span class="event-date">{{ $activity->activity_date->format('M d, Y') }}</span>
                                <span class="event-participants {{ $isFull ? 'full' : '' }}">
                                    {{ $activity->current_participants }}/{{ $activity->number_of_participants }} participants
                                </span>
                            </div>
                            <div class="event-status">
                                @if($userResponse)
                                    <span class="status-badge status-{{ $userResponse }}">{{ ucfirst($userResponse) }}</span>
                                @else
                                    <span class="status-badge status-pending">Not Responded</span>
                                @endif
                                @if($isFull)
                                    <span class="status-badge status-full">Full</span>
                                @endif
                            </div>
                        </div>
                        @if(!$loop->last)
                        <div class="event-divider"></div>
                        @endif
                    @endforeach
                @else
                    <div class="no-events">
                        <p>No upcoming activities at the moment.</p>
                    </div>
                @endif
            </div>
        </div>
        <div class="student-card completed-event">
            <div class="event-header">
                <span class="event-icon">&#9989;</span>
                <h2>Completed Activities</h2>
            </div>
            <div class="event-list" id="completed-activities">
                @if($completedActivities->count() > 0)
                    @foreach($completedActivities as $activity)
                        @php 
                            $userResponse = $responses[$activity->id] ?? null;
                        @endphp
                        <div class="event-row" data-activity-id="{{ $activity->id }}">
                            <div class="event-info">
                                <span class="event-title">{{ $activity->activity_name }}</span>
                                <span class="event-date">{{ $activity->activity_date->format('M d, Y') }}</span>
                                <span class="event-participants">
                                    {{ $activity->current_participants }}/{{ $activity->number_of_participants }} participants
                                </span>
                            </div>
                            <div class="event-status">
                                <span class="status-badge status-completed">Completed</span>
                                @if($userResponse)
                                    <span class="status-badge status-{{ $userResponse }}">{{ ucfirst($userResponse) }}</span>
                                @endif
                            </div>
                        </div>
                        @if(!$loop->last)
                        <div class="event-divider"></div>
                        @endif
                    @endforeach
                @else
                    <div class="no-events">
                        <p>No completed activities yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
body {
    background: #f7fafd;
}
.student-dashboard-bg {
    min-height: 100vh;
    background: #f7fafd;
    padding-bottom: 2rem;
}
.student-dashboard-container {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #fff;
    padding: 2.5rem 2rem 2rem 2rem;
    border-radius: 16px;
    margin: 2rem auto 2.5rem auto;
    text-align: center;
    max-width: 900px;
    box-shadow: 0 8px 32px 0 rgba(59,130,246,0.18), 0 1.5px 8px 0 rgba(30,64,175,0.10);
    border: 1.5px solid rgba(255,255,255,0.25);
    position: relative;
    z-index: 1;
    margin-bottom: 3.5rem;
}
.student-dashboard-container h1,
.student-dashboard-container p {
    color: #fff;
    text-shadow: 0 2px 8px rgba(30,64,175,0.18), 0 1px 2px rgba(0,0,0,0.10);
}
.student-dashboard-container h1 {
    font-size: 2.3rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    letter-spacing: 0.01em;
}
.student-dashboard-container p {
    font-size: 1.15rem;
    opacity: 0.98;
    margin: 0.5rem 0;
}
.student-cards-row {
    display: flex;
    gap: 2.5rem;
    justify-content: center;
    flex-wrap: wrap;
    align-items: stretch;
}
.student-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 2px 16px rgba(44, 62, 80, 0.08);
    padding: 2rem 1.5rem 1.5rem 1.5rem;
    min-width: 340px;
    max-width: 440px;
    flex: 1 1 340px;
    display: flex;
    flex-direction: column;
    min-height: 370px;
    margin-bottom: 1.5rem;
    border-left: none;
    border-right: none;
}
.event-header {
    display: flex;
    align-items: center;
    gap: 0.9rem;
    margin-bottom: 1.2rem;
    padding-bottom: 0.5rem;
    border-bottom: 1.5px solid #e5e7eb;
}
.event-icon {
    font-size: 2.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
}
.event-header h2 {
    margin: 0;
    color: #1f2937;
    font-size: 1.18rem;
    font-weight: 700;
    letter-spacing: 0.01em;
}
.event-list {
    display: flex;
    flex-direction: column;
    gap: 0.7rem;
    flex: 1;
    padding: 0;
}
.event-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.7rem 0.2rem;
    min-height: 48px;
    gap: 1.2rem;
}
.event-info {
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
}
.event-title {
    font-weight: 700;
    color: #1f2937;
    font-size: 1.08rem;
    letter-spacing: 0.01em;
}
.event-date {
    color: #6b7280;
    font-size: 0.97rem;
    background: #e5e7eb;
    border-radius: 8px;
    padding: 0.15rem 0.7rem;
    margin: 0.1rem 0 0.1rem 0;
    display: inline-block;
}
.event-participants {
    color: #374151;
    font-size: 0.97rem;
    font-weight: 500;
    margin-top: 0.1rem;
}
.event-participants.full {
    color: #dc2626;
    font-weight: 600;
}
.event-status {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-top: 0.2rem;
}
.status-badge {
    padding: 0.32em 1.1em;
    border-radius: 999px;
    font-size: 0.93rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 0.1rem;
    margin-right: 0.1rem;
    background: #e5e7eb;
    color: #374151;
    display: inline-block;
}
.status-accept {
    background: #d1fae5;
    color: #059669;
}
.status-reject {
    background: #fee2e2;
    color: #dc2626;
}
.status-pending {
    background: #fef3c7;
    color: #92400e;
}
.status-completed {
    background: #dbeafe;
    color: #2563eb;
}
.status-full {
    background: #fecaca;
    color: #dc2626;
}
.event-divider {
    height: 1px;
    background: #e5e7eb;
    margin: 0.2rem 0 0.2rem 0;
    border-radius: 2px;
    width: 100%;
}
.no-events {
    text-align: center;
    padding: 2rem 0.5rem;
    color: #6b7280;
    font-style: italic;
}
@media (max-width: 900px) {
    .student-cards-row {
        flex-direction: column;
        gap: 1.5rem;
    }
    .student-card {
        min-width: 0;
        max-width: 100%;
        margin-bottom: 1.5rem;
    }
    .event-list {
        padding: 0;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Real-time activity updates
    let lastUpdateTime = new Date().getTime();
    let isUpdating = false;

    function checkForActivityUpdates() {
        if (isUpdating) return;
        
        isUpdating = true;
        
        fetch('/student/dashboard/check-updates?last_update=' + lastUpdateTime, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.hasUpdates) {
                console.log('Dashboard activity updates detected:', data.updatedActivities);
                showNotification('Activity information has been updated!', 'info');
                
                // Update specific activity items if possible
                if (data.updatedActivities && data.updatedActivities.length > 0) {
                    data.updatedActivities.forEach(activity => {
                        updateActivityItem(activity);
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

    // Function to update specific activity item
    function updateActivityItem(activityData) {
        const item = document.querySelector(`[data-activity-id="${activityData.id}"]`);
        if (!item) {
            console.log('Activity item not found, will reload page');
            setTimeout(() => {
                window.location.reload();
            }, 1000);
            return;
        }

        // Add updating visual feedback
        item.classList.add('updating');

        // Update activity name
        const titleElement = item.querySelector('.event-title');
        if (titleElement) titleElement.textContent = activityData.activity_name;

        // Update activity date
        const dateElement = item.querySelector('.event-date');
        if (dateElement) dateElement.textContent = activityData.activity_date;

        // Update participants count
        const participantsElement = item.querySelector('.event-participants');
        if (participantsElement) {
            participantsElement.textContent = `${activityData.current_participants}/${activityData.number_of_participants} participants`;
            participantsElement.className = activityData.is_full ? 'event-participants full' : 'event-participants';
        }

        // Update status badges
        const statusContainer = item.querySelector('.event-status');
        if (statusContainer) {
            let statusHTML = '';
            
            // Add completed status if activity is completed
            if (activityData.status === 'completed') {
                statusHTML += '<span class="status-badge status-completed">Completed</span>';
            }
            
            // Add full status if activity is full
            if (activityData.is_full) {
                statusHTML += '<span class="status-badge status-full">Full</span>';
            }
            
            statusContainer.innerHTML = statusHTML;
        }

        // Remove updating class after animation
        setTimeout(() => {
            item.classList.remove('updating');
        }, 2000);
    }

    // Check for updates every 10 seconds
    setInterval(checkForActivityUpdates, 10000);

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
        }, 3000);
    }
});
</script>
@endpush

@endsection


@extends('layouts.adminApp')

@section('content')
<div class="activities-dashboard">
    <div class="activities-card">
        <h1>Edit Activity</h1>
        
        <!-- Success Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- Activity Edit Form -->
        <div class="activity-form">
            <h2>Update Activity</h2>
            <form method="POST" action="{{ route('admin.activities.update', ['activity' => $adminActivity->id]) }}">
                @csrf
                @method('PUT')
                
                <!-- Hidden admin name field -->
                <input type="hidden" name="admin_name" value="{{ $adminActivity->admin_name }}">
                
                <div class="form-group">
                    <label for="activity_name">Activity Name</label>
                    <input type="text" id="activity_name" name="activity_name" value="{{ old('activity_name', $adminActivity->activity_name) }}" required>
                    @error('activity_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="activity_date">Activity Date</label>
                    <input type="date" id="activity_date" name="activity_date" value="{{ old('activity_date', $adminActivity->activity_date->format('Y-m-d')) }}" required>
                    @error('activity_date')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="number_of_participants">Number of Participants</label>
                    <input type="number" id="number_of_participants" name="number_of_participants" min="0" value="{{ old('number_of_participants', $adminActivity->number_of_participants) }}" required>
                    @error('number_of_participants')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" required>{{ old('description', $adminActivity->description) }}</textarea>
                    @error('description')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Activity</button>
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-activities.css') }}">
<style>
.form-actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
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
});
</script>
@endpush 
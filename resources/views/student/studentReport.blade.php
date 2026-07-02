@extends('layouts.studentApp')

@section('content')
<div class="student-dashboard-container report-center-container">
    <h1>Student Report</h1>
    <p>This is your detailed student report page.</p>
    <div class="report-cards-row">
        <div class="report-card">
            <div class="report-label">Activities Joined</div>
            <div class="report-value">{{ $activitiesJoined }}</div>
        </div>
        <div class="report-card">
            <div class="report-label">Score</div>
            <div class="report-value score-value">{{ $score }}</div>
        </div>
    </div>
    <a href="{{ url('/student/profile') }}" class="back-btn" style="margin-top: 1.5rem; display: inline-block;">Back to Profile</a>
</div>

@push('styles')
<style>
.report-center-container {
    margin-left: auto;
    margin-right: auto;
    text-align: center;
    max-width: 700px;
}
.report-cards-row {
    display: flex;
    justify-content: center;
    gap: 2.5rem;
    margin: 2.5rem 0 1.5rem 0;
    flex-wrap: wrap;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}
.report-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 16px rgba(44, 62, 80, 0.10);
    padding: 2.2rem 2.5rem 1.7rem 2.5rem;
    min-width: 220px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.report-label {
    font-size: 1.1rem;
    color: #2563eb;
    font-weight: 600;
    margin-bottom: 0.7rem;
    letter-spacing: 0.03em;
}
.report-value {
    font-size: 2.7rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.2rem;
}
.score-value {
    color: #10b981;
}
@media (max-width: 700px) {
    .report-cards-row {
        flex-direction: column;
        gap: 1.2rem;
        align-items: center;
        max-width: 100%;
    }
    .report-card {
        min-width: 0;
        width: 100%;
        max-width: 350px;
    }
}
</style>
@endpush
@endsection
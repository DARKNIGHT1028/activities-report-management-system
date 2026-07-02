@extends('layouts.studentApp')

@section('content')
<div class="student-dashboard">
    <div class="student-dashboard-container">
        <h1>History</h1>
        <p>Hi, {{ Auth::user()->name }}!</p>
        <p>This is your activity history.</p>
        @if(count($achievements) > 0)
        <table>
            <thead>
                <tr>
                    <th>Activity Name</th>
                    <th>Date Achieved</th>
                    <th>Organizer</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @foreach($achievements as $achievement)
                <tr>
                    <td>{{ $achievement->activity->activity_name ?? '-' }}</td>
                    <td>{{ $achievement->achieved_at ? \Carbon\Carbon::parse($achievement->achieved_at)->format('M d, Y H:i') : '-' }}</td>
                    <td>{{ $achievement->activity && $achievement->activity->admin ? $achievement->activity->admin->name : '-' }}</td>
                    <td><span class="badge badge-success">Done</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @else
            <div style="text-align:center; color:#888; margin: 2em 0;">No achievements yet.</div>
        @endif
    </div>
    <div class="student-report-card">
        <h2>Report</h2>
        <a href="{{ url('/student/report') }}" class="report-btn">View Report</a>
    </div>
</div>
@endsection
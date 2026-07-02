<?php
// =============================
// StudentController.php
// Controller for student dashboard, profile, report, and API endpoints
// =============================
// Sections:
// - dashboard(): Student dashboard
// - checkDashboardUpdates(): AJAX dashboard updates
// - profile(): Student profile/achievements
// - report(): Student report/score
// - getActivities(): API: List activities
// - getProfile(): API: Student profile
// - joinActivity(): API: Join activity
// - getAchievements(): API: Achievements
// =============================

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminActivity;
use App\Models\Achievement;
use Illuminate\Support\Facades\Auth;

/**
 * Controller for student dashboard, profile, report, and related API endpoints.
 */
class StudentController extends Controller
{
    /**
     * Show the student dashboard with upcoming and completed activities.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get upcoming activities (not completed)
        $upcomingActivities = AdminActivity::where('status', 'upcoming')
            ->orderBy('activity_date', 'asc')
            ->limit(5)
            ->get();
            
        // Get recently completed activities
        $completedActivities = AdminActivity::where('status', 'completed')
            ->orderBy('activity_date', 'desc')
            ->limit(5)
            ->get();
            
        // Get user's responses for status indicators
        $responses = $user->activities->pluck('pivot.status', 'id');
        
        return view('student.student', compact('upcomingActivities', 'completedActivities', 'responses'));
    }

    /**
     * Check for activity updates for the dashboard (AJAX polling).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkDashboardUpdates(Request $request)
    {
        $lastUpdate = $request->get('last_update', 0);
        $lastUpdateTime = date('Y-m-d H:i:s', $lastUpdate / 1000);
        
        // Check if any activities have been updated since the last check
        $updatedActivities = AdminActivity::where('updated_at', '>', $lastUpdateTime)->get();
        $hasUpdates = $updatedActivities->count() > 0;
        
        return response()->json([
            'hasUpdates' => $hasUpdates,
            'timestamp' => time() * 1000,
            'updatedActivities' => $hasUpdates ? $updatedActivities->map(function($activity) {
                return [
                    'id' => $activity->id,
                    'activity_name' => $activity->activity_name,
                    'activity_date' => $activity->activity_date->format('M d, Y'),
                    'current_participants' => $activity->current_participants,
                    'number_of_participants' => $activity->number_of_participants,
                    'status' => $activity->status,
                    'is_full' => $activity->current_participants >= $activity->number_of_participants
                ];
            }) : []
        ]);
    }

    /**
     * Show the student profile with achievement history.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function profile()
    {
        $user = auth()->user();
        $achievements = \App\Models\Achievement::with(['activity', 'activity.admin'])
            ->where('student_id', $user->id)
            ->orderByDesc('achieved_at')
            ->get();
        return view('student.studentProfile', compact('achievements'));
    }

    /**
     * Show the student report with number of activities joined and score.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function report()
    {
        $user = auth()->user();
        // Only count accepted activities
        $activitiesJoined = $user->activities()->wherePivot('status', 'accept')->count();
        $score = $activitiesJoined; // 1 point per accepted activity
        return view('student.studentReport', compact('activitiesJoined', 'score'));
    }

    // =====================
    // API Methods
    // =====================

    /**
     * Get all upcoming activities (API endpoint).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getActivities()
    {
        $activities = AdminActivity::where('status', 'upcoming')
            ->orderBy('activity_date', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'activities' => $activities
        ]);
    }

    /**
     * Get student profile and achievements (API endpoint).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProfile()
    {
        $user = Auth::user();
        $achievements = Achievement::with(['activity', 'activity.admin'])
            ->where('student_id', $user->id)
            ->orderByDesc('achieved_at')
            ->get();

        return response()->json([
            'success' => true,
            'user' => $user,
            'achievements' => $achievements
        ]);
    }

    /**
     * Join an activity as a student (API endpoint).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function joinActivity($id)
    {
        $user = Auth::user();
        $activity = AdminActivity::findOrFail($id);

        // Check if activity is full
        if ($activity->current_participants >= $activity->number_of_participants) {
            return response()->json([
                'success' => false,
                'message' => 'Activity is full'
            ], 400);
        }

        // Check if user already joined
        if ($user->activities()->where('admin_activity_id', $id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'You have already joined this activity'
            ], 400);
        }

        // Join the activity
        $user->activities()->attach($id, ['status' => 'pending']);
        $activity->increment('current_participants');

        return response()->json([
            'success' => true,
            'message' => 'Successfully joined activity'
        ]);
    }

    /**
     * Get all achievements for the student (API endpoint).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAchievements()
    {
        $user = Auth::user();
        $achievements = Achievement::with(['activity', 'activity.admin'])
            ->where('student_id', $user->id)
            ->orderByDesc('achieved_at')
            ->get();

        return response()->json([
            'success' => true,
            'achievements' => $achievements
        ]);
    }
} 
<?php
// =============================
// StudentActivitiesController.php
// Controller for student activity list, responses, AJAX, and achievements
// =============================
// Sections:
// - index(): List all activities
// - respond(): Accept/reject activity
// - checkUpdates(): AJAX: Check for updates
// - achieve(): AJAX: Mark as achieved
// =============================

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Controller for student activity list, responses, AJAX updates, and achievements.
 */
class StudentActivitiesController extends Controller
{
    /**
     * Show all activities to the student.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $user = Auth::user();
        // Get all activities and the student's responses
        $activities = AdminActivity::orderBy('created_at', 'desc')->get();
        $responses = $user->activities->pluck('pivot.status', 'id');
        return view('student.studentActivities', compact('activities', 'responses'));
    }

    /**
     * Accept or reject an activity (form submission).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $activityId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function respond(Request $request, $activityId)
    {
        $request->validate([
            'status' => 'required|in:accept,reject',
        ]);
        $user = Auth::user();
        $activity = AdminActivity::findOrFail($activityId);
        // Check if user has already responded to this activity
        $existingResponse = $user->activities()->where('admin_activity_id', $activityId)->first();
        DB::beginTransaction();
        try {
            if ($existingResponse) {
                // User has already responded, update their response
                $oldStatus = $existingResponse->pivot->status;
                $newStatus = $request->status;
                // Update the response
                $user->activities()->updateExistingPivot($activityId, ['status' => $newStatus]);
                // Handle participant count changes
                if ($oldStatus === 'accept' && $newStatus === 'reject') {
                    // User changed from accept to reject - decrease count
                    if ($activity->current_participants > 0) {
                        $activity->decrement('current_participants');
                    }
                } elseif ($oldStatus === 'reject' && $newStatus === 'accept') {
                    // User changed from reject to accept - increase count if space available
                    if ($activity->current_participants < $activity->number_of_participants) {
                        $activity->increment('current_participants');
                    } else {
                        DB::rollback();
                        return redirect()->back()->with('error', 'Sorry, this activity is already full!');
                    }
                }
                // If same status, no change needed
            } else {
                // First time responding
                if ($request->status === 'accept') {
                    // Check if activity is full
                    if ($activity->current_participants >= $activity->number_of_participants) {
                        DB::rollback();
                        return redirect()->back()->with('error', 'Sorry, this activity is already full!');
                    }
                    // Increment participant count
                    $activity->increment('current_participants');
                }
                // Record the response
                $user->activities()->attach($activityId, ['status' => $request->status]);
            }
            DB::commit();
            $statusMessage = $request->status === 'accept' ? 'accepted' : 'rejected';
            return redirect()->back()->with('success', "Activity {$statusMessage} successfully!");
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'An error occurred while processing your response.');
        }
    }

    /**
     * Check for activity updates (AJAX polling).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkUpdates(Request $request)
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
                    'description' => $activity->description,
                    'status' => $activity->status,
                    'is_full' => $activity->current_participants >= $activity->number_of_participants
                ];
            }) : []
        ]);
    }

    /**
     * Mark an activity as achieved (AJAX endpoint).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function achieve(Request $request)
    {
        $request->validate([
            'activity_id' => 'required|exists:admin_activities,id',
        ]);
        $user = auth()->user();
        $activityId = $request->activity_id;
        // Prevent duplicate achievement
        $already = \App\Models\Achievement::where('student_id', $user->id)
            ->where('activity_id', $activityId)
            ->exists();
        if ($already) {
            return response()->json(['success' => false, 'message' => 'Already achieved.'], 409);
        }
        // Create achievement record
        \App\Models\Achievement::create([
            'student_id' => $user->id,
            'activity_id' => $activityId,
            'achieved_at' => now(),
        ]);
        return response()->json(['success' => true]);
    }
} 
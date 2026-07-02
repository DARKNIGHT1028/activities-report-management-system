<?php
// =============================
// AdminActivityController.php
// Controller for managing admin activities (CRUD, API, dashboard)
// =============================
// Sections:
// - index(): List activities
// - create(): Show create form
// - store(): Store new activity
// - show(): Show activity details
// - edit(): Edit activity
// - update(): Update activity
// - markAsCompleted(): Mark as completed
// - getParticipantCount(): Get participant count
// - destroy(): Delete activity
// - getParticipants(): API: Get participants
// - getDashboardStats(): API: Dashboard stats
// =============================

namespace App\Http\Controllers;

use App\Models\AdminActivity;
use Illuminate\Http\Request;

/**
 * Controller for admin activity management (CRUD, API, dashboard stats).
 */
class AdminActivityController extends Controller
{
    /**
     * Display a listing of the resource (upcoming and completed activities).
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // Get upcoming and completed activities for admin dashboard
        $upcomingActivities = AdminActivity::where('status', 'upcoming')->orderBy('activity_date', 'asc')->get();
        $completedActivities = AdminActivity::where('status', 'completed')->orderBy('activity_date', 'desc')->get();
        return view('admin.activities', compact('upcomingActivities', 'completedActivities'));
    }

    /**
     * Show the form for creating a new activity.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create()
    {
        // Show the create activity form
        return view('admin.activities');
    }

    /**
     * Store a newly created activity in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate activity creation form
        $request->validate([
            'admin_name' => 'required|string|max:255',
            'activity_name' => 'required|string|max:255',
            'activity_date' => 'required|date|after_or_equal:today',
            'number_of_participants' => 'required|integer|min:0|max:10000',
            'description' => 'required|string|min:10|max:1000',
        ], [
            'activity_name.required' => 'Activity name is required.',
            'activity_name.max' => 'Activity name cannot exceed 255 characters.',
            'activity_date.required' => 'Activity date is required.',
            'activity_date.after_or_equal' => 'Activity date must be today or a future date.',
            'number_of_participants.required' => 'Number of participants is required.',
            'number_of_participants.integer' => 'Number of participants must be a whole number.',
            'number_of_participants.min' => 'Number of participants cannot be negative.',
            'number_of_participants.max' => 'Number of participants cannot exceed 10,000.',
            'description.required' => 'Description is required.',
            'description.min' => 'Description must be at least 10 characters long.',
            'description.max' => 'Description cannot exceed 1000 characters.',
        ]);
        // Create the activity
        AdminActivity::create($request->all());
        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity created successfully!');
    }

    /**
     * Display the specified activity details.
     *
     * @param  AdminActivity  $adminActivity
     * @return \Illuminate\Contracts\View\View
     */
    public function show(AdminActivity $adminActivity)
    {
        // Show details for a specific activity
        return view('admin.activities.show', compact('adminActivity'));
    }

    /**
     * Show the form for editing the specified activity.
     *
     * @param  AdminActivity  $adminActivity
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(AdminActivity $adminActivity)
    {
        // Show the edit activity form
        return view('admin.activities-edit', compact('adminActivity'));
    }

    /**
     * Update the specified activity in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  AdminActivity  $activity
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, AdminActivity $activity)
    {
        // Validate activity update form
        $request->validate([
            'admin_name' => 'required|string|max:255',
            'activity_name' => 'required|string|max:255',
            'activity_date' => 'required|date',
            'number_of_participants' => 'required|integer|min:0|max:10000',
            'description' => 'required|string|min:10|max:1000',
        ], [
            'activity_name.required' => 'Activity name is required.',
            'activity_name.max' => 'Activity name cannot exceed 255 characters.',
            'activity_date.required' => 'Activity date is required.',
            'number_of_participants.required' => 'Number of participants is required.',
            'number_of_participants.integer' => 'Number of participants must be a whole number.',
            'number_of_participants.min' => 'Number of participants cannot be negative.',
            'number_of_participants.max' => 'Number of participants cannot exceed 10,000.',
            'description.required' => 'Description is required.',
            'description.min' => 'Description must be at least 10 characters long.',
            'description.max' => 'Description cannot exceed 1000 characters.',
        ]);
        // Update the activity
        $activity->update($request->all());
        // Return JSON if requested, otherwise redirect
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Activity updated successfully!'
            ]);
        }
        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity updated successfully!');
    }

    /**
     * Mark an activity as completed.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function markAsCompleted($id)
    {
        try {
            // Find the activity and mark as completed
            $activity = AdminActivity::findOrFail($id);
            $activity->status = 'completed';
            $activity->save();
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Activity '{$activity->activity_name}' marked as completed!"
                ]);
            }
            return redirect()->back()->with('success', "Activity '{$activity->activity_name}' marked as completed!");
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error marking activity as completed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Error marking activity as completed: ' . $e->getMessage());
        }
    }

    /**
     * Get participant count for an activity (AJAX/API).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getParticipantCount($id)
    {
        try {
            // Find the activity and return participant counts
            $activity = AdminActivity::findOrFail($id);
            return response()->json([
                'success' => true,
                'current_participants' => $activity->current_participants,
                'max_participants' => $activity->number_of_participants
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Activity not found'
            ], 404);
        }
    }

    /**
     * Remove the specified activity from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        \Log::info('Destroy called', ['request_method' => request()->method(), 'all' => request()->all(), 'id' => $id]);
        $adminActivity = AdminActivity::find($id);
        \Log::info('AdminActivity model', ['id' => $id, 'found' => $adminActivity ? true : false]);
        if (!$adminActivity) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Activity not found.'], 404);
            }
            return redirect()->route('admin.activities.index')->with('error', 'Activity not found.');
        }
        try {
            $activityId = $adminActivity->id;
            $activityName = $adminActivity->activity_name;
            // Log the deletion attempt
            \Log::info("Attempting to delete activity: ID {$activityId}, Name: {$activityName}");
            // Delete the activity
            $deleted = $adminActivity->delete();
            // Verify deletion
            $checkActivity = AdminActivity::find($activityId);
            if ($checkActivity) {
                throw new \Exception("Activity still exists after deletion attempt");
            }
            \Log::info("Activity deleted successfully: ID {$activityId}, Name: {$activityName}");
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true, 
                    'message' => "Activity '{$activityName}' deleted successfully!",
                    'deleted_id' => $activityId
                ]);
            }
            return redirect()->route('admin.activities.index')
                ->with('success', "Activity '{$activityName}' deleted successfully from database!");
        } catch (\Exception $e) {
            \Log::error("Error deleting activity: " . $e->getMessage());
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Error deleting activity: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('admin.activities.index')
                ->with('error', 'Error deleting activity from database: ' . $e->getMessage());
        }
    }

    // =====================
    // API Methods
    // =====================

    /**
     * Get participants for a specific activity (API).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getParticipants($id)
    {
        try {
            // Get activity and its participants (with user info)
            $activity = AdminActivity::findOrFail($id);
            $participants = $activity->students()->with('user')->get();
            return response()->json([
                'success' => true,
                'activity' => $activity,
                'participants' => $participants
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Activity not found'
            ], 404);
        }
    }

    /**
     * Get dashboard statistics for admin (API).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDashboardStats()
    {
        try {
            // Gather stats for dashboard widgets
            $totalActivities = AdminActivity::count();
            $upcomingActivities = AdminActivity::where('status', 'upcoming')->count();
            $completedActivities = AdminActivity::where('status', 'completed')->count();
            $totalParticipants = \App\Models\User::where('role', 'student')->count();
            return response()->json([
                'success' => true,
                'stats' => [
                    'total_activities' => $totalActivities,
                    'upcoming_activities' => $upcomingActivities,
                    'completed_activities' => $completedActivities,
                    'total_participants' => $totalParticipants
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching dashboard stats: ' . $e->getMessage()
            ], 500);
        }
    }
}

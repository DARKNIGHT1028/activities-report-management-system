<?php
// =============================
// AdminController.php
// Controller for admin dashboard and statistics
// =============================
// Sections:
// - dashboard(): Admin dashboard
// =============================

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminActivity;

/**
 * Controller for admin dashboard and statistics.
 */
class AdminController extends Controller
{
    /**
     * Show the admin dashboard with activity stats and lists.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function dashboard()
    {
        // Get upcoming activities (status = upcoming)
        $upcomingActivities = AdminActivity::where('status', 'upcoming')
            ->orderBy('activity_date', 'asc')
            ->limit(5)
            ->get();

        // Get completed activities (status = completed)
        $completedActivities = AdminActivity::where('status', 'completed')
            ->orderBy('activity_date', 'desc')
            ->limit(5)
            ->get();

        // Get statistics
        $totalActivities = AdminActivity::count();
        $upcomingCount = AdminActivity::where('status', 'upcoming')->count();
        $completedCount = AdminActivity::where('status', 'completed')->count();
        $totalParticipants = AdminActivity::sum('current_participants');

        return view('admin.admin', compact(
            'upcomingActivities', 
            'completedActivities', 
            'totalActivities', 
            'upcomingCount', 
            'completedCount', 
            'totalParticipants'
        ));
    }
} 
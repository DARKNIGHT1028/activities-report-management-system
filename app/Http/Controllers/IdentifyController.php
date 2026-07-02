<?php
// =============================
// IdentifyController.php
// Controller for user/admin identification (forgot password flow)
// =============================
// Sections:
// - showForm(): Show identify form
// - handleForm(): Handle identify form
// =============================

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;

/**
 * Controller for user/admin identification (forgot password flow).
 */
class IdentifyController extends Controller
{
    /**
     * Show the identify form (forgot password step 1).
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showForm()
    {
        return view('auth.identify');
    }

    /**
     * Handle the identify form submission, determine user role, and store in session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function handleForm(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
        $email = $request->email;
        $role = null;
        // Try to find user in users table
        $user = User::where('email', $email)->first();
        if ($user) {
            $role = 'student';
        } else {
            // Try to find user in admins table
            $user = Admin::where('email', $email)->first();
            if ($user) {
                $role = 'admin';
            }
        }
        if (!$user) {
            return back()->withErrors(['email' => 'No user or admin found with this email.']);
        }
        // Store the found email, name, and detected role in the session and redirect to password.form
        session([
            'reset_email' => $user->email,
            'reset_name' => $user->name,
            'reset_role' => $role,
        ]);
        return redirect()->route('password.form');
    }
} 
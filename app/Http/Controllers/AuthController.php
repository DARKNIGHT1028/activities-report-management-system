<?php
// =============================
// AuthController.php
// Controller for authentication (login, register, logout) for students and admins
// =============================
// Sections:
// - login(), showLoginForm(), showRegisterForm(), register(), logout(): Student auth
// - showAdminLoginForm(), adminLogin(), adminLogout(), dashboard(): Admin auth
// - showAdminRegisterForm(), adminRegister(): Admin registration
// - apiLogin(), apiRegister(): API endpoints
// =============================

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Admin;

/**
 * Controller for handling authentication for students and admins (web and API).
 */
class AuthController extends Controller
{
    /**
     * Handle student login (web).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validate login credentials
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        // Attempt login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            // Redirect based on user role
            if ($user->role === 'student') {
                return redirect()->intended('/student');
            } else if ($user->role === 'admin') {
                return redirect()->intended('/admin');
            }
            // Default redirect
            return redirect('/');
        }
        // Login failed
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    /**
     * Show the login form (web).
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Show the registration form (web).
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle student registration (web).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // Custom email uniqueness check across both users and admins
        $email = $request->input('email');
        $roles = [];
        if (\App\Models\User::where('email', $email)->exists()) {
            $roles[] = 'student';
        }
        if (\App\Models\Admin::where('email', $email)->exists()) {
            $roles[] = 'admin';
        }
        if (!empty($roles)) {
            $roleList = implode(' and ', $roles);
            return back()->withErrors([
                'email' => "This email is already registered as: $roleList. Please use a different email."
            ])->withInput($request->except('password'));
        }
        // Validate registration form
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z\s\t\n\r]+$/'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:student,admin'],
        ], [
            'name.regex' => 'The name field may only contain letters and spaces.',
        ]);
        // Register as admin or student
        if ($validated['role'] === 'admin') {
            $admin = \App\Models\Admin::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
            ]);
            Auth::guard('admin')->login($admin);
            return redirect('/admin');
        } else {
            $user = \App\Models\User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'role' => $validated['role'],
            ]);
            Auth::login($user);
            return redirect('/student');
        }
    }

    /**
     * Handle logout (web).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    /**
     * Show the admin login form (web).
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showAdminLoginForm()
    {
        $notifications = [
            'totalUpcomingEvents' => 0,
            'todayRegistrations' => 0,
            'upcomingEvents' => collect([]),
            'recentRegistrations' => collect([]),
        ];
        return view('admin.admin', compact('notifications'));
    }

    /**
     * Handle admin login (web).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (\Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }
        return back()->withErrors(['email' => 'Invalid admin credentials']);
    }

    /**
     * Handle admin logout (web).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminLogout(Request $request)
    {
        \Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }

    /**
     * Show the admin dashboard (web).
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function dashboard()
    {
        $notifications = [
            'totalUpcomingEvents' => 0,
            'todayRegistrations' => 0,
            'upcomingEvents' => collect([]),
            'recentRegistrations' => collect([]),
        ];
        return view('admin.admin', compact('notifications'));
    }

    /**
     * Show the admin registration form (web).
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showAdminRegisterForm()
    {
        return view('auth.register', ['isAdmin' => true]);
    }

    /**
     * Handle admin registration (web).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function adminRegister(Request $request)
    {
        // Custom email uniqueness check across both users and admins
        $email = $request->input('email');
        $roles = [];
        if (\App\Models\User::where('email', $email)->exists()) {
            $roles[] = 'student';
        }
        if (\App\Models\Admin::where('email', $email)->exists()) {
            $roles[] = 'admin';
        }
        if (!empty($roles)) {
            $roleList = implode(' and ', $roles);
            return back()->withErrors([
                'email' => "This email is already registered as: $roleList. Please use a different email."
            ])->withInput($request->except('password'));
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z\s\t\n\r]+$/'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.regex' => 'The name field may only contain letters and spaces.',
        ]);
        $admin = \App\Models\Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);
        Auth::guard('admin')->login($admin);
        return redirect('/admin');
    }

    // =====================
    // API Methods
    // =====================

    /**
     * Handle API login (returns token).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }
        $token = $user->createToken('auth-token')->plainTextToken;
        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token
        ]);
    }

    /**
     * Handle API registration (returns token).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiRegister(Request $request)
    {
        // Custom email uniqueness check across both users and admins
        $email = $request->input('email');
        $roles = [];
        if (\App\Models\User::where('email', $email)->exists()) {
            $roles[] = 'student';
        }
        if (\App\Models\Admin::where('email', $email)->exists()) {
            $roles[] = 'admin';
        }
        if (!empty($roles)) {
            $roleList = implode(' and ', $roles);
            return response()->json([
                'success' => false,
                'message' => "This email is already registered as: $roleList. Please use a different email."
            ], 422);
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:student,admin',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'password_confirmation' => $request->password_confirmation,
            'role' => $request->role,
        ]);
        $token = $user->createToken('auth-token')->plainTextToken;
        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'user' => $request->except(['password', 'password_confirmation']),
            'token' => $token
        ], 201);
    }
} 
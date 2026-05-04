<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; // Essential for Session Management

class AuthController extends Controller
{
    /**
     * Display the stylized login form.
     */
    public function showLogin()
    {
        // If user is already logged in, send them to dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        return view('login');
    }

    /**
     * Handle Login/Registration logic.
     * Industry Term: Authentication & Persistence Layer
     */
    public function login(Request $request)
    {
        // 1. Data Validation
        $data = $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        try {
            // 2. Persistence (Creating the User)
            $uniqueEmail = $data['username'] . '_' . time() . '@example.com';

            $user = User::create([
                'name'     => $data['username'],
                'email'    => $uniqueEmail, 
                'password' => $data['password'], // Automatically hashed by User Model cast
            ]);

            // 3. State Management: LOG THE USER IN
            // This creates the session cookie in the browser
            Auth::login($user);

            // 4. Redirection: Move the user to the private area
            return redirect()->route('dashboard')->with('success', 'Logged in successfully!');

        } catch (\Exception $e) {
            Log::error("Auth Failure: " . $e->getMessage());
            return back()->withErrors(['db_error' => 'Database connection failed.']);
        }
    }

    /**
     * Handle Logout
     * Industry Term: Session Termination
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

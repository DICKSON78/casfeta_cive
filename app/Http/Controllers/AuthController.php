<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Member;
use App\Models\Role;
use App\Models\Jumuiya;

class AuthController extends Controller
{
    // Show login form
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // Handle login
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ], [
            'email.required' => 'Tafadhali ingiza namba ya kadi au barua pepe',
            'password.required' => 'Tafadhali ingiza nywila',
        ]);

        $remember = $request->has('remember');

        // Get login input
        $login = trim($request->input('email'));

        // Determine login method and get correct email for authentication
        if (preg_match('/^CASFETA-\d{4}-\d{4}$/i', $login)) {
            // Input is CASFETA member number - convert to email format
            $memberNumber = strtoupper($login);
            $email = $memberNumber . '@casfeta.org';
            $user = User::where('email', $email)->first();

            if ($user) {
                $credentials['email'] = $user->email;
            } else {
                $credentials['email'] = $email; // Will fail but with correct error
            }
        } elseif (preg_match('/^T\d{2}-03-\d{4}$/i', $login)) {
            // Input is UDOM CIVE/TYY member number - convert to email format
            $memberNumber = strtoupper($login);
            $email = $memberNumber . '@casfeta.org';
            $user = User::where('email', $email)->first();

            if ($user) {
                $credentials['email'] = $user->email;
            } else {
                $credentials['email'] = $email; // Will fail but with correct error
            }
        } elseif (preg_match('/^KKKT-AGAPE-\d{4}-\d{4}$/i', $login)) {
            // Input is old KKKT-AGAPE member number - use it directly as email (legacy format)
            // Also check for legacy users with @kkkt-agape.org format
            $memberNumber = strtoupper($login);
            $user = User::where('email', $memberNumber)->first();

            if (!$user) {
                // Check legacy format
                $user = User::where('email', $memberNumber . '@kkkt-agape.org')->first();
            }

            if (!$user) {
                // Find via member relationship
                $member = Member::where('member_number', $memberNumber)->first();
                if ($member && $member->user) {
                    $user = $member->user;
                }
            }

            if ($user) {
                $credentials['email'] = $user->email;
            } else {
                $credentials['email'] = $memberNumber; // Will fail but with correct error
            }
        } elseif (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            // Input is email - check if it's in User table or Member table
            $user = User::where('email', $login)->first();

            if (!$user) {
                // Check if email is in Member table
                $member = Member::where('email', $login)->first();
                if ($member && $member->user) {
                    $credentials['email'] = $member->user->email;
                }
            }
            // If found directly in User table, credentials['email'] stays as is
        }

        if (Auth::attempt($credentials, $remember)) {
            // Check if user is active
            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akaunti yako bado haijaidhinishwa. Tafadhali wasiliana na msimamizi wa kanisa.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            // Update last login
            Auth::user()->update(['last_login_at' => now()]);

            return redirect()->intended(route('dashboard'))->with('success', 'Umefanikiwa kuingia!');
        }

        return back()->withErrors([
            'email' => 'Namba ya kadi/barua pepe au nywila si sahihi.',
        ])->onlyInput('email');
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Clear browser cache to prevent back button access after logout
        return redirect()->route('login')
            ->with('success', 'Umetoka nje salama')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    // Show forgot password form
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Send password reset link
    public function sendResetLink(Request $request)
    {
        $validator = validator($request->all(), [
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Tafadhali ingiza barua pepe',
            'email.email' => 'Barua pepe si sahihi',
            'email.exists' => 'Barua pepe hii haijasajiliwa kwenye mfumo',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first('email'),
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $email = $request->email;

        // Delete any existing tokens for this email
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        // Generate new token
        $token = Str::random(64);

        // Store the token
        DB::table('password_reset_tokens')->insert([
            'email' => $email,
            'token' => Hash::make($token),
            'created_at' => Carbon::now()
        ]);

        // For now, we'll show the token in the success message (since email isn't configured)
        // In production, you would send an email with the reset link
        $resetUrl = route('password.reset', $token) . '?email=' . urlencode($email);

        $message = 'Kiungo cha kubadilisha nenosiri kimetayarishwa. Kwa sababu mfumo wa barua pepe haujaundwa, tafadhali tumia kiungo hiki: ' . $resetUrl;

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kiungo cha kubadilisha nenosiri kimetumwa. Angalia barua pepe yako.',
                'reset_url' => $resetUrl // Remove this in production
            ]);
        }

        return back()->with('success', $message);
    }

    // Show reset password form
    public function showResetForm($token)
    {
        $email = request()->query('email');
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email
        ]);
    }

    // Handle password reset
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.required' => 'Barua pepe inahitajika',
            'email.email' => 'Barua pepe si sahihi',
            'email.exists' => 'Barua pepe hii haijasajiliwa',
            'password.required' => 'Nenosiri jipya linahitajika',
            'password.min' => 'Nenosiri lazima liwe na herufi 6 au zaidi',
            'password.confirmed' => 'Nenosiri hazilingani',
        ]);

        // Find the password reset record
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$resetRecord) {
            return back()->withErrors(['email' => 'Kiungo cha kubadilisha nenosiri si sahihi au kimepitwa na wakati.']);
        }

        // Check if token is valid
        if (!Hash::check($request->token, $resetRecord->token)) {
            return back()->withErrors(['email' => 'Kiungo cha kubadilisha nenosiri si sahihi.']);
        }

        // Check if token has expired (1 hour)
        if (Carbon::parse($resetRecord->created_at)->addHour()->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Kiungo cha kubadilisha nenosiri kimepitwa na wakati. Tafadhali omba kiungo kipya.']);
        }

        // Update user password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete the reset token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Nenosiri limebadilishwa! Tafadhali ingia na nenosiri lako jipya.');
    }

    // Show registration form
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $jumuiyas = Jumuiya::with('leader')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('auth.register', compact('jumuiyas'));
    }

    // Handle member self-registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            // Personal Information
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:Mme,Mke',
            'church' => 'required|string|max:100',

            // Contact Information
            'phone' => 'required|string|max:20|unique:members,phone',
            'email' => 'nullable|email|max:255|unique:users,email',

            // Academic Information
            'year_of_study' => 'required|integer|in:1,2,3,4',
            'course_program' => 'nullable|string|max:255',
            'university' => 'nullable|string|max:255',
            'room_number' => 'nullable|string|max:100',
            'jumuiya_id' => 'nullable|exists:jumuiyas,id',
        ], [
            'first_name.required' => 'Jina la kwanza linahitajika',
            'last_name.required' => 'Jina la mwisho linahitajika',
            'phone.required' => 'Namba ya simu inahitajika',
            'phone.unique' => 'Namba hii ya simu imeshasajiliwa',
            'email.unique' => 'Barua pepe hii imeshasajiliwa',
            'gender.required' => 'Jinsia inahitajika',
            'church.required' => 'Tafadhali chagua kanisa',
            'year_of_study.required' => 'Tafadhali chagua mwaka wa masomo',
            'jumuiya_id.exists' => 'Seli uliyochagua haipo',
        ]);

        // Capitalize names properly (Title Case)
        $firstName = ucwords(strtolower(trim($validated['first_name'])));
        $middleName = $validated['middle_name'] ? ucwords(strtolower(trim($validated['middle_name']))) : null;
        $lastName = ucwords(strtolower(trim($validated['last_name'])));

        // Generate member number automatically
        $year = date('Y');
        $lastMember = Member::where('member_number', 'like', "CASFETA-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        $sequence = 1;
        if ($lastMember) {
            $parts = explode('-', $lastMember->member_number);
            $sequence = isset($parts[2]) ? intval($parts[2]) + 1 : 1;
        }

        $memberNumber = 'CASFETA-' . $year . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

        // Get or create member role
        $memberRole = Role::where('slug', 'mwanafunzi')->orWhere('slug', 'mwanachama')->first();

        // Use member number as login identifier (stored in email field)
        // Real email is stored only in member table
        $loginEmail = $memberNumber;

        // Auto-generate password from last name (lowercase)
        $autoPassword = strtolower(trim($lastName));

        // Build full name with proper capitalization
        $fullName = $firstName . ($middleName ? ' ' . $middleName : '') . ' ' . $lastName;

        // Create user account (active immediately)
        $user = User::create([
            'name' => $fullName,
            'email' => $loginEmail, // Member number as login identifier
            'password' => Hash::make($autoPassword),
            'password_changed' => false, // Default password - user must change it
            'role_id' => $memberRole?->id,
            'is_active' => true, // Active immediately
        ]);

        // Create member record with student fields
        Member::create([
            'member_number' => $memberNumber,
            'first_name' => $firstName,
            'middle_name' => $middleName,
            'last_name' => $lastName,
            'gender' => $validated['gender'],
            'church' => $validated['church'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'year_of_study' => $validated['year_of_study'],
            'course_program' => $validated['course_program'] ?? null,
            'university' => $validated['university'] ?? null,
            'room_number' => $validated['room_number'] ?? null,
            'membership_year' => date('Y'),
            'jumuiya_id' => $validated['jumuiya_id'] ?? null,
            'is_active' => true, // Active immediately
            'user_id' => $user->id,
        ]);

        $loginInfo = 'Unaweza kuingia kwa kutumia namba yako: ' . $memberNumber;
        if (!empty($validated['email'])) {
            $loginInfo .= ' au barua pepe yako: ' . $validated['email'];
        }

        return redirect()->route('login')->with('success',
            "Usajili umefanikiwa! Namba yako ya mwanafunzi ni: {$memberNumber}. " .
            "Nenosiri lako ni: {$autoPassword} (jina \"{$lastName}\" kwa herufi ndogo). " .
            "{$loginInfo}. " .
            "Unaweza kuingia sasa hivi!"
        );
    }
}

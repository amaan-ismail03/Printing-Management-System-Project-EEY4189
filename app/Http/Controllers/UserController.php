<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Handles authentication (login/logout), account registration, profile editing/updating
class UserController extends Controller
{
    // Authenticate by name and password, regenerate session on success or return validation errors
    public function login(Request $request) {
        $incomingFields = $request->validate([
            'loginname' => 'required',
            'loginpassword' => 'required'
        ], [
            'loginname.required' => 'Please enter your name.',
            'loginpassword.required' => 'Please enter your password.',
        ]);

        if (auth()->attempt(['name' => $incomingFields['loginname'], 'password' => $incomingFields['loginpassword']])) {
            $request->session()->regenerate();
            return redirect('/home');
        }
        return back()->withErrors(['login_error' => 'Invalid name or password. Please try again.'])->onlyInput('loginname');
    }

    // End current session and return to landing page
    public function logout() {
        auth()->logout();
        return redirect('/');
    }

    // Validate new account fields, create user, and log in
    public function register(Request $request) {
        $incomingFields = $request->validate([
            'name' => ['required', 'min:3', 'max:10',],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'min:8', 'max:200', 'confirmed'],
            'address' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'phone_number' => 'required|string|max:20',
        ], [
            'name.required' => 'Full name is required.',
            'name.min' => 'Full name must be at least 3 characters.',
            'name.max' => 'Full name must not exceed 10 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password and confirm password do not match.',
            'address.required' => 'Address is required.',
            'postal_code.required' => 'Postal code is required.',
            'phone_number.required' => 'Phone number is required.',
        ]);

        $incomingFields['password'] = bcrypt($incomingFields['password']);
        $user = User::create($incomingFields);
        auth()->login($user);
        return redirect('/home');
    }

    // Load profile edit form with current user details
    public function edit() {
        return view('/edit-profile', ['user' => auth()->user()]);
    }

    // Updated user's profile details
    public function update(Request $request) {

        $user = auth()->user();

        $incomingFields = $request->validate([
            'name' => ['required', 'min:3', 'max:10',],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)], // Allows the user to keep there current email because of email uniqu validation
            'address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);

        $user->update($incomingFields);
        return redirect('/my_profile');
    }
}

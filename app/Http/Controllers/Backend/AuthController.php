<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
        $login = $request->input('username');
        $password = $request->input('password');
        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $fieldType => $login,
            'password' => $password,
            'status' => '1'
        ];
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $user->login_date = Carbon::now('Asia/Manila');
            $user->save();
            $request->session()->regenerate();
            // Always send to dashboard respecting intended URL
            return redirect()->intended(route('admin.dashboard'));
        }
        return back()->withErrors(['login' => 'Invalid credentials.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    public function storeUser(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username',
            'password' => ['required', 'string', 'same:confirmpassword', Password::min(10)->mixedCase()->numbers()],
        ]);
        User::create([
            'name' => $request->full_name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'upload_by' => Auth::id(),
            'edit_by' => Auth::id(),
            'status' => 1,
        ]);

        return redirect()->route('admin.users')->with('success', 'User added successfully.');
    }
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|string|unique:users,username,' . $id,
        ];

        if ($request->filled('password')) {
            $confirmRule = $request->has('confirmpassword') ? 'same:confirmpassword' : 'confirmed';
            $rules['password'] = ['required', 'string', 'min:6', $confirmRule];
        }

        $request->validate($rules, [
            'password.same' => 'The password confirmation does not match.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        $data = [
            'name' => $request->full_name,
            'email' => $request->email,
            'username' => $request->username,
            'edit_by' => Auth::id(),
        ];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }
    public function trashUser(Request $request)
    {
        $user = User::find($request->id);
        if ($user) {
            $user->status = 2;
            $user->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function recoverUser(Request $request)
    {
        $user = User::find($request->id);
        if ($user) {
            $user->status = 1;
            $user->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user) {
            $user->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
}

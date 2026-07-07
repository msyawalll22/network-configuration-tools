<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Show the user's profile page.
     */
    public function show()
    {
        return view('profile');
    }

    /**
     * Handle avatar upload or internet preset selection.
     */
    public function updateAvatar(Request $request)
    {
        $user = Auth::user();

        // Validation (optional, but good practice)
        $request->validate([
            'avatar' => 'nullable|image|max:2048', // 2MB max
            'preset_avatar' => 'nullable|url',
        ]);

        // Handle uploaded image
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = uniqid('avatar_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/avatars'), $filename);
            $user->avatar = $filename;
        }

        // If user selected a preset avatar (will override upload)
        if ($request->filled('preset_avatar')) {
            $user->avatar = $request->preset_avatar;
        }

        $user->save();

        return back()->with('success', 'Avatar updated successfully.');
    }
}

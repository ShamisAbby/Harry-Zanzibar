<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** The signed-in admin's own account: details, profile picture and password. */
class ProfileController extends Controller
{
    public function edit()
    {
        return view('admin.profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:40',
            'avatar' => 'nullable|image|max:4096',
            'avatar_media' => 'nullable|integer|exists:media_files,id',
            'remove_avatar' => 'nullable|boolean',
        ], [
            'avatar.image' => 'The profile picture must be an image (JPG, PNG or WebP).',
            'avatar.max' => 'The profile picture can be at most 4 MB.',
        ]);

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
        ]);

        // New upload or library pick wins; otherwise "remove" clears it.
        // The old file stays in the Media Library.
        if ($avatar = MediaLibrary::fromRequest($request, 'avatar', 'avatars')) {
            $user->avatar = $avatar;
        } elseif ($request->boolean('remove_avatar')) {
            $user->avatar = null;
        }

        $user->save();

        return redirect()->route('admin.profile.edit')->with('success', 'Your profile has been updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Your current password is not correct.',
            'password.confirmed' => 'The new passwords do not match.',
        ]);

        $request->user()->update(['password' => $request->input('password')]);

        return redirect()->route('admin.profile.edit')->with('success', 'Your password has been changed.');
    }
}

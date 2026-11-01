<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Admin;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = $user->getProfileRecord();

        return view('profile.edit', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $oldEmail = $user->email;
        $validated = $request->validated();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['theme'])) {
            $user->theme = $validated['theme'];
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // Update corresponding Client or Admin profile record
        $profile = $user->isAdmin()
            ? Admin::firstOrNew(['email' => $oldEmail])
            : Client::firstOrNew(['email' => $oldEmail]);

        $profile->name = $user->name;
        $profile->email = $user->email;
        $profile->contact = $request->input('contact');
        $profile->native = $request->input('native');
        $profile->gender = $request->input('gender');

        $birthVal = $request->input('birth_date');
        if ($user->isAdmin()) {
            $profile->birth = $birthVal;
        } else {
            $profile->birth_date = $birthVal;
        }

        if ($request->hasFile('profile_photo')) {
            // Delete old file if exists and local
            if (!empty($profile->profile) && Storage::disk('public')->exists($profile->profile)) {
                Storage::disk('public')->delete($profile->profile);
            }
            $path = $request->file('profile_photo')->store('avatars', 'public');
            $profile->profile = $path;
        }

        $profile->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Quickly update user theme preference.
     */
    public function updateTheme(Request $request): JsonResponse
    {
        $request->validate([
            'theme' => ['required', 'string', 'in:light,dark,system,ocean'],
        ]);

        $user = $request->user();
        $user->theme = $request->theme;
        $user->save();

        return response()->json([
            'success' => true,
            'theme' => $user->theme,
        ]);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Also clean up client/admin profile record
        if ($user->isAdmin()) {
            Admin::where('email', $user->email)->delete();
        } else {
            Client::where('email', $user->email)->delete();
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

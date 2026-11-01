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

    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = $user->getProfileRecord();

        return view('profile.edit', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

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

        $profile = $user->isAdmin()
            ? (Admin::where('email', $oldEmail)->first() ?? Admin::where('email', $user->email)->first() ?? new Admin())
            : (Client::where('email', $oldEmail)->first() ?? Client::where('email', $user->email)->first() ?? new Client());

        $profile->name = $user->name;
        $profile->email = $user->email;
        $profile->contact = $request->filled('contact') ? $request->input('contact') : null;
        $profile->native = $request->filled('native') ? $request->input('native') : null;
        $profile->gender = $request->filled('gender') ? $request->input('gender') : null;

        $birthVal = $request->filled('birth_date') ? $request->input('birth_date') : null;
        if ($user->isAdmin()) {
            $profile->birth = $birthVal;
        } else {
            $profile->birth_date = $birthVal;
        }

        if ($request->hasFile('profile_photo')) {
            if (!empty($profile->profile) && Storage::disk('public')->exists($profile->profile)) {
                Storage::disk('public')->delete($profile->profile);
            }
            $path = $request->file('profile_photo')->store('avatars', 'public');
            $profile->profile = $path;
        }

        $profile->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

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

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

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

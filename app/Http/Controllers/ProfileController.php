<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * =============================
     * USER PROFILE
     * =============================
     */

    // ==============================
    // TAMPILKAN PROFIL USER
    // ==============================
    public function show(Request $request): View
    {
        $user = $request->user();
        $leftMenuActive = 'profil';
        $pageTitle = 'Profil';
        $pageBreadcrumb = ['Profil'];

        $isProfileComplete = !is_null($user->address);

        return view('profile.profile', compact(
            'user',
            'leftMenuActive',
            'pageTitle',
            'pageBreadcrumb',
            'isProfileComplete'
        ));
    }

    // ==============================
    // HALAMAN EDIT PROFIL USER
    // ==============================
    public function edit(Request $request): View
    {
        $leftMenuActive = 'profil';
        $pageTitle = 'Edit Profil';
        $pageBreadcrumb = [['Profil', route('profile.show')], 'Edit'];

        return view('profile.profile', [
            'user' => $request->user(),
            'leftMenuActive' => $leftMenuActive,
            'pageTitle' => $pageTitle,
            'pageBreadcrumb' => $pageBreadcrumb,
            'isProfileComplete' => !is_null($request->user()->address),
        ]);
    }

    // ==============================
    // UPDATE PROFIL (UMUM)
    // ==============================
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        // Reset verifikasi email jika email diubah
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.show')->with('status', 'profile-updated');
    }

    // ==============================
    // UPDATE BASIC INFO
    // ==============================
    public function updateBasic(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        $request->user()->update($request->only('name', 'address'));

        return Redirect::route('profile.show')->with('status', 'basic-updated');
    }

    // ==============================
    // UPDATE CONTACT INFO
    // ==============================
    public function updateContact(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        $request->user()->update($request->only('phone', 'email'));

        return Redirect::route('profile.show')->with('status', 'contact-updated');
    }

    // ==============================
    // UPDATE EXPERIENCE
    // ==============================
    public function updateExperience(Request $request): RedirectResponse
    {
        $request->validate([
            'experience' => 'nullable|string',
        ]);

        $request->user()->update($request->only('experience'));

        return Redirect::route('profile.show')->with('status', 'experience-updated');
    }

    // ==============================
    // UPDATE EDUCATION
    // ==============================
    public function updateEducation(Request $request): RedirectResponse
    {
        $request->validate([
            'education' => 'nullable|string',
        ]);

        $request->user()->update($request->only('education'));

        return Redirect::route('profile.show')->with('status', 'education-updated');
    }

    // ==============================
    // UPDATE SKILLS
    // ==============================
    public function updateSkills(Request $request): RedirectResponse
    {
        $request->validate([
            'skills' => 'nullable|string',
        ]);

        $request->user()->update($request->only('skills'));

        return Redirect::route('profile.show')->with('status', 'skills-updated');
    }

    // ==============================
    // UPDATE INTERESTS (POSISI & LOKASI)
    // ==============================
    public function updateInterests(Request $request): RedirectResponse
    {
        $request->validate([
            'positions' => 'nullable|array',
            'positions.*' => 'string|max:255',
            'locations' => 'nullable|array',
            'locations.*' => 'string|max:255',
        ]);

        $request->user()->update([
            'positions' => $request->positions ? json_encode($request->positions) : null,
            'locations' => $request->locations ? json_encode($request->locations) : null,
        ]);

        return Redirect::route('profile.show')->with('status', 'interests-updated');
    }

    // ==============================
    // UPDATE CV / RESUME
    // ==============================
    public function updateCv(Request $request): RedirectResponse
    {
        $request->validate([
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('cv')) {
            $path = $request->file('cv')->store('cv', 'public');
            $request->user()->update(['cv_path' => $path]);
        }

        return Redirect::route('profile.show')->with('status', 'cv-updated');
    }

    // ==============================
    // HAPUS AKUN USER
    // ==============================
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

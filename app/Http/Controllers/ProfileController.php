<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $profile = $request->user()->profile;
        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'phone' => ['nullable','string','max:25'],
            'city' => ['nullable','string','max:100'],
            'state' => ['nullable','string','max:100'],
            'education_level' => ['nullable','string','max:100'],
            'qualification' => ['nullable','string','max:255'],
            'career_goal' => ['nullable','string','max:1000'],
        ]);
        $request->user()->profile()->updateOrCreate([], $data);
        return back()->with('status', 'Profile updated successfully.');
    }
}

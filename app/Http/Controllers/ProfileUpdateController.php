<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileUpdateController extends Controller
{
    public function edit()
    {
        if (auth()->user()->role !== 'siswa') {
            return redirect()->route('dashboard');
        }

        return view('profile.edit-identity');
    }

    public function update(Request $request)
    {
        if (auth()->user()->role !== 'siswa') {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'identifier_number' => 'required|string|max:50',
            'kelas' => 'required|string|max:20',
            'jurusan' => 'required|string|max:100',
        ]);

        auth()->user()->update([
            'name' => $request->name,
            'identifier_number' => $request->identifier_number,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
        ]);

        $request->session()->put('identity_completed', true);

        return redirect()->route('dashboard')->with('status', 'profile-updated');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profil', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'phone' => ['required', 'regex:/^[0-9+ \-]{9,20}$/'],
            'address' => 'required|max:500',
        ], ['phone.regex' => 'Nomor HP hanya boleh angka, minimal 9 digit.']);

        $request->user()->forceFill($data)->save();

        return back()->with('sukses', 'Profil disimpan. Silakan lanjut menyewa.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SignupController extends Controller
{
    public function create()
    {
        return view('signup');
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'username' => 'required|unique:users,username|max:255',
            'password' => 'required|min:6',
            'titre_formation' => 'required|max:255',
            'contenu_formation' => 'required|mimes:pdf|max:2048',
        ]);

        // Upload PDF
        $pdfName = time() . '_' . $request->file('contenu_formation')->getClientOriginalName();
        $request->file('contenu_formation')->storeAs('public/formations', $pdfName);

        // Save New User
        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'titre_formation' => $request->titre_formation,
            'contenu_formation' => $pdfName, // store filename only
        ]);

        return redirect()->route('signup.create')->with('success', 'تم التسجيل بنجاح!');
    }
}

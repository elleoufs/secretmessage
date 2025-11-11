<?php

namespace App\Http\Controllers;

use App\Models\SecretLetter;
use Illuminate\Http\Request;

class GiftController extends Controller
{
    public function index()
    {
        $letters = SecretLetter::orderBy('date', 'desc')->get();
        return view('welcome', compact('letters'));
    }

    public function show($id)
    {
        $letter = SecretLetter::findOrFail($id);
        
        // If letter has password, ALWAYS show locked view
        // No sessions, no remembering, no exceptions
        if ($letter->password) {
            return view('letter-locked', compact('letter'));
        }
        
        return view('letter', compact('letter'));
    }

    public function unlock(Request $request, $id)
    {
        $letter = SecretLetter::findOrFail($id);
        
        // Check password
        if ($letter->password === $request->password) {
            // Show the letter directly without storing anything
            return view('letter', compact('letter'));
        }

        return back()->with('error', 'Incorrect password! Try again 💕');
    }
}
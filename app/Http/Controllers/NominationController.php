<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidate;
use App\Models\Nomination;
use App\Models\Setting;

class NominationController extends Controller
{
    public function create()
    {
        $settings = Setting::first();

        // Check phase and deadline
        if ($settings->phase !== 'nomination' || now()->gt($settings->nomination_deadline)) {
            return redirect()->back()->with('error', 'فترة الترشح مغلقة');
        }

        return view('nominations.create');
    }

    public function store(Request $request)
    {
        $settings = Setting::first();

        // Check if user is candidate
        $user = auth()->user();
        if ($user->role !== 'candidate') {
            return redirect()->back()->with('error', 'Only candidates are allowed to submit nominations.');
        }

        if ($settings->phase !== 'nomination' || now()->gt($settings->nomination_deadline)) {
            return redirect()->back()->with('error', 'فترة الترشح مغلقة');
        }

        if ($user->has_nominated) {
            return redirect()->back()->with('error', 'لقد قمت بالترشح مسبقا');
        }

        $request->validate([
            'pdf_file' => 'required|mimes:pdf|max:2048',
            'cv_file' => 'required|mimes:pdf|max:2048',
        ]);

        // Extract the part before @ from the email
        $username = strstr($user->email, '@', true);
        $timestamp = now()->format('Ymd_His');

        // Create unique file names with timestamp
        $pdfFileName = $username . '_nomination_' . $timestamp . '.' . $request->file('pdf_file')->getClientOriginalExtension();
        $cvFileName  = $username . '_cv_' . $timestamp . '.' . $request->file('cv_file')->getClientOriginalExtension();

        // Store the files with custom names
        $path = $request->file('pdf_file')->storeAs('nominations', $pdfFileName, 'public');
        $cvpath = $request->file('cv_file')->storeAs('cv', $cvFileName, 'public');

        Nomination::create([
            'user_id' => Auth::id(),
            'pdf_path' => $path,
            'cv_path' => $cvpath,
        ]);

        // Mark as nominated
        $user->update(['has_nominated' => true]);

        return redirect()->back()->with('success', 'تم تسليم نموذج الترشح بنجاح');
    }


    // public function nominate(Request $request)
    // {
    //     $user = auth()->user();

    //     if ($user->has_nominated) {
    //         return redirect()->back()->with('error', 'You have already submitted your nomination.');
    //     }

    //     // Validate and store PDF
    //     $request->validate([
    //         'nomination_file' => 'required|mimes:pdf|max:2048',
    //     ]);

    //     $path = $request->file('nomination_file')->store('nominations');

    //     // Mark as nominated
    //     $user->update(['has_nominated' => true]);

    //     return redirect()->back()->with('success', 'Nomination submitted successfully.');
    // }
}

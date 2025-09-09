<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Vote;
use App\Models\Setting;

class VoteController extends Controller
{
    public function showForm()
    {
        $user = auth()->user();

        //if ($user->has_voted) {
          //  return redirect()->route('dashboard')->with('error', 'You have already voted.');
           // //return redirect()->back()->with('error', 'لقد قمت بالتصويت من قبل');
       // }

        // Get all other candidates except the logged-in user
        $candidates = User::where('id', '!=', $user->id)
            ->where('role', '=', 'candidate')
            ->where('has_nominated', '=', true)
            ->with('nomination') // eager load nomination
            ->get();

        return view('votes.create', compact('candidates'));
    }

    public function submitVotes(Request $request)
    {
        $settings = Setting::first();

        if ($settings->phase !== 'voting' || now()->gt($settings->voting_deadline)) {
            return redirect()->back()->with('error', 'فترة التصويت مغلقة');
        }
        
        $user = auth()->user();
        
        if ($user->has_voted) {
            return redirect()->back()->with('error', 'لقد قمت بالتصويت من قبل');
        }

        // Validate selection - exactly 9 votes required
        $request->validate([
            'votes' => 'required|array|size:9',
            'votes.*' => 'exists:users,id'
        ], [
            'votes.size' => 'يجب اختيار 9 مرشحين'
        ]);

        // Save votes
        foreach ($request->votes as $candidateId) {
            \DB::table('votes')->insert([
                'voter_id' => $user->id,
                'candidate_id' => $candidateId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Mark user as voted
        $user->update(['has_voted' => true]);

        return redirect()->back()->with('success', 'تم التصويت بنجاح');
    }

    public function results()
    {
        $results = \DB::table('votes')
            ->join('users', 'votes.candidate_id', '=', 'users.id')
            ->leftJoin('nominations', 'users.id', '=', 'nominations.user_id')
            ->select(
                'users.id',
                'users.name',
                'nominations.pdf_path',
                \DB::raw('COUNT(votes.id) as total_votes')
            )
            ->groupBy('users.id', 'users.name', 'nominations.pdf_path')
            ->orderByDesc('total_votes')
            ->get();

        return view('votes.results', compact('results'));
    }
}

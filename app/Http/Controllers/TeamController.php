<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::where('owner_id', Auth::id())
            ->with(['members', 'projects'])
            ->get();
        
        $userTeams = Team::whereHas('members', function($q) {
            $q->where('user_id', Auth::id());
        })->get();
        
        $allTeams = $teams->merge($userTeams)->unique('id');
        
        return view('teams', compact('allTeams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $team = Team::create([
            'name' => $request->name,
            'owner_id' => Auth::id(),
            'description' => $request->description,
        ]);

        return redirect()->route('teams')->with('success', 'Team berhasil dibuat!');
    }

    public function addMember(Request $request, $id)
    {
        $team = Team::where('owner_id', Auth::id())->findOrFail($id);
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:member,editor,manager',
        ]);

        $team->members()->syncWithoutDetaching([
            $request->user_id => ['role' => $request->role]
        ]);

        return redirect()->route('teams')->with('success', 'Member berhasil ditambahkan!');
    }

    public function removeMember($teamId, $userId)
    {
        $team = Team::where('owner_id', Auth::id())->findOrFail($teamId);
        $team->members()->detach($userId);

        return redirect()->route('teams')->with('success', 'Member berhasil dihapus!');
    }

    public function destroy($id)
    {
        $team = Team::where('owner_id', Auth::id())->findOrFail($id);
        $team->delete();

        return redirect()->route('teams')->with('success', 'Team berhasil dihapus!');
    }
}


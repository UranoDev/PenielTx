<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreTeamMemberRequest;
use App\Http\Requests\Dashboard\UpdateTeamMemberRequest;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $members = TeamMember::ordered()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")
                    ->orWhere('bio', 'like', "%{$search}%")
                    ->orWhere('tag', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.team.index', compact('members', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.team.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeamMemberRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $request->input('sort_order') ?? 0;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('team', 'public');
            $data['photo_path'] = '/storage/'.$path;
        }

        TeamMember::create($data);

        return redirect()
            ->route('dashboard.team.index')
            ->with('success', 'Miembro del equipo creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TeamMember $teamMember)
    {
        return view('dashboard.team.edit', compact('teamMember'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeamMemberRequest $request, TeamMember $teamMember)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->input('sort_order') ?? 0;

        if ($request->hasFile('photo')) {
            // Delete old photo if it exists and is local
            if ($teamMember->photo_path && str_starts_with($teamMember->photo_path, '/storage/')) {
                $oldRelPath = str_replace('/storage/', '', $teamMember->photo_path);
                if (Storage::disk('public')->exists($oldRelPath)) {
                    Storage::disk('public')->delete($oldRelPath);
                }
            }

            $path = $request->file('photo')->store('team', 'public');
            $data['photo_path'] = '/storage/'.$path;
        }

        $teamMember->update($data);

        return redirect()
            ->route('dashboard.team.index')
            ->with('success', 'Miembro del equipo actualizado exitosamente.');
    }
}

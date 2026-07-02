<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreMinistryRequest;
use App\Http\Requests\Dashboard\UpdateMinistryRequest;
use App\Models\Location;
use App\Models\Ministry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MinistryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $ministries = Ministry::with('location')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.ministries.index', compact('ministries', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $locations = Location::where('is_active', true)->get();

        return view('dashboard.ministries.create', compact('locations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMinistryRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('ministries', 'public');
            $data['image_path'] = '/storage/'.$path;
        }

        Ministry::create($data);

        return redirect()
            ->route('dashboard.ministries.index')
            ->with('success', 'Ministerio creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ministry $ministry)
    {
        $locations = Location::where('is_active', true)->get();

        return view('dashboard.ministries.edit', compact('ministry', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMinistryRequest $request, Ministry $ministry)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($ministry->image_path) {
                $oldRelPath = str_replace('/storage/', '', $ministry->image_path);
                if (Storage::disk('public')->exists($oldRelPath)) {
                    Storage::disk('public')->delete($oldRelPath);
                }
            }

            $path = $request->file('image')->store('ministries', 'public');
            $data['image_path'] = '/storage/'.$path;
        }

        $ministry->update($data);

        return redirect()
            ->route('dashboard.ministries.index')
            ->with('success', 'Ministerio actualizado exitosamente.');
    }
}

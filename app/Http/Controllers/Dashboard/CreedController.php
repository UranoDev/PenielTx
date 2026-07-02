<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreCreedRequest;
use App\Http\Requests\Dashboard\UpdateCreedRequest;
use App\Models\Creed;
use App\Services\BibleReferenceParser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CreedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $creeds = Creed::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('short_description', 'like', "%{$search}%")
                ->orWhere('long_description', 'like', "%{$search}%");
        })
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.creeds.index', compact('creeds', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.creeds.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCreedRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('creeds', 'public');
            $data['image_path'] = '/storage/'.$path;
        }

        $creed = Creed::create($data);

        $this->syncBibleVerses($creed, $request->input('bible_references'));

        return redirect()
            ->route('dashboard.creeds.index')
            ->with('success', 'Credo creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Creed $creed)
    {
        return view('dashboard.creeds.edit', compact('creed'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCreedRequest $request, Creed $creed)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($creed->image_path) {
                $oldRelPath = str_replace('/storage/', '', $creed->image_path);
                if (Storage::disk('public')->exists($oldRelPath)) {
                    Storage::disk('public')->delete($oldRelPath);
                }
            }

            $path = $request->file('image')->store('creeds', 'public');
            $data['image_path'] = '/storage/'.$path;
        }

        $creed->update($data);

        $this->syncBibleVerses($creed, $request->input('bible_references'));

        return redirect()
            ->route('dashboard.creeds.index')
            ->with('success', 'Credo actualizado exitosamente.');
    }

    /**
     * Synchronize parsed bible verses to this creed.
     */
    private function syncBibleVerses(Creed $creed, ?string $bibleReferencesStr): void
    {
        if (empty($bibleReferencesStr)) {
            $creed->bibleVerses()->detach();

            return;
        }

        $parser = new BibleReferenceParser;
        $refs = array_map('trim', explode(',', $bibleReferencesStr));
        $verseIds = [];

        foreach ($refs as $ref) {
            if (empty($ref)) {
                continue;
            }
            $result = $parser->parse($ref, 'rv60');
            if ($result['success']) {
                foreach ($result['verses'] as $verse) {
                    $verseIds[] = $verse->id;
                }
            }
        }

        $creed->bibleVerses()->sync(array_unique($verseIds));
    }
}

<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreSermonRequest;
use App\Http\Requests\Dashboard\UpdateSermonRequest;
use App\Models\Sermon;
use Illuminate\Http\Request;

class SermonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $sermons = Sermon::recent()
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('speaker', 'like', "%{$search}%")
                    ->orWhere('passage', 'like', "%{$search}%")
                    ->orWhere('series', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.sermons.index', compact('sermons', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.sermons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSermonRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['youtube_video_id'] = $this->extractYoutubeId($request->input('youtube_video_id'));

        Sermon::create($data);

        return redirect()
            ->route('dashboard.sermons.index')
            ->with('success', 'Prédica creada exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sermon $sermon)
    {
        return view('dashboard.sermons.edit', compact('sermon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSermonRequest $request, Sermon $sermon)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['youtube_video_id'] = $this->extractYoutubeId($request->input('youtube_video_id'));

        $sermon->update($data);

        return redirect()
            ->route('dashboard.sermons.index')
            ->with('success', 'Prédica actualizada exitosamente.');
    }

    /**
     * Helper method to extract the 11-character YouTube video ID from a URL or raw ID.
     */
    private function extractYoutubeId(string $input): string
    {
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $input, $match)) {
            return $match[1];
        }

        return $input;
    }
}

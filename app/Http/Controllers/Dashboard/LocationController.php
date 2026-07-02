<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreLocationRequest;
use App\Http\Requests\Dashboard\UpdateLocationRequest;
use App\Models\Location;
use App\Services\GoogleMapsService;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    protected GoogleMapsService $googleMapsService;

    public function __construct(GoogleMapsService $googleMapsService)
    {
        $this->googleMapsService = $googleMapsService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $locations = Location::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.locations.index', compact('locations', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.locations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLocationRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        // Geocode address if coordinates are missing
        if (empty($data['latitude']) || empty($data['longitude'])) {
            $geoResult = $this->googleMapsService->geocodeAddress($data['address']);
            if ($geoResult) {
                $data['latitude'] = $geoResult['lat'];
                $data['longitude'] = $geoResult['lng'];
                // Optionally update address to Google's formatted address
                $data['address'] = $geoResult['formatted_address'];
            }
        }

        Location::create($data);

        return redirect()
            ->route('dashboard.locations.index')
            ->with('success', 'Localidad creada exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Location $location)
    {
        return view('dashboard.locations.edit', compact('location'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLocationRequest $request, Location $location)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        // Geocode address if coordinates are missing OR if the address changed and coordinates are not specified
        $addressChanged = $location->address !== $data['address'];
        $coordsMissing = empty($data['latitude']) || empty($data['longitude']);

        if ($coordsMissing || ($addressChanged && $request->input('auto_geocode') == '1')) {
            $geoResult = $this->googleMapsService->geocodeAddress($data['address']);
            if ($geoResult) {
                $data['latitude'] = $geoResult['lat'];
                $data['longitude'] = $geoResult['lng'];
                $data['address'] = $geoResult['formatted_address'];
            }
        }

        $location->update($data);

        return redirect()
            ->route('dashboard.locations.index')
            ->with('success', 'Localidad actualizada exitosamente.');
    }
}

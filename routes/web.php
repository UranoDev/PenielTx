<?php

use App\Http\Controllers\Dashboard\CreedController;
use App\Http\Controllers\Dashboard\LocationController;
use App\Http\Controllers\Dashboard\MinistryController;
use App\Http\Controllers\Dashboard\SermonController;
use App\Http\Controllers\Dashboard\ServiceController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\TeamMemberController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\DonationController as DashboardDonationController;
use App\Http\Controllers\Dashboard\ContactMessageController as DashboardContactMessageController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Models\Creed;
use App\Models\Ministry;
use App\Models\Sermon;
use App\Models\Service;
use App\Services\YoutubeService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $services = Service::where('is_active', true)->with('location')->get();
    $ministries = Ministry::where('is_active', true)->with('location')->get();
    $creeds = Creed::where('is_active', true)->get();
    $location = \App\Models\Location::where('is_active', true)->first();
    $latestSermon = Sermon::active()->recent()->first();

    return view('welcome', compact('services', 'ministries', 'creeds', 'location', 'latestSermon'));
});

Route::get('/quienes-somos', function () {
    $creeds = Creed::where('is_active', true)->with('bibleVerses')->get();
    $teamMembers = \App\Models\TeamMember::active()->ordered()->get();

    return view('quienes-somos', compact('creeds', 'teamMembers'));
});

Route::get('/ministerios', function () {
    $ministries = Ministry::where('is_active', true)->with('location')->get();

    return view('ministerios', compact('ministries'));
});

// Contacto
Route::get('/contacto', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contacto', [ContactController::class, 'store'])->name('contact.store');
Route::post('/contacto/reservar', [\App\Http\Controllers\ReservationController::class, 'store'])->name('reservations.store');

// Donaciones (Stripe)
Route::get('/donaciones', [DonationController::class, 'index'])->name('donations.index');
Route::post('/donaciones/checkout', [DonationController::class, 'checkout'])->name('donations.checkout');
Route::get('/donaciones/gracias', [DonationController::class, 'success'])->name('donations.success');
Route::get('/donaciones/cancelada', [DonationController::class, 'cancel'])->name('donations.cancel');
Route::post('/webhook/stripe', [DonationController::class, 'webhook'])->name('stripe.webhook');

Route::get('/credos/{creed}', function (Creed $creed) {
    if (! $creed->is_active) {
        abort(404);
    }

    return view('creeds.show', compact('creed'));
})->name('creeds.show');

Route::get('/recursos', function (YoutubeService $youtubeService) {
    $sermons = Sermon::active()->recent()->get();
    $recentVideos = $youtubeService->getRecentVideos(12);

    $liveVideoId = setting('youtube_live_video_id', 'dQw4w9WgXcQ');

    // Featured video logic
    $selectedVideoId = request('v');
    $featuredVideoId = 'dQw4w9WgXcQ';
    $featuredTitle = 'Caminando con Fe en la Tormenta';
    $featuredDescription = 'En este mensaje, exploramos la historia de Jesús calmando la tempestad en el mar de Galilea. Analizamos cómo el miedo puede paralizarnos, y cómo la confianza radical en el carácter soberano de Jesús es el único anclaje real en medio de nuestras propias crisis personales.';
    $featuredSpeaker = 'Pr. Esteban Martínez';
    $featuredDate = '21 Jun, 2026';
    $featuredSeries = 'Vida Abundante';
    $featuredPassage = 'Marcos 4:35-41';

    if ($selectedVideoId) {
        $localSermon = $sermons->firstWhere('youtube_video_id', $selectedVideoId);
        if ($localSermon) {
            $featuredVideoId = $localSermon->youtube_video_id;
            $featuredTitle = $localSermon->title;
            $featuredDescription = $localSermon->description;
            $featuredSpeaker = $localSermon->speaker ?: 'No especificado';
            $featuredDate = $localSermon->preached_at ? $localSermon->preached_at->format('d M, Y') : '';
            $featuredSeries = $localSermon->series;
            $featuredPassage = $localSermon->passage;
        } else {
            $apiVideo = collect($recentVideos)->firstWhere('video_id', $selectedVideoId);
            if ($apiVideo) {
                $featuredVideoId = $apiVideo['video_id'];
                $featuredTitle = $apiVideo['title'];
                $featuredDescription = $apiVideo['description'];
                $featuredSpeaker = 'Canal Oficial';
                $featuredDate = isset($apiVideo['published_at']) ? Carbon::parse($apiVideo['published_at'])->format('d M, Y') : '';
                $featuredSeries = null;
                $featuredPassage = null;
            }
        }
    } elseif ($sermons->isNotEmpty()) {
        $firstSermon = $sermons->first();
        $featuredVideoId = $firstSermon->youtube_video_id;
        $featuredTitle = $firstSermon->title;
        $featuredDescription = $firstSermon->description;
        $featuredSpeaker = $firstSermon->speaker ?: 'No especificado';
        $featuredDate = $firstSermon->preached_at ? $firstSermon->preached_at->format('d M, Y') : '';
        $featuredSeries = $firstSermon->series;
        $featuredPassage = $firstSermon->passage;
    } elseif (count($recentVideos) > 0) {
        $apiVideo = $recentVideos[0];
        $featuredVideoId = $apiVideo['video_id'];
        $featuredTitle = $apiVideo['title'];
        $featuredDescription = $apiVideo['description'];
        $featuredSpeaker = 'Canal Oficial';
        $featuredDate = isset($apiVideo['published_at']) ? Carbon::parse($apiVideo['published_at'])->format('d M, Y') : '';
        $featuredSeries = null;
        $featuredPassage = null;
    }

    // Next events / activities - reusing Services
    $services = Service::where('is_active', true)->with('location')->get();
    $upcomingServices = $services->map(function ($service) {
        $service->next_date = $service->getNextOccurrence();

        return $service;
    })->filter(function ($service) {
        return $service->next_date !== null;
    })->sortBy('next_date')->take(2);

    return view('recursos', compact(
        'sermons',
        'recentVideos',
        'liveVideoId',
        'featuredVideoId',
        'featuredTitle',
        'featuredDescription',
        'featuredSpeaker',
        'featuredDate',
        'featuredSeries',
        'featuredPassage',
        'upcomingServices'
    ));
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'role:Admin|Editor|Servidor'])->name('dashboard');

Route::middleware(['auth', 'role:Admin'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('usuarios', UserController::class)->names('users')->parameters([
        'usuarios' => 'usuario',
    ])->except(['show', 'destroy']);

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    // Admin Donations list & export
    Route::get('donaciones', [DashboardDonationController::class, 'index'])->name('donations.index');
    Route::get('donaciones/export', [DashboardDonationController::class, 'export'])->name('donations.export');
});

Route::middleware(['auth', 'permission:manage locations'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('localidades', LocationController::class)->names('locations')->parameters([
        'localidades' => 'location',
    ])->except(['show', 'destroy']);
});

Route::middleware(['auth', 'permission:manage services'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('servicios', ServiceController::class)->names('services')->parameters([
        'servicios' => 'service',
    ])->except(['show', 'destroy']);
});

Route::middleware(['auth', 'permission:manage ministries'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('ministerios', MinistryController::class)->names('ministries')->parameters([
        'ministerios' => 'ministry',
    ])->except(['show', 'destroy']);
});

Route::middleware(['auth', 'permission:manage credos'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('credos', CreedController::class)->names('creeds')->parameters([
        'credos' => 'creed',
    ])->except(['show', 'destroy']);
});

Route::middleware(['auth', 'permission:manage team'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('equipo', TeamMemberController::class)->names('team')->parameters([
        'equipo' => 'teamMember',
    ])->except(['show', 'destroy']);
});

Route::middleware(['auth', 'permission:manage sermons'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('predicas', SermonController::class)->names('sermons')->parameters([
        'predicas' => 'sermon',
    ])->except(['show', 'destroy']);
});

Route::middleware(['auth', 'permission:manage contact'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('mensajes', DashboardContactMessageController::class)->names('contact_messages')->parameters([
        'mensajes' => 'contactMessage',
    ])->only(['index', 'show', 'destroy']);
});

Route::middleware(['auth', 'permission:manage reservations'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('reservas', [\App\Http\Controllers\Dashboard\ReservationController::class, 'index'])->name('reservations.index');
    Route::post('reservas/{reservation}/approve', [\App\Http\Controllers\Dashboard\ReservationController::class, 'approve'])->name('reservations.approve');
    Route::post('reservas/{reservation}/cancel', [\App\Http\Controllers\Dashboard\ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::delete('reservas/{reservation}', [\App\Http\Controllers\Dashboard\ReservationController::class, 'destroy'])->name('reservations.destroy');

    Route::post('reservas/slots', [\App\Http\Controllers\Dashboard\ReservationController::class, 'storeSlot'])->name('reservations.storeSlot');
    Route::put('reservas/slots/{slot}', [\App\Http\Controllers\Dashboard\ReservationController::class, 'updateSlot'])->name('reservations.updateSlot');
    Route::delete('reservas/slots/{slot}', [\App\Http\Controllers\Dashboard\ReservationController::class, 'destroySlot'])->name('reservations.destroySlot');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Cambiar Idioma
Route::get('/lang/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');

require __DIR__.'/auth.php';

<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    /**
     * Display a listing of donations with search and filter.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $donations = Donation::with('user')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('donor_name', 'like', "%{$search}%")
                      ->orWhere('donor_email', 'like', "%{$search}%")
                      ->orWhere('comment', 'like', "%{$search}%")
                      ->orWhere('stripe_session_id', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->recent()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.donations.index', compact('donations', 'search', 'status'));
    }

    /**
     * Export donations as CSV.
     */
    public function export(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $donations = Donation::with('user')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('donor_name', 'like', "%{$search}%")
                      ->orWhere('donor_email', 'like', "%{$search}%")
                      ->orWhere('comment', 'like', "%{$search}%")
                      ->orWhere('stripe_session_id', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->recent()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="donaciones_' . date('Y-m-d_H-i-s') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($donations) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Headers
            fputcsv($file, [
                'ID',
                'Fecha',
                'Donante',
                'Email',
                'Monto (MXN)',
                'Estado',
                'Comentario',
                'ID Checkout Stripe'
            ]);

            foreach ($donations as $donation) {
                fputcsv($file, [
                    $donation->id,
                    $donation->created_at->format('Y-m-d H:i:s'),
                    $donation->donor_name,
                    $donation->donor_email,
                    $donation->amount,
                    match ($donation->status) {
                        'completed' => 'Completada',
                        'pending' => 'Pendiente',
                        'failed' => 'Fallida',
                        default => $donation->status,
                    },
                    $donation->comment,
                    $donation->stripe_session_id,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

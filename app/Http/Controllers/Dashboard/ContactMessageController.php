<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    /**
     * Display a listing of the contact messages.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status'); // read, unread

        $messages = ContactMessage::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('subject', 'like', "%{$search}%")
                      ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->when($status === 'unread', function ($query) {
                $query->unread();
            })
            ->when($status === 'read', function ($query) {
                $query->read();
            })
            ->recent()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.contact_messages.index', compact('messages', 'search', 'status'));
    }

    /**
     * Display the specified contact message and mark as read.
     */
    public function show(ContactMessage $contactMessage)
    {
        if (is_null($contactMessage->read_at)) {
            $contactMessage->update(['read_at' => now()]);
        }

        return view('dashboard.contact_messages.show', compact('contactMessage'));
    }

    /**
     * Remove the specified contact message.
     */
    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return redirect()->route('dashboard.contact_messages.index')
            ->with('success', 'Mensaje de contacto eliminado con éxito.');
    }
}

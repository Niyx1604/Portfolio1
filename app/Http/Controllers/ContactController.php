<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'min:10'],
        ]);
        try {
            $contact = Contact::create($validated);
            Log::info('Contact message stored', ['id' => $contact->id]);
        } catch (\Throwable $e) {
            Log::error('Contact submission failed', ['error' => $e->getMessage()]);
        }

        return response()->json(['ok' => true]);
    }
}

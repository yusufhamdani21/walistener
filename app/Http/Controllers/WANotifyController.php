<?php

namespace App\Http\Controllers;

use App\Models\WAMessage;
use Illuminate\Http\Request;

class WANotifyController extends Controller
{
    // Terima data dari Android
    public function store(Request $request)
    {
        $secret = $request->header('X-Api-Secret');
        if ($secret !== config('app.wa_api_secret')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'message'   => 'required|string',
            'timestamp' => 'required|string',
            'source'    => 'required|string',
        ]);

        $msg = WAMessage::create($validated);

        return response()->json(['status' => 'ok', 'id' => $msg->id], 201);
    }

    // Tampil di web dashboard
    public function index()
    {
        $messages = WAMessage::orderBy('created_at', 'desc')->paginate(20);
        return view('dashboard', compact('messages'));
    }
}
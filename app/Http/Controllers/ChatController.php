<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ClaudeService;

class ChatController extends Controller
{
    public function __construct(private ClaudeService $claude) {}

    public function send(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:documents,id',
            'message'     => 'required|string|max:2000',
        ]);

        $document = auth()->user()->documents()->findOrFail($request->document_id);

        $response = $this->claude->chat(
            context: $document->content,
            message: $request->message,
        );

        $message = $document->messages()->create([
            'role'    => 'user',
            'content' => $request->message,
        ]);

        $document->messages()->create([
            'role'    => 'assistant',
            'content' => $response,
        ]);

        return response()->json(['reply' => $response]);
    }

    public function history($documentId)
    {
        $doc = auth()->user()->documents()->findOrFail($documentId);
        return $doc->messages()->orderBy('created_at')->get();
    }
}

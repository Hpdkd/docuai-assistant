<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DocumentParserService;

class DocumentController extends Controller
{
    public function __construct(private DocumentParserService $parser) {}

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,docx,txt|max:10240',
        ]);

        $path = $request->file('file')->store('documents');
        $content = $this->parser->extract($path);

        $document = auth()->user()->documents()->create([
            'name'     => $request->file('file')->getClientOriginalName(),
            'path'     => $path,
            'content'  => $content,
        ]);

        return response()->json($document, 201);
    }

    public function index()
    {
        return auth()->user()->documents()->latest()->get();
    }

    public function destroy($id)
    {
        $doc = auth()->user()->documents()->findOrFail($id);
        $doc->delete();
        return response()->json(['deleted' => true]);
    }
}

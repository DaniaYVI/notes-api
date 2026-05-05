<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    // GET all notes
    public function index()
    {
        return response()->json(Note::all());
    }

    // POST create note
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'body' => 'required',
            'classification' => 'required'
        ]);

        $note = Note::create([
            'title' => $request->title,
            'author' => $request->author,
            'date_time' => now(),
            'body' => $request->body,
            'classification' => $request->classification
        ]);

        return response()->json($note, 201);
    }

    // GET note by ID
    public function show($id)
    {
        return response()->json(Note::findOrFail($id));
    }

    // PUT update note
    public function update(Request $request, $id)
    {
        $note = Note::findOrFail($id);
        $data = $request->json()->all();

        $note->update([
            'title' => $data['title'],
            'author' => $data['author'],
            'body' => $data['body'],
            'classification' => $data['classification']
        ]);

        return response()->json($note);
    }

    // DELETE note
    public function destroy($id)
    {
        Note::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}
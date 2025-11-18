<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artist;

class ArtistController extends Controller
{
    public function index() {
        $artists = Artist::all();
        return view('artists.index', compact('artists'));
    }

    public function create() {
        return view('artists.create'); // form to add a new artist
    }

    public function store(Request $request) {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        Artist::create($request->all());
        return redirect()->route('artists')->with('success', 'Artist added successfully!');
    }

    public function edit($id) {
        $artist = Artist::findOrFail($id);
        return view('artists.edit', compact('artist'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        $artist = Artist::findOrFail($id);
        $artist->update($request->all());
        return redirect()->route('artists')->with('success', 'Artist updated successfully!');
    }

    public function destroy($id) {
        Artist::destroy($id);
        return redirect()->route('artists')->with('success', 'Artist deleted successfully!');
    }
}

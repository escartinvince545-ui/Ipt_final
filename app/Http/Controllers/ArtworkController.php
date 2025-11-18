<?php

namespace App\Http\Controllers;
use App\Models\Artwork;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtworkController extends Controller
{
    public function index() {
        $artworks = Artwork::with('artist')->get();
        return view('artworks.index', compact('artworks'));
    }

    public function create() {
        $artists = Artist::all();
        return view('artworks.create', compact('artists'));
    }

    public function store(Request $request) {
        Artwork::create($request->all());
        return redirect('/artworks');
    }

    public function edit($id) {
        $artwork = Artwork::findOrFail($id);
        $artists = Artist::all();
        return view('artworks.edit', compact('artwork', 'artists'));
    }

    public function update(Request $request, $id) {
        $artwork = Artwork::findOrFail($id);
        $artwork->update($request->all());
        return redirect('/artworks');
    }

    public function destroy($id) {
        Artwork::destroy($id);
        return redirect('/artworks');
    }
}

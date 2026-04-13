<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Auth::user()->albums()->withCount('songs')->latest()->get();

        return view('albums.index', compact('albums'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Album::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:225'],
            'released_at' => ['nullable', 'date'],
            'spotify_id' => ['nullable', 'string', 'max:255'],
        ]);

        $album = Auth::user()->albums()->create($validated);

        return redirect()->route('albums.show', $album)
            ->with('success', 'Album created successfully. You can now add songs to it.');
    }

    public function show(Album $album)
    {
        $album->load('songs');

        return view('albums.show', compact('album'));
    }

    public function edit(Album $album)
    {
        Gate::authorize('update', $album);

        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        Gate::authorize('update', $album);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:225'],
            'released_at' => ['nullable', 'date'],
            'spotify_id' => ['nullable', 'string', 'max:255'],
        ]);

        $album->update($validated);

        return redirect()->route('albums.show', $album)
            ->with('success', 'Album updated successfully.');
    }

    public function destroy(Album $album)
    {
        Gate::authorize('delete', $album);

        $album->delete();

        return redirect()->route('albums.index')
            ->with('success', 'Album deleted. The songs inside have been kept in your catalog as loose singles.');
    }
}

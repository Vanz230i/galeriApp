<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function index(): View
    {
        $albums = Album::query()
            ->with('user')
            ->withCount('fotos')
            ->withCount([
                'fotos as total_like' => function ($query): void {
                    $query->join('likefoto', 'likefoto.FotoID', '=', 'foto.FotoID');
                },
                'fotos as total_komentar' => function ($query): void {
                    $query->join('komentarfoto', 'komentarfoto.FotoID', '=', 'foto.FotoID');
                },
            ])
            ->orderByDesc('AlbumID')
            ->get();

        return view('pages.album', [
            'albums' => $albums,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'NamaAlbum' => ['required', 'string', 'max:255'],
            'Deskripsi' => ['nullable', 'string'],
        ]);

        $user = Auth::user();

        Album::create([
            'NamaAlbum' => $validated['NamaAlbum'],
            'Deskripsi' => $validated['Deskripsi'] ?? null,
            'TanggalDibuat' => now()->toDateString(),
            'UserID' => $user->UserID,
        ]);

        return redirect()->route('album')->with('success', 'Album berhasil ditambahkan.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        $user = Auth::user();

        abort_if(! $user || $user->Role !== 'admin', 403);

        $album->load('fotos');

        foreach ($album->fotos as $foto) {
            if (! empty($foto->LokasiFile)) {
                Storage::disk('public')->delete($foto->LokasiFile);
            }
        }

        $album->delete();

        return back()->with('success', 'Album berhasil dihapus oleh admin.');
    }
}

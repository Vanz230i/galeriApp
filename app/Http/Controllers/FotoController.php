<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use App\Models\KomentarFoto;
use App\Models\LikeFoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FotoController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $albums = $user
            ? Album::query()->where('UserID', $user->UserID)->orderBy('NamaAlbum')->get()
            : collect();

        $fotos = Foto::query()
            ->with(['album', 'user', 'komentarFotos.user'])
            ->withCount('likeFotos')
            ->orderByDesc('FotoID')
            ->get();

        $likedFotoIds = $user
            ? LikeFoto::query()->where('UserID', $user->UserID)->pluck('FotoID')->all()
            : [];

        return view('pages.foto', [
            'albums' => $albums,
            'fotos' => $fotos,
            'likedFotoIds' => $likedFotoIds,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'JudulFoto' => ['required', 'string', 'max:255'],
            'DeskripsiFoto' => ['nullable', 'string'],
            'AlbumID' => ['required', 'integer', 'exists:album,AlbumID'],
            'file_foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $albumMilikUser = Album::query()
            ->where('AlbumID', $validated['AlbumID'])
            ->where('UserID', $user->UserID)
            ->exists();

        if (! $albumMilikUser) {
            return back()->withErrors([
                'AlbumID' => 'Album tidak valid untuk akun Anda.',
            ])->withInput();
        }

        $path = $request->file('file_foto')->store('fotos', 'public');

        Foto::create([
            'JudulFoto' => $validated['JudulFoto'],
            'DeskripsiFoto' => $validated['DeskripsiFoto'] ?? null,
            'TanggalUnggah' => now()->toDateString(),
            'LokasiFile' => $path,
            'AlbumID' => (int) $validated['AlbumID'],
            'UserID' => $user->UserID,
        ]);

        return redirect()->route('foto')->with('success', 'Foto berhasil diunggah.');
    }

    public function toggleLike(Foto $foto): RedirectResponse
    {
        $user = Auth::user();

        $like = LikeFoto::query()
            ->where('FotoID', $foto->FotoID)
            ->where('UserID', $user->UserID)
            ->first();

        if ($like) {
            $like->delete();

            return back()->with('success', 'Like dihapus.');
        }

        LikeFoto::create([
            'FotoID' => $foto->FotoID,
            'UserID' => $user->UserID,
            'TanggalLike' => now()->toDateString(),
        ]);

        return back()->with('success', 'Foto berhasil di-like.');
    }

    public function storeKomentar(Request $request, Foto $foto): RedirectResponse
    {
        $validated = $request->validate([
            'IsiKomentar' => ['required', 'string', 'max:1000'],
        ]);

        $user = Auth::user();

        KomentarFoto::create([
            'FotoID' => $foto->FotoID,
            'UserID' => $user->UserID,
            'IsiKomentar' => $validated['IsiKomentar'],
            'TanggalKomentar' => now()->toDateString(),
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function destroy(Foto $foto): RedirectResponse
    {
        $user = Auth::user();

        abort_if(! $user || $user->Role !== 'admin', 403);

        if (! empty($foto->LokasiFile)) {
            Storage::disk('public')->delete($foto->LokasiFile);
        }

        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus oleh admin.');
    }

    public function destroyKomentar(KomentarFoto $komentarFoto): RedirectResponse
    {
        $user = Auth::user();

        abort_if(! $user || $user->Role !== 'admin', 403);

        $komentarFoto->delete();

        return back()->with('success', 'Komentar berhasil dihapus oleh admin.');
    }
}

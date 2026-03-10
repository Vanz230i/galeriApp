@extends('Layout.app')

@section('title', 'Foto - Galeri Foto')

@section('content')
<section class="space-y-6">
    <div class="box-2xl border border-stone-200 bg-white p-5 shadow-sm">
        <h1 class="mb-2 text-2xl font-bold text-slate-800">Upload Foto</h1>
        <p class="text-sm text-slate-600">Unggah foto baru ke album milik Anda.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('album') }}" class="inline-block box-lg border border-cyan-700 px-4 py-2 text-sm font-semibold text-cyan-800 transition hover:bg-cyan-50">Lihat Halaman Album</a>
        </div>
    </div>

    @if (session('success'))<div class="box-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
    @if ($errors->any())
        <div class="box-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"><ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @guest
        <div class="box-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">Guest dapat melihat foto. Untuk upload, like, dan komentar silakan <a href="{{ route('login') }}" class="font-semibold underline">login</a>.</div>
    @endguest

    @auth
    @if ($albums->isEmpty())
        <div class="box-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Anda belum punya album. Buat album dulu sebelum upload foto.</div>
    @else
        <form id="form-upload-foto" action="{{ route('foto.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-4 box-2xl border border-stone-200 bg-white p-5 shadow-sm md:grid-cols-2">
            @csrf
            <h2 class="text-lg font-semibold text-slate-800">Upload Area</h2>
            <div class="md:col-span-2">
                <label for="JudulFoto" class="mb-1 block text-sm font-medium text-slate-700">Judul Foto</label>
                <input
                    id="JudulFoto"
                    name="JudulFoto"
                    type="text"
                    value="{{ old('JudulFoto') }}"
                    class="w-full box-lg border border-stone-300 px-3 py-2 text-sm focus:border-cyan-500 focus:outline-none"
                    placeholder="Masukkan teks"
                    required>
            </div>
            <div>
                <label for="AlbumID" class="mb-1 block text-sm font-medium text-slate-700">Album</label>
                <select
                    id="AlbumID"
                    name="AlbumID"
                    class="w-full box-lg border border-stone-300 px-3 py-2 text-sm focus:border-cyan-500 focus:outline-none"
                    required>
                    <option value="">none</option>
                    @foreach ($albums as $album)
                        <option value="{{ $album->AlbumID }}" @selected(old('AlbumID') == $album->AlbumID)>{{ $album->NamaAlbum }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="file_foto" class="mb-1 block text-sm font-medium text-slate-700">File Foto</label>
                <input
                    id="file_foto"
                    name="file_foto"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full box-lg border border-stone-300 px-3 py-2 text-sm file:mr-3 file:box-md file:border-0 file:bg-cyan-600 file:px-3 file:py-1.5 file:text-white hover:file:bg-cyan-700"
                    required>
                <p class="mt-1 text-xs text-slate-500">Format: JPG, PNG, WEBP. Maks 5MB.</p>
            </div>
            <div class="md:col-span-2">
                <label for="DeskripsiFoto" class="mb-1 block text-sm font-medium text-slate-700">Deskripsi (Opsional)</label>
                <textarea
                    id="DeskripsiFoto"
                    name="DeskripsiFoto"
                    rows="3"
                    class="w-full box-lg border border-stone-300 px-3 py-2 text-sm focus:border-cyan-500 focus:outline-none"
                    placeholder="Tulis cerita singkat tentang foto ini"
                >{{ old('DeskripsiFoto') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="box-lg bg-cyan-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-800">Upload Foto</button>
            </div>
        </form>
    @endif
    @endauth

    <section class="box-2xl border border-stone-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-slate-800">Koleksi Foto</h2>
        @if ($fotos->isEmpty())
            <p class="text-sm text-slate-600">Belum ada foto yang diunggah.</p>
        @else
            <div class="overflow-x-auto box-2xl border border-stone-200">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-100 text-left text-xs font-semibold uppercase tracking-wide text-slate-600"><tr><th class="px-4 py-3">Preview</th><th class="px-4 py-3">Detail Foto</th><th class="px-4 py-3">Like</th><th class="px-4 py-3">Komentar</th></tr></thead>
                    <tbody class="divide-y divide-stone-100 bg-white align-top">
                        @foreach ($fotos as $foto)
                            <tr class="hover:bg-stone-50">
                                <td class="px-4 py-3"><img src="{{ asset('storage/' . $foto->LokasiFile) }}" alt="{{ $foto->JudulFoto }}" class="h-20 w-28 box-md object-cover"></td>
                                <td class="px-4 py-3 text-slate-700">
                                    <p class="font-semibold text-slate-800">{{ $foto->JudulFoto }}</p>
                                    <p class="text-xs text-slate-500">Owner: {{ $foto->user->Username ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">Album: {{ $foto->album->NamaAlbum ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">Tanggal: {{ \Illuminate\Support\Carbon::parse($foto->TanggalUnggah)->format('d M Y') }}</p>
                                    @if ($foto->DeskripsiFoto)<p class="mt-2 text-xs text-slate-600">{{ $foto->DeskripsiFoto }}</p>@endif
                                    <a href="{{ asset('storage/' . $foto->LokasiFile) }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block box-md bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-700">Zoom Foto</a>
                                    @if (auth()->check() && auth()->user()->Role === 'admin')
                                        <form action="{{ route('foto.destroy', $foto->FotoID) }}" method="POST" class="mt-2" onsubmit="return confirm('Yakin hapus foto ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="box-md bg-rose-600 px-3 py-1 text-xs font-semibold text-white hover:bg-rose-700">Hapus Foto</button>
                                        </form>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <p class="mb-2 text-xs font-medium text-slate-600">{{ $foto->like_fotos_count }} like</p>
                                    @auth
                                        <form action="{{ route('foto.like', $foto->FotoID) }}" method="POST">@csrf 
                                            <button type="submit" class="box-md px-3 py-1 text-xs font-semibold text-white {{ in_array($foto->FotoID, $likedFotoIds) ? 'bg-rose-600 hover:bg-rose-700' : 'bg-cyan-700 hover:bg-cyan-800' }}">
                                            {{ in_array($foto->FotoID, $likedFotoIds) ? 'Dislike' : 'Like' }}
                                        </button>
                                    </form>
                                    @else
                                        <a href="{{ route('login') }}" class="box-md inline-block bg-cyan-700 px-3 py-1 text-xs font-semibold text-white">Login untuk Like</a>
                                    @endauth
                                </td>
                                <td class="px-4 py-3">
                                    <p class="mb-2 text-xs font-semibold text-slate-700">{{ $foto->komentarFotos->count() }} komentar</p>
                                    <div class="mb-2 max-h-28 space-y-2 overflow-y-auto pr-1">
                                        @forelse ($foto->komentarFotos->take(3) as $komentar)
                                            <div class="box-md border border-stone-200 bg-stone-50 p-2 text-xs text-slate-700">
                                                <p class="font-semibold text-slate-800">{{ $komentar->user->Username ?? 'User' }}</p>
                                                <p>{{ $komentar->IsiKomentar }}</p>
                                                @if (auth()->check() && auth()->user()->Role === 'admin')
                                                    <form action="{{ route('foto.komentar.destroy', $komentar->KomentarID) }}" method="POST" class="mt-1" onsubmit="return confirm('Hapus komentar ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="box-md bg-rose-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-rose-700">Hapus Komentar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        @empty
                                            <p class="text-xs text-slate-500">Belum ada komentar.</p>
                                        @endforelse
                                    </div>
                                    @auth
                                        <form action="{{ route('foto.komentar', $foto->FotoID) }}" method="POST" class="space-y-2">@csrf 
                                            <textarea name="IsiKomentar" rows="2" class="w-full box-md border border-stone-300 px-2 py-1.5 text-xs focus:border-cyan-500 focus:outline-none" placeholder="Komentar" required>
                                            </textarea><button type="submit" class="box-md bg-amber-500 px-3 py-1 text-xs font-semibold text-white hover:bg-amber-600">Kirim Komentar</button></form>
                                    @else
                                        <a href="{{ route('login') }}" class="box-md inline-block bg-amber-500 px-3 py-1 text-xs font-semibold text-white">Login untuk Komentar</a>
                                    @endauth
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</section>
@endsection
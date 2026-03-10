@extends('Layout.app')

@section('title', 'Album - Galeri Foto')

@section('content')
    <section class="space-y-6">
        <div class="box-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <h1 class="mb-2 text-2xl font-bold text-slate-800">Daftar Album</h1>
            <p class="text-sm text-slate-600">Lihat ringkasan interaksi setiap album: jumlah foto, like, dan komentar.</p>

        </div>

        @if (session('success'))
            <div class="box-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="box-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @auth
            <form id="form-tambah-album" action="{{ route('album.store') }}" method="POST" class="grid gap-4 box-2xl border border-stone-200 bg-white p-5 shadow-sm md:grid-cols-2">
                @csrf

                <div>
                    <h2 class="text-lg font-semibold text-slate-800">Buat Album</h2>
                    <label for="NamaAlbum" class="mb-1 block text-sm font-medium text-slate-700">Nama Album</label>
                    <input
                        id="NamaAlbum"
                        name="NamaAlbum"
                        type="text"
                        value="{{ old('NamaAlbum') }}"
                        class="w-full box-lg border border-stone-300 px-3 py-2 text-sm focus:border-cyan-500 focus:outline-none"
                        placeholder="Contoh: Liburan 2026"
                        required>
                </div>
                <br>
                <div>
                    <label for="Deskripsi" class="mb-1 block text-sm font-medium text-slate-700">Deskripsi (Opsional)</label>
                    <input
                        id="Deskripsi"
                        name="Deskripsi"
                        type="text"
                        value="{{ old('Deskripsi') }}"
                        class="w-full box-lg border border-stone-300 px-3 py-2 text-sm focus:border-cyan-500 focus:outline-none"
                        placeholder="Ringkasan isi album">
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="box-lg bg-cyan-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-800">
                        Simpan Album
                    </button>
                </div>
            </form>
        @endauth

        @guest
            <div class="box-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                Guest bisa melihat daftar album. Untuk membuat album, silakan <a href="{{ route('login') }}" class="font-semibold underline">login</a>.
            </div>
        @endguest

        @if ($albums->isEmpty())
            <div class="box-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Belum ada album yang tersedia.
            </div>
        @else
            <div class="overflow-x-auto box-2xl border border-stone-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-100 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Nama Album</th>
                            <th class="px-4 py-3">Owner</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Deskripsi</th>
                            <th class="px-4 py-3 text-center">Foto</th>
                            <th class="px-4 py-3 text-center">Like</th>
                            <th class="px-4 py-3 text-center">Komentar</th>
                            @if (auth()->check() && auth()->user()->Role === 'admin')
                                <th class="px-4 py-3 text-center">Aksi Admin</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 bg-white text-slate-700">
                        @foreach ($albums as $album)
                            <tr class="hover:bg-stone-50">
                                <td class="px-4 py-3 font-semibold text-slate-800">{{ $album->NamaAlbum }}</td>
                                <td class="px-4 py-3">{{ $album->user->Username ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($album->TanggalDibuat)->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $album->Deskripsi ?: '-' }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-cyan-700">{{ $album->fotos_count }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-rose-700">{{ $album->total_like }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-amber-700">{{ $album->total_komentar }}</td>
                                @if (auth()->check() && auth()->user()->Role === 'admin')
                                    <td class="px-4 py-3 text-center">
                                        <form action="{{ route('album.destroy', $album->AlbumID) }}" method="POST" onsubmit="return confirm('Yakin hapus album ini? Semua foto dan interaksi terkait akan ikut terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="box-md bg-rose-600 px-3 py-1 text-xs font-semibold text-white hover:bg-rose-700">Hapus Album</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
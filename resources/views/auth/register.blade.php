@extends('Layout.app')

@section('title', 'Register | Galeri Foto')

@section('content')
	<div class="mx-auto w-full max-w-2xl" style="text-align: center;">
		<h1 class="mb-1 font-['Plus_Jakarta_Sans'] text-3xl font-bold text-slate-900">Register</h1>
		<p class="mb-6 text-sm text-slate-500">Silahkan register terlebih dahulu.</p>

		@if ($errors->any())
			<div class="mb-4 box-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
				{{ $errors->first() }}
			</div>
		@endif

		<form action="{{ route('register.store') }}" method="POST" class="grid gap-4 box-2xl border border-stone-300 bg-white p-5 shadow-sm md:grid-cols-2">
			@csrf

			<div>
				<label for="Username" class="mb-1 block text-sm font-medium text-slate-700">Username</label>
				<input id="Username" name="Username" type="text" value="{{ old('Username') }}" required
					class="w-full box-lg border border-stone-300 px-3 py-2 outline-none transition focus:border-cyan-600 focus:ring-2 focus:ring-cyan-200">
			</div>

			<div>
				<label for="Email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
				<input id="Email" name="Email" type="email" value="{{ old('Email') }}" required
					class="w-full box-lg border border-stone-300 px-3 py-2 outline-none transition focus:border-cyan-600 focus:ring-2 focus:ring-cyan-200">
			</div>

			<div>
				<label for="NamaLengkap" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
				<input id="NamaLengkap" name="NamaLengkap" type="text" value="{{ old('NamaLengkap') }}" required
					class="w-full box-lg border border-stone-300 px-3 py-2 outline-none transition focus:border-cyan-600 focus:ring-2 focus:ring-cyan-200">
			</div>

			<div>
				<label for="Alamat" class="mb-1 block text-sm font-medium text-slate-700">Alamat</label>
				<input id="Alamat" name="Alamat" type="text" value="{{ old('Alamat') }}"
					class="w-full box-lg border border-stone-300 px-3 py-2 outline-none transition focus:border-cyan-600 focus:ring-2 focus:ring-cyan-200">
			</div>

			<div>
				<label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
				<input id="password" name="password" type="password" required
					class="w-full box-lg border border-stone-300 px-3 py-2 outline-none transition focus:border-cyan-600 focus:ring-2 focus:ring-cyan-200">
			</div>

			<div>
				<label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi Password</label>
				<input id="password_confirmation" name="password_confirmation" type="password" required
					class="w-full box-lg border border-stone-300 px-3 py-2 outline-none transition focus:border-cyan-600 focus:ring-2 focus:ring-cyan-200">
			</div>

			<div class="md:col-span-2">
				<button type="submit" class="w-full box-lg bg-cyan-700 px-4 py-2.5 font-semibold text-white transition hover:bg-cyan-800">
					Buat Akun
				</button>
			</div>
		</form>
	</div>
@endsection

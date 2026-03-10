@extends('Layout.app')

@section('title', 'Login | Galeri Foto')

@section('content')
	<div class="mx-auto w-full max-w-md" style="text-align: center;">
		<h1 class="mb-1 font-['Plus_Jakarta_Sans'] text-3xl font-bold text-slate-900">Login</h1>
		<p class="mb-6 text-sm text-slate-500">Silahkan login, belum punya akun? silahkan Register</p>

		@if ($errors->any())
			<div class="mb-4 box-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
				{{ $errors->first() }}
			</div>
		@endif

		<form action="{{ route('login.store') }}" method="POST" class="space-y-4 box-2xl border border-stone-300 bg-white p-5 shadow-sm">
			@csrf
<br>
			<div>
				<label for="Email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
				<input id="Email" name="Email" type="email" value="{{ old('Email') }}" required autofocus
					class="w-full box-lg border border-stone-300 px-3 py-2 outline-none transition focus:border-cyan-600 focus:ring-2 focus:ring-cyan-200">
			</div>
</br>
			<div>
				<label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
				<input id="password" name="password" type="password" required
					class="w-full box-lg border border-stone-300 px-3 py-2 outline-none transition focus:border-cyan-600 focus:ring-2 focus:ring-cyan-200">
			</div>
<br>
			<button type="submit" class="w-full box-lg bg-cyan-700 px-4 py-2.5 font-semibold text-white transition hover:bg-cyan-800">
				Login
			</button>
</br>
		</form>
	</div>
@endsection

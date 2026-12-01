@extends('layouts.app')

@section('content')
<section class="mx-auto grid min-h-[calc(100vh-8rem)] max-w-6xl items-center gap-10 px-5 py-12 sm:px-8 lg:grid-cols-[1fr_420px]">
    <div class="hidden lg:block">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">Area penemu</p>
        <h1 class="mt-5 max-w-xl text-5xl font-semibold leading-[1.05] tracking-tight">Kendalikan laporan barang temuan Anda.</h1>
        <p class="mt-5 max-w-md text-base leading-7 text-zinc-500">Masukkan kode laporan dan PIN untuk memperbarui informasi atau menandai barang sudah dikembalikan.</p>
    </div>

    <div class="mx-auto w-full max-w-md">
        <div class="flex size-12 items-center justify-center rounded-2xl border border-zinc-200">
            <svg class="size-5 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 15v2"/></svg>
        </div>
        <h1 class="mt-6 text-3xl font-semibold tracking-tight lg:hidden">Kelola laporan Anda</h1>
        <p class="mt-3 text-sm leading-6 text-zinc-500">Masukkan akses laporan yang tercantum saat Anda mengirim laporan.</p>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('kelola.login.process') }}" class="mt-8 space-y-5">
            @csrf

            <label class="block">
                <span class="mb-2 block text-sm font-medium">Kode laporan</span>
                <input required name="kode_laporan" value="{{ old('kode_laporan') }}" maxlength="20" placeholder="Contoh: FND-0025" class="h-12 w-full rounded-xl border border-zinc-200 px-4 text-sm uppercase outline-none placeholder:text-zinc-400 placeholder:normal-case focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5">
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-medium">PIN 6 digit</span>
                <div class="relative">
                    <input id="manage-pin" required type="password" name="pin" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" placeholder="••••••" class="h-12 w-full rounded-xl border border-zinc-200 px-4 pr-12 text-sm tracking-[0.35em] outline-none placeholder:tracking-[0.35em] focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5">
                    <button type="button" id="toggle-manage-pin" class="absolute right-2 top-2 flex size-8 items-center justify-center rounded-lg text-zinc-400 hover:bg-zinc-100 hover:text-zinc-950" aria-label="Tampilkan PIN">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                    </button>
                </div>
            </label>

            <button type="submit" class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-zinc-950 text-sm font-semibold text-white transition hover:bg-blue-600 active:scale-[0.985]">
                Masuk
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-zinc-500">Lupa kode atau PIN? <a href="#" class="font-medium text-zinc-950 underline decoration-zinc-300 underline-offset-4 hover:decoration-zinc-950">Hubungi admin</a></p>
    </div>
</section>
@endsection

@section('scripts')
<script>
    document.querySelector('#toggle-manage-pin').addEventListener('click', () => {
        const pin = document.querySelector('#manage-pin');
        pin.type = pin.type === 'password' ? 'text' : 'password';
    });
</script>
@endsection

@extends('layouts.app')

@section('content')
    <section class="mx-auto max-w-3xl px-5 py-9 sm:px-8 sm:py-12">
        <div class="flex flex-col gap-5 border-b border-zinc-200 pb-7 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold text-zinc-400">Kode laporan</p>
                <h1 class="mt-1 text-3xl font-semibold tracking-tight">{{ $laporan->kode_laporan }}</h1>
            </div>
            <div class="flex items-center gap-2">
                <span class="size-2 rounded-full {{ $laporan->status === 'sudah dikembalikan' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                <span class="text-sm text-zinc-500">{{ ucfirst($laporan->status) }}</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <p class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('kelola.update', $laporan->kode_laporan) }}" enctype="multipart/form-data" class="mt-8 space-y-8">
            @csrf
            @method('PUT')

            <section class="space-y-5">
                <div>
                    <h2 class="text-lg font-semibold">Informasi barang</h2>
                    <p class="mt-1 text-sm text-zinc-500">Perbarui detail agar pencarian tetap akurat.</p>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="sm:col-span-2">
                        <span class="mb-2 block text-sm font-medium">Nama barang</span>
                        <input required name="nama_barang" value="{{ old('nama_barang', $laporan->nama_barang) }}" maxlength="100" class="h-12 w-full rounded-xl border border-zinc-200 px-4 text-sm outline-none focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5">
                    </label>
                    <label class="sm:col-span-2">
                        <span class="mb-2 block text-sm font-medium">Lokasi Ditemukan</span>
                        <input required name="lokasi_ditemukan" value="{{ old('lokasi_ditemukan', $laporan->lokasi_temuan) }}" maxlength="150" class="h-12 w-full rounded-xl border border-zinc-200 px-4 text-sm outline-none transition placeholder:text-zinc-400 focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5">
                    </label>
                    <label class="sm:col-span-2">
                        <span class="mb-2 block text-sm font-medium">Tanggal ditemukan</span>
                        <input required type="date" name="tanggal_ditemukan" value="{{ old('tanggal_ditemukan', $laporan->tanggal_temuan->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="h-12 w-full rounded-xl border border-zinc-200 px-4 text-sm outline-none focus:border-zinc-400">
                    </label>
                    <label class="sm:col-span-2">
                        <span class="mb-2 block text-sm font-medium">Deskripsi</span>
                        <textarea name="deskripsi" maxlength="500" rows="4" class="w-full resize-none rounded-xl border border-zinc-200 px-4 py-3 text-sm leading-6 outline-none focus:border-zinc-400">{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                    </label>
                </div>
            </section>

            <section class="rounded-2xl border border-zinc-200 p-5 sm:p-6">
                <h2 class="text-sm font-semibold">Foto barang</h2>
                <div class="mt-4 flex items-center gap-4">
                    <div class="relative size-24 shrink-0 overflow-hidden rounded-xl bg-zinc-100">
                        <img id="edit-preview" src="{{ asset('storage/' . $laporan->path_foto_barang) }}" alt="Foto {{ $laporan->nama_barang }}" class="h-full w-full object-cover">
                    </div>
                    <label class="flex h-10 cursor-pointer items-center rounded-lg border border-zinc-200 px-4 text-sm font-medium transition hover:bg-zinc-50">
                        <input id="edit-photo" type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="sr-only">Ganti foto
                    </label>
                </div>
            </section>

            <section class="rounded-2xl border border-zinc-200 p-5 sm:p-6">
                <div>
                    <h2 class="text-lg font-semibold">Status pengembalian</h2>
                    <p class="mt-1 text-sm text-zinc-500">Status akan ditampilkan pada laporan publik.</p>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <label class="status-option cursor-pointer rounded-xl border p-4 transition {{ old('status', $laporan->status) === 'belum dikembalikan' ? 'border-zinc-950 bg-zinc-50' : 'border-zinc-200 hover:border-zinc-300' }}">
                        <div class="flex items-start gap-3">
                            <input type="radio" name="status" value="belum dikembalikan" @checked(old('status', $laporan->status) === 'belum dikembalikan') class="mt-0.5 accent-zinc-950">
                            <div><span class="block text-sm font-medium">Belum dikembalikan</span><span class="mt-1 block text-xs leading-5 text-zinc-500">Barang masih di tangan penemu.</span></div>
                        </div>
                    </label>
                    <label class="status-option cursor-pointer rounded-xl border p-4 transition {{ old('status', $laporan->status) === 'sudah dikembalikan' ? 'border-zinc-950 bg-zinc-50' : 'border-zinc-200 hover:border-zinc-300' }}">
                        <div class="flex items-start gap-3">
                            <input type="radio" name="status" value="sudah dikembalikan" @checked(old('status', $laporan->status) === 'sudah dikembalikan') class="mt-0.5 accent-emerald-600">
                            <div><span class="block text-sm font-medium">Sudah dikembalikan</span><span class="mt-1 block text-xs leading-5 text-zinc-500">Barang telah diserahkan pemilik sah.</span></div>
                        </div>
                    </label>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 border-t border-zinc-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
                <button form="logout-form" type="submit" class="flex h-11 items-center justify-center rounded-xl px-4 text-sm font-medium text-zinc-500 hover:text-zinc-950">Keluar</button>
                <button type="submit" class="flex h-11 items-center justify-center gap-2 rounded-xl bg-zinc-950 px-5 text-sm font-semibold text-white transition hover:bg-blue-600 active:scale-[0.985]">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>Simpan perubahan
                </button>
            </div>
        </form>

        <form id="logout-form" method="POST" action="{{ route('kelola.logout') }}" class="hidden">@csrf</form>
    </section>
@endsection

@section('scripts')
    <script>
        document.querySelector('#edit-photo').addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file) document.querySelector('#edit-preview').src = URL.createObjectURL(file);
        });

        document.querySelectorAll('.status-option').forEach((option) => option.addEventListener('change', () => {
            document.querySelectorAll('.status-option').forEach((item) => {
                item.classList.remove('border-zinc-950', 'bg-zinc-50');
                item.classList.add('border-zinc-200');
            });
            option.classList.add('border-zinc-950', 'bg-zinc-50');
            option.classList.remove('border-zinc-200');
        }));
    </script>
@endsection

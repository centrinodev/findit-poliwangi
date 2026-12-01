@extends('layouts.app')

@section('content')
    <section class="mx-auto max-w-3xl px-5 py-10 sm:px-8 sm:py-14">
        <div class="mb-9">
            <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2 text-sm text-zinc-400 hover:text-zinc-950">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>Kembali
            </a>
            <h1 class="mt-5 text-3xl font-semibold tracking-tight sm:text-4xl">Laporkan barang temuan</h1>
            <p class="mt-3 text-sm leading-6 text-zinc-500">Isi informasi sejelas mungkin agar pemilik dapat mengenali barangnya.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="report-form" method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <fieldset class="rounded-2xl border border-zinc-200 p-5 sm:p-7">
                <legend class="px-2 text-sm font-semibold">1. Informasi barang</legend>
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="sm:col-span-2"><span class="mb-2 block text-sm font-medium">Nama barang</span><input required name="nama_barang" value="{{ old('nama_barang') }}" maxlength="100" placeholder="Contoh: Dompet kulit coklat" class="h-12 w-full rounded-xl border border-zinc-200 px-4 text-sm outline-none transition placeholder:text-zinc-400 focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5"></label>

                    <label><span class="mb-2 block text-sm font-medium">Lokasi Ditemukan</span><input required name="lokasi_ditemukan" value="{{ old('lokasi_ditemukan') }}" maxlength="150" placeholder="Contoh: Perpustakaan" class="h-12 w-full rounded-xl border border-zinc-200 px-4 text-sm outline-none transition placeholder:text-zinc-400 focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5"></label>

                    <label><span class="mb-2 block text-sm font-medium">Tanggal ditemukan</span><input required type="date" name="tanggal_ditemukan" value="{{ old('tanggal_ditemukan', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="h-12 w-full rounded-xl border border-zinc-200 px-4 text-sm outline-none focus:border-zinc-400"></label>

                    <label class="sm:col-span-2">
                        <span class="mb-2 flex items-center justify-between text-sm font-medium"><span>Deskripsi tambahan</span><span id="description-count" class="font-normal text-zinc-400">{{ strlen(old('deskripsi', '')) }}/500</span></span>
                        <textarea id="description" maxlength="500" rows="4" name="deskripsi" placeholder="Warna, merek, kondisi, atau ciri khusus barang" class="w-full resize-none rounded-xl border border-zinc-200 px-4 py-3 text-sm leading-6 outline-none placeholder:text-zinc-400 focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5">{{ old('deskripsi') }}</textarea>
                    </label>

                    <div class="sm:col-span-2">
                        <span class="mb-2 block text-sm font-medium">Foto barang</span>
                        <label id="photo-drop" class="group flex min-h-44 cursor-pointer flex-col items-center justify-center rounded-2xl border border-dashed border-zinc-300 bg-zinc-50 p-5 text-center transition hover:border-zinc-400 hover:bg-zinc-100/60">
                            <input id="photo-input" type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="sr-only" required>
                            <img id="photo-preview" class="hidden max-h-56 w-full rounded-xl object-contain" alt="Pratinjau foto">
                            <div id="photo-placeholder" class="flex flex-col items-center"><span class="flex size-10 items-center justify-center rounded-full border border-zinc-200 bg-white"><svg class="size-5 text-zinc-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h3l2-3h6l2 3h3v12H4Z"/><circle cx="12" cy="13" r="3"/></svg></span><span class="mt-3 text-sm font-medium">Unggah atau ganti foto</span><span class="mt-1 text-xs text-zinc-400">JPG, PNG, WEBP — maksimal 5 MB</span></div>
                        </label>
                    </div>
                </div>
            </fieldset>

            <fieldset class="rounded-2xl border border-zinc-200 p-5 sm:p-7">
                <legend class="px-2 text-sm font-semibold">2. Kontak penemu</legend>
                <div class="grid gap-5 sm:grid-cols-2">
                    <label><span class="mb-2 block text-sm font-medium">Nama atau nama samaran</span><input required name="nama_penemu" value="{{ old('nama_penemu') }}" maxlength="100" placeholder="Nama Anda" class="h-12 w-full rounded-xl border border-zinc-200 px-4 text-sm outline-none placeholder:text-zinc-400 focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5"></label>
                    <label><span class="mb-2 block text-sm font-medium">Nomor WhatsApp aktif</span><input required type="tel" inputmode="numeric" pattern="[0-9]{8,15}" name="nomor_whatsapp" value="{{ old('nomor_whatsapp') }}" placeholder="81234567890" class="h-12 w-full rounded-xl border border-zinc-200 px-4 text-sm outline-none placeholder:text-zinc-400 focus:border-zinc-400"></label>
                </div>
            </fieldset>

            <fieldset class="rounded-2xl border border-zinc-200 p-5 sm:p-7">
                <legend class="px-2 text-sm font-semibold">3. Buat PIN laporan</legend>
                <p class="mb-5 text-sm leading-6 text-zinc-500">Gunakan PIN 6 digit untuk mengedit atau memperbarui status laporan nantinya.</p>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ([['pin', 'PIN baru'], ['pin_confirmation', 'Ulangi PIN']] as [$name, $label])
                        <label><span class="mb-2 block text-sm font-medium">{{ $label }}</span><div class="relative"><input required type="password" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" name="{{ $name }}" placeholder="••••••" class="pin-input h-12 w-full rounded-xl border border-zinc-200 px-4 pr-12 text-sm tracking-[0.35em] outline-none placeholder:tracking-[0.35em] focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5"><button type="button" data-toggle-pin class="absolute right-2 top-2 flex size-8 items-center justify-center rounded-lg text-zinc-400 hover:bg-zinc-100 hover:text-zinc-950" aria-label="Tampilkan PIN"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg></button></div></label>
                    @endforeach
                </div>
            </fieldset>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('laporan.index') }}" class="flex h-12 items-center justify-center rounded-xl border border-zinc-200 px-5 text-sm font-medium transition hover:bg-zinc-50">Batal</a>
                <button type="submit" class="flex h-12 items-center justify-center gap-2 rounded-xl bg-zinc-950 px-6 text-sm font-semibold text-white transition hover:bg-blue-600 active:scale-[0.985]">Kirim laporan<svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
            </div>
        </form>
    </section>

    @if (session('kode_laporan'))
        <div id="success-modal" class="fixed inset-0 z-[70] flex items-end justify-center bg-zinc-950/30 p-0 backdrop-blur-sm sm:items-center sm:p-5" role="dialog" aria-modal="true" aria-labelledby="success-title">
            <div class="w-full rounded-t-3xl bg-white p-6 shadow-2xl sm:max-w-md sm:rounded-3xl">
                <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-700"><svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l4 4L19 7"/></svg></div>
                <div class="mt-5 text-center"><h2 id="success-title" class="text-xl font-semibold">Laporan berhasil dikirim</h2><p class="mt-2 text-sm text-zinc-500">Simpan kode berikut untuk mengelola laporan Anda.</p><div class="mt-5 rounded-2xl border border-zinc-200 bg-zinc-50 py-4"><p class="text-xs text-zinc-400">Kode laporan</p><p class="mt-1 text-2xl font-semibold tracking-[0.08em]">{{ session('kode_laporan') }}</p></div></div>
                <div class="mt-6 grid gap-2 sm:grid-cols-2"><button type="button" id="close-modal" class="h-11 rounded-xl border border-zinc-200 text-sm font-medium">Tutup</button><a href="{{ route('kelola.login') }}" class="flex h-11 items-center justify-center rounded-xl bg-zinc-950 text-sm font-medium text-white">Kelola laporan</a></div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        const photoInput = document.querySelector('#photo-input'), photoPreview = document.querySelector('#photo-preview'), photoPlaceholder = document.querySelector('#photo-placeholder');
        photoInput.addEventListener('change', () => { const file = photoInput.files[0]; if (!file) return; photoPreview.src = URL.createObjectURL(file); photoPreview.classList.remove('hidden'); photoPlaceholder.classList.add('hidden'); });

        const description = document.querySelector('#description'), descriptionCount = document.querySelector('#description-count');
        description.addEventListener('input', () => descriptionCount.textContent = `${description.value.length}/500`);

        document.querySelectorAll('[data-toggle-pin]').forEach((button) => button.addEventListener('click', () => { const input = button.parentElement.querySelector('input'); input.type = input.type === 'password' ? 'text' : 'password'; }));

        document.querySelector('#close-modal')?.addEventListener('click', () => document.querySelector('#success-modal')?.remove());
    </script>
@endsection

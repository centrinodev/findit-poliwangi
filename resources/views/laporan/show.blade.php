@extends('layouts.app')

@section('content')
    @php
        $nomorWa = $laporan->nomor_wa;

        if (str_starts_with($nomorWa, '0')) {
            $nomorWa = '62' . substr($nomorWa, 1);
        }

        if (! str_starts_with($nomorWa, '62')) {
            $nomorWa = '62' . $nomorWa;
        }
    @endphp

    <section class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-12">
        <nav class="mb-7 flex items-center gap-2 text-sm text-zinc-400" aria-label="Breadcrumb">
            <a href="{{ route('laporan.index') }}" class="transition hover:text-zinc-950">Beranda</a>
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
            <a href="{{ route('laporan.catalog') }}" class="transition hover:text-zinc-950">Barang temuan</a>
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
            <span class="truncate text-zinc-950">{{ $laporan->kode_laporan }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(320px,.85fr)] lg:gap-12">
            <div>
                <div class="group relative aspect-[4/3] overflow-hidden rounded-3xl bg-zinc-100 sm:aspect-[5/4] lg:aspect-square">
                    <img src="{{ asset('storage/' . $laporan->path_foto_barang) }}" alt="{{ $laporan->nama_barang }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.02]">
                    <span class="absolute bottom-4 left-4 rounded-full border border-white/60 bg-white/90 px-3 py-1.5 text-xs font-semibold backdrop-blur">{{ ucfirst($laporan->status) }}</span>
                </div>
            </div>

            <div class="lg:py-2">
                <div class="flex items-start justify-between gap-4">
                    <p class="text-sm font-medium text-zinc-400">{{ $laporan->kode_laporan }}</p>
                    <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700">{{ ucfirst($laporan->status) }}</span>
                </div>
                <h1 class="mt-3 text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">{{ $laporan->nama_barang }}</h1>

                <dl class="mt-8 divide-y divide-zinc-100 border-y border-zinc-200">
                    <div class="grid grid-cols-[120px_1fr] py-4 text-sm"><dt class="text-zinc-400">Lokasi</dt><dd class="font-medium">{{ $laporan->lokasi_temuan }}</dd></div>
                    <div class="grid grid-cols-[120px_1fr] py-4 text-sm"><dt class="text-zinc-400">Ditemukan</dt><dd class="font-medium">{{ $laporan->tanggal_temuan->format('d M Y') }}</dd></div>
                </dl>

                <div class="mt-7">
                    <h2 class="text-sm font-semibold">Ciri-ciri tambahan</h2>
                    <p class="mt-2 text-sm leading-6 text-zinc-500">{{ $laporan->deskripsi }}</p>
                </div>

                @if ($laporan->status === 'belum dikembalikan')
                    <a href="https://wa.me/{{ $nomorWa }}?text={{ urlencode('Halo, saya melihat laporan ' . $laporan->nama_barang . ' dengan kode ' . $laporan->kode_laporan . ' di FindIt. Sepertinya itu barang saya. Apakah barang tersebut masih ada?') }}" target="_blank" rel="noopener noreferrer" class="mt-8 flex h-13 w-full items-center justify-center gap-2.5 rounded-xl bg-[#128C7E] px-5 text-sm font-semibold text-white transition hover:bg-[#0f7b70] active:scale-[0.985]">
                        Hubungi Penemu via WhatsApp
                    </a>
                @endif

                <div class="mt-5 flex gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                    <svg class="mt-0.5 size-4 shrink-0 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                    <p class="text-xs leading-5 text-amber-900"><strong>Pastikan Anda pemilik sah.</strong> Penemu berhak menanyakan ciri khusus barang sebelum menyerahkannya.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

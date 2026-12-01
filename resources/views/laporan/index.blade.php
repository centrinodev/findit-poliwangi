@extends('layouts.app')

@section('content')
    <section class="border-b border-zinc-100">
        <div class="mx-auto max-w-6xl px-5 py-8 sm:px-8">
            <div class="max-w-3xl">
                <h1 class="text-4xl font-semibold leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl">Temukan barangmu di
                    <span class="text-zinc-400">FindIt.</span>
                </h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-zinc-500">Telusuri barang temuan dari mahasiswa dan civitas
                    Politeknik Negeri Banyuwangi.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-10">
        {{-- Tambahkan class flex dan items-center pada form --}}
        <form method="GET" action="{{ route('laporan.catalog') }}"
            class="flex items-center gap-3 rounded-2xl border border-zinc-200 bg-zinc-50 p-3">
            <label class="relative block flex-1">
                <span class="sr-only">Cari nama barang</span>
                <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-zinc-400"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
                <input name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama barang..."
                    class="h-12 w-full rounded-xl border border-zinc-200 bg-white pl-11 pr-4 text-sm outline-none transition placeholder:text-zinc-400 focus:border-zinc-400 focus:ring-4 focus:ring-zinc-950/5">
            </label>

            {{-- Hapus class sr-only, tambahkan styling button --}}
            <button type="submit"
                class="h-12 rounded-xl bg-zinc-900 px-6 text-sm font-medium text-white transition-colors hover:bg-zinc-800 focus:outline-none focus:ring-4 focus:ring-zinc-950/20">
                Cari
            </button>
        </form>

        <div class="mt-7 flex items-center justify-between">
            <p class="text-sm text-zinc-500"><span class="font-medium text-zinc-950">{{ $laporan->total() }}</span> barang
                ditemukan</p>
            @if (request('q'))
                <a href="{{ route('laporan.catalog') }}"
                    class="text-sm text-zinc-500 underline underline-offset-4 hover:text-zinc-950">Reset filter</a>
            @endif
        </div>

        <div class="mt-5 grid gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($laporan as $item)
                <article class="group">
                    <a href="{{ route('laporan.show', $item->kode_laporan) }}" class="block">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-zinc-100">
                            <img src="{{ asset('storage/' . $item->path_foto_barang) }}" alt="Foto {{ $item->nama_barang }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.025]"
                                loading="lazy">
                            <span
                                class="absolute left-3 top-3 rounded-full border border-white/60 bg-white/90 px-3 py-1.5 text-[11px] font-semibold text-zinc-700 backdrop-blur">Belum
                                diambil</span>
                        </div>
                        <div class="pt-4">
                            <p class="text-xs font-medium text-zinc-400">{{ $item->kode_laporan }}</p>
                            <h2 class="mt-1.5 text-lg font-semibold tracking-tight text-zinc-950">{{ $item->nama_barang }}
                            </h2>
                            <div class="mt-3 flex items-center gap-2 text-sm text-zinc-500">
                                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                                    <circle cx="12" cy="10" r="2" />
                                </svg>
                                <span>{{ $item->lokasi_temuan }}</span><span
                                    class="text-zinc-300">·</span><span>{{ $item->tanggal_temuan->format('d M Y') }}</span>
                            </div>
                        </div>
                    </a>
                </article>
            @empty
                <div class="col-span-full py-20 text-center">
                    <h2 class="text-lg font-semibold">Barang belum ditemukan</h2>
                    <p class="mt-2 text-sm text-zinc-500">Coba kata kunci yang lain.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">{{ $laporan->links() }}</div>
    </section>
@endsection

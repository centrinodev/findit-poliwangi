@php
    $links = [
        ['label' => 'Beranda', 'href' => route('laporan.index'), 'active' => request()->routeIs('laporan*')],
        ['label' => 'Kelola Laporan', 'href' => route('kelola.login'), 'active' => request()->is('kelola*')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" type="image/png" href="{{ asset('logo/Logo_Politeknik_Negeri_Banyuwangi.png') }}">
    <title>FindIt - Poliwangi</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body
    class="flex min-h-screen flex-col bg-white text-zinc-950 antialiased selection:bg-blue-100 selection:text-blue-950">
    <header class="group/nav sticky top-0 z-50 border-b border-zinc-200/80 bg-white/90 backdrop-blur-xl">
        <input type="checkbox" id="menu-toggle" class="sr-only" aria-label="Buka menu">

        <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-5 sm:px-8" aria-label="Navigasi utama">
            <a href="{{ route('laporan.index') }}"
                class="group flex items-center gap-2.5 text-lg font-semibold tracking-tight">
                <img src="{{ asset('logo/Logo_Politeknik_Negeri_Banyuwangi.png') }}" alt="Logo FindIt Poliwangi"
                    class="size-6 object-contain transition duration-300 group-hover:scale-110">
                FindIt - Poliwangi
            </a>

            <div class="hidden items-center gap-7 md:flex">
                <ul class="flex items-center gap-7">
                    @foreach ($links as $link)
                        <li>
                            <a href="{{ $link['href'] }}" @if ($link['active']) aria-current="page" @endif
                                class="group relative py-2 text-sm transition-colors {{ $link['active'] ? 'text-zinc-950' : 'text-zinc-500 hover:text-zinc-950' }}">
                                {{ $link['label'] }}
                                <span
                                    class="absolute inset-x-0 -bottom-0.5 h-px origin-left bg-zinc-950 transition-transform duration-300 {{ $link['active'] ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('laporan.create') }}"
                    class="inline-flex h-10 items-center gap-2 rounded-xl bg-zinc-900 px-4 text-sm font-medium text-white transition duration-200 hover:bg-blue-600 active:scale-[0.97]">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Lapor temuan
                </a>
            </div>

            <label for="menu-toggle"
                class="flex size-10 cursor-pointer items-center justify-center transition hover:bg-zinc-50 md:hidden">
                <span class="sr-only">Buka atau tutup menu</span>
                <div class="relative h-4 w-5">
                    <span
                        class="absolute left-0 top-1 h-0.5 w-5 rounded-full bg-zinc-950 transition-all duration-300 group-has-[#menu-toggle:checked]/nav:top-[7px] group-has-[#menu-toggle:checked]/nav:rotate-45"></span>
                    <span
                        class="absolute bottom-1 left-0 h-0.5 w-3.5 rounded-full bg-zinc-950 transition-all duration-300 group-has-[#menu-toggle:checked]/nav:bottom-[7px] group-has-[#menu-toggle:checked]/nav:w-5 group-has-[#menu-toggle:checked]/nav:-rotate-45"></span>
                </div>
            </label>
        </nav>

        <div
            class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-300 md:hidden group-has-[#menu-toggle:checked]/nav:grid-rows-[1fr]">
            <div
                class="invisible overflow-hidden border-t border-zinc-100 transition-[visibility] duration-300 group-has-[#menu-toggle:checked]/nav:visible">
                <div class="mx-auto max-w-6xl px-5 py-5 sm:px-8">
                    <ul class="divide-y divide-zinc-100">
                        @foreach ($links as $link)
                            <li><a href="{{ $link['href'] }}"
                                    class="flex items-center justify-between py-3.5 text-sm font-medium {{ $link['active'] ? 'text-zinc-950' : 'text-zinc-500' }}">{{ $link['label'] }}<svg
                                        class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M5 12h14M13 6l6 6-6 6" />
                                    </svg></a></li>
                        @endforeach
                    </ul>
                    <a href="{{ route('laporan.create') }}"
                        class="mt-4 flex h-11 items-center justify-center gap-2 rounded-xl bg-zinc-950 text-sm font-medium text-white">Lapor
                        Barang Temuan</a>
                </div>
            </div>
        </div>
    </header>

    @if (session('success') && !session('kode_laporan'))
        <div id="flash-alert"
            class="fixed right-4 top-20 z-[60] w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-950 shadow-lg shadow-emerald-950/5 sm:right-6">
            <div class="flex items-start gap-3"><span
                    class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white"><svg
                        class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="M5 12l4 4L19 7" />
                    </svg></span>
                <p class="flex-1">{{ session('success') }}</p><button type="button" data-close-alert
                    class="text-emerald-700">×</button>
            </div>
        </div>
    @endif

    <main class="flex-1">@yield('content')</main>

    <footer class="mt-20 border-t border-zinc-200 bg-zinc-50">
        <div class="mx-auto max-w-6xl px-5 py-10 sm:px-8">
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto]">
                <div><a href="{{ route('laporan.index') }}"
                        class="flex items-center gap-2.5 font-semibold tracking-tight"><img src="{{ asset('logo/Logo_Politeknik_Negeri_Banyuwangi.png') }}" alt="Logo FindIt Poliwangi"
                    class="size-6 object-contain transition duration-300 group-hover:scale-110">FindIt - Poliwangi</a>
                    <p class="mt-3 max-w-xs text-sm leading-6 text-zinc-500">Membantu barang temuan dan pemiliknya
                        bertemu kembali di lingkungan Politeknik Negeri Banyuwangi.</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Navigasi</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('laporan.index') }}" class="hover:text-blue-600">Beranda</a></li>
                        <li><a href="{{ route('laporan.create') }}" class="hover:text-blue-600">Buat laporan</a></li>
                        <li><a href="{{ route('kelola.login') }}" class="hover:text-blue-600">Kelola laporan</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Informasi</p>
                    <p class="mt-3 max-w-xs text-sm leading-6 text-zinc-500">Gunakan PIN hanya untuk mengelola laporan
                        milik sendiri.</p>
                </div>
            </div>
            <div
                class="mt-10 flex flex-col gap-3 border-t border-zinc-200 pt-5 text-xs text-zinc-500 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} FindIt Politeknik Negeri Banyuwangi.</p><span>Dikembangkan untuk
                    mahasiswa Poliwangi</span>
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('[data-close-alert]').forEach((button) => button.addEventListener('click', () => button
            .closest('#flash-alert')?.remove()));
        const menuToggle = document.querySelector('#menu-toggle');
        document.querySelectorAll('header a').forEach((link) => link.addEventListener('click', () => {
            if (menuToggle) menuToggle.checked = false;
        }));
    </script>
    @yield('scripts')
</body>

</html>

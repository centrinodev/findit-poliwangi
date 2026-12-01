<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporan = Laporan::query()
            ->where('status', 'belum dikembalikan')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('nama_barang', 'like', '%' . $request->string('q')->trim() . '%');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('laporan.index', compact('laporan'));
    }

    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:100'],
            'lokasi_ditemukan' => ['required', 'string', 'max:150'],
            'tanggal_ditemukan' => ['required', 'date', 'before_or_equal:today'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'nama_penemu' => ['required', 'string', 'max:100'],
            'nomor_whatsapp' => ['required', 'regex:/^[0-9]{8,15}$/'],
            'pin' => ['required', 'digits:6'],
            'pin_confirmation' => ['required', 'same:pin'],
        ]);

        $kodeLaporan = $this->buatKodeUnik();
        $pathFoto = $request->file('foto')->store('laporan', 'public');

        $laporan = Laporan::create([
            'kode_laporan' => $kodeLaporan,
            'nama_barang' => $validated['nama_barang'],
            'deskripsi' => $validated['deskripsi'] ?? '',
            'lokasi_temuan' => $validated['lokasi_ditemukan'],
            'tanggal_temuan' => $validated['tanggal_ditemukan'],
            'path_foto_barang' => $pathFoto,
            'nama_pelapor' => $validated['nama_penemu'],
            'nomor_wa' => $validated['nomor_whatsapp'],
            'pin_laporan' => Hash::make($validated['pin']),
            'status' => 'belum dikembalikan',
        ]);

        return redirect()
            ->route('laporan.create')
            ->with('success', 'Laporan berhasil dikirim.')
            ->with('kode_laporan', $laporan->kode_laporan);
    }

    public function show(string $kodeLaporan)
    {
        $laporan = Laporan::where('kode_laporan', $kodeLaporan)->firstOrFail();

        return view('laporan.show', compact('laporan'));
    }

    private function buatKodeUnik(): string
    {
        do {
            $kode = 'FND-' . strtoupper(Str::random(6));
        } while (Laporan::where('kode_laporan', $kode)->exists());

        return $kode;
    }
}

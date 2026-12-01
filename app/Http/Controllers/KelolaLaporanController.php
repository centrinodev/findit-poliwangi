<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class KelolaLaporanController extends Controller
{
    public function loginForm()
    {
        return view('kelola.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'kode_laporan' => ['required', 'string', 'max:20'],
            'pin' => ['required', 'digits:6'],
        ]);

        $laporan = Laporan::where('kode_laporan', $validated['kode_laporan'])->first();

        if (! $laporan || ! Hash::check($validated['pin'], $laporan->pin_laporan)) {
            return back()
                ->withInput($request->except('pin'))
                ->withErrors(['pin' => 'Kode laporan atau PIN tidak sesuai.']);
        }

        $request->session()->put('laporan_aktif', $laporan->kode_laporan);
        $request->session()->regenerate();

        return redirect()->route('kelola.edit', $laporan->kode_laporan);
    }

    public function edit(Request $request, string $kodeLaporan)
    {
        $laporan = $this->laporanAktif($request, $kodeLaporan);

        return view('kelola.edit', compact('laporan'));
    }

    public function update(Request $request, string $kodeLaporan)
    {
        $laporan = $this->laporanAktif($request, $kodeLaporan);

        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:100'],
            'lokasi_ditemukan' => ['required', 'string', 'max:150'],
            'tanggal_ditemukan' => ['required', 'date', 'before_or_equal:today'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', 'in:belum dikembalikan,sudah dikembalikan'],
        ]);

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->store('laporan', 'public');

            if ($laporan->path_foto_barang) {
                Storage::disk('public')->delete($laporan->path_foto_barang);
            }

            $laporan->path_foto_barang = $fotoBaru;
        }

        $laporan->nama_barang = $validated['nama_barang'];
        $laporan->lokasi_temuan = $validated['lokasi_ditemukan'];
        $laporan->tanggal_temuan = $validated['tanggal_ditemukan'];
        $laporan->deskripsi = $validated['deskripsi'] ?? '';
        $laporan->status = $validated['status'];
        $laporan->save();

        return redirect()
            ->route('kelola.edit', $laporan->kode_laporan)
            ->with('success', 'Perubahan laporan berhasil disimpan.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('laporan_aktif');
        $request->session()->regenerate();

        return redirect()->route('kelola.login');
    }

    private function laporanAktif(Request $request, string $kodeLaporan): Laporan
    {
        $kodeAktif = $request->session()->get('laporan_aktif');

        if ($kodeAktif !== $kodeLaporan) {
            abort(403, 'Akses laporan tidak diizinkan.');
        }

        return Laporan::where('kode_laporan', $kodeLaporan)->firstOrFail();
    }
}

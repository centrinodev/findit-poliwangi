<?php

namespace Tests\Feature;

use App\Models\Laporan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_bisa_membuat_laporan(): void
    {
        Storage::fake('public');

        $response = $this->post(route('laporan.store'), [
            'nama_barang' => 'Dompet Dummy',
            'lokasi_ditemukan' => 'Gedung A',
            'tanggal_ditemukan' => '2026-11-25',
            'deskripsi' => 'Contoh deskripsi aman.',
            'foto' => UploadedFile::fake()->image('dompet.jpg'),
            'nama_penemu' => 'Penemu Dummy',
            'nomor_whatsapp' => '6280000000000',
            'pin' => '123456',
            'pin_confirmation' => '123456',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('laporan', [
            'nama_barang' => 'Dompet Dummy',
            'status' => 'belum dikembalikan',
        ]);

        $laporan = Laporan::first();
        $this->assertNotSame('123456', $laporan->pin_laporan);
        $this->assertTrue(Hash::check('123456', $laporan->pin_laporan));
    }

    public function test_barang_sudah_dikembalikan_tidak_muncul_di_katalog(): void
    {
        Laporan::create([
            'kode_laporan' => 'FND-TEST01',
            'nama_barang' => 'Barang Dikembalikan',
            'deskripsi' => 'Dummy',
            'lokasi_temuan' => 'Gedung B',
            'tanggal_temuan' => '2026-11-25',
            'path_foto_barang' => 'laporan/dummy.jpg',
            'nama_pelapor' => 'Dummy',
            'nomor_wa' => '6280000000000',
            'pin_laporan' => Hash::make('123456'),
            'status' => 'sudah dikembalikan',
        ]);

        $this->get(route('laporan.index'))
            ->assertDontSee('Barang Dikembalikan');
    }
}

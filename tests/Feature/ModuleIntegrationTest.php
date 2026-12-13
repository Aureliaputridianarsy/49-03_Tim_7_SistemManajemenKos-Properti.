<?php

namespace Tests\Feature;

use App\Models\Housekeeper;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_public_landing_and_kamar_pages_are_accessible(): void
    {
        Kamar::create([
            'nama_kamar' => 'Kamar A',
            'tipe'       => 'Standard',
            'ukuran'     => '3 x 3 m',
            'harga'      => 800000,
            'fasilitas'  => 'Kasur, Lemari, Meja',
            'gambar'     => 'Kamar A.webp',
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Kamar A')
            ->assertSee('Rp800.000');

        $this->get('/kamar')
            ->assertStatus(200)
            ->assertSee('Kamar A');

        $this->get('/kamar/detail')
            ->assertStatus(200)
            ->assertSee('Detail Kamar')
            ->assertSee('Kamar A');
    }

    public function test_protected_module_routes_redirect_guests_to_login(): void
    {
        $this->get('/kamar/kelola')->assertRedirect('/login');
        $this->get('/penghuni')->assertRedirect('/login');
        $this->get('/housekeepers')->assertRedirect('/login');
        $this->get('/inventaris')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_manage_kamar(): void
    {
        $this->actingAs($this->user)->get('/kamar/kelola')->assertStatus(200);

        $this->actingAs($this->user)->post('/kamar', [
            'nama_kamar' => 'Kamar C',
            'tipe'       => 'VIP',
            'ukuran'     => '4 x 5 m',
            'harga'      => 2000000,
            'fasilitas'  => 'AC, TV, Kamar Mandi Dalam',
            'gambar'     => 'Kamar B.webp',
        ])->assertRedirect('/kamar/kelola');

        $kamar = Kamar::where('nama_kamar', 'Kamar C')->firstOrFail();

        $this->actingAs($this->user)->put("/kamar/{$kamar->id}", [
            'nama_kamar' => 'Kamar C Update',
            'tipe'       => 'VIP',
            'ukuran'     => '4 x 5 m',
            'harga'      => 2100000,
            'fasilitas'  => 'AC, TV',
            'gambar'     => 'Kamar B.webp',
        ])->assertRedirect('/kamar/kelola');

        $this->assertDatabaseHas('kamar', ['nama_kamar' => 'Kamar C Update', 'harga' => 2100000]);

        $this->actingAs($this->user)->delete("/kamar/{$kamar->id}")
            ->assertRedirect('/kamar/kelola');

        $this->assertDatabaseMissing('kamar', ['id' => $kamar->id]);
    }

    public function test_authenticated_user_can_manage_penghuni(): void
    {
        $this->actingAs($this->user)->get('/penghuni')->assertStatus(200);

        $this->actingAs($this->user)->post('/penghuni', [
            'nama'           => 'Rina',
            'no_ktp'         => '3201010101010001',
            'pekerjaan'      => 'Mahasiswa',
            'no_kamar'       => 'A-01',
            'kontak_darurat' => 'Ibu (081234567890)',
        ])->assertRedirect('/penghuni');

        $penghuni = Penghuni::where('nama', 'Rina')->firstOrFail();

        $this->actingAs($this->user)->put("/penghuni/{$penghuni->id}", [
            'nama'           => 'Rina Sari',
            'no_ktp'         => '3201010101010001',
            'pekerjaan'      => 'Karyawan',
            'no_kamar'       => 'A-02',
            'kontak_darurat' => 'Ibu (081234567890)',
        ])->assertRedirect('/penghuni');

        $this->assertDatabaseHas('penghuni', ['nama' => 'Rina Sari', 'no_kamar' => 'A-02']);

        $this->actingAs($this->user)->delete("/penghuni/{$penghuni->id}")
            ->assertRedirect('/penghuni');

        $this->assertDatabaseMissing('penghuni', ['id' => $penghuni->id]);
    }

    public function test_authenticated_user_can_manage_housekeepers(): void
    {
        $this->actingAs($this->user)->get('/housekeepers')->assertStatus(200);

        $this->actingAs($this->user)->post('/housekeepers', [
            'nama'            => 'Andi',
            'no_hp'           => '081234567890',
            'alamat'          => 'Bandung',
            'shift'           => 'pagi',
            'tugas_harian'    => 'Sapu dan pel lantai 1',
            'area_penanganan' => 'Lantai 1',
            'status'          => 'aktif',
        ])->assertRedirect('/housekeepers');

        $hk = Housekeeper::where('nama', 'Andi')->firstOrFail();

        $this->actingAs($this->user)->put("/housekeepers/{$hk->id}", [
            'nama'            => 'Andi Wijaya',
            'no_hp'           => '081234567890',
            'alamat'          => 'Bandung',
            'shift'           => 'siang',
            'tugas_harian'    => 'Sapu dan pel lantai 2',
            'area_penanganan' => 'Lantai 2',
            'status'          => 'nonaktif',
        ])->assertRedirect('/housekeepers');

        $this->assertDatabaseHas('housekeepers', ['nama' => 'Andi Wijaya', 'shift' => 'siang']);

        $this->actingAs($this->user)->delete("/housekeepers/{$hk->id}")
            ->assertRedirect('/housekeepers');

        $this->assertDatabaseMissing('housekeepers', ['id' => $hk->id]);
    }
}

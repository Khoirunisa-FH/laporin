<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LaporInApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_01_login_berhasil_mengembalikan_token_200(): void
    {
        User::create([
            'nim_nip' => '2320506024',
            'name' => 'Ridho Diaz',
            'email' => 'ridho@kampus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'pelapor',
        ]);

        $this->postJson('/api/v1/login', [
            'nim_nip' => '2320506024',
            'password' => 'password123',
        ])->assertOk()->assertJsonStructure(['data' => ['token', 'user']]);
    }

    public function test_02_login_password_salah_mengembalikan_401(): void
    {
        User::create([
            'nim_nip' => '2320506024',
            'name' => 'Ridho Diaz',
            'email' => 'ridho@kampus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'pelapor',
        ]);

        $this->postJson('/api/v1/login', [
            'nim_nip' => '2320506024',
            'password' => 'salah',
        ])->assertUnauthorized();
    }

    public function test_03_akses_endpoint_tanpa_token_mengembalikan_401(): void
    {
        $this->getJson('/api/v1/facilities')->assertUnauthorized();
    }

    public function test_04_pelapor_buat_pengaduan_fasilitas_vital_otomatis_high_priority_201(): void
    {
        Storage::fake('public');
        $pelapor = User::create([
            'nim_nip' => '2320506024', 'name' => 'Ridho', 'email' => 'r@k.ac.id',
            'password' => Hash::make('123'), 'role' => 'pelapor'
        ]);
        $facility = Facility::create(['code' => 'GD-204', 'name' => 'Ruang Kuliah 204', 'is_vital' => true]);

        Sanctum::actingAs($pelapor);

        $this->postJson('/api/v1/complaints', [
            'facility_id' => $facility->id,
            'category' => 'ac',
            'title' => 'AC Mati Total',
            'description' => 'Ruangan panas',
            'photo' => UploadedFile::fake()->image('ac.jpg'),
        ])->assertCreated()
          ->assertJsonPath('data.priority', 'high')
          ->assertJsonPath('data.status', 'Menunggu');
    }

    public function test_05_buat_pengaduan_tanpa_foto_mengembalikan_422(): void
    {
        $pelapor = User::create([
            'nim_nip' => '2320506024', 'name' => 'Ridho', 'email' => 'r@k.ac.id',
            'password' => Hash::make('123'), 'role' => 'pelapor'
        ]);
        $facility = Facility::create(['code' => 'GD-204', 'name' => 'Ruang Kuliah 204', 'is_vital' => true]);

        Sanctum::actingAs($pelapor);

        $this->postJson('/api/v1/complaints', [
            'facility_id' => $facility->id,
            'category' => 'ac',
            'title' => 'AC Mati',
            'description' => 'Panas',
        ])->assertUnprocessable()->assertJsonValidationErrors(['photo']);
    }

    public function test_06_bola_pelapor_tidak_bisa_lihat_pengaduan_milik_orang_lain_403(): void
    {
        $pelaporA = User::create(['nim_nip' => '111', 'name' => 'A', 'email' => 'a@k.id', 'password' => 'x', 'role' => 'pelapor']);
        $pelaporB = User::create(['nim_nip' => '222', 'name' => 'B', 'email' => 'b@k.id', 'password' => 'x', 'role' => 'pelapor']);
        $facility = Facility::create(['code' => 'GD-1', 'name' => 'R1', 'is_vital' => false]);

        $complaintA = Complaint::create([
            'ticket_code' => 'LPR-001', 'user_id' => $pelaporA->id, 'facility_id' => $facility->id,
            'category' => 'sipil', 'title' => 'Pintu Rusak', 'description' => 'Engsel lepas',
            'photo_path' => 'complaints/a.jpg', 'priority' => 'medium', 'status' => 'Menunggu'
        ]);

        Sanctum::actingAs($pelaporB);
        $this->getJson("/api/v1/complaints/{$complaintA->id}")->assertForbidden();
    }

    public function test_07_petugas_sarpras_berhasil_update_status_200(): void
    {
        $pelapor = User::create(['nim_nip' => '111', 'name' => 'A', 'email' => 'a@k.id', 'password' => 'x', 'role' => 'pelapor']);
        $sarpras = User::create(['nim_nip' => 'SRP1', 'name' => 'S', 'email' => 's@k.id', 'password' => 'x', 'role' => 'petugas_sarpras']);
        $facility = Facility::create(['code' => 'GD-1', 'name' => 'R1', 'is_vital' => false]);

        $complaint = Complaint::create([
            'ticket_code' => 'LPR-002', 'user_id' => $pelapor->id, 'facility_id' => $facility->id,
            'category' => 'sipil', 'title' => 'Meja Patah', 'description' => 'Kaki patah',
            'photo_path' => 'complaints/b.jpg', 'priority' => 'medium', 'status' => 'Menunggu'
        ]);

        Sanctum::actingAs($sarpras);
        $this->patchJson("/api/v1/complaints/{$complaint->id}/status", [
            'status' => 'Diproses',
            'notes' => 'Teknisi sedang memperbaiki meja.'
        ])->assertOk()->assertJsonPath('data.status', 'Diproses');
    }

    public function test_08_galat_bisnis_ubah_status_tiket_yang_sudah_selesai_mengembalikan_409(): void
    {
        $pelapor = User::create(['nim_nip' => '111', 'name' => 'A', 'email' => 'a@k.id', 'password' => 'x', 'role' => 'pelapor']);
        $sarpras = User::create(['nim_nip' => 'SRP1', 'name' => 'S', 'email' => 's@k.id', 'password' => 'x', 'role' => 'petugas_sarpras']);
        $facility = Facility::create(['code' => 'GD-1', 'name' => 'R1', 'is_vital' => false]);

        $complaint = Complaint::create([
            'ticket_code' => 'LPR-003', 'user_id' => $pelapor->id, 'facility_id' => $facility->id,
            'category' => 'ac', 'title' => 'AC Bocor', 'description' => 'Air menetes',
            'photo_path' => 'complaints/c.jpg', 'priority' => 'medium', 'status' => 'Selesai'
        ]);

        Sanctum::actingAs($sarpras);
        $this->patchJson("/api/v1/complaints/{$complaint->id}/status", [
            'status' => 'Diproses',
            'notes' => 'Coba buka ulang tiket'
        ])->assertStatus(409);
    }

    public function test_09_akses_tiket_tidak_ada_mengembalikan_404(): void
    {
        $sarpras = User::create(['nim_nip' => 'SRP1', 'name' => 'S', 'email' => 's@k.id', 'password' => 'x', 'role' => 'petugas_sarpras']);
        Sanctum::actingAs($sarpras);
        $this->getJson('/api/v1/complaints/9999')->assertNotFound();
    }
}
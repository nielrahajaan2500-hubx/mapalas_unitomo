<?php

namespace Tests\Feature;

use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('MAPALAS UNITOMO');
        $response->assertSee('Eksplorasi Alam');
    }

    public function test_nature_division_page_renders_successfully(): void
    {
        $response = $this->get('/bidang-alam');
        $response->assertStatus(200);
        $response->assertSee('Divisi Alam Bebas');
        $response->assertSee('Mountaineering');
    }

    public function test_art_org_division_page_renders_successfully(): void
    {
        $response = $this->get('/bidang-seni-organisasi');
        $response->assertStatus(200);
        $response->assertSee('Bidang Seni');
        $response->assertSee('Bidang Keorganisasian');
    }

    public function test_registration_page_renders_successfully(): void
    {
        $response = $this->get('/pendaftaran');
        $response->assertStatus(200);
        $response->assertSee('Formulir Pendaftaran Calon Anggota');
    }

    public function test_gallery_page_renders_successfully(): void
    {
        $response = $this->get('/galeri');
        $response->assertStatus(200);
        $response->assertSee('Galeri & Dokumentasi Ekspedisi');
    }

    public function test_registration_form_submits_and_creates_database_record(): void
    {
        $data = [
            'fullName' => 'Arya Sena',
            'nim' => '2024110099',
            'major' => 'Fakultas Teknik',
            'phone' => '081298765432',
            'interest' => 'nature',
            'motivation' => 'Ingin belajar teknik panjat tebing dan navigasi rimba.',
        ];

        $response = $this->post('/pendaftaran', $data);

        $response->assertRedirect(route('registration.create'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', [
            'full_name' => 'Arya Sena',
            'nim' => '2024110099',
            'faculty_major' => 'Fakultas Teknik',
            'interest' => 'nature',
            'status' => 'pending',
        ]);
    }
}

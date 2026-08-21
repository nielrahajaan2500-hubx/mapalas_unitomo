<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create Admin User for Filament Portal
        $admin = User::firstOrCreate(
            ['email' => 'admin@mapalas-unitomo.org'],
            [
                'name' => 'Pengurus Mapalas Unitomo',
                'password' => bcrypt('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // Seed Sample Galleries
        \App\Models\Gallery::create([
            'title' => 'Ekspedisi Mahameru - Puncak 3676 MDPL',
            'category' => 'alam',
            'image_path' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC7i3Whi_DTU9RlNtNR7v3Vdi4uJztGtIvdaDlhFJhB2M4A6iBsEeqZ0wE1VKNmCeki6l8ZgNC1R0icLeoJY9q6-5QbluzN4Rhb2HFuYIALJ_YKkEn7GhjFXU1TNYyRSsJLashzXv6YkS64eESInvqDhIHs60LhgljN8aRFwG_sTPt3ZBTzjITTjREkdwKmcSptg2ZvlH_l5BPbFij-BXU6ogXlEDw0wW42NTAHGeisxeCdjApnwzQ',
            'caption' => 'Penelitian ekosistem dan jalur pendakian vegetasi Gunung Semeru Jawa Timur bersama 15 anggota aktif.',
            'event_date' => '2025-08-17',
            'is_featured' => true,
        ]);

        \App\Models\Gallery::create([
            'title' => 'Pemanjatan Tebing Karst & Vertical Rescue',
            'category' => 'alam',
            'image_path' => 'https://lh3.googleusercontent.com/aida/AEtjO1WNlYCIEJRyP3l15V-VhDyb5aHZ42wKm9YVamp2hejf5-06_nwgfP4CsxVL4bp-ZPhRFnbSf0PpaMmcAUTM_M_mteXr7TCM72m76dvioA3aQH5OV9MQJrtZJ1F9xPyIcWCB-ASCuRChIQWMzYKwNG9yMzit5KI0eBoqcmweGW89OL8ZxUU_j8j9K50C1QIhTqENthwJv63PQAbJhp3IiQGuBagciZUDw33Wpcv7COEdv5LaEVUW0HSB4w',
            'caption' => 'Latihan pemanjatan tebing terjal dan simulasi evakuasi medis ketinggian single rope technique.',
            'event_date' => '2025-10-12',
            'is_featured' => true,
        ]);

        \App\Models\Gallery::create([
            'title' => 'Pameran Fotografi & Malam Keakraban Seni',
            'category' => 'seni',
            'image_path' => 'https://lh3.googleusercontent.com/aida/AEtjO1UbK1_2_yY0pHefsVYwZuk97EtGlvAUw63BSWWTMZ2CAOptYT8Nd96VogXycTsdQs-xvPM4w9GC3Afy-LQqeBlSZdSVpuFX3eF0m_Xx6bFJYmeD4XPfa_pEbpycjnATRtU_yczLWn3hxNBSejFh-nVBRfpQK8EgiJjAV23rVQga2zFwAQQLIs8AgLLYv_Ds3BbGEgbgrDb1qQ3xss0M2wpx-GEe91vTPDlCsmVZS-m44Q_L5VKwri9E_w',
            'caption' => 'Pameran visual karya fotografi alam liar dan peluncuran buku jurnalistik rimba di kampus Unitomo.',
            'event_date' => '2025-11-20',
            'is_featured' => true,
        ]);

        \App\Models\Gallery::create([
            'title' => 'Arung Jeram Sungai Pekalen Probolinggo',
            'category' => 'alam',
            'image_path' => 'https://lh3.googleusercontent.com/aida/AEtjO1VSirLbVLF5bukdNbeOpX54GBabwaHECCDAazgJshjG0NFhREOWg1-L9jHnx33rhWeCivXOsMvC0JTqf-n4gpf0wHB4M9W-5Vlut8QRPTi-Y0hL16tKiz_Y54NUV1ENCkwN2vgphYMcChjwvevnneDHc2Njv2UGk5r7TcK-_fS9fdLRlKPBaB2u9DclVyZ-R4IzV43WkMqVYKIjSjFOd49XqgmQ63ftjjD-8UZ46eFhe-8JK6LsityPCw',
            'caption' => 'Pelatihan teknik navigasi arus liar dan swiftwater rescue grade 3+ bagi anggota muda.',
            'event_date' => '2025-12-05',
            'is_featured' => false,
        ]);

        \App\Models\Gallery::create([
            'title' => 'Pendidikan Dasar XXXV di Gunung Penanggungan',
            'category' => 'diksar',
            'image_path' => 'https://lh3.googleusercontent.com/aida/AEtjO1V2Y_hy6mWS7V3_zgW3vz1ut5cLLWCYUX898t0p-zwbYuThGilHgRPXN49piOK9p-7Biklz92H1BJ2UT5H2GGRTss6MRVdVvR6DDVVP_7ckHCO-iubaE1Hsexloi9anRxTQ3tglLCdTU8ejnL3PnFGyWBA_7Sd2j1d82TiH2tF5PfAfTVYmd0f2W43KSVR6iHm7ReFbQxskkFNDNo-4iPF1Y66BBWRxfvL9vvmAJGbFW2bsjEgOFuN1',
            'caption' => 'Pelantikan angkatan baru setelah menempuh 5 hari rangkaian latihan navigasi darat dan survival rimba.',
            'event_date' => '2026-01-15',
            'is_featured' => true,
        ]);

        // Seed Sample Agendas
        \App\Models\Agenda::create([
            'title' => 'Open Recruitment & Pendaftaran Anggota Baru XXXVI',
            'location' => 'Sekretariat MAPALAS & Online',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(25),
            'description' => 'Penerimaan calon anggota baru mahasiswa aktif Unitomo semua jurusan.',
            'status' => 'upcoming',
        ]);

        \App\Models\Agenda::create([
            'title' => 'Simulasi Vertical Rescue & Latihan Panjat Dinding',
            'location' => 'Wall Climbing Unitomo',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
            'description' => 'Latihan rutin pemanjatan dan pemantapan sistem pengaman tali.',
            'status' => 'upcoming',
        ]);

        // Seed Sample Registrations
        \App\Models\Registration::create([
            'full_name' => 'Bintang Rimba Saputra',
            'nim' => '2024110055',
            'faculty_major' => 'Fakultas Ilmu Komunikasi',
            'phone' => '081234567890',
            'interest' => 'nature',
            'motivation' => 'Ingin memperdalam keahlian panjat tebing dan navigasi rimba.',
            'status' => 'interview',
        ]);

        \App\Models\Registration::create([
            'full_name' => 'Citra Lestari',
            'nim' => '2024120088',
            'faculty_major' => 'Fakultas Ekonomi dan Bisnis',
            'phone' => '089876543210',
            'interest' => 'art',
            'motivation' => 'Tertarik pada fotografi alam bebas dan videografi dokumenter petualangan.',
            'status' => 'pending',
        ]);
    }
}

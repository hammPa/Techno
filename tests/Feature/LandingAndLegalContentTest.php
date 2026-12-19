<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingAndLegalContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_only_promises_features_that_actually_exist(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('MUA Mitra')
            ->assertSee('Untuk MUA')
            ->assertSee('5%')
            ->assertSee('Konsultasi via WhatsApp')
            ->assertSee('Slot Real-Time')
            ->assertDontSee('MUA Pro')
            ->assertDontSee('Rp49.000')
            ->assertDontSee('Chat Langsung')
            ->assertDontSee('Cari Sesuai Lokasi')
            ->assertDontSee('Filter berdasarkan kota')
            ->assertDontSee('placeholder="Cari nama MUA, studio, atau kota"', false);
    }

    public function test_legal_pages_contain_reviewed_content_and_legal_contact_config(): void
    {
        config([
            'legal.operator_name' => 'PT Contoh Pengelola',
            'legal.contact_email' => 'legal@example.test',
            'legal.contact_address' => 'Jl. Legal No. 1, Padang',
            'legal.effective_date' => '1 Januari 2027',
            'legal.version' => '2.0',
        ]);

        $this->get(route('legal.terms'))
            ->assertOk()
            ->assertSee('Syarat &amp; Ketentuan', false)
            ->assertSee('1 Januari 2027')
            ->assertSee('Versi 2.0')
            ->assertSee('PT Contoh Pengelola')
            ->assertSee('legal@example.test')
            ->assertSee('Jl. Legal No. 1, Padang')
            ->assertSee('Identitas pengelola dan ruang lingkup layanan')
            ->assertSee('Komisi platform dan pencairan dana')
            ->assertSee('5%')
            ->assertSee('force majeure')
            ->assertSee('Pembatalan, perubahan jadwal, dan pengembalian dana')
            ->assertSee('Hukum yang berlaku dan penyelesaian sengketa');

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Kebijakan Privasi')
            ->assertSee('PT Contoh Pengelola')
            ->assertSee('legal@example.test')
            ->assertSee('UU PDP')
            ->assertSee('Masa retensi data')
            ->assertSee('Transfer data ke luar wilayah Indonesia')
            ->assertSee('Supabase')
            ->assertSee('Hak pengguna sebagai subjek data')
            ->assertSee('Data anak');
    }
}

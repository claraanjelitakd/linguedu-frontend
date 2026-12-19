<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_it_lists_the_packages_from_the_api(): void
    {
        Http::fake(['*/api/paket' => Http::response(['data' => [
            ['id' => 7, 'nama_paket' => 'Basic', 'harga' => 150000, 'desc' => '8x video, latihan soal'],
        ]])]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Rp150.000')
            ->assertSee('Latihan soal')
            ->assertSee(route('register.simulasi', ['paket' => 7]));
    }

    public function test_it_still_opens_when_the_api_is_down(): void
    {
        Http::fake(fn () => throw new ConnectionException('API mati'));

        $this->get('/')->assertOk()->assertSee('Daftar paket belum bisa dimuat');
    }
}

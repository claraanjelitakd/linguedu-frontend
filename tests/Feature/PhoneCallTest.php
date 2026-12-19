<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PhoneCallTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_must_log_in(): void
    {
        $this->get('/member/telepon')->assertRedirect(route('login'));
    }

    public function test_members_only_get_the_language_of_their_course(): void
    {
        // Tabel ini milik API, jadi dibuat di sini untuk tes.
        Schema::create('bahasa', fn (Blueprint $t) => [$t->id(), $t->string('nama_bahasa')]);
        Schema::create('kursus', fn (Blueprint $t) => [$t->id('id_course'), $t->integer('id_bahasa')]);
        Schema::create('registrasi_kursus', fn (Blueprint $t) => [$t->id(), $t->integer('id_member'), $t->integer('id_course')]);

        $user = User::factory()->create(['name' => 'Nadia Putri']);
        DB::table('bahasa')->insert(['id' => 2, 'nama_bahasa' => 'Bahasa Jepang']);
        DB::table('kursus')->insert(['id_course' => 5, 'id_bahasa' => 2]);
        DB::table('registrasi_kursus')->insert(['id_member' => $user->id, 'id_course' => 5]);

        $response = $this->actingAs($user)->get('/member/telepon')->assertOk();

        $this->assertSame(['Bahasa Jepang'], $response->viewData('courses')->pluck('label')->all());
        $this->assertSame('Nadia', $response->viewData('nama'));
    }

    public function test_every_turn_has_three_complete_replies(): void
    {
        foreach (config('percakapan') as $course) {
            foreach ($course['scenes'] as $scene) {
                foreach ($scene['turns'] as [$say, $roman, $mean, $replies]) {
                    $this->assertNotEmpty($say);
                    $this->assertNotEmpty($mean);
                    $this->assertCount(3, $replies, $say);
                    $this->assertCount(3, array_unique(array_column($replies, 0)), $say);
                }
            }
        }
    }
}

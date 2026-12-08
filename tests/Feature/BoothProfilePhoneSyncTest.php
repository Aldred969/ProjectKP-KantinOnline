<?php

namespace Tests\Feature;

use App\Models\Booth;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BoothProfilePhoneSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_updating_booth_profile_saves_phone_to_both_booths_and_users_tables(): void
    {
        $penjual = User::create([
            'name' => 'Test Penjual',
            'email' => 'testpenjual@umkm.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PENJUAL,
            'phone' => null,
        ]);

        $booth = Booth::create([
            'user_id' => $penjual->id,
            'name' => 'Outlet Test Penjual',
            'slug' => 'outlet-test-penjual-1',
            'description' => 'Profil outlet belum dilengkapi oleh penjual.',
            'location' => 'Belum diatur penjual',
            'phone' => null,
            'payment_info' => 'Tunai saat pengambilan di Booth',
            'is_open' => true,
        ]);

        $response = $this->actingAs($penjual)->put(route('penjual.booth.update'), [
            'name' => 'Kedai Baru Test',
            'location' => 'Kantin Teknik',
            'phone' => '085156136561',
            'bank_account' => 'BCA 1234567890 a.n. Test Penjual',
            'payment_info' => 'Tunai di Booth atau Transfer BCA',
            'description' => 'Menjual aneka makanan dan minuman.',
            'is_open' => '1',
        ]);

        $response->assertRedirect(route('penjual.booth.edit'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('booths', [
            'id' => $booth->id,
            'phone' => '085156136561',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $penjual->id,
            'phone' => '085156136561',
        ]);
    }
}

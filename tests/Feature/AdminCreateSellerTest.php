<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCreateSellerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_seller_and_booth_name_matches_profile_name_without_outlet_prefix(): void
    {
        $admin = User::create([
            'name' => 'Kepala Koperasi',
            'email' => 'admin.create@koperasi.unsada.ac.id',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.sellers.store'), [
                'name' => 'Warung Ibu Ratna',
                'email' => 'ratna@umkm.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $seller = User::where('email', 'ratna@umkm.test')->firstOrFail();

        $this->assertDatabaseHas('booths', [
            'user_id' => $seller->id,
            'name' => 'Warung Ibu Ratna',
        ]);

        $this->assertDatabaseMissing('booths', [
            'user_id' => $seller->id,
            'name' => 'Outlet Warung Ibu Ratna',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function client(string $email): Client
    {
        return Client::create(['nom' => 'T', 'prenom' => 'T', 'email' => $email, 'mot_de_passe' => bcrypt('secret123')]);
    }

    public function test_seul_l_administrateur_voit_la_page(): void
    {
        config(['admin.email' => 'admin@test.ma']);

        $this->actingAs($this->client('client@test.ma'))->get('/admin')->assertStatus(403);
        $this->actingAs($this->client('admin@test.ma'))->get('/admin')->assertOk();
    }
}
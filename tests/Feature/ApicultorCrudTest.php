<?php

namespace Tests\Feature;

use App\Models\Apicultor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApicultorCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_apicultor()
    {
        $data = [
            'nome' => 'João Apicultor',
            'cpf' => '12345678901',
            'telefone' => '11999999999',
        ];

        $response = $this->post(route('apicultores.store'), $data);

        $response->assertRedirect(route('apicultores.index'));
        $this->assertDatabaseHas('apicultores', ['nome' => 'João Apicultor']);
    }

    public function test_can_list_apicultores()
    {
        Apicultor::factory()->count(3)->create();

        $response = $this->get(route('apicultores.index'));

        $response->assertStatus(200);
        $response->assertViewHas('apicultores');
    }

    public function test_can_update_apicultor()
    {
        $ap = Apicultor::factory()->create(['nome' => 'Old Name']);

        $data = [
            'nome' => 'New Name',
            'cpf' => '12345678901',
            'telefone' => '11999999999',
            'logradouro' => 'Rua Teste',
            'cidade' => 'São Paulo',
            'uf' => 'SP',
        ];

        $response = $this->put(route('apicultores.update', $ap), $data);

        $response->assertRedirect(route('apicultores.index'));
        $this->assertDatabaseHas('apicultores', ['id' => $ap->id, 'nome' => 'New Name']);
    }

    public function test_can_delete_apicultor()
    {
        $ap = Apicultor::factory()->create();

        $ap->endereco()->create([
            'logradouro' => 'Rua Teste',
            'cidade' => 'São Paulo',
            'uf' => 'SP',
        ]);

        $response = $this->delete(route('apicultores.destroy', $ap));

        $response->assertRedirect(route('apicultores.index'));
        $this->assertDatabaseMissing('apicultores', ['id' => $ap->id]);
    }
}

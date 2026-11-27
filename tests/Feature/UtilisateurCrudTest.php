<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UtilisateurCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_completes_the_utilisateur_crud_workflow(): void
    {
        $attributes = [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'city' => 'London',
            'phone' => '0123456789',
            'company' => 'Analytical Engines',
        ];

        $this->get(route('utilisateurs.create'))
            ->assertOk()
            ->assertSee('name="name"', false);

        $this->post(route('utilisateurs.store'), $attributes)
            ->assertRedirect(route('utilisateurs.index'));

        $utilisateur = Utilisateur::firstOrFail();

        $this->get(route('utilisateurs.index'))
            ->assertOk()
            ->assertSee($attributes['name']);
        $this->get(route('utilisateurs.show', $utilisateur->id))
            ->assertOk()
            ->assertSee($attributes['company']);
        $this->get(route('utilisateurs.edit', $utilisateur->id))
            ->assertOk()
            ->assertSee('value="'.$attributes['email'].'"', false);

        $updatedAttributes = array_merge($attributes, [
            'name' => 'Ada Byron',
            'city' => 'Oxford',
        ]);

        $this->put(route('utilisateurs.update', $utilisateur->id), $updatedAttributes)
            ->assertRedirect(route('utilisateurs.index'));
        $this->assertDatabaseHas('utilisateurs', [
            'id' => $utilisateur->id,
            'name' => 'Ada Byron',
            'email' => $attributes['email'],
            'city' => 'Oxford',
        ]);

        $this->delete(route('utilisateurs.destroy', $utilisateur->id))
            ->assertRedirect(route('utilisateurs.index'));
        $this->assertDatabaseMissing('utilisateurs', ['id' => $utilisateur->id]);
    }

    public function test_it_rejects_an_invalid_utilisateur_email(): void
    {
        $this->from(route('utilisateurs.create'))
            ->post(route('utilisateurs.store'), [
                'name' => 'Ada Lovelace',
                'email' => 'not-an-email',
                'city' => 'London',
                'phone' => '0123456789',
                'company' => 'Analytical Engines',
            ])
            ->assertRedirect(route('utilisateurs.create'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('utilisateurs', 0);
    }
}

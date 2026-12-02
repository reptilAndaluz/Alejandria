<?php

namespace Tests\Feature;

use App\Models\Autor;
use App\Models\Libro;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutorLibroTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_administrators_can_access_autor_and_libro_routes(): void
    {
        $this->get(route('autor.index'))->assertRedirect(route('login'));
        $this->get(route('autor.create'))->assertRedirect(route('login'));
        $this->get(route('libro.index'))->assertRedirect(route('login'));
        $this->get(route('libro.create'))->assertRedirect(route('login'));

        $lector = User::factory()->create();

        $this->actingAs($lector)->get(route('autor.index'))->assertForbidden();
        $this->actingAs($lector)->get(route('autor.create'))->assertForbidden();
        $this->actingAs($lector)->post(route('autor.store'), [])->assertForbidden();
        $this->actingAs($lector)->get(route('libro.index'))->assertForbidden();
        $this->actingAs($lector)->get(route('libro.create'))->assertForbidden();
        $this->actingAs($lector)->post(route('libro.store'), [])->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('autor.index'))->assertOk();
        $this->actingAs($admin)->get(route('autor.create'))->assertOk();
        $this->actingAs($admin)->get(route('libro.index'))->assertOk();
        $this->actingAs($admin)->get(route('libro.create'))->assertOk();
    }

    public function test_admin_can_create_autor_and_validations_are_enforced(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('autor.store'), [
                'nombre' => 'Miguel',
                'apellidos' => 'de Cervantes',
                'nacionalidad' => 'Española',
                'fecha_nacimiento' => '1547-09-29',
            ])
            ->assertRedirect(route('autor.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('autor', [
            'nombre' => 'Miguel',
            'apellidos' => 'de Cervantes',
            'nacionalidad' => 'Española',
        ]);

        // Duplicate nombre + apellidos must be caught by try/catch QueryException
        $this->actingAs($admin)
            ->post(route('autor.store'), [
                'nombre' => 'Miguel',
                'apellidos' => 'de Cervantes',
            ])
            ->assertSessionHas('error');

        // fecha_nacimiento today or future must fail
        $this->actingAs($admin)
            ->post(route('autor.store'), [
                'nombre' => 'Autor',
                'apellidos' => 'Futuro',
                'fecha_nacimiento' => now()->toDateString(),
            ])
            ->assertSessionHasErrors('fecha_nacimiento');
    }

    public function test_admin_can_create_libro_and_validations_are_enforced(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $autor = Autor::create([
            'nombre' => 'Gabriel',
            'apellidos' => 'García Márquez',
        ]);

        // Valid 13-digit ISBN
        $this->actingAs($admin)
            ->post(route('libro.store'), [
                'autor_id' => $autor->id,
                'titulo' => 'Cien años de soledad',
                'isbn' => '9788497592208',
                'anio_publicacion' => 1967,
                'paginas' => 496,
                'sinopsis' => 'Historia de la familia Buendía en Macondo.',
            ])
            ->assertRedirect(route('libro.index'))
            ->assertSessionHas('success');

        // Valid 10-digit ISBN
        $this->actingAs($admin)
            ->post(route('libro.store'), [
                'autor_id' => $autor->id,
                'titulo' => 'El amor en los tiempos del cólera',
                'isbn' => '0307389731',
                'anio_publicacion' => 1985,
            ])
            ->assertRedirect(route('libro.index'));

        $this->assertDatabaseCount('libro', 2);

        // Invalid ISBN with hyphens
        $this->actingAs($admin)
            ->post(route('libro.store'), [
                'autor_id' => $autor->id,
                'titulo' => 'Libro inválido',
                'isbn' => '978-849759220',
                'anio_publicacion' => 2000,
            ])
            ->assertSessionHasErrors('isbn');

        // Duplicate ISBN must fail validation
        $this->actingAs($admin)
            ->post(route('libro.store'), [
                'autor_id' => $autor->id,
                'titulo' => 'Libro duplicado',
                'isbn' => '9788497592208',
                'anio_publicacion' => 2000,
            ])
            ->assertSessionHasErrors('isbn');

        // Invalid anio_publicacion, paginas, and sinopsis length
        $this->actingAs($admin)
            ->post(route('libro.store'), [
                'autor_id' => $autor->id,
                'titulo' => 'Libro con errores',
                'isbn' => '1234567890',
                'anio_publicacion' => (int) date('Y') + 1,
                'paginas' => 0,
                'sinopsis' => str_repeat('a', 2001),
            ])
            ->assertSessionHasErrors(['anio_publicacion', 'paginas', 'sinopsis']);
    }

    public function test_autor_and_libro_relationships_and_restrict_delete(): void
    {
        $autor = Autor::create([
            'nombre' => 'George',
            'apellidos' => 'Orwell',
        ]);

        $libro = Libro::create([
            'autor_id' => $autor->id,
            'titulo' => '1984',
            'isbn' => '9780451524935',
            'anio_publicacion' => 1949,
        ]);

        $this->assertTrue($autor->libros->contains($libro));
        $this->assertSame($autor->id, $libro->autor->id);

        $this->expectException(QueryException::class);
        $autor->delete();
    }

    public function test_libro_create_warns_and_links_to_autor_create_when_no_autores_exist(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('libro.create'))
            ->assertOk()
            ->assertSee('Debes registrar al menos un autor antes de dar de alta un libro.')
            ->assertSee(route('autor.create'));
    }
}

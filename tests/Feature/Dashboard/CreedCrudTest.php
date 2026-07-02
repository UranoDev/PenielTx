<?php

namespace Tests\Feature\Dashboard;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;
use App\Models\Creed;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CreedCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $editor;

    protected User $servidor;

    protected User $normalUser;

    protected BibleVerse $mockVerse;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles, permissions, and settings
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(SettingsSeeder::class);

        // Create users with different roles
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');

        $this->editor = User::factory()->create();
        $this->editor->assignRole('Editor');

        $this->servidor = User::factory()->create();
        $this->servidor->assignRole('Servidor');

        $this->normalUser = User::factory()->create(); // No role

        // Create mock bible structures so parser can succeed in tests
        $version = BibleVersion::create([
            'code' => 'rv60',
            'name' => 'Reina-Valera 1960',
        ]);

        $book = BibleBook::create([
            'code' => 'JHN',
            'name' => 'Juan',
            'abbreviation' => 'Jn.',
            'order' => 43,
        ]);

        $this->mockVerse = BibleVerse::create([
            'version_id' => $version->id,
            'book_id' => $book->id,
            'chapter' => 3,
            'number' => 16,
            'content' => 'Porque de tal manera amó Dios al mundo...',
        ]);
    }

    /**
     * Test authorized users can see creeds list.
     */
    public function test_authorized_users_can_view_creeds_index(): void
    {
        $creed = Creed::factory()->create([
            'name' => 'Doctrina de la Biblia',
            'short_description' => 'La revelación escrita de Dios.',
        ]);

        // Editor (has manage credos)
        $response = $this->actingAs($this->editor)->get(route('dashboard.creeds.index'));
        $response->assertStatus(200);
        $response->assertSee('Doctrina de la Biblia');

        // Admin
        $response = $this->actingAs($this->admin)->get(route('dashboard.creeds.index'));
        $response->assertStatus(200);
        $response->assertSee('Doctrina de la Biblia');
    }

    /**
     * Test unauthorized users cannot see creeds list.
     */
    public function test_unauthorized_users_cannot_view_creeds_index(): void
    {
        // Normal user has no role/permission
        $response = $this->actingAs($this->normalUser)->get(route('dashboard.creeds.index'));
        $response->assertStatus(403);

        // Guest
        $response = $this->get(route('dashboard.creeds.index'));
        $this->assertTrue($response->status() === 302 || $response->status() === 403);
    }

    /**
     * Test we can load the create page.
     */
    public function test_can_load_create_creed_page(): void
    {
        $response = $this->actingAs($this->editor)->get(route('dashboard.creeds.create'));
        $response->assertStatus(200);
    }

    /**
     * Test a creed can be created successfully with valid inputs.
     */
    public function test_creed_can_be_created_with_valid_reference(): void
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('creed.jpg');

        $data = [
            'name' => 'El Amor Eterno',
            'short_description' => 'Un amor inquebrantable.',
            'long_description' => 'Dios nos amó antes de la fundación del mundo...',
            'bible_references' => 'Juan 3:16',
            'image' => $image,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.creeds.store'), $data);

        $response->assertRedirect(route('dashboard.creeds.index'));

        $this->assertDatabaseHas('creeds', [
            'name' => 'El Amor Eterno',
            'short_description' => 'Un amor inquebrantable.',
            'bible_references' => 'Juan 3:16',
            'is_active' => true,
        ]);

        $creed = Creed::where('name', 'El Amor Eterno')->first();
        $this->assertNotNull($creed->image_path);

        $storedPath = str_replace('/storage/', '', $creed->image_path);
        Storage::disk('public')->assertExists($storedPath);

        // Verify that the relationship is synced successfully!
        $this->assertCount(1, $creed->bibleVerses);
        $this->assertEquals($this->mockVerse->id, $creed->bibleVerses->first()->id);
    }

    /**
     * Test creating a creed fails if bible reference is invalid.
     */
    public function test_creed_creation_fails_with_invalid_bible_reference(): void
    {
        $data = [
            'name' => 'Doctrina Errática',
            'short_description' => 'Ejemplo de error.',
            'long_description' => 'Esta doctrina no pasará la validación de versículo.',
            'bible_references' => 'Juan 3:999', // Invalid verse (does not exist in DB)
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->editor)->post(route('dashboard.creeds.store'), $data);

        $response->assertSessionHasErrors('bible_references');
        $this->assertDatabaseMissing('creeds', [
            'name' => 'Doctrina Errática',
        ]);
    }

    /**
     * Test we can load the edit page.
     */
    public function test_can_load_edit_creed_page(): void
    {
        $creed = Creed::factory()->create();

        $response = $this->actingAs($this->editor)->get(route('dashboard.creeds.edit', $creed));
        $response->assertStatus(200);
    }

    /**
     * Test a creed can be updated successfully.
     */
    public function test_creed_can_be_updated(): void
    {
        Storage::fake('public');

        $creed = Creed::factory()->create([
            'name' => 'Nombre Viejo',
            'bible_references' => '',
        ]);

        $image = UploadedFile::fake()->image('creed_new.jpg');

        $data = [
            'name' => 'Nombre Nuevo',
            'short_description' => 'Nueva desc corta.',
            'long_description' => 'Nueva desc larga.',
            'bible_references' => 'Juan 3:16',
            'image' => $image,
            'is_active' => '0',
        ];

        $response = $this->actingAs($this->editor)->put(route('dashboard.creeds.update', $creed), $data);

        $response->assertRedirect(route('dashboard.creeds.index'));

        $this->assertDatabaseHas('creeds', [
            'id' => $creed->id,
            'name' => 'Nombre Nuevo',
            'short_description' => 'Nueva desc corta.',
            'bible_references' => 'Juan 3:16',
            'is_active' => false,
        ]);

        $creed->refresh();
        $this->assertNotNull($creed->image_path);

        $storedPath = str_replace('/storage/', '', $creed->image_path);
        Storage::disk('public')->assertExists($storedPath);

        // Relationship should now be synced
        $this->assertCount(1, $creed->bibleVerses);
        $this->assertEquals($this->mockVerse->id, $creed->bibleVerses->first()->id);
    }
}

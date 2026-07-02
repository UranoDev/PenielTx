<?php

namespace Tests\Unit;

use App\Models\Sermon;
use Carbon\Carbon;
use Database\Seeders\SermonSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SermonTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can create a sermon and retrieve its values.
     */
    public function test_sermon_can_be_created_and_attributes_are_cast(): void
    {
        $sermon = Sermon::factory()->create([
            'title' => 'Caminando con Fe',
            'description' => 'Un sermón de fe.',
            'youtube_video_id' => 'dQw4w9WgXcQ',
            'preached_at' => '2026-07-01',
            'passage' => 'Marcos 4:35-41',
            'series' => 'Vida Abundante',
            'speaker' => 'Pr. Esteban Martínez',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('sermons', [
            'title' => 'Caminando con Fe',
            'youtube_video_id' => 'dQw4w9WgXcQ',
            'passage' => 'Marcos 4:35-41',
            'series' => 'Vida Abundante',
            'speaker' => 'Pr. Esteban Martínez',
        ]);

        $this->assertIsBool($sermon->is_active);
        $this->assertTrue($sermon->is_active);
        $this->assertInstanceOf(Carbon::class, $sermon->preached_at);
        $this->assertEquals('2026-07-01', $sermon->preached_at->format('Y-m-d'));
    }

    /**
     * Test active scope filters only active sermons.
     */
    public function test_active_scope_filters_correctly(): void
    {
        Sermon::factory()->create(['title' => 'Active Sermon', 'is_active' => true]);
        Sermon::factory()->create(['title' => 'Inactive Sermon', 'is_active' => false]);

        $activeSermons = Sermon::active()->get();

        $this->assertCount(1, $activeSermons);
        $this->assertEquals('Active Sermon', $activeSermons->first()->title);
    }

    /**
     * Test recent scope sorts sermons correctly by preached_at descending.
     */
    public function test_recent_scope_sorts_correctly(): void
    {
        Sermon::factory()->create(['title' => 'Oldest', 'preached_at' => '2026-01-01']);
        Sermon::factory()->create(['title' => 'Newest', 'preached_at' => '2026-07-01']);
        Sermon::factory()->create(['title' => 'Middle', 'preached_at' => '2026-04-01']);

        $recentSermons = Sermon::recent()->get();

        $this->assertCount(3, $recentSermons);
        $this->assertEquals('Newest', $recentSermons->get(0)->title);
        $this->assertEquals('Middle', $recentSermons->get(1)->title);
        $this->assertEquals('Oldest', $recentSermons->get(2)->title);
    }

    /**
     * Test that SermonSeeder successfully populates sermons table.
     */
    public function test_sermon_seeder_populates_table(): void
    {
        $this->seed(SermonSeeder::class);

        $this->assertDatabaseHas('sermons', [
            'title' => 'Caminando con Fe en la Tormenta',
            'speaker' => 'Pr. Esteban Martínez',
        ]);

        $this->assertDatabaseHas('sermons', [
            'title' => 'El Valor Supremo de la Gracia',
            'series' => 'Doctrinas',
        ]);

        $this->assertDatabaseHas('sermons', [
            'title' => 'Crianza con Principios Eternos',
            'passage' => 'Deuteronomio 6:4-9',
        ]);
    }
}

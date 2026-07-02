<?php

namespace Tests\Unit;

use App\Models\TeamMember;
use Database\Seeders\TeamMemberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamMemberTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can create a team member and retrieve its values.
     */
    public function test_team_member_can_be_created_and_attributes_are_cast(): void
    {
        $member = TeamMember::factory()->create([
            'name' => 'Pr. Esteban Martínez',
            'position' => 'Pastor Principal',
            'bio' => 'Biografía de Esteban',
            'sort_order' => 10,
            'tag' => 'Fundador',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('team_members', [
            'name' => 'Pr. Esteban Martínez',
            'position' => 'Pastor Principal',
            'bio' => 'Biografía de Esteban',
            'sort_order' => 10,
            'tag' => 'Fundador',
        ]);

        $this->assertIsBool($member->is_active);
        $this->assertTrue($member->is_active);
        $this->assertIsInt($member->sort_order);
        $this->assertEquals(10, $member->sort_order);
    }

    /**
     * Test active scope filters only active members.
     */
    public function test_active_scope_filters_correctly(): void
    {
        TeamMember::factory()->create(['name' => 'Active Member', 'is_active' => true]);
        TeamMember::factory()->create(['name' => 'Inactive Member', 'is_active' => false]);

        $activeMembers = TeamMember::active()->get();

        $this->assertCount(1, $activeMembers);
        $this->assertEquals('Active Member', $activeMembers->first()->name);
    }

    /**
     * Test ordered scope sorts members correctly.
     */
    public function test_ordered_scope_sorts_correctly(): void
    {
        TeamMember::factory()->create(['name' => 'Second', 'sort_order' => 20]);
        TeamMember::factory()->create(['name' => 'First', 'sort_order' => 10]);
        TeamMember::factory()->create(['name' => 'Third', 'sort_order' => 30]);

        $orderedMembers = TeamMember::ordered()->get();

        $this->assertCount(3, $orderedMembers);
        $this->assertEquals('First', $orderedMembers->get(0)->name);
        $this->assertEquals('Second', $orderedMembers->get(1)->name);
        $this->assertEquals('Third', $orderedMembers->get(2)->name);
    }

    /**
     * Test that TeamMemberSeeder successfully populates team_members table.
     */
    public function test_team_member_seeder_populates_table(): void
    {
        $this->seed(TeamMemberSeeder::class);

        $this->assertDatabaseHas('team_members', [
            'name' => 'Pr. Esteban Martínez',
            'position' => 'Pastor Principal',
        ]);

        $this->assertDatabaseHas('team_members', [
            'name' => 'Pr. Carlos Ortega',
            'position' => 'Pastor de Células y Familias',
        ]);

        $this->assertDatabaseHas('team_members', [
            'name' => 'Diana de Martínez',
            'position' => 'Directora de Educación Infantil',
        ]);
    }
}

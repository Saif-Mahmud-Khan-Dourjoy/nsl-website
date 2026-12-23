<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use App\Models\Technology;
use App\Models\TechPhase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TechStackManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function svg(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('icon.svg', '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><script>alert(1)</script><circle cx="12" cy="12" r="10" fill="#fff"/></svg>');
    }

    public function test_admin_pages_need_login(): void
    {
        $this->get('/admin/technologies')->assertRedirect('/admin/login');
        $this->get('/admin/tech-phases')->assertRedirect('/admin/login');
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs(User::factory()->create());
        $technology = Technology::factory()->create();
        $phase = TechPhase::factory()->create();

        $this->get('/admin/technologies')->assertOk()->assertSee($technology->name);
        $this->get('/admin/technologies/create')->assertOk();
        $this->get("/admin/technologies/{$technology->id}/edit")->assertOk();
        $this->get('/admin/tech-phases')->assertOk()->assertSee($phase->title);
        $this->get('/admin/tech-phases/create')->assertOk()->assertSee($technology->name);
        $this->get("/admin/tech-phases/{$phase->id}/edit")->assertOk();
    }

    public function test_admin_creates_a_technology_with_a_cleaned_svg_icon(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/technologies', ['name' => 'Deno', 'icon' => $this->svg(), 'row' => '2', 'is_active' => '1'])
            ->assertRedirect('/admin/technologies');

        $technology = Technology::firstWhere('name', 'Deno');
        $this->assertSame(2, $technology->row);
        Storage::disk('public')->assertExists($technology->icon);
        $this->assertStringNotContainsString('<script', Storage::disk('public')->get($technology->icon));
    }

    public function test_technology_validation(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/technologies', ['name' => '', 'row' => '7'])
            ->assertSessionHasErrors(['name', 'icon', 'row']);
    }

    public function test_technology_can_be_only_a_phase_tool(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/technologies', ['name' => 'dbt', 'icon' => $this->svg(), 'row' => '']);

        $this->assertNull(Technology::firstWhere('name', 'dbt')->row);
    }

    public function test_admin_creates_and_updates_a_phase_card(): void
    {
        $this->actingAs(User::factory()->create());
        [$go, $rust] = Technology::factory()->count(2)->create();

        $this->post('/admin/tech-phases', [
            'title' => 'Build',
            'produces_text' => "Codebase\r\n\r\n  CI pipeline  \n",
            'technologies' => [$go->id, $rust->id],
            'is_active' => '1',
        ])->assertRedirect('/admin/tech-phases');

        $phase = TechPhase::firstWhere('title', 'Build');
        $this->assertSame(['Codebase', 'CI pipeline'], $phase->produces);
        $this->assertEqualsCanonicalizing([$go->id, $rust->id], $phase->technologies->pluck('id')->all());

        $this->put("/admin/tech-phases/{$phase->id}", ['title' => 'Build & ship', 'produces_text' => 'Codebase', 'technologies' => [$go->id]])
            ->assertRedirect('/admin/tech-phases');

        $phase->refresh();
        $this->assertSame('Build & ship', $phase->title);
        $this->assertFalse($phase->is_active);
        $this->assertSame([$go->id], $phase->technologies->pluck('id')->all());
    }

    public function test_phase_card_validation(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/tech-phases', ['title' => '', 'produces_text' => '', 'technologies' => [999]])
            ->assertSessionHasErrors(['title', 'produces', 'technologies.0']);

        $this->post('/admin/tech-phases', ['title' => 'Too much', 'produces_text' => implode("\n", range(1, 7))])
            ->assertSessionHasErrors('produces');
    }

    public function test_deleting_a_technology_removes_it_from_cards_and_its_icon(): void
    {
        $this->actingAs(User::factory()->create());
        Storage::disk('public')->put('technologies/go.svg', '<svg/>');
        $go = Technology::factory()->create(['icon' => 'technologies/go.svg']);
        $phase = TechPhase::factory()->create();
        $phase->technologies()->sync([$go->id]);

        $this->delete("/admin/technologies/{$go->id}")->assertRedirect('/admin/technologies');

        $this->assertCount(0, $phase->technologies()->get());
        Storage::disk('public')->assertMissing('technologies/go.svg');
    }

    public function test_toggle_and_reorder_work_for_both_types(): void
    {
        $this->actingAs(User::factory()->create());
        $a = Technology::factory()->create(['sort_order' => 1]);
        $b = Technology::factory()->create(['sort_order' => 2]);
        $phase = TechPhase::factory()->create();

        $this->patch("/admin/technologies/{$b->id}/move/up")->assertRedirect();
        $this->assertSame([$b->id, $a->id], Technology::ordered()->pluck('id')->all());

        $this->patch("/admin/tech-phases/{$phase->id}/toggle")->assertRedirect();
        $this->assertFalse($phase->fresh()->is_active);
    }

    public function test_home_page_shows_the_rows_and_cards_from_the_admin(): void
    {
        $go = Technology::factory()->create(['name' => 'Golang', 'row' => 1]);
        Technology::factory()->create(['name' => 'Snowflake', 'row' => 2]);
        $dbt = Technology::factory()->create(['name' => 'dbt-core', 'row' => null]);
        Technology::factory()->inactive()->create(['name' => 'Hidden Tech', 'row' => 1]);
        $phase = TechPhase::factory()->create(['title' => 'Discover', 'produces' => ['Scoped plan']]);
        $phase->technologies()->sync([$go->id, $dbt->id]);
        TechPhase::factory()->inactive()->create(['title' => 'Secret phase']);

        $this->get('/')
            ->assertOk()
            ->assertSee('alt="Golang"', false)
            ->assertSee('alt="Snowflake"', false)
            ->assertSee('alt="dbt-core"', false)      // on the card, though not in a row
            ->assertSee('Discover')
            ->assertSee('Scoped plan')
            ->assertSee('>01<', false)
            ->assertDontSee('Hidden Tech')
            ->assertDontSee('Secret phase');
    }

    public function test_empty_rows_and_cards_are_hidden(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="tech"', false)
            ->assertDontSee('Languages and frameworks')
            ->assertDontSee('tech-flow', false);
    }

    public function test_section_text_defaults_to_config(): void
    {
        $this->get('/')->assertOk()->assertSee(config('home.tech.text'))->assertSee(config('home.tech.label'));
    }

    public function test_admin_edits_section_text_shown_on_site(): void
    {
        $this->put('/admin/technologies/section', ['section_label' => 'X', 'section_text' => 'Y'])->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create());

        $this->get('/admin/technologies')->assertOk()->assertSee(config('home.tech.text'));

        $this->put('/admin/technologies/section', [
            'section_label' => 'Our toolbox',
            'section_text' => 'Thirty technologies in house, mapped to each phase.',
        ])->assertRedirect('/admin/technologies')->assertSessionHas('status');

        $this->assertSame('Our toolbox', Setting::lookup('tech.label'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Our toolbox')
            ->assertSee('Thirty technologies in house, mapped to each phase.')
            ->assertDontSee('Forty-two technologies');
    }

    public function test_section_text_is_validated(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from('/admin/technologies')
            ->put('/admin/technologies/section', ['section_label' => '', 'section_text' => str_repeat('a', 301)])
            ->assertRedirect('/admin/technologies')
            ->assertSessionHasErrors(['section_label', 'section_text']);

        $this->assertDatabaseCount('settings', 0);
    }
}

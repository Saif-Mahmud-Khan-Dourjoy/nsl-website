<?php

namespace Database\Seeders;

use App\Models\Technology;
use App\Models\TechPhase;
use App\Support\ImageStore;
use Illuminate\Database\Seeder;

/**
 * The Tech stack section as designed: the icons of both scrolling rows, the tools used only on the
 * phase cards, and the four phase cards. Icons are the trusted design SVGs in resources/images/tech.
 * Skips anything that already exists (by name / title), so it is safe to run again.
 */
class TechStackSeeder extends Seeder
{
    /** [key (icon file), name, row] in display order; row null = phase cards only. */
    private const TECHNOLOGIES = [
        ['java', 'Java', 1], ['next-js', 'Next.js', 1], ['typescript', 'TypeScript', 1], ['go', 'Go', 1],
        ['rust', 'Rust', 1], ['python', 'Python', 1], ['php', 'PHP', 1], ['laravel', 'Laravel', 1],
        ['net', '.NET', 1], ['kotlin', 'Kotlin', 1],
        ['kafka', 'Kafka', 2], ['graphql', 'GraphQL', 2], ['kubernetes', 'Kubernetes', 2], ['docker', 'Docker', 2],
        ['terraform', 'Terraform', 2], ['aws', 'AWS', 2], ['azure', 'Azure', 2], ['google-cloud', 'Google Cloud', 2],
        ['spark', 'Spark', 2], ['snowflake', 'Snowflake', 2],
        ['figma', 'Figma', null], ['grafana', 'Grafana', null], ['dbt', 'dbt', null], ['react', 'React', null],
        ['node-js', 'Node.js', null], ['postgresql', 'PostgreSQL', null],
    ];

    private const PHASES = [
        ['Discover & strategy', ['figma', 'grafana', 'dbt'], ['Discovery report', 'User personas', 'Scoped plan']],
        ['Design', ['figma', 'react', 'typescript', 'next-js'], ['Visual direction', 'UI screens', 'Design system']],
        ['Build', ['go', 'node-js', 'postgresql', 'kubernetes'], ['Codebase', 'CMS integration', 'CI pipeline']],
        ['Optimise', ['grafana', 'snowflake', 'aws'], ['Experiment plan', 'Perf budget', 'Launch report']],
    ];

    public function run(): void
    {
        $ids = [];
        foreach (self::TECHNOLOGIES as $i => [$key, $name, $row]) {
            $technology = Technology::firstWhere('name', $name) ?? Technology::create([
                'name' => $name,
                'icon' => ImageStore::store(resource_path("images/tech/{$key}.svg"), 'technologies', null, null, 90, $name),
                'row' => $row,
                'is_active' => true,
                'sort_order' => $i + 1,
            ]);
            $ids[$key] = $technology->id;
        }

        foreach (self::PHASES as $i => [$title, $tools, $produces]) {
            if (TechPhase::where('title', $title)->exists()) {
                continue;
            }

            TechPhase::create(['title' => $title, 'produces' => $produces, 'is_active' => true, 'sort_order' => $i + 1])
                ->technologies()->sync(array_map(fn ($key) => $ids[$key], $tools));
        }
    }
}

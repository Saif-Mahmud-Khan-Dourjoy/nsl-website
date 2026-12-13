<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Support\ImageStore;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        // Order from design/tokens.md. Raster logos are stored at 2x their design size (rendered at half).
        // The SVGs are trusted design exports.
        $clients = [
            ['Shodesh Group', 'shodesh-group.svg', null],
            ['intelleXis', 'intellexis.png', 306],
            ['Moriom Enterprise', 'moriom-enterprise.svg', null],
            ['Media365', 'media365.svg', null],
            ['LAXFO', 'laxfo.png', 260],
            ['eco Threads & Yarns', 'eco-threads.svg', null],
            ['EUDB Accessories Limited', 'eudb-accessories.svg', null],
            ['Chhaya', 'logo-08.png', 296],
        ];

        foreach ($clients as $i => [$name, $file, $width]) {
            if (Client::where('name', $name)->exists()) {
                continue;
            }

            Client::create([
                'name' => $name,
                'logo' => ImageStore::store(base_path("design/assets/clients/{$file}"), 'clients', $width, null, 90, $name),
                'is_active' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }
}

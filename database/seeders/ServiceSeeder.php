<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Imports the shipyard tariff (converted from Tariff-Table_2_0.xlsx) into categories + services.
 * Safe to re-run: existing categories/services are matched by name/description and not duplicated.
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/services.json')), true);

        foreach ($data as $i => $c) {
            $category = Category::firstOrCreate(
                ['name' => $c['name']],
                ['note' => $c['note'] ?? null, 'sort_order' => ($i + 1) * 10]
            );

            foreach ($c['services'] as $s) {
                Service::firstOrCreate(
                    [
                        'category_id'  => $category->id,
                        'sub_category' => $s['sub_category'],
                        'description'  => $s['description'],
                    ],
                    ['uom' => $s['uom'], 'rate' => $s['rate'], 'rate_note' => $s['rate_note']]
                );
            }
        }
    }
}

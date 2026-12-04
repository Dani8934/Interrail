<?php

namespace Database\Seeders;

use App\Models\Pass;
use Illuminate\Database\Seeder;

class PassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Global (global)
        Pass::create([
            'destination_id' => 1,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 1,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 1,
            'type' => 'flexi',
            'travel_days' => 7,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 1,
            'type' => 'flexi',
            'travel_days' => 10,
            'valid_months' => 2,
        ]);
        Pass::create([
            'destination_id' => 1,
            'type' => 'flexi',
            'travel_days' => 15,
            'valid_months' => 2,
        ]);
        Pass::create([
            'destination_id' => 1,
            'type' => 'continuous',
            'travel_days' => 15,
            'valid_months' => null,
        ]);
        Pass::create([
            'destination_id' => 1,
            'type' => 'continuous',
            'travel_days' => 22,
            'valid_months' => null,
        ]);
        Pass::create([
            'destination_id' => 1,
            'type' => 'continuous',
            'travel_days' => 30,
            'valid_months' => null,
        ]);
        Pass::create([
            'destination_id' => 1,
            'type' => 'continuous',
            'travel_days' => 60,
            'valid_months' => null,
        ]);
        Pass::create([
            'destination_id' => 1,
            'type' => 'continuous',
            'travel_days' => 90,
            'valid_months' => null,
        ]);

        // Nagy-Britannia (A)
        Pass::create([
            'destination_id' => 2,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 2,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 2,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 2,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 2,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Skandinávia (A)
        Pass::create([
            'destination_id' => 3,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 3,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 3,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 3,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 3,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Norvégia (B)
        Pass::create([
            'destination_id' => 4,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 4,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 4,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 4,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 4,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Spanyolország (B)
        Pass::create([
            'destination_id' => 5,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 5,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 5,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 5,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 5,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Svédország (B)
        Pass::create([
            'destination_id' => 6,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 6,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 6,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 6,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 6,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Svájc (B)
        Pass::create([
            'destination_id' => 7,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 7,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 7,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 7,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 7,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Ausztria (C)
        Pass::create([
            'destination_id' => 8,
            'type' => 'flexi',
            'travel_days' => 1,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 8,
            'type' => 'flexi',
            'travel_days' => 2,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 8,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 8,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 8,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 8,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 8,
            'type' => 'flexi',
            'travel_days' => 7,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 8,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Franciaország (C)
        Pass::create([
            'destination_id' => 9,
            'type' => 'flexi',
            'travel_days' => 1,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 9,
            'type' => 'flexi',
            'travel_days' => 2,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 9,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 9,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 9,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 9,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 9,
            'type' => 'flexi',
            'travel_days' => 7,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 9,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Olaszország (C)
        Pass::create([
            'destination_id' => 10,
            'type' => 'flexi',
            'travel_days' => 1,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 10,
            'type' => 'flexi',
            'travel_days' => 2,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 10,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 10,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 10,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 10,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 10,
            'type' => 'flexi',
            'travel_days' => 7,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 10,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Benelux (D)
        Pass::create([
            'destination_id' => 11,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 11,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 11,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 11,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 11,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Dánia (D)
        Pass::create([
            'destination_id' => 12,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 12,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 12,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 12,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 12,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Finnország (D)
        Pass::create([
            'destination_id' => 13,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 13,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 13,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 13,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 13,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Írország (D)
        Pass::create([
            'destination_id' => 14,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 14,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 14,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 14,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 14,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Csehország (E)
        Pass::create([
            'destination_id' => 15,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 15,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 15,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 15,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 15,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Észtország (E)
        Pass::create([
            'destination_id' => 16,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 16,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 16,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 16,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 16,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Görögország (E)
        Pass::create([
            'destination_id' => 17,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 17,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 17,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 17,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 17,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Magyarország (E)
        Pass::create([
            'destination_id' => 18,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 18,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 18,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 18,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 18,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Portugália (E)
        Pass::create([
            'destination_id' => 19,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 19,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 19,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 19,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 19,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Románia (E)
        Pass::create([
            'destination_id' => 20,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 20,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 20,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 20,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 20,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Bulgária (F)
        Pass::create([
            'destination_id' => 21,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 21,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 21,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 21,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 21,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Észak-Macedónia (F)
        Pass::create([
            'destination_id' => 22,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 22,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 22,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 22,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 22,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Horvátország (F)
        Pass::create([
            'destination_id' => 23,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 23,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 23,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 23,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 23,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Lengyelország (F)
        Pass::create([
            'destination_id' => 24,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 24,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 24,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 24,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 24,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Lettország (F)
        Pass::create([
            'destination_id' => 25,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 25,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 25,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 25,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 25,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Litvánia (F)
        Pass::create([
            'destination_id' => 26,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 26,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 26,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 26,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 26,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Szerbia (F)
        Pass::create([
            'destination_id' => 27,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 27,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 27,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 27,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 27,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Szlovákia (F)
        Pass::create([
            'destination_id' => 28,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 28,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 28,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 28,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 28,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Szlovénia (F)
        Pass::create([
            'destination_id' => 29,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 29,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 29,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 29,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 29,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Törökország (F)
        Pass::create([
            'destination_id' => 30,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 30,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 30,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 30,
            'type' => 'flexi',
            'travel_days' => 6,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 30,
            'type' => 'flexi',
            'travel_days' => 8,
            'valid_months' => 1,
        ]);

        // Németország (G)
        Pass::create([
            'destination_id' => 31,
            'type' => 'flexi',
            'travel_days' => 3,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 31,
            'type' => 'flexi',
            'travel_days' => 4,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 31,
            'type' => 'flexi',
            'travel_days' => 5,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 31,
            'type' => 'flexi',
            'travel_days' => 7,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 31,
            'type' => 'flexi',
            'travel_days' => 10,
            'valid_months' => 1,
        ]);
        Pass::create([
            'destination_id' => 31,
            'type' => 'flexi',
            'travel_days' => 15,
            'valid_months' => 1,
        ]);
    }
}

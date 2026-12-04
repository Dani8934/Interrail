<?php

namespace Database\Seeders;

use App\Models\Price;
use Illuminate\Database\Seeder;

class PriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Global - flexi, 4 nap, 1 hónap (pass_id: 1)
        Price::create([
            'pass_id' => 1,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 367,
        ]);
        Price::create([
            'pass_id' => 1,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 330,
        ]);
        Price::create([
            'pass_id' => 1,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 275,
        ]);
        Price::create([
            'pass_id' => 1,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 283,
        ]);
        Price::create([
            'pass_id' => 1,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 255,
        ]);
        Price::create([
            'pass_id' => 1,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 212,
        ]);

        // Global - flexi, 5 nap, 1 hónap (pass_id: 2)
        Price::create([
            'pass_id' => 2,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 413,
        ]);
        Price::create([
            'pass_id' => 2,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 371,
        ]);
        Price::create([
            'pass_id' => 2,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 309,
        ]);
        Price::create([
            'pass_id' => 2,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 318,
        ]);
        Price::create([
            'pass_id' => 2,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 286,
        ]);
        Price::create([
            'pass_id' => 2,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 239,
        ]);

        // Global - flexi, 7 nap, 1 hónap (pass_id: 3)
        Price::create([
            'pass_id' => 3,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 495,
        ]);
        Price::create([
            'pass_id' => 3,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 445,
        ]);
        Price::create([
            'pass_id' => 3,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 371,
        ]);
        Price::create([
            'pass_id' => 3,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 381,
        ]);
        Price::create([
            'pass_id' => 3,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 343,
        ]);
        Price::create([
            'pass_id' => 3,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 286,
        ]);

        // Global - flexi, 10 nap, 2 hónap (pass_id: 4)
        Price::create([
            'pass_id' => 4,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 581,
        ]);
        Price::create([
            'pass_id' => 4,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 522,
        ]);
        Price::create([
            'pass_id' => 4,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 435,
        ]);
        Price::create([
            'pass_id' => 4,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 447,
        ]);
        Price::create([
            'pass_id' => 4,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 402,
        ]);
        Price::create([
            'pass_id' => 4,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 335,
        ]);

        // Global - flexi, 15 nap, 2 hónap (pass_id: 5)
        Price::create([
            'pass_id' => 5,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 718,
        ]);
        Price::create([
            'pass_id' => 5,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 646,
        ]);
        Price::create([
            'pass_id' => 5,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 538,
        ]);
        Price::create([
            'pass_id' => 5,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 553,
        ]);
        Price::create([
            'pass_id' => 5,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 498,
        ]);
        Price::create([
            'pass_id' => 5,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 415,
        ]);

        // Global - continuous, 15 nap (pass_id: 6)
        Price::create([
            'pass_id' => 6,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 618,
        ]);
        Price::create([
            'pass_id' => 6,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 556,
        ]);
        Price::create([
            'pass_id' => 6,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 463,
        ]);
        Price::create([
            'pass_id' => 6,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 476,
        ]);
        Price::create([
            'pass_id' => 6,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 428,
        ]);
        Price::create([
            'pass_id' => 6,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 357,
        ]);

        // Global - continuous, 22 nap (pass_id: 7)
        Price::create([
            'pass_id' => 7,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 761,
        ]);
        Price::create([
            'pass_id' => 7,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 684,
        ]);
        Price::create([
            'pass_id' => 7,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 570,
        ]);
        Price::create([
            'pass_id' => 7,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 586,
        ]);
        Price::create([
            'pass_id' => 7,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 527,
        ]);
        Price::create([
            'pass_id' => 7,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 440,
        ]);

        // Global - continuous, 30 nap (pass_id: 8)
        Price::create([
            'pass_id' => 8,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 904,
        ]);
        Price::create([
            'pass_id' => 8,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 813,
        ]);
        Price::create([
            'pass_id' => 8,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 678,
        ]);
        Price::create([
            'pass_id' => 8,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 696,
        ]);
        Price::create([
            'pass_id' => 8,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 626,
        ]);
        Price::create([
            'pass_id' => 8,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 522,
        ]);

        // Global - continuous, 60 nap (pass_id: 9)
        Price::create([
            'pass_id' => 9,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 1073,
        ]);
        Price::create([
            'pass_id' => 9,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 965,
        ]);
        Price::create([
            'pass_id' => 9,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 804,
        ]);
        Price::create([
            'pass_id' => 9,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 826,
        ]);
        Price::create([
            'pass_id' => 9,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 743,
        ]);
        Price::create([
            'pass_id' => 9,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 620,
        ]);

        // Global - continuous, 90 nap (pass_id: 10)
        Price::create([
            'pass_id' => 10,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 1242,
        ]);
        Price::create([
            'pass_id' => 10,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 1117,
        ]);
        Price::create([
            'pass_id' => 10,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 931,
        ]);
        Price::create([
            'pass_id' => 10,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 956,
        ]);
        Price::create([
            'pass_id' => 10,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 860,
        ]);
        Price::create([
            'pass_id' => 10,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 717,
        ]);

        // Nagy-Britannia - flexi, 3 nap, 1 hónap (pass_id: 11)
        Price::create([
            'pass_id' => 11,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 283,
        ]);
        Price::create([
            'pass_id' => 11,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 254,
        ]);
        Price::create([
            'pass_id' => 11,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 212,
        ]);
        Price::create([
            'pass_id' => 11,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 218,
        ]);
        Price::create([
            'pass_id' => 11,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 196,
        ]);
        Price::create([
            'pass_id' => 11,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 164,
        ]);

        // Nagy-Britannia - flexi, 4 nap, 1 hónap (pass_id: 12)
        Price::create([
            'pass_id' => 12,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 321,
        ]);
        Price::create([
            'pass_id' => 12,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 288,
        ]);
        Price::create([
            'pass_id' => 12,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 240,
        ]);
        Price::create([
            'pass_id' => 12,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 247,
        ]);
        Price::create([
            'pass_id' => 12,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 222,
        ]);
        Price::create([
            'pass_id' => 12,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 185,
        ]);

        // Nagy-Britannia - flexi, 5 nap, 1 hónap (pass_id: 13)
        Price::create([
            'pass_id' => 13,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 354,
        ]);
        Price::create([
            'pass_id' => 13,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 318,
        ]);
        Price::create([
            'pass_id' => 13,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 265,
        ]);
        Price::create([
            'pass_id' => 13,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 273,
        ]);
        Price::create([
            'pass_id' => 13,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 246,
        ]);
        Price::create([
            'pass_id' => 13,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 205,
        ]);

        // Nagy-Britannia - flexi, 6 nap, 1 hónap (pass_id: 14)
        Price::create([
            'pass_id' => 14,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 386,
        ]);
        Price::create([
            'pass_id' => 14,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 347,
        ]);
        Price::create([
            'pass_id' => 14,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 289,
        ]);
        Price::create([
            'pass_id' => 14,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 297,
        ]);
        Price::create([
            'pass_id' => 14,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 268,
        ]);
        Price::create([
            'pass_id' => 14,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 223,
        ]);

        // Nagy-Britannia - flexi, 8 nap, 1 hónap (pass_id: 15)
        Price::create([
            'pass_id' => 15,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 438,
        ]);
        Price::create([
            'pass_id' => 15,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 394,
        ]);
        Price::create([
            'pass_id' => 15,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 328,
        ]);
        Price::create([
            'pass_id' => 15,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 337,
        ]);
        Price::create([
            'pass_id' => 15,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 302,
        ]);
        Price::create([
            'pass_id' => 15,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 253,
        ]);

        // Skandinávia - flexi, 3 nap, 1 hónap (pass_id: 16)
        Price::create([
            'pass_id' => 16,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 283,
        ]);
        Price::create([
            'pass_id' => 16,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 254,
        ]);
        Price::create([
            'pass_id' => 16,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 212,
        ]);
        Price::create([
            'pass_id' => 16,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 218,
        ]);
        Price::create([
            'pass_id' => 16,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 196,
        ]);
        Price::create([
            'pass_id' => 16,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 164,
        ]);

        // Skandinávia - flexi, 4 nap, 1 hónap (pass_id: 17)
        Price::create([
            'pass_id' => 17,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 321,
        ]);
        Price::create([
            'pass_id' => 17,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 288,
        ]);
        Price::create([
            'pass_id' => 17,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 240,
        ]);
        Price::create([
            'pass_id' => 17,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 247,
        ]);
        Price::create([
            'pass_id' => 17,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 222,
        ]);
        Price::create([
            'pass_id' => 17,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 185,
        ]);

        // Skandinávia - flexi, 5 nap, 1 hónap (pass_id: 18)
        Price::create([
            'pass_id' => 18,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 354,
        ]);
        Price::create([
            'pass_id' => 18,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 318,
        ]);
        Price::create([
            'pass_id' => 18,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 265,
        ]);
        Price::create([
            'pass_id' => 18,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 273,
        ]);
        Price::create([
            'pass_id' => 18,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 246,
        ]);
        Price::create([
            'pass_id' => 18,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 205,
        ]);

        // Skandinávia - flexi, 6 nap, 1 hónap (pass_id: 19)
        Price::create([
            'pass_id' => 19,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 386,
        ]);
        Price::create([
            'pass_id' => 19,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 347,
        ]);
        Price::create([
            'pass_id' => 19,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 289,
        ]);
        Price::create([
            'pass_id' => 19,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 297,
        ]);
        Price::create([
            'pass_id' => 19,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 268,
        ]);
        Price::create([
            'pass_id' => 19,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 223,
        ]);

        // Skandinávia - flexi, 8 nap, 1 hónap (pass_id: 20)
        Price::create([
            'pass_id' => 20,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 438,
        ]);
        Price::create([
            'pass_id' => 20,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 394,
        ]);
        Price::create([
            'pass_id' => 20,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 328,
        ]);
        Price::create([
            'pass_id' => 20,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 337,
        ]);
        Price::create([
            'pass_id' => 20,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 302,
        ]);
        Price::create([
            'pass_id' => 20,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 253,
        ]);

        // Norvégia - flexi, 3 nap, 1 hónap (pass_id: 21)
        Price::create([
            'pass_id' => 21,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 250,
        ]);
        Price::create([
            'pass_id' => 21,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 225,
        ]);
        Price::create([
            'pass_id' => 21,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 187,
        ]);
        Price::create([
            'pass_id' => 21,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 193,
        ]);
        Price::create([
            'pass_id' => 21,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 174,
        ]);
        Price::create([
            'pass_id' => 21,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 145,
        ]);

        // Norvégia - flexi, 4 nap, 1 hónap (pass_id: 22)
        Price::create([
            'pass_id' => 22,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 289,
        ]);
        Price::create([
            'pass_id' => 22,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 260,
        ]);
        Price::create([
            'pass_id' => 22,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 22,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 22,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 201,
        ]);
        Price::create([
            'pass_id' => 22,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 167,
        ]);

        // Norvégia - flexi, 5 nap, 1 hónap (pass_id: 23)
        Price::create([
            'pass_id' => 23,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 325,
        ]);
        Price::create([
            'pass_id' => 23,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 292,
        ]);
        Price::create([
            'pass_id' => 23,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 243,
        ]);
        Price::create([
            'pass_id' => 23,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 250,
        ]);
        Price::create([
            'pass_id' => 23,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 226,
        ]);
        Price::create([
            'pass_id' => 23,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 188,
        ]);

        // Norvégia - flexi, 6 nap, 1 hónap (pass_id: 24)
        Price::create([
            'pass_id' => 24,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 356,
        ]);
        Price::create([
            'pass_id' => 24,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 320,
        ]);
        Price::create([
            'pass_id' => 24,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 267,
        ]);
        Price::create([
            'pass_id' => 24,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 274,
        ]);
        Price::create([
            'pass_id' => 24,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 247,
        ]);
        Price::create([
            'pass_id' => 24,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 206,
        ]);

        // Norvégia - flexi, 8 nap, 1 hónap (pass_id: 25)
        Price::create([
            'pass_id' => 25,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 413,
        ]);
        Price::create([
            'pass_id' => 25,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 371,
        ]);
        Price::create([
            'pass_id' => 25,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 309,
        ]);
        Price::create([
            'pass_id' => 25,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 318,
        ]);
        Price::create([
            'pass_id' => 25,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 287,
        ]);
        Price::create([
            'pass_id' => 25,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 239,
        ]);

        // Spanyolország - flexi, 3 nap, 1 hónap (pass_id: 26)
        Price::create([
            'pass_id' => 26,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 250,
        ]);
        Price::create([
            'pass_id' => 26,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 225,
        ]);
        Price::create([
            'pass_id' => 26,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 187,
        ]);
        Price::create([
            'pass_id' => 26,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 193,
        ]);
        Price::create([
            'pass_id' => 26,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 174,
        ]);
        Price::create([
            'pass_id' => 26,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 145,
        ]);

        // Spanyolország - flexi, 4 nap, 1 hónap (pass_id: 27)
        Price::create([
            'pass_id' => 27,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 289,
        ]);
        Price::create([
            'pass_id' => 27,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 260,
        ]);
        Price::create([
            'pass_id' => 27,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 27,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 27,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 201,
        ]);
        Price::create([
            'pass_id' => 27,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 167,
        ]);

        // Spanyolország - flexi, 5 nap, 1 hónap (pass_id: 28)
        Price::create([
            'pass_id' => 28,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 325,
        ]);
        Price::create([
            'pass_id' => 28,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 292,
        ]);
        Price::create([
            'pass_id' => 28,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 243,
        ]);
        Price::create([
            'pass_id' => 28,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 250,
        ]);
        Price::create([
            'pass_id' => 28,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 226,
        ]);
        Price::create([
            'pass_id' => 28,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 188,
        ]);

        // Spanyolország - flexi, 6 nap, 1 hónap (pass_id: 29)
        Price::create([
            'pass_id' => 29,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 356,
        ]);
        Price::create([
            'pass_id' => 29,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 320,
        ]);
        Price::create([
            'pass_id' => 29,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 267,
        ]);
        Price::create([
            'pass_id' => 29,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 274,
        ]);
        Price::create([
            'pass_id' => 29,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 247,
        ]);
        Price::create([
            'pass_id' => 29,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 206,
        ]);

        // Spanyolország - flexi, 8 nap, 1 hónap (pass_id: 30)
        Price::create([
            'pass_id' => 30,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 413,
        ]);
        Price::create([
            'pass_id' => 30,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 371,
        ]);
        Price::create([
            'pass_id' => 30,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 309,
        ]);
        Price::create([
            'pass_id' => 30,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 318,
        ]);
        Price::create([
            'pass_id' => 30,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 287,
        ]);
        Price::create([
            'pass_id' => 30,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 239,
        ]);

        // Svédország - flexi, 3 nap, 1 hónap (pass_id: 31)
        Price::create([
            'pass_id' => 31,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 250,
        ]);
        Price::create([
            'pass_id' => 31,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 225,
        ]);
        Price::create([
            'pass_id' => 31,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 187,
        ]);
        Price::create([
            'pass_id' => 31,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 193,
        ]);
        Price::create([
            'pass_id' => 31,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 174,
        ]);
        Price::create([
            'pass_id' => 31,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 145,
        ]);

        // Svédország - flexi, 4 nap, 1 hónap (pass_id: 32)
        Price::create([
            'pass_id' => 32,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 289,
        ]);
        Price::create([
            'pass_id' => 32,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 260,
        ]);
        Price::create([
            'pass_id' => 32,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 32,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 32,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 201,
        ]);
        Price::create([
            'pass_id' => 32,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 167,
        ]);

        // Svédország - flexi, 5 nap, 1 hónap (pass_id: 33)
        Price::create([
            'pass_id' => 33,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 325,
        ]);
        Price::create([
            'pass_id' => 33,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 292,
        ]);
        Price::create([
            'pass_id' => 33,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 243,
        ]);
        Price::create([
            'pass_id' => 33,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 250,
        ]);
        Price::create([
            'pass_id' => 33,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 226,
        ]);
        Price::create([
            'pass_id' => 33,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 188,
        ]);

        // Svédország - flexi, 6 nap, 1 hónap (pass_id: 34)
        Price::create([
            'pass_id' => 34,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 356,
        ]);
        Price::create([
            'pass_id' => 34,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 320,
        ]);
        Price::create([
            'pass_id' => 34,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 267,
        ]);
        Price::create([
            'pass_id' => 34,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 274,
        ]);
        Price::create([
            'pass_id' => 34,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 247,
        ]);
        Price::create([
            'pass_id' => 34,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 206,
        ]);

        // Svédország - flexi, 8 nap, 1 hónap (pass_id: 35)
        Price::create([
            'pass_id' => 35,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 413,
        ]);
        Price::create([
            'pass_id' => 35,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 371,
        ]);
        Price::create([
            'pass_id' => 35,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 309,
        ]);
        Price::create([
            'pass_id' => 35,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 318,
        ]);
        Price::create([
            'pass_id' => 35,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 287,
        ]);
        Price::create([
            'pass_id' => 35,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 239,
        ]);

        // Svájc - flexi, 3 nap, 1 hónap (pass_id: 36)
        Price::create([
            'pass_id' => 36,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 250,
        ]);
        Price::create([
            'pass_id' => 36,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 225,
        ]);
        Price::create([
            'pass_id' => 36,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 187,
        ]);
        Price::create([
            'pass_id' => 36,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 193,
        ]);
        Price::create([
            'pass_id' => 36,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 174,
        ]);
        Price::create([
            'pass_id' => 36,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 145,
        ]);

        // Svájc - flexi, 4 nap, 1 hónap (pass_id: 37)
        Price::create([
            'pass_id' => 37,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 289,
        ]);
        Price::create([
            'pass_id' => 37,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 260,
        ]);
        Price::create([
            'pass_id' => 37,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 37,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 37,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 201,
        ]);
        Price::create([
            'pass_id' => 37,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 167,
        ]);

        // Svájc - flexi, 5 nap, 1 hónap (pass_id: 38)
        Price::create([
            'pass_id' => 38,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 325,
        ]);
        Price::create([
            'pass_id' => 38,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 292,
        ]);
        Price::create([
            'pass_id' => 38,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 243,
        ]);
        Price::create([
            'pass_id' => 38,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 250,
        ]);
        Price::create([
            'pass_id' => 38,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 226,
        ]);
        Price::create([
            'pass_id' => 38,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 188,
        ]);

        // Svájc - flexi, 6 nap, 1 hónap (pass_id: 39)
        Price::create([
            'pass_id' => 39,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 356,
        ]);
        Price::create([
            'pass_id' => 39,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 320,
        ]);
        Price::create([
            'pass_id' => 39,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 267,
        ]);
        Price::create([
            'pass_id' => 39,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 274,
        ]);
        Price::create([
            'pass_id' => 39,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 247,
        ]);
        Price::create([
            'pass_id' => 39,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 206,
        ]);

        // Svájc - flexi, 8 nap, 1 hónap (pass_id: 40)
        Price::create([
            'pass_id' => 40,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 413,
        ]);
        Price::create([
            'pass_id' => 40,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 371,
        ]);
        Price::create([
            'pass_id' => 40,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 309,
        ]);
        Price::create([
            'pass_id' => 40,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 318,
        ]);
        Price::create([
            'pass_id' => 40,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 287,
        ]);
        Price::create([
            'pass_id' => 40,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 239,
        ]);

        // Ausztria - flexi, 1 nap, 1 hónap (pass_id: 41)
        Price::create([
            'pass_id' => 41,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 113,
        ]);
        Price::create([
            'pass_id' => 41,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 101,
        ]);
        Price::create([
            'pass_id' => 41,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 41,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 41,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 41,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 65,
        ]);

        // Ausztria - flexi, 2 nap, 1 hónap (pass_id: 42)
        Price::create([
            'pass_id' => 42,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 171,
        ]);
        Price::create([
            'pass_id' => 42,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 42,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 128,
        ]);
        Price::create([
            'pass_id' => 42,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 132,
        ]);
        Price::create([
            'pass_id' => 42,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 42,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 99,
        ]);

        // Ausztria - flexi, 3 nap, 1 hónap (pass_id: 43)
        Price::create([
            'pass_id' => 43,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 214,
        ]);
        Price::create([
            'pass_id' => 43,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 192,
        ]);
        Price::create([
            'pass_id' => 43,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 43,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 165,
        ]);
        Price::create([
            'pass_id' => 43,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 149,
        ]);
        Price::create([
            'pass_id' => 43,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 124,
        ]);

        // Ausztria - flexi, 4 nap, 1 hónap (pass_id: 44)
        Price::create([
            'pass_id' => 44,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 254,
        ]);
        Price::create([
            'pass_id' => 44,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 228,
        ]);
        Price::create([
            'pass_id' => 44,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 190,
        ]);
        Price::create([
            'pass_id' => 44,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 196,
        ]);
        Price::create([
            'pass_id' => 44,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 177,
        ]);
        Price::create([
            'pass_id' => 44,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 147,
        ]);

        // Ausztria - flexi, 5 nap, 1 hónap (pass_id: 45)
        Price::create([
            'pass_id' => 45,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 289,
        ]);
        Price::create([
            'pass_id' => 45,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 260,
        ]);
        Price::create([
            'pass_id' => 45,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 45,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 45,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 201,
        ]);
        Price::create([
            'pass_id' => 45,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 167,
        ]);

        // Ausztria - flexi, 6 nap, 1 hónap (pass_id: 46)
        Price::create([
            'pass_id' => 46,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 321,
        ]);
        Price::create([
            'pass_id' => 46,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 288,
        ]);
        Price::create([
            'pass_id' => 46,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 240,
        ]);
        Price::create([
            'pass_id' => 46,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 247,
        ]);
        Price::create([
            'pass_id' => 46,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 222,
        ]);
        Price::create([
            'pass_id' => 46,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 185,
        ]);

        // Ausztria - flexi, 7 nap, 1 hónap (pass_id: 47)
        Price::create([
            'pass_id' => 47,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 351,
        ]);
        Price::create([
            'pass_id' => 47,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 315,
        ]);
        Price::create([
            'pass_id' => 47,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 263,
        ]);
        Price::create([
            'pass_id' => 47,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 270,
        ]);
        Price::create([
            'pass_id' => 47,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 243,
        ]);
        Price::create([
            'pass_id' => 47,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 203,
        ]);

        // Ausztria - flexi, 8 nap, 1 hónap (pass_id: 48)
        Price::create([
            'pass_id' => 48,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 379,
        ]);
        Price::create([
            'pass_id' => 48,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 341,
        ]);
        Price::create([
            'pass_id' => 48,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 284,
        ]);
        Price::create([
            'pass_id' => 48,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 292,
        ]);
        Price::create([
            'pass_id' => 48,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 263,
        ]);
        Price::create([
            'pass_id' => 48,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 219,
        ]);

        // Franciaország - flexi, 1 nap, 1 hónap (pass_id: 49)
        Price::create([
            'pass_id' => 49,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 113,
        ]);
        Price::create([
            'pass_id' => 49,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 101,
        ]);
        Price::create([
            'pass_id' => 49,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 49,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 49,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 49,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 65,
        ]);

        // Franciaország - flexi, 2 nap, 1 hónap (pass_id: 50)
        Price::create([
            'pass_id' => 50,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 171,
        ]);
        Price::create([
            'pass_id' => 50,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 50,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 128,
        ]);
        Price::create([
            'pass_id' => 50,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 132,
        ]);
        Price::create([
            'pass_id' => 50,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 50,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 99,
        ]);

        // Franciaország - flexi, 3 nap, 1 hónap (pass_id: 51)
        Price::create([
            'pass_id' => 51,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 214,
        ]);
        Price::create([
            'pass_id' => 51,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 192,
        ]);
        Price::create([
            'pass_id' => 51,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 51,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 165,
        ]);
        Price::create([
            'pass_id' => 51,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 149,
        ]);
        Price::create([
            'pass_id' => 51,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 124,
        ]);

        // Franciaország - flexi, 4 nap, 1 hónap (pass_id: 52)
        Price::create([
            'pass_id' => 52,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 254,
        ]);
        Price::create([
            'pass_id' => 52,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 228,
        ]);
        Price::create([
            'pass_id' => 52,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 190,
        ]);
        Price::create([
            'pass_id' => 52,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 196,
        ]);
        Price::create([
            'pass_id' => 52,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 177,
        ]);
        Price::create([
            'pass_id' => 52,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 147,
        ]);

        // Franciaország - flexi, 5 nap, 1 hónap (pass_id: 53)
        Price::create([
            'pass_id' => 53,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 289,
        ]);
        Price::create([
            'pass_id' => 53,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 260,
        ]);
        Price::create([
            'pass_id' => 53,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 53,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 53,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 201,
        ]);
        Price::create([
            'pass_id' => 53,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 167,
        ]);

        // Franciaország - flexi, 6 nap, 1 hónap (pass_id: 54)
        Price::create([
            'pass_id' => 54,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 321,
        ]);
        Price::create([
            'pass_id' => 54,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 288,
        ]);
        Price::create([
            'pass_id' => 54,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 240,
        ]);
        Price::create([
            'pass_id' => 54,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 247,
        ]);
        Price::create([
            'pass_id' => 54,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 222,
        ]);
        Price::create([
            'pass_id' => 54,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 185,
        ]);

        // Franciaország - flexi, 7 nap, 1 hónap (pass_id: 55)
        Price::create([
            'pass_id' => 55,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 351,
        ]);
        Price::create([
            'pass_id' => 55,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 315,
        ]);
        Price::create([
            'pass_id' => 55,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 263,
        ]);
        Price::create([
            'pass_id' => 55,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 270,
        ]);
        Price::create([
            'pass_id' => 55,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 243,
        ]);
        Price::create([
            'pass_id' => 55,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 203,
        ]);

        // Franciaország - flexi, 8 nap, 1 hónap (pass_id: 56)
        Price::create([
            'pass_id' => 56,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 379,
        ]);
        Price::create([
            'pass_id' => 56,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 341,
        ]);
        Price::create([
            'pass_id' => 56,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 284,
        ]);
        Price::create([
            'pass_id' => 56,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 292,
        ]);
        Price::create([
            'pass_id' => 56,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 263,
        ]);
        Price::create([
            'pass_id' => 56,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 219,
        ]);

        // Olaszország - flexi, 1 nap, 1 hónap (pass_id: 57)
        Price::create([
            'pass_id' => 57,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 113,
        ]);
        Price::create([
            'pass_id' => 57,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 101,
        ]);
        Price::create([
            'pass_id' => 57,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 57,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 57,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 57,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 65,
        ]);

        // Olaszország - flexi, 2 nap, 1 hónap (pass_id: 58)
        Price::create([
            'pass_id' => 58,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 171,
        ]);
        Price::create([
            'pass_id' => 58,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 58,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 128,
        ]);
        Price::create([
            'pass_id' => 58,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 132,
        ]);
        Price::create([
            'pass_id' => 58,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 58,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 99,
        ]);

        // Olaszország - flexi, 3 nap, 1 hónap (pass_id: 59)
        Price::create([
            'pass_id' => 59,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 214,
        ]);
        Price::create([
            'pass_id' => 59,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 192,
        ]);
        Price::create([
            'pass_id' => 59,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 59,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 165,
        ]);
        Price::create([
            'pass_id' => 59,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 149,
        ]);
        Price::create([
            'pass_id' => 59,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 124,
        ]);

        // Olaszország - flexi, 4 nap, 1 hónap (pass_id: 60)
        Price::create([
            'pass_id' => 60,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 254,
        ]);
        Price::create([
            'pass_id' => 60,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 228,
        ]);
        Price::create([
            'pass_id' => 60,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 190,
        ]);
        Price::create([
            'pass_id' => 60,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 196,
        ]);
        Price::create([
            'pass_id' => 60,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 177,
        ]);
        Price::create([
            'pass_id' => 60,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 147,
        ]);

        // Olaszország - flexi, 5 nap, 1 hónap (pass_id: 61)
        Price::create([
            'pass_id' => 61,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 289,
        ]);
        Price::create([
            'pass_id' => 61,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 260,
        ]);
        Price::create([
            'pass_id' => 61,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 61,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 61,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 201,
        ]);
        Price::create([
            'pass_id' => 61,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 167,
        ]);

        // Olaszország - flexi, 6 nap, 1 hónap (pass_id: 62)
        Price::create([
            'pass_id' => 62,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 321,
        ]);
        Price::create([
            'pass_id' => 62,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 288,
        ]);
        Price::create([
            'pass_id' => 62,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 240,
        ]);
        Price::create([
            'pass_id' => 62,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 247,
        ]);
        Price::create([
            'pass_id' => 62,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 222,
        ]);
        Price::create([
            'pass_id' => 62,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 185,
        ]);

        // Olaszország - flexi, 7 nap, 1 hónap (pass_id: 63)
        Price::create([
            'pass_id' => 63,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 351,
        ]);
        Price::create([
            'pass_id' => 63,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 315,
        ]);
        Price::create([
            'pass_id' => 63,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 263,
        ]);
        Price::create([
            'pass_id' => 63,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 270,
        ]);
        Price::create([
            'pass_id' => 63,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 243,
        ]);
        Price::create([
            'pass_id' => 63,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 203,
        ]);

        // Olaszország - flexi, 8 nap, 1 hónap (pass_id: 64)
        Price::create([
            'pass_id' => 64,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 379,
        ]);
        Price::create([
            'pass_id' => 64,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 341,
        ]);
        Price::create([
            'pass_id' => 64,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 284,
        ]);
        Price::create([
            'pass_id' => 64,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 292,
        ]);
        Price::create([
            'pass_id' => 64,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 263,
        ]);
        Price::create([
            'pass_id' => 64,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 219,
        ]);

        // Benelux - flexi, 3 nap, 1 hónap (pass_id: 65)
        Price::create([
            'pass_id' => 65,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 178,
        ]);
        Price::create([
            'pass_id' => 65,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 65,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 133,
        ]);
        Price::create([
            'pass_id' => 65,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 65,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 123,
        ]);
        Price::create([
            'pass_id' => 65,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 103,
        ]);

        // Benelux - flexi, 4 nap, 1 hónap (pass_id: 66)
        Price::create([
            'pass_id' => 66,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 214,
        ]);
        Price::create([
            'pass_id' => 66,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 192,
        ]);
        Price::create([
            'pass_id' => 66,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 66,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 165,
        ]);
        Price::create([
            'pass_id' => 66,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 149,
        ]);
        Price::create([
            'pass_id' => 66,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 124,
        ]);

        // Benelux - flexi, 5 nap, 1 hónap (pass_id: 67)
        Price::create([
            'pass_id' => 67,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 248,
        ]);
        Price::create([
            'pass_id' => 67,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 67,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 186,
        ]);
        Price::create([
            'pass_id' => 67,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 191,
        ]);
        Price::create([
            'pass_id' => 67,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 173,
        ]);
        Price::create([
            'pass_id' => 67,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 143,
        ]);

        // Benelux - flexi, 6 nap, 1 hónap (pass_id: 68)
        Price::create([
            'pass_id' => 68,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 68,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 68,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 68,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 68,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 68,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Benelux - flexi, 8 nap, 1 hónap (pass_id: 69)
        Price::create([
            'pass_id' => 69,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 336,
        ]);
        Price::create([
            'pass_id' => 69,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 302,
        ]);
        Price::create([
            'pass_id' => 69,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 69,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 259,
        ]);
        Price::create([
            'pass_id' => 69,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 233,
        ]);
        Price::create([
            'pass_id' => 69,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 194,
        ]);

        // Dánia - flexi, 3 nap, 1 hónap (pass_id: 70)
        Price::create([
            'pass_id' => 70,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 178,
        ]);
        Price::create([
            'pass_id' => 70,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 70,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 133,
        ]);
        Price::create([
            'pass_id' => 70,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 70,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 123,
        ]);
        Price::create([
            'pass_id' => 70,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 103,
        ]);

        // Dánia - flexi, 4 nap, 1 hónap (pass_id: 71)
        Price::create([
            'pass_id' => 71,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 214,
        ]);
        Price::create([
            'pass_id' => 71,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 192,
        ]);
        Price::create([
            'pass_id' => 71,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 71,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 165,
        ]);
        Price::create([
            'pass_id' => 71,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 149,
        ]);
        Price::create([
            'pass_id' => 71,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 124,
        ]);

        // Dánia - flexi, 5 nap, 1 hónap (pass_id: 72)
        Price::create([
            'pass_id' => 72,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 248,
        ]);
        Price::create([
            'pass_id' => 72,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 72,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 186,
        ]);
        Price::create([
            'pass_id' => 72,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 191,
        ]);
        Price::create([
            'pass_id' => 72,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 173,
        ]);
        Price::create([
            'pass_id' => 72,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 143,
        ]);

        // Dánia - flexi, 6 nap, 1 hónap (pass_id: 73)
        Price::create([
            'pass_id' => 73,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 73,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 73,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 73,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 73,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 73,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Dánia - flexi, 8 nap, 1 hónap (pass_id: 74)
        Price::create([
            'pass_id' => 74,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 336,
        ]);
        Price::create([
            'pass_id' => 74,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 302,
        ]);
        Price::create([
            'pass_id' => 74,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 74,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 259,
        ]);
        Price::create([
            'pass_id' => 74,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 233,
        ]);
        Price::create([
            'pass_id' => 74,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 194,
        ]);

        // Finnország - flexi, 3 nap, 1 hónap (pass_id: 75)
        Price::create([
            'pass_id' => 75,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 178,
        ]);
        Price::create([
            'pass_id' => 75,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 75,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 133,
        ]);
        Price::create([
            'pass_id' => 75,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 75,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 123,
        ]);
        Price::create([
            'pass_id' => 75,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 103,
        ]);

        // Finnország - flexi, 4 nap, 1 hónap (pass_id: 76)
        Price::create([
            'pass_id' => 76,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 214,
        ]);
        Price::create([
            'pass_id' => 76,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 192,
        ]);
        Price::create([
            'pass_id' => 76,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 76,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 165,
        ]);
        Price::create([
            'pass_id' => 76,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 149,
        ]);
        Price::create([
            'pass_id' => 76,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 124,
        ]);

        // Finnország - flexi, 5 nap, 1 hónap (pass_id: 77)
        Price::create([
            'pass_id' => 77,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 248,
        ]);
        Price::create([
            'pass_id' => 77,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 77,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 186,
        ]);
        Price::create([
            'pass_id' => 77,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 191,
        ]);
        Price::create([
            'pass_id' => 77,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 173,
        ]);
        Price::create([
            'pass_id' => 77,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 143,
        ]);

        // Finnország - flexi, 6 nap, 1 hónap (pass_id: 78)
        Price::create([
            'pass_id' => 78,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 78,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 78,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 78,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 78,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 78,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Finnország - flexi, 8 nap, 1 hónap (pass_id: 79)
        Price::create([
            'pass_id' => 79,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 336,
        ]);
        Price::create([
            'pass_id' => 79,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 302,
        ]);
        Price::create([
            'pass_id' => 79,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 79,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 259,
        ]);
        Price::create([
            'pass_id' => 79,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 233,
        ]);
        Price::create([
            'pass_id' => 79,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 194,
        ]);

        // Írország - flexi, 3 nap, 1 hónap (pass_id: 80)
        Price::create([
            'pass_id' => 80,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 178,
        ]);
        Price::create([
            'pass_id' => 80,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 80,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 133,
        ]);
        Price::create([
            'pass_id' => 80,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 80,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 123,
        ]);
        Price::create([
            'pass_id' => 80,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 103,
        ]);

        // Írország - flexi, 4 nap, 1 hónap (pass_id: 81)
        Price::create([
            'pass_id' => 81,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 214,
        ]);
        Price::create([
            'pass_id' => 81,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 192,
        ]);
        Price::create([
            'pass_id' => 81,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 160,
        ]);
        Price::create([
            'pass_id' => 81,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 165,
        ]);
        Price::create([
            'pass_id' => 81,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 149,
        ]);
        Price::create([
            'pass_id' => 81,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 124,
        ]);

        // Írország - flexi, 5 nap, 1 hónap (pass_id: 82)
        Price::create([
            'pass_id' => 82,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 248,
        ]);
        Price::create([
            'pass_id' => 82,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 82,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 186,
        ]);
        Price::create([
            'pass_id' => 82,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 191,
        ]);
        Price::create([
            'pass_id' => 82,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 173,
        ]);
        Price::create([
            'pass_id' => 82,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 143,
        ]);

        // Írország - flexi, 6 nap, 1 hónap (pass_id: 83)
        Price::create([
            'pass_id' => 83,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 83,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 83,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 83,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 83,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 83,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Írország - flexi, 8 nap, 1 hónap (pass_id: 84)
        Price::create([
            'pass_id' => 84,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 336,
        ]);
        Price::create([
            'pass_id' => 84,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 302,
        ]);
        Price::create([
            'pass_id' => 84,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 84,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 259,
        ]);
        Price::create([
            'pass_id' => 84,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 233,
        ]);
        Price::create([
            'pass_id' => 84,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 194,
        ]);

        // Csehország - flexi, 3 nap, 1 hónap (pass_id: 85)
        Price::create([
            'pass_id' => 85,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 136,
        ]);
        Price::create([
            'pass_id' => 85,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 122,
        ]);
        Price::create([
            'pass_id' => 85,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 102,
        ]);
        Price::create([
            'pass_id' => 85,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 105,
        ]);
        Price::create([
            'pass_id' => 85,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 94,
        ]);
        Price::create([
            'pass_id' => 85,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 79,
        ]);

        // Csehország - flexi, 4 nap, 1 hónap (pass_id: 86)
        Price::create([
            'pass_id' => 86,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 167,
        ]);
        Price::create([
            'pass_id' => 86,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 86,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 125,
        ]);
        Price::create([
            'pass_id' => 86,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 129,
        ]);
        Price::create([
            'pass_id' => 86,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 86,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 97,
        ]);

        // Csehország - flexi, 5 nap, 1 hónap (pass_id: 87)
        Price::create([
            'pass_id' => 87,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 197,
        ]);
        Price::create([
            'pass_id' => 87,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 177,
        ]);
        Price::create([
            'pass_id' => 87,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 147,
        ]);
        Price::create([
            'pass_id' => 87,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 152,
        ]);
        Price::create([
            'pass_id' => 87,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 87,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 114,
        ]);

        // Csehország - flexi, 6 nap, 1 hónap (pass_id: 88)
        Price::create([
            'pass_id' => 88,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 227,
        ]);
        Price::create([
            'pass_id' => 88,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 204,
        ]);
        Price::create([
            'pass_id' => 88,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 170,
        ]);
        Price::create([
            'pass_id' => 88,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 88,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 158,
        ]);
        Price::create([
            'pass_id' => 88,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 131,
        ]);

        // Csehország - flexi, 8 nap, 1 hónap (pass_id: 89)
        Price::create([
            'pass_id' => 89,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 89,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 89,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 89,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 89,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 89,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Észtország - flexi, 3 nap, 1 hónap (pass_id: 90)
        Price::create([
            'pass_id' => 90,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 136,
        ]);
        Price::create([
            'pass_id' => 90,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 122,
        ]);
        Price::create([
            'pass_id' => 90,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 102,
        ]);
        Price::create([
            'pass_id' => 90,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 105,
        ]);
        Price::create([
            'pass_id' => 90,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 94,
        ]);
        Price::create([
            'pass_id' => 90,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 79,
        ]);

        // Észtország - flexi, 4 nap, 1 hónap (pass_id: 91)
        Price::create([
            'pass_id' => 91,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 167,
        ]);
        Price::create([
            'pass_id' => 91,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 91,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 125,
        ]);
        Price::create([
            'pass_id' => 91,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 129,
        ]);
        Price::create([
            'pass_id' => 91,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 91,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 97,
        ]);

        // Észtország - flexi, 5 nap, 1 hónap (pass_id: 92)
        Price::create([
            'pass_id' => 92,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 197,
        ]);
        Price::create([
            'pass_id' => 92,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 177,
        ]);
        Price::create([
            'pass_id' => 92,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 147,
        ]);
        Price::create([
            'pass_id' => 92,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 152,
        ]);
        Price::create([
            'pass_id' => 92,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 92,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 114,
        ]);

        // Észtország - flexi, 6 nap, 1 hónap (pass_id: 93)
        Price::create([
            'pass_id' => 93,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 227,
        ]);
        Price::create([
            'pass_id' => 93,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 204,
        ]);
        Price::create([
            'pass_id' => 93,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 170,
        ]);
        Price::create([
            'pass_id' => 93,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 93,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 158,
        ]);
        Price::create([
            'pass_id' => 93,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 131,
        ]);

        // Észtország - flexi, 8 nap, 1 hónap (pass_id: 94)
        Price::create([
            'pass_id' => 94,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 94,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 94,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 94,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 94,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 94,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Görögország - flexi, 3 nap, 1 hónap (pass_id: 95)
        Price::create([
            'pass_id' => 95,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 136,
        ]);
        Price::create([
            'pass_id' => 95,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 122,
        ]);
        Price::create([
            'pass_id' => 95,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 102,
        ]);
        Price::create([
            'pass_id' => 95,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 105,
        ]);
        Price::create([
            'pass_id' => 95,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 94,
        ]);
        Price::create([
            'pass_id' => 95,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 79,
        ]);

        // Görögország - flexi, 4 nap, 1 hónap (pass_id: 96)
        Price::create([
            'pass_id' => 96,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 167,
        ]);
        Price::create([
            'pass_id' => 96,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 96,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 125,
        ]);
        Price::create([
            'pass_id' => 96,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 129,
        ]);
        Price::create([
            'pass_id' => 96,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 96,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 97,
        ]);

        // Görögország - flexi, 5 nap, 1 hónap (pass_id: 97)
        Price::create([
            'pass_id' => 97,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 197,
        ]);
        Price::create([
            'pass_id' => 97,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 177,
        ]);
        Price::create([
            'pass_id' => 97,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 147,
        ]);
        Price::create([
            'pass_id' => 97,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 152,
        ]);
        Price::create([
            'pass_id' => 97,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 97,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 114,
        ]);

        // Görögország - flexi, 6 nap, 1 hónap (pass_id: 98)
        Price::create([
            'pass_id' => 98,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 227,
        ]);
        Price::create([
            'pass_id' => 98,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 204,
        ]);
        Price::create([
            'pass_id' => 98,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 170,
        ]);
        Price::create([
            'pass_id' => 98,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 98,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 158,
        ]);
        Price::create([
            'pass_id' => 98,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 131,
        ]);

        // Görögország - flexi, 8 nap, 1 hónap (pass_id: 99)
        Price::create([
            'pass_id' => 99,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 99,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 99,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 99,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 99,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 99,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Magyarország - flexi, 3 nap, 1 hónap (pass_id: 100)
        Price::create([
            'pass_id' => 100,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 136,
        ]);
        Price::create([
            'pass_id' => 100,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 122,
        ]);
        Price::create([
            'pass_id' => 100,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 102,
        ]);
        Price::create([
            'pass_id' => 100,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 105,
        ]);
        Price::create([
            'pass_id' => 100,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 94,
        ]);
        Price::create([
            'pass_id' => 100,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 79,
        ]);

        // Magyarország - flexi, 4 nap, 1 hónap (pass_id: 101)
        Price::create([
            'pass_id' => 101,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 167,
        ]);
        Price::create([
            'pass_id' => 101,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 101,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 125,
        ]);
        Price::create([
            'pass_id' => 101,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 129,
        ]);
        Price::create([
            'pass_id' => 101,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 101,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 97,
        ]);

        // Magyarország - flexi, 5 nap, 1 hónap (pass_id: 102)
        Price::create([
            'pass_id' => 102,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 197,
        ]);
        Price::create([
            'pass_id' => 102,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 177,
        ]);
        Price::create([
            'pass_id' => 102,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 147,
        ]);
        Price::create([
            'pass_id' => 102,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 152,
        ]);
        Price::create([
            'pass_id' => 102,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 102,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 114,
        ]);

        // Magyarország - flexi, 6 nap, 1 hónap (pass_id: 103)
        Price::create([
            'pass_id' => 103,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 227,
        ]);
        Price::create([
            'pass_id' => 103,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 204,
        ]);
        Price::create([
            'pass_id' => 103,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 170,
        ]);
        Price::create([
            'pass_id' => 103,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 103,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 158,
        ]);
        Price::create([
            'pass_id' => 103,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 131,
        ]);

        // Magyarország - flexi, 8 nap, 1 hónap (pass_id: 104)
        Price::create([
            'pass_id' => 104,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 104,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 104,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 104,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 104,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 104,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Portugália - flexi, 3 nap, 1 hónap (pass_id: 105)
        Price::create([
            'pass_id' => 105,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 136,
        ]);
        Price::create([
            'pass_id' => 105,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 122,
        ]);
        Price::create([
            'pass_id' => 105,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 102,
        ]);
        Price::create([
            'pass_id' => 105,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 105,
        ]);
        Price::create([
            'pass_id' => 105,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 94,
        ]);
        Price::create([
            'pass_id' => 105,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 79,
        ]);

        // Portugália - flexi, 4 nap, 1 hónap (pass_id: 106)
        Price::create([
            'pass_id' => 106,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 167,
        ]);
        Price::create([
            'pass_id' => 106,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 106,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 125,
        ]);
        Price::create([
            'pass_id' => 106,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 129,
        ]);
        Price::create([
            'pass_id' => 106,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 106,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 97,
        ]);

        // Portugália - flexi, 5 nap, 1 hónap (pass_id: 107)
        Price::create([
            'pass_id' => 107,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 197,
        ]);
        Price::create([
            'pass_id' => 107,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 177,
        ]);
        Price::create([
            'pass_id' => 107,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 147,
        ]);
        Price::create([
            'pass_id' => 107,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 152,
        ]);
        Price::create([
            'pass_id' => 107,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 107,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 114,
        ]);

        // Portugália - flexi, 6 nap, 1 hónap (pass_id: 108)
        Price::create([
            'pass_id' => 108,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 227,
        ]);
        Price::create([
            'pass_id' => 108,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 204,
        ]);
        Price::create([
            'pass_id' => 108,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 170,
        ]);
        Price::create([
            'pass_id' => 108,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 108,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 158,
        ]);
        Price::create([
            'pass_id' => 108,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 131,
        ]);

        // Portugália - flexi, 8 nap, 1 hónap (pass_id: 109)
        Price::create([
            'pass_id' => 109,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 109,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 109,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 109,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 109,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 109,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Románia - flexi, 3 nap, 1 hónap (pass_id: 110)
        Price::create([
            'pass_id' => 110,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 136,
        ]);
        Price::create([
            'pass_id' => 110,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 122,
        ]);
        Price::create([
            'pass_id' => 110,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 102,
        ]);
        Price::create([
            'pass_id' => 110,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 105,
        ]);
        Price::create([
            'pass_id' => 110,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 94,
        ]);
        Price::create([
            'pass_id' => 110,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 79,
        ]);

        // Románia - flexi, 4 nap, 1 hónap (pass_id: 111)
        Price::create([
            'pass_id' => 111,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 167,
        ]);
        Price::create([
            'pass_id' => 111,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 111,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 125,
        ]);
        Price::create([
            'pass_id' => 111,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 129,
        ]);
        Price::create([
            'pass_id' => 111,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 111,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 97,
        ]);

        // Románia - flexi, 5 nap, 1 hónap (pass_id: 112)
        Price::create([
            'pass_id' => 112,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 197,
        ]);
        Price::create([
            'pass_id' => 112,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 177,
        ]);
        Price::create([
            'pass_id' => 112,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 147,
        ]);
        Price::create([
            'pass_id' => 112,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 152,
        ]);
        Price::create([
            'pass_id' => 112,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 112,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 114,
        ]);

        // Románia - flexi, 6 nap, 1 hónap (pass_id: 113)
        Price::create([
            'pass_id' => 113,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 227,
        ]);
        Price::create([
            'pass_id' => 113,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 204,
        ]);
        Price::create([
            'pass_id' => 113,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 170,
        ]);
        Price::create([
            'pass_id' => 113,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 113,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 158,
        ]);
        Price::create([
            'pass_id' => 113,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 131,
        ]);

        // Románia - flexi, 8 nap, 1 hónap (pass_id: 114)
        Price::create([
            'pass_id' => 114,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 280,
        ]);
        Price::create([
            'pass_id' => 114,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 252,
        ]);
        Price::create([
            'pass_id' => 114,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 210,
        ]);
        Price::create([
            'pass_id' => 114,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 216,
        ]);
        Price::create([
            'pass_id' => 114,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 194,
        ]);
        Price::create([
            'pass_id' => 114,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 162,
        ]);

        // Bulgária - flexi, 3 nap, 1 hónap (pass_id: 115)
        Price::create([
            'pass_id' => 115,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 115,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 115,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 115,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 115,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 115,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Bulgária - flexi, 4 nap, 1 hónap (pass_id: 116)
        Price::create([
            'pass_id' => 116,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 116,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 116,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 116,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 116,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 116,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Bulgária - flexi, 5 nap, 1 hónap (pass_id: 117)
        Price::create([
            'pass_id' => 117,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 117,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 117,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 117,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 117,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 117,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Bulgária - flexi, 6 nap, 1 hónap (pass_id: 118)
        Price::create([
            'pass_id' => 118,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 118,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 118,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 118,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 118,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 118,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Bulgária - flexi, 8 nap, 1 hónap (pass_id: 119)
        Price::create([
            'pass_id' => 119,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 119,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 119,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 119,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 119,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 119,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Észak-Macedónia - flexi, 3 nap, 1 hónap (pass_id: 120)
        Price::create([
            'pass_id' => 120,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 120,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 120,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 120,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 120,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 120,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Észak-Macedónia - flexi, 4 nap, 1 hónap (pass_id: 121)
        Price::create([
            'pass_id' => 121,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 121,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 121,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 121,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 121,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 121,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Észak-Macedónia - flexi, 5 nap, 1 hónap (pass_id: 122)
        Price::create([
            'pass_id' => 122,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 122,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 122,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 122,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 122,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 122,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Észak-Macedónia - flexi, 6 nap, 1 hónap (pass_id: 123)
        Price::create([
            'pass_id' => 123,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 123,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 123,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 123,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 123,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 123,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Észak-Macedónia - flexi, 8 nap, 1 hónap (pass_id: 124)
        Price::create([
            'pass_id' => 124,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 124,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 124,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 124,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 124,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 124,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Horvátország - flexi, 3 nap, 1 hónap (pass_id: 125)
        Price::create([
            'pass_id' => 125,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 125,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 125,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 125,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 125,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 125,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Horvátország - flexi, 4 nap, 1 hónap (pass_id: 126)
        Price::create([
            'pass_id' => 126,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 126,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 126,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 126,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 126,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 126,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Horvátország - flexi, 5 nap, 1 hónap (pass_id: 127)
        Price::create([
            'pass_id' => 127,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 127,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 127,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 127,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 127,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 127,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Horvátország - flexi, 6 nap, 1 hónap (pass_id: 128)
        Price::create([
            'pass_id' => 128,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 128,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 128,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 128,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 128,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 128,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Horvátország - flexi, 8 nap, 1 hónap (pass_id: 129)
        Price::create([
            'pass_id' => 129,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 129,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 129,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 129,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 129,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 129,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Lengyelország - flexi, 3 nap, 1 hónap (pass_id: 130)
        Price::create([
            'pass_id' => 130,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 130,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 130,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 130,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 130,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 130,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Lengyelország - flexi, 4 nap, 1 hónap (pass_id: 131)
        Price::create([
            'pass_id' => 131,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 131,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 131,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 131,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 131,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 131,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Lengyelország - flexi, 5 nap, 1 hónap (pass_id: 132)
        Price::create([
            'pass_id' => 132,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 132,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 132,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 132,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 132,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 132,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Lengyelország - flexi, 6 nap, 1 hónap (pass_id: 133)
        Price::create([
            'pass_id' => 133,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 133,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 133,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 133,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 133,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 133,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Lengyelország - flexi, 8 nap, 1 hónap (pass_id: 134)
        Price::create([
            'pass_id' => 134,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 134,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 134,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 134,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 134,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 134,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Lettország - flexi, 3 nap, 1 hónap (pass_id: 135)
        Price::create([
            'pass_id' => 135,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 135,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 135,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 135,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 135,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 135,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Lettország - flexi, 4 nap, 1 hónap (pass_id: 136)
        Price::create([
            'pass_id' => 136,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 136,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 136,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 136,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 136,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 136,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Lettország - flexi, 5 nap, 1 hónap (pass_id: 137)
        Price::create([
            'pass_id' => 137,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 137,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 137,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 137,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 137,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 137,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Lettország - flexi, 6 nap, 1 hónap (pass_id: 138)
        Price::create([
            'pass_id' => 138,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 138,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 138,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 138,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 138,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 138,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Lettország - flexi, 8 nap, 1 hónap (pass_id: 139)
        Price::create([
            'pass_id' => 139,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 139,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 139,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 139,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 139,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 139,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Litvánia - flexi, 3 nap, 1 hónap (pass_id: 140)
        Price::create([
            'pass_id' => 140,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 140,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 140,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 140,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 140,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 140,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Litvánia - flexi, 4 nap, 1 hónap (pass_id: 141)
        Price::create([
            'pass_id' => 141,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 141,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 141,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 141,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 141,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 141,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Litvánia - flexi, 5 nap, 1 hónap (pass_id: 142)
        Price::create([
            'pass_id' => 142,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 142,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 142,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 142,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 142,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 142,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Litvánia - flexi, 6 nap, 1 hónap (pass_id: 143)
        Price::create([
            'pass_id' => 143,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 143,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 143,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 143,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 143,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 143,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Litvánia - flexi, 8 nap, 1 hónap (pass_id: 144)
        Price::create([
            'pass_id' => 144,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 144,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 144,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 144,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 144,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 144,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Szerbia - flexi, 3 nap, 1 hónap (pass_id: 145)
        Price::create([
            'pass_id' => 145,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 145,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 145,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 145,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 145,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 145,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Szerbia - flexi, 4 nap, 1 hónap (pass_id: 146)
        Price::create([
            'pass_id' => 146,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 146,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 146,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 146,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 146,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 146,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Szerbia - flexi, 5 nap, 1 hónap (pass_id: 147)
        Price::create([
            'pass_id' => 147,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 147,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 147,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 147,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 147,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 147,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Szerbia - flexi, 6 nap, 1 hónap (pass_id: 148)
        Price::create([
            'pass_id' => 148,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 148,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 148,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 148,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 148,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 148,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Szerbia - flexi, 8 nap, 1 hónap (pass_id: 149)
        Price::create([
            'pass_id' => 149,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 149,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 149,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 149,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 149,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 149,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Szlovákia - flexi, 3 nap, 1 hónap (pass_id: 150)
        Price::create([
            'pass_id' => 150,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 150,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 150,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 150,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 150,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 150,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Szlovákia - flexi, 4 nap, 1 hónap (pass_id: 151)
        Price::create([
            'pass_id' => 151,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 151,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 151,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 151,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 151,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 151,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Szlovákia - flexi, 5 nap, 1 hónap (pass_id: 152)
        Price::create([
            'pass_id' => 152,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 152,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 152,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 152,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 152,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 152,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Szlovákia - flexi, 6 nap, 1 hónap (pass_id: 153)
        Price::create([
            'pass_id' => 153,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 153,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 153,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 153,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 153,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 153,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Szlovákia - flexi, 8 nap, 1 hónap (pass_id: 154)
        Price::create([
            'pass_id' => 154,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 154,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 154,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 154,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 154,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 154,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Szlovénia - flexi, 3 nap, 1 hónap (pass_id: 155)
        Price::create([
            'pass_id' => 155,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 155,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 155,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 155,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 155,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 155,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Szlovénia - flexi, 4 nap, 1 hónap (pass_id: 156)
        Price::create([
            'pass_id' => 156,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 156,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 156,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 156,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 156,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 156,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Szlovénia - flexi, 5 nap, 1 hónap (pass_id: 157)
        Price::create([
            'pass_id' => 157,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 157,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 157,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 157,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 157,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 157,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Szlovénia - flexi, 6 nap, 1 hónap (pass_id: 158)
        Price::create([
            'pass_id' => 158,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 158,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 158,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 158,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 158,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 158,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Szlovénia - flexi, 8 nap, 1 hónap (pass_id: 159)
        Price::create([
            'pass_id' => 159,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 159,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 159,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 159,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 159,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 159,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Törökország - flexi, 3 nap, 1 hónap (pass_id: 160)
        Price::create([
            'pass_id' => 160,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 87,
        ]);
        Price::create([
            'pass_id' => 160,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 78,
        ]);
        Price::create([
            'pass_id' => 160,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 65,
        ]);
        Price::create([
            'pass_id' => 160,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 67,
        ]);
        Price::create([
            'pass_id' => 160,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 60,
        ]);
        Price::create([
            'pass_id' => 160,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 50,
        ]);

        // Törökország - flexi, 4 nap, 1 hónap (pass_id: 161)
        Price::create([
            'pass_id' => 161,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 109,
        ]);
        Price::create([
            'pass_id' => 161,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 98,
        ]);
        Price::create([
            'pass_id' => 161,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 81,
        ]);
        Price::create([
            'pass_id' => 161,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 84,
        ]);
        Price::create([
            'pass_id' => 161,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 76,
        ]);
        Price::create([
            'pass_id' => 161,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 63,
        ]);

        // Törökország - flexi, 5 nap, 1 hónap (pass_id: 162)
        Price::create([
            'pass_id' => 162,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 130,
        ]);
        Price::create([
            'pass_id' => 162,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 117,
        ]);
        Price::create([
            'pass_id' => 162,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 97,
        ]);
        Price::create([
            'pass_id' => 162,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 100,
        ]);
        Price::create([
            'pass_id' => 162,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 91,
        ]);
        Price::create([
            'pass_id' => 162,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 75,
        ]);

        // Törökország - flexi, 6 nap, 1 hónap (pass_id: 163)
        Price::create([
            'pass_id' => 163,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 153,
        ]);
        Price::create([
            'pass_id' => 163,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 137,
        ]);
        Price::create([
            'pass_id' => 163,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 114,
        ]);
        Price::create([
            'pass_id' => 163,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 118,
        ]);
        Price::create([
            'pass_id' => 163,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 107,
        ]);
        Price::create([
            'pass_id' => 163,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 89,
        ]);

        // Törökország - flexi, 8 nap, 1 hónap (pass_id: 164)
        Price::create([
            'pass_id' => 164,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 195,
        ]);
        Price::create([
            'pass_id' => 164,
            'class' => 1,
            'age_group' => 'senior',
            'price' => 175,
        ]);
        Price::create([
            'pass_id' => 164,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 146,
        ]);
        Price::create([
            'pass_id' => 164,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 150,
        ]);
        Price::create([
            'pass_id' => 164,
            'class' => 2,
            'age_group' => 'senior',
            'price' => 135,
        ]);
        Price::create([
            'pass_id' => 164,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 113,
        ]);

        // Németország - flexi, 3 nap, 1 hónap (pass_id: 165)
        Price::create([
            'pass_id' => 165,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 299,
        ]);
        Price::create([
            'pass_id' => 165,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 224,
        ]);
        Price::create([
            'pass_id' => 165,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 223,
        ]);
        Price::create([
            'pass_id' => 165,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 167,
        ]);
        Price::create([
            'pass_id' => 165,
            'class' => 1,
            'age_group' => 'twin',
            'price' => 508,
        ]);
        Price::create([
            'pass_id' => 165,
            'class' => 2,
            'age_group' => 'twin',
            'price' => 380,
        ]);

        // Németország - flexi, 4 nap, 1 hónap (pass_id: 166)
        Price::create([
            'pass_id' => 166,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 339,
        ]);
        Price::create([
            'pass_id' => 166,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 254,
        ]);
        Price::create([
            'pass_id' => 166,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 254,
        ]);
        Price::create([
            'pass_id' => 166,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 191,
        ]);
        Price::create([
            'pass_id' => 166,
            'class' => 1,
            'age_group' => 'twin',
            'price' => 576,
        ]);
        Price::create([
            'pass_id' => 166,
            'class' => 2,
            'age_group' => 'twin',
            'price' => 432,
        ]);

        // Németország - flexi, 5 nap, 1 hónap (pass_id: 167)
        Price::create([
            'pass_id' => 167,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 375,
        ]);
        Price::create([
            'pass_id' => 167,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 281,
        ]);
        Price::create([
            'pass_id' => 167,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 281,
        ]);
        Price::create([
            'pass_id' => 167,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 211,
        ]);
        Price::create([
            'pass_id' => 167,
            'class' => 1,
            'age_group' => 'twin',
            'price' => 638,
        ]);
        Price::create([
            'pass_id' => 167,
            'class' => 2,
            'age_group' => 'twin',
            'price' => 478,
        ]);

        // Németország - flexi, 7 nap, 1 hónap (pass_id: 168)
        Price::create([
            'pass_id' => 168,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 436,
        ]);
        Price::create([
            'pass_id' => 168,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 327,
        ]);
        Price::create([
            'pass_id' => 168,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 326,
        ]);
        Price::create([
            'pass_id' => 168,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 245,
        ]);
        Price::create([
            'pass_id' => 168,
            'class' => 1,
            'age_group' => 'twin',
            'price' => 742,
        ]);
        Price::create([
            'pass_id' => 168,
            'class' => 2,
            'age_group' => 'twin',
            'price' => 554,
        ]);

        // Németország - flexi, 10 nap, 1 hónap (pass_id: 169)
        Price::create([
            'pass_id' => 169,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 509,
        ]);
        Price::create([
            'pass_id' => 169,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 382,
        ]);
        Price::create([
            'pass_id' => 169,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 407,
        ]);
        Price::create([
            'pass_id' => 169,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 305,
        ]);
        Price::create([
            'pass_id' => 169,
            'class' => 1,
            'age_group' => 'twin',
            'price' => 866,
        ]);
        Price::create([
            'pass_id' => 169,
            'class' => 2,
            'age_group' => 'twin',
            'price' => 692,
        ]);

        // Németország - flexi, 15 nap, 1 hónap (pass_id: 170)
        Price::create([
            'pass_id' => 170,
            'class' => 1,
            'age_group' => 'adult',
            'price' => 649,
        ]);
        Price::create([
            'pass_id' => 170,
            'class' => 1,
            'age_group' => 'youth',
            'price' => 487,
        ]);
        Price::create([
            'pass_id' => 170,
            'class' => 2,
            'age_group' => 'adult',
            'price' => 507,
        ]);
        Price::create([
            'pass_id' => 170,
            'class' => 2,
            'age_group' => 'youth',
            'price' => 380,
        ]);
        Price::create([
            'pass_id' => 170,
            'class' => 1,
            'age_group' => 'twin',
            'price' => 1102,
        ]);
        Price::create([
            'pass_id' => 170,
            'class' => 2,
            'age_group' => 'twin',
            'price' => 862,
        ]);
    }
}

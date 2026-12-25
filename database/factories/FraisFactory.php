<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Frai;
use App\Models\Mission;
use Faker\Generator as Faker;

$factory->define(Frai::class, function (Faker $faker) {
    return [
        'name' => $faker->randomElement(array ('Logement','Restauration', 'Outils informatique', 'Transport', 'Carburant', 'Frais de mission')),
        'montant' => $faker->numberBetween(100000, 500000),
        'mission_id' => function () {
            return Mission::inRandomOrder()->first()->id;
        },
    ];
});

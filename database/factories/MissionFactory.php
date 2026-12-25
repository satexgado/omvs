<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Departement;
use App\Models\Etat;
use App\Models\Mission;
use App\Models\Personnel;
use App\Models\Type;
use App\Models\Ville;
use Faker\Generator as Faker;

$factory->define(Mission::class, function (Faker $faker) {
    $start = $faker->dateTimeBetween('-20 years', '+1 years');
    $end = $faker->dateTimeBetween($start, $start->format('Y-m-d H:i:s').' +1 years');
    return [
        'personnel_id' => function () {
            return Personnel::inRandomOrder()->first()->id;
        },
        'departement_id' => function () {
            return Departement::inRandomOrder()->first()->id;
        },
        'type_id' => function () {
            return Type::inRandomOrder()->first()->id;
        },
        'depart' => function () {
            return Ville::inRandomOrder()->first()->id;
        },
        'localite_id' => function () {
            return Ville::inRandomOrder()->first()->id;
        },
        'niveau_id' => function () {
            return Etat::inRandomOrder()->first()->id;
        },
        'etat_id' => function () {
            return Etat::inRandomOrder()->first()->id;
        },
        'name' => $faker->realText(),
        'current_departement_traitement' => 4,
        'moyen_transport' => $faker->randomElement(array ('Avion','Voiture', 'Train')),
        'textColor' => $faker->hexColor,
        'backgroundColor' => $faker->hexColor,
        'borderColor' => $faker->hexColor,
        'start' => $start,
        'end' => $end
    ];
});

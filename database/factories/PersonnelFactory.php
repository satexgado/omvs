<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Model;
use App\Models\Departement;
use App\Models\Personnel;
use App\Models\Poste;
use Faker\Generator as Faker;

$factory->define(Personnel::class, function (Faker $faker) {
    return [
        'nom' => $faker->lastName,
        'prenom' => $faker->firstName,
        'adresse' => $faker->streetAddress,
        'sexe' => $faker->randomElement(array ('Masculin','Feminin')),
        'situation_matrimoniale' => $faker->randomElement(array ('Celibataire','Marier')),
        'departement_id' => function () {
            return Departement::inRandomOrder()->first()->id;
        },
        'poste_id' => function () {
            return Poste::inRandomOrder()->first()->id;
        },
    ];
});

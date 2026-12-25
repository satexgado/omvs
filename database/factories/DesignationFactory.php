<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Designation;
use Faker\Generator as Faker;

$factory->define(Designation::class, function (Faker $faker) {
    return [
        'name'         =>      $faker->realText(),
        'quantite'         =>      $faker->numberBetween(0,100)
    ];
});

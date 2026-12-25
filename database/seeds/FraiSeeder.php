<?php

use Illuminate\Database\Seeder;

class FraiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory('App\Models\Frai', 100000)->create();
    }
}

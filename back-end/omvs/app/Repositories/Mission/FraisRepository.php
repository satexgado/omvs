<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Frais;

class FraisRepository extends ResourceRepository
{
   public function __construct(Frais $model)
   {
      $this->model = $model;
   }


   public function r_by_mission($id)
   {
      return $this->model
         ->where('mission_id', $id)
         ->latest()
         ->get();
   }
}

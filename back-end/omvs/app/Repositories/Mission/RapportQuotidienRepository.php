<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\RapportQuotidien;

class RapportQuotidienRepository extends ResourceRepository
{
   public function __construct(RapportQuotidien $model)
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

   public function r_by_personnel($mission_id, $personnel_id)
   {
      return $this->model
         ->where('mission_id', $mission_id)
         ->where('personnel_id', $personnel_id)
         ->latest()
         ->get();
   }
}

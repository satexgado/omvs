<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\RapportFinal;

class RapportFinalRepository extends ResourceRepository
{
   public function __construct(RapportFinal $model)
   {
      $this->model = $model;
   }


   public function r_by_mission($id)
   {
      return $this->model
         ->with('document')
         ->where('mission_id', $id)
         ->latest()
         ->get();
   }

   public function r_show($id)
   {
      return $this->model
         ->with('document')
         ->where('mission_id', $id)
         ->find($id);
   }
}

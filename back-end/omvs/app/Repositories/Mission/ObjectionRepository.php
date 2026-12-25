<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Objection;

class ObjectionRepository extends ResourceRepository
{
   public function __construct(Objection $model)
   {
      $this->model = $model;
   }


   public function r_by_mission($mission_id, $departement_id)
   {
      return $this->model
         ->with('etat')
         ->where('mission_id', $mission_id)
         ->where('departement_id', $departement_id)
         ->latest()
         ->get();
   }

   public function r_show($id)
   {
      return $this->model
         ->with('etat')
         ->find($id);
   }

}

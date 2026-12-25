<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Itineraire;

class ItineraireRepository extends ResourceRepository
{
   public function __construct(Itineraire $model)
   {
      $this->model = $model;
   }

   public function r_index($mission_id)
   {
      return $this->model
         ->with('localite', 'mission')
         ->where('mission_id', $mission_id)
         ->get();
   }


   public function r_by_mission($mission_id)
   {
      return $this->model
         ->with('localite', 'mission')
         ->where('mission_id', $mission_id)
         ->get();
   }

   public function r_show($id)
   {
      return $this->model
         ->with('localite')
         ->find($id);
   }
}

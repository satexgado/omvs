<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Evaluation;

class EvaluationRepository extends ResourceRepository
{
   public function __construct(Evaluation $model)
   {
      $this->model = $model;
   }

   public function r_index($nbrPerPage)
   {
      return $this->model
         ->with('mission.etat', 'mission.localite', 'mission.depart', 'mission.type', 'note')
         ->latest()
         ->paginate($nbrPerPage);
   }


   public function r_by_mission($id)
   {
      return $this->model
         ->where('mission_id', $id)
         ->with('note')
         ->latest()
         ->get();
   }
}

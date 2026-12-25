<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Equipe;

class EquipeRepository extends ResourceRepository
{
   public function __construct(Equipe $model)
   {
      $this->model = $model;
   }

   public function r_index($nbrPerPage)
   {
      return $this->model
         ->with('personnel.poste',  'role', 'personnel.departement', 'personnel.image', 'billet',)
         ->latest()
         ->paginate($this->nbPerPage);
   }

   public function r_by_mission($id)
   {
      return $this->model
         ->with('personnel.poste',  'role', 'personnel.departement', 'personnel.image', 'billet')
         ->where('mission_id', $id)
         ->latest()
         ->get();
   }

   public function r_show($id)
   {
      return $this->model
         ->with('personnel.poste', 'role', 'personnel.departement', 'personnel.image', 'billet')
         ->find($id);
   }
}

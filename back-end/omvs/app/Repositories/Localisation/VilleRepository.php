<?php

namespace App\Repositories\Localisation;

use App\Repositories\ResourceRepository;
use App\Entities\Localisation\Ville;

class VilleRepository extends ResourceRepository
{
   public function __construct(Ville $model)
   {
        $this->model = $model; 

   }

   public function r_index()
   {
    return $this->model
          ->with('pays')
          ->latest('id')
          ->paginate($this->nbPerPage);
   } 

   public function r_find($ville_id)
   {
    return $this->model
          ->with('pays')
          ->find($ville_id);
   } 


   public function r_get_by_pays($pays_id)
   {
    return $this->model
          ->where('pays_id', $pays_id)
          ->get();
   } 


}
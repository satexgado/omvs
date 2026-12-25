<?php

namespace App\Repositories\Localisation;

use App\Repositories\ResourceRepository;
use App\Entities\Localisation\Pays;

class PaysRepository extends ResourceRepository
{
   public function __construct(Pays $model)
   {
      $this->model = $model;
   }

   public function r_index()
   {
      return $this->model
         ->latest('id')
         ->paginate(15);
   }

   public function r_show($id)
   {
      return $this->model
         ->find($id);
   }
}

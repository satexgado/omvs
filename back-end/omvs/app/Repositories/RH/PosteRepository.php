<?php

namespace App\Repositories\RH;

use App\Repositories\ResourceRepository;
use App\Entities\RH\Poste;

class PosteRepository extends ResourceRepository
{
   public function __construct(Poste $model)
   {
      $this->model = $model;
   }

   public function r_index()
   {
      return $this->model
         ->latest('id')
         ->paginate($this->nbPerPage);
   }

   public function r_show($id)
   {
      return $this->model
         ->find($id);
   }
}

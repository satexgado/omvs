<?php

namespace App\Repositories\RH;

use App\Repositories\ResourceRepository;
use App\Entities\RH\Departement;

class DepartementRepository extends ResourceRepository
{
   public function __construct(Departement $model)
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

   public function r_process()
   {
      return $this->model
         ->whereNotNull('process')
         ->orderBy('process', 'ASC')
         ->get();
   }
}

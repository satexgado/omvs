<?php

namespace App\Repositories\Materiel;

use App\Repositories\ResourceRepository;
use App\Entities\Materiel\Designation;

class DesignationRepository extends ResourceRepository
{
   public function __construct(Designation $model)
   {
      $this->model = $model;
   }

   public function r_index()
   {
      return $this->model
         ->latest()
         ->paginate($this->nbPerPage);
   }

   public function r_search($keyword)
   {
      return $this->model
         ->where('name', 'like', "%$keyword%")
         ->get();
   }

   public function r_show($id)
   {
      return $this->model
         ->find($id);
   }
}

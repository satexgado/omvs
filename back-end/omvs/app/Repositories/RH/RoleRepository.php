<?php

namespace App\Repositories\RH;

use App\Repositories\ResourceRepository;
use App\Entities\RH\Role;

class RoleRepository extends ResourceRepository
{
   public function __construct(Role $model)
   {
      $this->model = $model;
   }

   public function r_show($id)
   {
      return $this->model
         ->find($id);
   }
}

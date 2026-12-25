<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Type;

class TypeRepository extends ResourceRepository
{
   public function __construct(Type $model)
   {
        $this->model = $model; 
   }

  public function r_index($nbrPerPage)
   {
      return $this->model
         ->withCount('missions')
         ->latest('id')
         ->paginate($nbrPerPage);
   }


   public function r_find($id)
   {
      return $this->model
         ->withCount('missions')
         ->find($id);
   }


}
<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Etat;

class EtatRepository extends ResourceRepository
{
   public function __construct(Etat $model)
   {
        $this->model = $model; 
   }

   public function r_by_table($table)
   {
      return $this->model
         ->where('table', $table)
         ->get();
   }


}
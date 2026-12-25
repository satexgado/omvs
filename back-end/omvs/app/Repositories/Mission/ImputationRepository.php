<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Imputation;

class ImputationRepository extends ResourceRepository
{
   public function __construct(Imputation $model)
   {
      $this->model = $model;
   }
}

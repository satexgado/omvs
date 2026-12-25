<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Note;

class NoteRepository extends ResourceRepository
{
   public function __construct(Note $model)
   {
        $this->model = $model; 
   }

  public function r_index($nbrPerPage)
   {
      return $this->model
         ->latest('id')
         ->paginate($nbrPerPage);
   }


}
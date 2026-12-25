<?php

namespace App\Repositories\Media;

use App\Repositories\ResourceRepository;
use App\Entities\Media\Media;

class MediaRepository extends ResourceRepository
{

  	public function __construct(Media $model)
   	{
        $this->model = $model; 
   	}

   	public function find_media($type, $table, $parent_id)
   {
      return $this->model
         ->where('type', $type)
         ->where('table', $table)
         ->where('parent_id', $parent_id)
         ->latest()
         ->get();
   }


}
<?php

namespace App\Entities\Media;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
      /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'media';

    /**
     * @var array
     */
    protected $fillable = ['type', 'table', 'parent_id', 'url', 'name'];

    private $avaibleTables = ['mission', 'user'];

}

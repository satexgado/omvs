<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Note extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'note';
    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['name', 'note'];

}

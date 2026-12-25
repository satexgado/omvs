<?php

namespace App\Entities\RH;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Poste extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'poste';

    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['name'];


}

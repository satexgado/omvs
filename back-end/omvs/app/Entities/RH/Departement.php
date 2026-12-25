<?php

namespace App\Entities\RH;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Departement extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'departement';

    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['name'];


}

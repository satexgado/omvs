<?php

namespace App\Entities\Materiel;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Designation extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'designation';

    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['name', 'quantite'];


}

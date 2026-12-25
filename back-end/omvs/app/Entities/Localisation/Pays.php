<?php

namespace App\Entities\Localisation;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Pays extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'pays';

    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['name'];

    public function villes() 
    {
        return $this->hasMany('App\Entities\Localisation\Ville');
    }

}

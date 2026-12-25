<?php

namespace App\Entities\Localisation;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Ville extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'ville';

    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['name', 'pays_id'];

    public function pays()
    {
        return $this->belongsTo('App\Entities\Localisation\Pays');
    }
}

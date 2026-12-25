<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Type extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'type';
    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['name'];

    public function missions()
    {
        return $this->hasMany('App\Entities\Mission\Mission');
    }

}

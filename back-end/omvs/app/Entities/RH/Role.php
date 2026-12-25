<?php

namespace App\Entities\RH;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Role extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'role';

    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['name'];


}

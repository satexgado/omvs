<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class Etat extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'etat';

    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = [''];
}

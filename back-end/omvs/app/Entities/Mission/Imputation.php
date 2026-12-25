<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class Imputation extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'imputation';
    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['name'];

}

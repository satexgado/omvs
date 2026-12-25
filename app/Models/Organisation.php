<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Organisation
 * 
 * @property int $id
 * @property string $name
 * @property string $tel
 * @property string $email
 * @property int $ville_id
 * 
 * @property Ville $ville
 * @property Collection|Mission[] $missions
 *
 * @package App\Models
 */
class Organisation extends Model
{
	protected $table = 'organisation';
	public $timestamps = false;

	protected $casts = [
		'ville_id' => 'int'
	];

	protected $fillable = [
		'name',
		'tel',
		'email',
		'ville_id'
	];

	public function ville()
	{
		return $this->belongsTo(Ville::class);
	}

	public function missions()
	{
		return $this->hasMany(Mission::class);
	}
}

<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Equipe
 * 
 * @property int $id
 * @property int $personnel_id
 * @property int $mission_id
 * @property string $resultat
 * @property string $role
 * @property string $description
 * @property int $responsable
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property int $role_id
 * 
 * @property \App\Models\Mission $mission
 * @property \App\Models\Personnel $personnel
 *
 * @package App\Models
 */
class Equipe extends Eloquent
{
	protected $table = 'equipe';

	protected $casts = [
		'personnel_id' => 'int',
		'mission_id' => 'int',
		'responsable' => 'int',
		'role_id' => 'int'
	];

	protected $fillable = [
		'personnel_id',
		'mission_id',
		'resultat',
		'role',
		'description',
		'responsable',
		'role_id'
	];

	public function mission()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Mission::class);
	}

	public function personnel()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Personnel::class);
	}

	public function role()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Role::class);
	}
}

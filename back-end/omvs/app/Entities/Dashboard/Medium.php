<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Medium
 * 
 * @property int $id
 * @property int $type
 * @property string $table
 * @property int $parent_id
 * @property string $url
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $name
 * 
 * @property \App\Models\MediaType $media_type
 *
 * @package App\Models
 */
class Medium extends Eloquent
{
	protected $casts = [
		'type' => 'int',
		'parent_id' => 'int'
	];

	protected $fillable = [
		'type',
		'table',
		'parent_id',
		'url',
		'name'
	];

	public function media_type()
	{
		return $this->belongsTo(\App\Entities\Dashboard\MediaType::class, 'type');
	}
}

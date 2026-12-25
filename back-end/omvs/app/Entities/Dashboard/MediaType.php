<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class MediaType
 * 
 * @property int $id
 * @property string $name
 * 
 * @property \Illuminate\Database\Eloquent\Collection $media
 *
 * @package App\Models
 */
class MediaType extends Eloquent
{
	protected $table = 'media_type';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function media()
	{
		return $this->hasMany(\App\Entities\Dashboard\Medium::class, 'type');
	}
}

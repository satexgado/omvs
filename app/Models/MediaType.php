<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MediaType
 * 
 * @property int $id
 * @property string $name
 * 
 * @property Collection|Medium[] $media
 *
 * @package App\Models
 */
class MediaType extends Model
{
	protected $table = 'media_type';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function media()
	{
		return $this->hasMany(Medium::class, 'type');
	}
}

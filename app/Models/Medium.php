<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Medium
 * 
 * @property int $id
 * @property int $type
 * @property string $table
 * @property int $parent_id
 * @property string $url
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string $name
 * 
 * @property MediaType $media_type
 *
 * @package App\Models
 */
class Medium extends Model
{
	protected $table = 'media';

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
		return $this->belongsTo(MediaType::class, 'type');
	}
}

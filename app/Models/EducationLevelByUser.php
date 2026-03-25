<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EducationLevelByUser extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'education_level_by_user';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'id_user', 'id_education_level', 'university_name', 'career_title',
    ];

    /**
     *
     */
    public function getEducationLevelAssociated()
    {
        return $this->belongsTo('App\Models\EducationLevel','id_education_level');
    }

    /**
     *
     */
    public function getUserAssociated()
    {
        return $this->belongsTo('App\Models\User','id_user');
    }
}

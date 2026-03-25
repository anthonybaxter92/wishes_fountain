<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'posts';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'id_module', 'id_submodule', 'id_user', 'title', 'description',
    ];

    /**
     *
     */
    public function getSubmoduleAssociated()
    {
        return $this->belongsTo('App\Models\Submodule','id_submodule');
    }

    /**
     *
     */
    public function getModuleAssociated()
    {
        return $this->belongsTo('App\Models\Module','id_module');
    }

    /**
     *
     */
    public function getUserAssociated()
    {
        return $this->belongsTo('App\Models\User','id_user');
    }
    
    /**
     * 
     */
    public function getChapters()
    {
        return $this->hasMany('App\Models\Chapter','id_post');
    }
}

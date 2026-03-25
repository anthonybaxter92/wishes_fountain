<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submodule extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'submodules';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'id_module', 'code', 'name',
    ];

    /**
     * 
     */
    public function getPosts()
    {
        return $this->hasMany('App\Post','id_module');
    }

    /**
     *
     */
    public function getModuleAssociated()
    {
        return $this->belongsTo('App\Models\Module','id_module');
    }
}

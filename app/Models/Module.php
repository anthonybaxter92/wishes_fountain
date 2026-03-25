<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'modules';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'id_type_of_component', 'code', 'name',
    ];

    /**
     *
     */
    public function getTypeOfComponentAssociated()
    {
        return $this->belongsTo('App\Models\TypeOfComponent','id_type_of_component');
    }

    /**
     * 
     */
    public function getSubmodules()
    {
        return $this->hasMany('App\Models\Submodule','id_module');
    }

    /**
     * 
     */
    public function getPosts()
    {
        return $this->hasMany('App\Models\Post','id_module');
    }

}

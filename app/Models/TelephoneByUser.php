<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TelephoneByUser extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'telephone_by_user';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'id_user', 'id_type_telephone', 'number',
    ];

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
    public function getTypeTelephoneAssociated()
    {
        return $this->belongsTo('App\Models\type_telephone','id_type_telephone');
    }
}

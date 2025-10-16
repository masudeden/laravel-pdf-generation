<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{

    protected $primaryKey = 'id';
    protected $table = 'user_permissions';
    protected $guarded = ['id'];
    public $timestamps = true;

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogHistory extends Model
{
       /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'history_logging';
    public $timestamps = false;

}

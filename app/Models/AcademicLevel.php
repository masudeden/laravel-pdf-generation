<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicLevel extends Model
{
    protected $table = 'academic_level';
    protected $guarded = ['id'];
    public $timestamps = true;
}

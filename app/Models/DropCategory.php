<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DropCategory extends Model
{
    protected $table = 'drop_categories';
    protected $guarded = ['id'];
    public $timestamps = true;
}

<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Memberinfo extends Model
{
    use HasFactory;
    protected $table = 'member_personal_info';
    protected $connection = 'avmis';
    protected $guarded = ['id'];
    public $timestamps = true;
}

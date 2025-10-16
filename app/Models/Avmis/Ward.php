<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Ward extends Model
{
    protected $table = 'wards';
    protected $connection ='avmis';
 

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }
    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('name', 'LIKE', '%' . $searchText . '%')
            ->orWhere('name_bn', 'LIKE', '%' . $searchText . '%')
            ->orWhere('geo_code', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    public function union()
    {
        return $this->belongsTo('App\Models\Union', 'union_id');
    }
}

<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Platoon extends Model
{
    protected $table = 'platoons';
    protected $connection ='avmis';



    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('name', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }

    // Define a Platoon Type for status check
    public function scopePlatoonType($query, $platoonTypeId)
    {
        if (!empty($platoonTypeId)) {
            return $query->where('platoon_type', $platoonTypeId);
        }
        return $query;
    }
}

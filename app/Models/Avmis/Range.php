<?php

namespace App\Models\Avmis;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Range extends Model
{

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'ranges';
    protected $connection ='avmis';



    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('name', 'LIKE', '%' . $searchText . '%')
                ->orWhere('name_bn', 'LIKE', '%' . $searchText . '%');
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
    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function districts()
    {
        return $this->hasMany(District::class,'range_id');
    }
}

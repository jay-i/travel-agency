<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $guarded = ['id'];
    
    static public function getSingle($id)
    {
        return Destination::find($id);
    }
    static public function getDestination()
    {
        return Destination::latest()->get();
    }
}

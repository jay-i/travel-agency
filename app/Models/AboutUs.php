<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $guarded = ['id'];

    static public function getSingle($id)
    {
        return AboutUs::find($id);
    }
}

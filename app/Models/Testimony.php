<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimony extends Model
{
    protected $guarded = ['id'];

    static public function getSingle($id)
    {
        return Testimony::find($id);
    }
    static public function getTestimony()
    {
        return Testimony::latest()->get();
    }
}

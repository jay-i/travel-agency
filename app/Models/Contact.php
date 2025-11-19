<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
     protected $guarded = ['id'];

    static public function getContact()
    {
        return Contact::latest()->get();
    }

    static public function getSingle($id)
    {
        return Contact::find($id);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $guarded = ['id'];

    static public function getRole()
    {
        return Role::get();
    }
    static public function getSingle($id)
    {
        return Role::find($id);
    }
}
